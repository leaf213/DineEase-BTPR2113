<?php $__env->startSection('title', 'Reserve a Table'); ?>

<?php $__env->startSection('content'); ?>
    <div class="row justify-content-center">
        <div class="col-12 col-lg-9">
            <div class="mb-3">
                <a href="<?php echo e(route('reservations.index')); ?>" class="text-decoration-none fw-semibold" style="color: var(--de-olive);">
                    <i class="bi bi-arrow-left me-1"></i>Back to Reservations List
                </a>
            </div>

            <div class="de-card overflow-hidden">
                <div class="p-4 text-white" style="background: linear-gradient(135deg, #4A6B3E 0%, #39552F 100%);">
                    <div class="small text-uppercase fw-semibold" style="letter-spacing: 0.08em; opacity: 0.85;">
                        DineEase Table Booking
                    </div>
                    <h1 class="h3 fw-bold mb-1">Reserve a Table</h1>
                    <p class="mb-0 small" style="opacity: 0.9;">
                        Book your cosy dining experience in advance. All submissions are validated on the server by Laravel 13.
                    </p>
                </div>

                <div class="p-4 p-md-5">
                    <?php if($errors->any()): ?>
                        <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4" role="alert">
                            <div class="fw-bold mb-1">
                                <i class="bi bi-exclamation-circle-fill me-1"></i>Please fix the following errors:
                            </div>
                            <ul class="mb-0 ps-3 small">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <!-- novalidate ensures Laravel server-side validation is always demonstrated -->
                    <form action="<?php echo e(route('reservations.store')); ?>" method="POST" novalidate>
                        <?php echo csrf_field(); ?>

                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label for="customer_name" class="form-label">
                                    Full Name <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       id="customer_name"
                                       name="customer_name"
                                       value="<?php echo e(old('customer_name')); ?>"
                                       class="form-control <?php $__errorArgs = ['customer_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       placeholder="e.g. John Tan">
                                <?php $__errorArgs = ['customer_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="customer_email" class="form-label">
                                    Email Address <span class="text-danger">*</span>
                                </label>
                                <input type="email"
                                       id="customer_email"
                                       name="customer_email"
                                       value="<?php echo e(old('customer_email')); ?>"
                                       class="form-control <?php $__errorArgs = ['customer_email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       placeholder="e.g. john@gmail.com">
                                <?php $__errorArgs = ['customer_email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="customer_phone" class="form-label">
                                    Phone Number <span class="text-danger">*</span>
                                </label>
                                <input type="tel"
                                       id="customer_phone"
                                       name="customer_phone"
                                       value="<?php echo e(old('customer_phone')); ?>"
                                       class="form-control <?php $__errorArgs = ['customer_phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       placeholder="e.g. 012-3456789">
                                <?php $__errorArgs = ['customer_phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="guest_count" class="form-label">
                                    Number of Guests (<?php echo e($minGuests); ?>–<?php echo e($maxGuests); ?>) <span class="text-danger">*</span>
                                </label>
                                <input type="number"
                                       id="guest_count"
                                       name="guest_count"
                                       value="<?php echo e(old('guest_count', 2)); ?>"
                                       min="<?php echo e($minGuests); ?>"
                                       max="<?php echo e($maxGuests); ?>"
                                       class="form-control <?php $__errorArgs = ['guest_count'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <?php $__errorArgs = ['guest_count'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="reservation_date" class="form-label">
                                    Reservation Date <span class="text-danger">*</span>
                                </label>
                                <input type="date"
                                       id="reservation_date"
                                       name="reservation_date"
                                       value="<?php echo e(old('reservation_date', now()->toDateString())); ?>"
                                       class="form-control <?php $__errorArgs = ['reservation_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <?php $__errorArgs = ['reservation_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="reservation_time" class="form-label">
                                    Reservation Time <span class="text-danger">*</span>
                                </label>
                                <input type="time"
                                       id="reservation_time"
                                       name="reservation_time"
                                       value="<?php echo e(old('reservation_time', '19:00')); ?>"
                                       class="form-control <?php $__errorArgs = ['reservation_time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <?php $__errorArgs = ['reservation_time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="col-12">
                                <label for="special_requests" class="form-label">
                                    Special Requests <span class="text-muted fw-normal">(Optional)</span>
                                </label>
                                <textarea id="special_requests"
                                          name="special_requests"
                                          rows="3"
                                          class="form-control <?php $__errorArgs = ['special_requests'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                          placeholder="Window seat, baby chair, birthday celebration, dietary notes..."><?php echo e(old('special_requests')); ?></textarea>
                                <?php $__errorArgs = ['special_requests'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>

                        <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 mt-4 pt-3 border-top">
                            <a href="<?php echo e(route('reservations.index')); ?>" class="btn btn-de-outline">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-de-orange px-4">
                                <i class="bi bi-check2-circle me-1"></i>Confirm Reservation
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\DineEase\DineEase-BTPR2113\laravel_reservation\resources\views/reservations/create.blade.php ENDPATH**/ ?>