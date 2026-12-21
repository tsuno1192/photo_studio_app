<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Http\Requests\StoreOrderRequest;
use App\Models\Booking;
use App\Models\Gallery;
use App\Models\Order;
use App\Models\Product;
use App\Services\OrderCreationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderCreationService $orderCreationService,
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Order::class);

        $user = $request->user();

        $orders = Order::query()
            ->withCount('items')
            ->where('client_id', $user->id)
            ->latest()
            ->paginate(15);

        return view('orders.index', [
            'orders' => $orders,
        ]);
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Order::class);

        $products = Product::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        return view('orders.create', [
            'products' => $products,
            'bookingId' => $request->integer('booking_id') ?: null,
            'galleryId' => $request->integer('gallery_id') ?: null,
        ]);
    }

    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        $booking = null;
        if (! empty($validated['booking_id'])) {
            $booking = Booking::query()->findOrFail($validated['booking_id']);
            if ($booking->client_id !== $user->id) {
                throw ValidationException::withMessages([
                    'booking_id' => '自分の予約にのみ注文を紐づけられます。',
                ]);
            }
        }

        $gallery = null;
        if (! empty($validated['gallery_id'])) {
            $gallery = Gallery::query()->findOrFail($validated['gallery_id']);
            if ($gallery->client_id !== $user->id) {
                throw ValidationException::withMessages([
                    'gallery_id' => '自分の納品ギャラリーにのみ注文を紐づけられます。',
                ]);
            }
        }

        $order = $this->orderCreationService->create(
            client: $user,
            items: $validated['items'],
            booking: $booking,
            gallery: $gallery,
        );

        return redirect()
            ->route('orders.show', $order)
            ->with('status', '注文を確定しました。');
    }

    public function show(Order $order): View
    {
        Gate::authorize('view', $order);

        $order->load(['items', 'booking', 'gallery']);

        return view('orders.show', [
            'order' => $order,
        ]);
    }

    public function cancel(Order $order): RedirectResponse
    {
        Gate::authorize('cancel', $order);

        $order->update([
            'status' => OrderStatus::Cancelled,
        ]);

        return back()->with('status', '注文をキャンセルしました。');
    }

    public function studioIndex(Request $request): View
    {
        Gate::authorize('manageStudio', Order::class);

        $user = $request->user();

        $orders = Order::query()
            ->with(['client', 'items'])
            ->when($user->role === UserRole::Photographer, function ($query) use ($user): void {
                $query->where(function ($q) use ($user): void {
                    $q->whereHas('booking', fn ($bq) => $bq->where('photographer_id', $user->id))
                        ->orWhereHas('gallery', fn ($gq) => $gq->where('photographer_id', $user->id));
                });
            })
            ->latest()
            ->paginate(20);

        return view('orders.studio-index', [
            'orders' => $orders,
        ]);
    }

    public function markPaid(Order $order): RedirectResponse
    {
        Gate::authorize('markPaid', $order);

        $order->update([
            'status' => OrderStatus::Paid,
        ]);

        return back()->with('status', '入金済みに更新しました。');
    }

    public function fulfill(Order $order): RedirectResponse
    {
        Gate::authorize('fulfill', $order);

        $order->update([
            'status' => OrderStatus::Fulfilled,
        ]);

        return back()->with('status', '発送・納品完了に更新しました。');
    }
}
