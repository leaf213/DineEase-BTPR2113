<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Support\PhpSessionReader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReservationController extends Controller
{
    /**
     * Ensure the current native PHP session belongs to an administrator.
     */
    private function requireAdmin(Request $request): ?RedirectResponse
    {
        $phpSession = PhpSessionReader::read($request);

        if ($phpSession['is_admin']) {
            return null;
        }

        return redirect()
            ->route('reservations.create')
            ->with('error', 'Admin access is required to manage all reservations.');
    }

    /**
     * GET /reservations
     * Retrieve all reservations (with optional status/search filters) and render the index view.
     */
    public function index(Request $request): View|RedirectResponse
    {
        if ($redirect = $this->requireAdmin($request)) {
            return $redirect;
        }

        $statusFilter = $request->query('status');
        $searchQuery = $request->query('search');

        $reservations = Reservation::with('user')
            ->filter($statusFilter, $searchQuery)
            ->orderByDesc('reservation_date')
            ->orderByDesc('reservation_time')
            ->orderByDesc('reservation_id')
            ->get();

        $stats = Reservation::summaryStats();

        return view('reservations.index', [
            'reservations' => $reservations,
            'stats' => $stats,
            'statuses' => Reservation::STATUSES,
            'currentStatus' => $statusFilter,
            'currentSearch' => $searchQuery,
        ]);
    }

    /**
     * GET /reservations/create
     * Display the new table reservation form.
     */
    public function create(): View
    {
        return view('reservations.create', [
            'minGuests' => Reservation::MIN_GUESTS,
            'maxGuests' => Reservation::MAX_GUESTS,
        ]);
    }

    /**
     * POST /reservations
     * Validate incoming form input on the server and persist a new reservation record.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            Reservation::validationRules(false),
            Reservation::validationMessages()
        );

        $validated['status'] = $validated['status'] ?? 'Pending';
        $validated['reservation_time'] = $validated['reservation_time'] . ':00';

        $phpSession = PhpSessionReader::read($request);

        if (empty($validated['user_id']) && $phpSession['is_logged_in'] && $phpSession['user_id']) {
            $validated['user_id'] = $phpSession['user_id'];
        }

        $reservation = Reservation::create($validated);

        $formattedDate = date('d M Y', strtotime((string) $reservation->reservation_date));
        $formattedTime = date('g:i A', strtotime((string) $reservation->reservation_time));

        if ($phpSession['is_admin']) {
            return redirect()
                ->route('reservations.index')
                ->with(
                    'success',
                    "Reservation #{$reservation->reservation_id} for {$reservation->customer_name} ({$formattedDate} at {$formattedTime}) has been created successfully!"
                );
        }

        return redirect()
            ->route('reservations.create')
            ->with(
                'success',
                "Thank you, {$reservation->customer_name}! Reservation #{$reservation->reservation_id} for {$formattedDate} at {$formattedTime} has been submitted (Status: {$reservation->status})."
            );
    }

    /**
     * GET /reservations/{reservation}/edit
     * Look up an existing reservation by ID and display the edit form.
     */
    public function edit(Request $request, int $id): View|RedirectResponse
    {
        if ($redirect = $this->requireAdmin($request)) {
            return $redirect;
        }

        $reservation = Reservation::findOrFail($id);

        return view('reservations.edit', [
            'reservation' => $reservation,
            'statuses' => Reservation::STATUSES,
            'minGuests' => Reservation::MIN_GUESTS,
            'maxGuests' => Reservation::MAX_GUESTS,
        ]);
    }

    /**
     * PUT/PATCH /reservations/{reservation}
     * Validate and update an existing reservation record.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        if ($redirect = $this->requireAdmin($request)) {
            return $redirect;
        }

        $reservation = Reservation::findOrFail($id);

        $validated = $request->validate(
            Reservation::validationRules(true),
            Reservation::validationMessages()
        );

        $validated['reservation_time'] = $validated['reservation_time'] . ':00';

        $reservation->update($validated);

        return redirect()
            ->route('reservations.index')
            ->with(
                'success',
                "Reservation #{$reservation->reservation_id} for {$reservation->customer_name} has been updated."
            );
    }

    /**
     * DELETE /reservations/{reservation}
     * Remove a reservation after modal confirmation and redirect back with feedback.
     */
    public function destroy(Request $request, int $id): RedirectResponse
    {
        if ($redirect = $this->requireAdmin($request)) {
            return $redirect;
        }

        $reservation = Reservation::findOrFail($id);
        $customerName = $reservation->customer_name;
        $reservationId = $reservation->reservation_id;

        $reservation->delete();

        return redirect()
            ->route('reservations.index')
            ->with(
                'success',
                "Reservation #{$reservationId} ({$customerName}) has been deleted."
            );
    }
}
