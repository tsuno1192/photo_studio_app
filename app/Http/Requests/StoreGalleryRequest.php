<?php

namespace App\Http\Requests;

use App\Models\Booking;
use App\Models\Gallery;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreGalleryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        /** @var Booking|null $booking */
        $booking = $this->route('booking');

        return $booking !== null
            && $this->user()?->can('create', [Gallery::class, $booking]) === true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['nullable', 'string', 'max:150'],
            'expires_at' => ['nullable', 'date', 'after:now'],
        ];
    }
}
