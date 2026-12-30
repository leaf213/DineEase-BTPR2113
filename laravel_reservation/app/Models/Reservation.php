<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\Rule;

class Reservation extends Model
{
    /**
     * Table name in the shared dineease_db MySQL database.
     */
    protected $table = 'reservations';

    /**
     * Custom primary key defined in Group07.sql.
     */
    protected $primaryKey = 'reservation_id';

    /**
     * Group07.sql defines both created_at and updated_at columns.
     */
    public $timestamps = true;

    public const STATUSES = ['Pending', 'Confirmed', 'Cancelled'];
    public const MIN_GUESTS = 1;
    public const MAX_GUESTS = 20;

    /**
     * Mass-assignable attributes matching dineease_db.reservations.
     */
    protected $fillable = [
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'reservation_date',
        'reservation_time',
        'guest_count',
        'special_requests',
        'status',
    ];

    /**
     * Attribute type casting.
     */
    protected $casts = [
        'reservation_date' => 'date',
        'guest_count' => 'integer',
    ];

    /**
     * Optional relationship to the registered user in dineease_db.users.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    /**
     * Centralized domain validation rules for creating and updating reservations.
     */
    public static function validationRules(bool $isUpdate = false): array
    {
        $dateRules = ['required', 'date'];
        if (! $isUpdate) {
            $dateRules[] = 'after_or_equal:today';
        }

        return [
            'user_id' => ['nullable', 'integer', 'exists:users,user_id'],
            'customer_name' => ['required', 'string', 'min:2', 'max:100'],
            'customer_email' => ['required', 'email:rfc,filter', 'max:100'],
            'customer_phone' => ['required', 'string', 'regex:/^[0-9+\-\s()]{7,20}$/', 'max:20'],
            'reservation_date' => $dateRules,
            'reservation_time' => ['required', 'date_format:H:i'],
            'guest_count' => ['required', 'integer', 'min:' . self::MIN_GUESTS, 'max:' . self::MAX_GUESTS],
            'special_requests' => ['nullable', 'string', 'max:500'],
            'status' => $isUpdate
                ? ['required', Rule::in(self::STATUSES)]
                : ['nullable', Rule::in(self::STATUSES)],
        ];
    }

    /**
     * Human-friendly validation messages for form feedback.
     */
    public static function validationMessages(): array
    {
        return [
            'customer_name.required' => 'Please enter the guest full name.',
            'customer_email.required' => 'Please enter a valid email address.',
            'customer_email.email' => 'The email format is invalid (e.g. name@example.com).',
            'customer_phone.required' => 'Please enter a contact phone number.',
            'customer_phone.regex' => 'Phone number must be 7–20 characters containing digits, spaces, +, -, or parentheses.',
            'reservation_date.required' => 'Please select a reservation date.',
            'reservation_date.after_or_equal' => 'Reservation date cannot be in the past.',
            'reservation_time.required' => 'Please select a reservation time.',
            'reservation_time.date_format' => 'Reservation time must be in HH:MM format.',
            'guest_count.required' => 'Please enter the number of guests.',
            'guest_count.integer' => 'Number of guests must be a whole number.',
            'guest_count.min' => 'At least ' . self::MIN_GUESTS . ' guest is required.',
            'guest_count.max' => 'Maximum ' . self::MAX_GUESTS . ' guests per table reservation.',
            'status.in' => 'Status must be Pending, Confirmed, or Cancelled.',
        ];
    }

    /**
     * Scope to filter reservations by status and optional search keyword.
     */
    public function scopeFilter(Builder $query, ?string $status = null, ?string $search = null): Builder
    {
        if ($status && in_array($status, self::STATUSES, true)) {
            $query->where('status', $status);
        }

        if ($search !== null && trim($search) !== '') {
            $term = '%' . trim($search) . '%';
            $query->where(function (Builder $q) use ($term) {
                $q->where('customer_name', 'like', $term)
                    ->orWhere('customer_email', 'like', $term)
                    ->orWhere('customer_phone', 'like', $term)
                    ->orWhere('special_requests', 'like', $term);
            });
        }

        return $query;
    }

    /**
     * Compute dashboard summary counts via Eloquent.
     */
    public static function summaryStats(): array
    {
        return [
            'total' => self::count(),
            'pending' => self::where('status', 'Pending')->count(),
            'confirmed' => self::where('status', 'Confirmed')->count(),
            'cancelled' => self::where('status', 'Cancelled')->count(),
            'total_guests' => (int) self::where('status', '!=', 'Cancelled')->sum('guest_count'),
        ];
    }

    /**
     * Format reservation_time (HH:MM:SS) for <input type="time"> (HH:MM).
     */
    public function timeInputValue(): string
    {
        return substr((string) $this->reservation_time, 0, 5);
    }

    /**
     * Format reservation_time for human-readable display (e.g. 7:00 PM).
     */
    public function formattedTime(): string
    {
        return Carbon::parse($this->reservation_time)->format('g:i A');
    }

    /**
     * Bootstrap badge styling class for each reservation status.
     */
    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'Confirmed' => 'badge-status-confirmed',
            'Cancelled' => 'badge-status-cancelled',
            default => 'badge-status-pending',
        };
    }
}
