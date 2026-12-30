@extends('layouts.app')

@section('title', 'Edit Reservation #' . $reservation->reservation_id)

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-9">
            <div class="mb-3">
                <a href="{{ route('reservations.index') }}" class="text-decoration-none fw-semibold" style="color: var(--de-olive);">
                    <i class="bi bi-arrow-left me-1"></i>Back to Reservations List
                </a>
            </div>

            <div class="de-card overflow-hidden">
                <div class="p-4 text-white d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2"
                     style="background: linear-gradient(135deg, #4A6B3E 0%, #39552F 100%);">
                    <div>
                        <div class="small text-uppercase fw-semibold" style="letter-spacing: 0.08em; opacity: 0.85;">
                            Modify Booking Details
                        </div>
                        <h1 class="h3 fw-bold mb-0">Edit Reservation #{{ $reservation->reservation_id }}</h1>
                    </div>
                    <span class="badge badge-status {{ $reservation->statusBadgeClass() }} align-self-start align-self-sm-center">
                        Current: {{ $reservation->status }}
                    </span>
                </div>

                <div class="p-4 p-md-5">
                    @if ($errors->any())
                        <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4" role="alert">
                            <div class="fw-bold mb-1">
                                <i class="bi bi-exclamation-circle-fill me-1"></i>Please fix the following errors:
                            </div>
                            <ul class="mb-0 ps-3 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('reservations.update', $reservation->reservation_id) }}" method="POST" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label for="customer_name" class="form-label">
                                    Full Name <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       id="customer_name"
                                       name="customer_name"
                                       value="{{ old('customer_name', $reservation->customer_name) }}"
                                       class="form-control @error('customer_name') is-invalid @enderror">
                                @error('customer_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="customer_email" class="form-label">
                                    Email Address <span class="text-danger">*</span>
                                </label>
                                <input type="email"
                                       id="customer_email"
                                       name="customer_email"
                                       value="{{ old('customer_email', $reservation->customer_email) }}"
                                       class="form-control @error('customer_email') is-invalid @enderror"
                                       required
                                       pattern="[^@\s]+@[^@\s]+\.[^@\s]+"
                                       title="Please enter a valid email address (e.g. john@gmail.com)">
                                @error('customer_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="customer_phone" class="form-label">
                                    Phone Number <span class="text-danger">*</span>
                                </label>
                                <input type="tel"
                                       id="customer_phone"
                                       name="customer_phone"
                                       value="{{ old('customer_phone', $reservation->customer_phone) }}"
                                       class="form-control @error('customer_phone') is-invalid @enderror">
                                @error('customer_phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="guest_count" class="form-label">
                                    Number of Guests ({{ $minGuests }}–{{ $maxGuests }}) <span class="text-danger">*</span>
                                </label>
                                <input type="number"
                                       id="guest_count"
                                       name="guest_count"
                                       value="{{ old('guest_count', $reservation->guest_count) }}"
                                       min="{{ $minGuests }}"
                                       max="{{ $maxGuests }}"
                                       class="form-control @error('guest_count') is-invalid @enderror">
                                @error('guest_count')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-4">
                                <label for="reservation_date" class="form-label">
                                    Reservation Date <span class="text-danger">*</span>
                                </label>
                                <input type="date"
                                       id="reservation_date"
                                       name="reservation_date"
                                       value="{{ old('reservation_date', $reservation->reservation_date->toDateString()) }}"
                                       class="form-control @error('reservation_date') is-invalid @enderror">
                                @error('reservation_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-4">
                                <label for="reservation_time" class="form-label">
                                    Reservation Time <span class="text-danger">*</span>
                                </label>
                                <input type="time"
                                       id="reservation_time"
                                       name="reservation_time"
                                       value="{{ old('reservation_time', $reservation->timeInputValue()) }}"
                                       class="form-control @error('reservation_time') is-invalid @enderror">
                                @error('reservation_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-4">
                                <label for="status" class="form-label">
                                    Reservation Status <span class="text-danger">*</span>
                                </label>
                                <select id="status"
                                        name="status"
                                        class="form-select @error('status') is-invalid @enderror">
                                    @foreach ($statuses as $status)
                                        <option value="{{ $status }}" @selected(old('status', $reservation->status) === $status)>
                                            {{ $status }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="special_requests" class="form-label">
                                    Special Requests <span class="text-muted fw-normal">(Optional)</span>
                                </label>
                                <textarea id="special_requests"
                                          name="special_requests"
                                          rows="3"
                                          class="form-control @error('special_requests') is-invalid @enderror">{{ old('special_requests', $reservation->special_requests) }}</textarea>
                                @error('special_requests')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 mt-4 pt-3 border-top">
                            <a href="{{ route('reservations.index') }}" class="btn btn-de-outline">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-de-orange px-4">
                                <i class="bi bi-save me-1"></i>Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
