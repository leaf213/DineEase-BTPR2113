<?php $__env->startSection('title', 'Table Reservations'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Hero Banner -->
    <div class="de-hero-banner mb-4">
        <div class="row align-items-center g-3">
            <div class="col-12 col-lg-8">
                <div class="text-uppercase fw-semibold small mb-1" style="letter-spacing: 0.08em; opacity: 0.85;">
                    DineEase · Laravel 13 MVC Module
                </div>
                <h1 class="h2 fw-bold mb-2">Table Reservation Management</h1>
                <p class="mb-0" style="opacity: 0.92;">
                    View, book, update, and manage restaurant table reservations in real time — connected directly to the shared <code>dineease_db</code> database.
                </p>
            </div>
            <div class="col-12 col-lg-4 text-lg-end">
                <a href="<?php echo e(route('reservations.create')); ?>" class="btn btn-de-orange px-4 py-2">
                    <i class="bi bi-plus-circle me-1"></i>New Reservation
                </a>
            </div>
        </div>
    </div>

    <!-- Summary KPI Cards -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="de-stat-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="small text-muted fw-semibold">Total Bookings</div>
                    <div class="fs-3 fw-bold mt-1"><?php echo e($stats['total']); ?></div>
                </div>
                <span class="de-stat-icon" style="background-color: var(--de-olive-soft); color: var(--de-olive);">
                    <i class="bi bi-calendar2-check"></i>
                </span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="de-stat-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="small text-muted fw-semibold">Pending Review</div>
                    <div class="fs-3 fw-bold mt-1" style="color: var(--de-orange);"><?php echo e($stats['pending']); ?></div>
                </div>
                <span class="de-stat-icon" style="background-color: var(--de-orange-soft); color: var(--de-orange);">
                    <i class="bi bi-hourglass-split"></i>
                </span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="de-stat-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="small text-muted fw-semibold">Confirmed</div>
                    <div class="fs-3 fw-bold mt-1" style="color: var(--de-olive);"><?php echo e($stats['confirmed']); ?></div>
                </div>
                <span class="de-stat-icon" style="background-color: var(--de-olive-soft); color: var(--de-olive);">
                    <i class="bi bi-patch-check-fill"></i>
                </span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="de-stat-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="small text-muted fw-semibold">Active Guests</div>
                    <div class="fs-3 fw-bold mt-1"><?php echo e($stats['total_guests']); ?></div>
                </div>
                <span class="de-stat-icon" style="background-color: var(--de-orange-soft); color: var(--de-orange);">
                    <i class="bi bi-people-fill"></i>
                </span>
            </div>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="de-card p-3 p-md-4 mb-4">
        <div class="row g-3 align-items-center">
            <div class="col-12 col-lg-6 d-flex flex-wrap gap-2">
                <a href="<?php echo e(route('reservations.index', array_filter(['search' => $currentSearch]))); ?>"
                   class="de-filter-pill <?php echo e(empty($currentStatus) ? 'active' : ''); ?>">
                    All (<?php echo e($stats['total']); ?>)
                </a>
                <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('reservations.index', array_filter(['status' => $status, 'search' => $currentSearch]))); ?>"
                       class="de-filter-pill <?php echo e($currentStatus === $status ? 'active' : ''); ?>">
                        <?php echo e($status); ?>

                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="col-12 col-lg-6">
                <form action="<?php echo e(route('reservations.index')); ?>" method="GET" class="d-flex gap-2">
                    <?php if($currentStatus): ?>
                        <input type="hidden" name="status" value="<?php echo e($currentStatus); ?>">
                    <?php endif; ?>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0" style="border-radius: 12px 0 0 12px; border-color: #DCD4C8;">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text"
                               name="search"
                               value="<?php echo e($currentSearch); ?>"
                               class="form-control border-start-0"
                               style="border-radius: 0 12px 12px 0;"
                               placeholder="Search name, email, or phone...">
                    </div>
                    <button type="submit" class="btn btn-de-olive px-3 flex-shrink-0">Search</button>
                    <?php if($currentStatus || $currentSearch): ?>
                        <a href="<?php echo e(route('reservations.index')); ?>" class="btn btn-outline-secondary rounded-pill px-3 flex-shrink-0 d-inline-flex align-items-center">
                            Reset
                        </a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>

    <!-- Reservations Table -->
    <div class="de-card overflow-hidden">
        <?php if($reservations->isEmpty()): ?>
            <div class="text-center py-5 px-3">
                <div class="mb-3" style="font-size: 2.5rem; color: var(--de-olive); opacity: 0.7;">
                    <i class="bi bi-calendar-x"></i>
                </div>
                <h2 class="h5 fw-bold mb-1">No Reservations Found</h2>
                <p class="text-muted mb-3">
                    <?php if($currentStatus || $currentSearch): ?>
                        No reservations match your current filter criteria.
                    <?php else: ?>
                        There are no table reservations recorded yet.
                    <?php endif; ?>
                </p>
                <a href="<?php echo e(route('reservations.create')); ?>" class="btn btn-de-orange">
                    <i class="bi bi-plus-circle me-1"></i>Create First Reservation
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table de-table mb-0">
                    <thead>
                        <tr>
                            <th>#ID</th>
                            <th>Guest Details</th>
                            <th>Date &amp; Time</th>
                            <th>Guests</th>
                            <th>Special Requests</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $reservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reservation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="fw-bold text-muted">#<?php echo e($reservation->reservation_id); ?></td>
                                <td>
                                    <div class="fw-bold">
                                        <?php echo e($reservation->customer_name); ?>

                                        <?php if($reservation->user): ?>
                                            <span class="badge rounded-pill ms-1" style="background-color: var(--de-olive-soft); color: var(--de-olive); font-size: 0.7rem;">
                                                Member
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="small text-muted">
                                        <i class="bi bi-envelope me-1"></i><?php echo e($reservation->customer_email); ?>

                                    </div>
                                    <div class="small text-muted">
                                        <i class="bi bi-telephone me-1"></i><?php echo e($reservation->customer_phone); ?>

                                    </div>
                                </td>
                                <td class="text-nowrap">
                                    <div class="fw-semibold">
                                        <i class="bi bi-calendar3 me-1 text-muted"></i><?php echo e($reservation->reservation_date->format('d M Y')); ?>

                                    </div>
                                    <div class="small text-muted">
                                        <i class="bi bi-clock me-1"></i><?php echo e($reservation->formattedTime()); ?>

                                    </div>
                                </td>
                                <td class="text-nowrap">
                                    <span class="fw-semibold">
                                        <i class="bi bi-people me-1" style="color: var(--de-olive);"></i><?php echo e($reservation->guest_count); ?>

                                        <?php echo e($reservation->guest_count === 1 ? 'Guest' : 'Guests'); ?>

                                    </span>
                                </td>
                                <td style="max-width: 190px;">
                                    <?php if($reservation->special_requests): ?>
                                        <span class="small"><?php echo e($reservation->special_requests); ?></span>
                                    <?php else: ?>
                                        <span class="small text-muted fst-italic">None</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge badge-status <?php echo e($reservation->statusBadgeClass()); ?>">
                                        <?php echo e($reservation->status); ?>

                                    </span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="<?php echo e(route('reservations.edit', $reservation->reservation_id)); ?>"
                                       class="btn btn-sm btn-outline-success rounded-pill px-2 px-xl-3 me-1">
                                        <i class="bi bi-pencil-square me-1"></i>Edit
                                    </a>
                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger rounded-pill px-2 px-xl-3"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteReservationModal"
                                            data-delete-url="<?php echo e(route('reservations.destroy', $reservation->reservation_id)); ?>"
                                            data-reservation-id="<?php echo e($reservation->reservation_id); ?>"
                                            data-customer-name="<?php echo e($reservation->customer_name); ?>"
                                            data-reservation-slot="<?php echo e($reservation->reservation_date->format('d M Y')); ?> at <?php echo e($reservation->formattedTime()); ?>">
                                        <i class="bi bi-trash me-1"></i>Delete
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- Bootstrap 5 Delete Confirmation Modal -->
    <div class="modal fade" id="deleteReservationModal" tabindex="-1" aria-labelledby="deleteReservationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-0 pb-0">
                    <h2 class="modal-title h5 fw-bold text-danger" id="deleteReservationModalLabel">
                        <i class="bi bi-exclamation-octagon-fill me-2"></i>Confirm Deletion
                    </h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-2">Are you sure you want to permanently delete this table reservation?</p>
                    <div class="p-3 rounded-3" style="background-color: var(--de-cream); border: 1px solid var(--de-border);">
                        <div class="fw-bold" id="modalCustomerName"></div>
                        <div class="small text-muted" id="modalReservationDetails"></div>
                    </div>
                    <p class="small text-danger mt-2 mb-0">This action cannot be undone.</p>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteReservationForm" method="POST" action="">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-danger rounded-pill px-4">
                            <i class="bi bi-trash me-1"></i>Yes, Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    const deleteModal = document.getElementById('deleteReservationModal');
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const url = button.getAttribute('data-delete-url');
            const id = button.getAttribute('data-reservation-id');
            const name = button.getAttribute('data-customer-name');
            const slot = button.getAttribute('data-reservation-slot');

            document.getElementById('deleteReservationForm').setAttribute('action', url);
            document.getElementById('modalCustomerName').textContent = `Reservation #${id} — ${name}`;
            document.getElementById('modalReservationDetails').textContent = `Scheduled for ${slot}`;
        });
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\DineEase\DineEase-BTPR2113\laravel_reservation\resources\views/reservations/index.blade.php ENDPATH**/ ?>