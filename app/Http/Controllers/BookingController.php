<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\ShootingPlan;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(
        private readonly BookingService $bookingService
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        $bookings = Booking::query()
            ->with(['shootingPlan:id,title', 'photographer:id,name', 'client:id,name'])
            ->where(function ($query) use ($user) {
                $query->where('client_id', $user->id)
                    ->orWhere('photographer_id', $user->id);
            })
            ->latest('starts_at')
            ->paginate(15);

        return view('bookings.index', [
            'bookings' => $bookings,
        ]);
    }

    public function create(Request $request): View
    {
        $plans = ShootingPlan::query()
            ->with('photographer:id,name')
            ->where('is_active', true)
            ->orderBy('title')
            ->get();

        return view('bookings.create', [
            'plans' => $plans,
            'selectedPlanId' => $request->integer('plan_id') ?: null,
        ]);
    }

    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $plan = ShootingPlan::query()->findOrFail($request->integer('shooting_plan_id'));

        try {
            $booking = $this->bookingService->create(
                client: $request->user(),
                plan: $plan,
                startsAtInput: (string) $request->string('starts_at'),
                locationText: (string) $request->string('location_text'),
                notes: $request->filled('notes') ? (string) $request->string('notes') : null,
                contactName: $request->filled('contact_name') ? (string) $request->string('contact_name') : null,
                contactPhone: $request->filled('contact_phone') ? (string) $request->string('contact_phone') : null,
                paymentMethod: (string) ($request->string('payment_method')->toString() ?: 'onsite'),
            );
        } catch (ValidationException $e) {
            return back()
                ->withErrors($e->errors())
                ->withInput();
        }

        return redirect()
            ->route('bookings.show', $booking)
            ->with('status', "予約（{$booking->booking_number}）を受け付けました。");
    }

    public function show(Booking $booking): View
    {
        Gate::authorize('view', $booking);

        $booking->load(['shootingPlan', 'photographer', 'client']);

        return view('bookings.show', [
            'booking' => $booking,
        ]);
    }

    public function confirm(Booking $booking): RedirectResponse
    {
        Gate::authorize('confirm', $booking);

        try {
            $this->bookingService->confirm($booking);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return back()->with('status', '予約を確定しました。');
    }

    public function cancel(Booking $booking): RedirectResponse
    {
        Gate::authorize('cancel', $booking);

        try {
            $this->bookingService->cancel($booking);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return back()->with('status', '予約をキャンセルしました。');
    }
}
