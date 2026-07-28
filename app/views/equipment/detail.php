<?php require APPROOT . '/views/inc/header.php'; ?>

<div class="container py-5">
    <!-- Back Button -->
    <div class="mb-4">
        <a href="<?php echo URLROOT; ?>" class="text-secondary text-decoration-none">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Catalog
        </a>
    </div>

    <!-- Flash message -->
    <?php flash('booking_error'); ?>

    <div class="row g-5">
        <!-- Left: Equipment Details Gallery & Information -->
        <div class="col-lg-7 col-md-12">
            <div class="details-gallery mb-4 border shadow-sm">
                <?php 
                $imagePath = URLROOT . '/uploads/equipment/' . $data['item']['image_path'];
                if (empty($data['item']['image_path']) || !file_exists(APPROOT . '/../public/uploads/equipment/' . $data['item']['image_path'])) {
                    $imagePath = URLROOT . '/uploads/equipment/placeholder.jpg'; // Fallback
                }
                ?>
                <img src="<?php echo $imagePath; ?>" alt="<?php echo $data['item']['name']; ?>">
            </div>

            <div class="mb-4">
                <span class="badge bg-dark px-3 py-2 rounded-pill mb-2"><?php echo $data['item']['category']; ?></span>
                <h1 class="fw-extrabold text-secondary-color display-5"><?php echo $data['item']['name']; ?></h1>
                
                <div class="d-flex flex-column gap-2 my-3">
                    <div class="equipment-rate fs-3">
                        PKR <?php echo number_format($data['item']['rental_rate'], 2); ?><span>/day</span>
                    </div>
                    <div class="p-3 bg-light border rounded-3 mt-2">
                        <h6 class="fw-bold mb-2 text-secondary"><i class="fa-solid fa-boxes-stacked me-2"></i>Inventory Status</h6>
                        <p class="mb-0 text-muted small">
                            This equipment has <strong><?php echo $data['stats']['total']; ?></strong> items total: 
                            <span class="text-success fw-semibold"><?php echo $data['stats']['available']; ?> available</span>, 
                            <span class="text-primary fw-semibold"><?php echo $data['stats']['rented']; ?> rented</span>, and 
                            <span class="text-danger fw-semibold"><?php echo $data['stats']['maintenance']; ?> under maintenance</span>.
                        </p>
                    </div>
                </div>
            </div>

            <hr class="my-4 opacity-25">

            <!-- Description -->
            <div class="mb-4">
                <h4 class="fw-bold mb-3">Equipment Overview</h4>
                <p class="text-muted" style="line-height: 1.7; font-size: 1.05rem;">
                    <?php echo nl2br($data['item']['description']); ?>
                </p>
            </div>

            <hr class="my-4 opacity-25">

            <!-- Technical Specifications (Visual Filler) -->
            <div>
                <h4 class="fw-bold mb-3">Rental Policy</h4>
                <ul class="text-muted ps-3 small" style="line-height: 1.8;">
                    <li>Minimum rental duration is 1 day.</li>
                    <li>Security deposit might be requested upon equipment collection.</li>
                    <li>All equipment must be returned clean and in original operational status.</li>
                    <li>Late returns will be subject to additional daily rates.</li>
                </ul>
            </div>
        </div>

        <!-- Right: Sticky Booking Form Card -->
        <div class="col-lg-5 col-md-12">
            <div class="booking-sticky-card shadow border">
                <h4 class="fw-bold mb-3 text-secondary-color">Reserve Equipment</h4>
                <p class="text-muted small mb-4">Select your project dates below to submit an online rental booking request.</p>
                
                <?php if (!isLoggedIn()) : ?>
                    <!-- Guest View -->
                    <div class="text-center py-4 bg-light rounded-3 border">
                        <i class="fa-solid fa-user-lock text-muted fs-2 mb-3"></i>
                        <h5 class="fw-bold text-secondary">Account Required</h5>
                        <p class="text-muted small px-3">Please sign in to place bookings or check real-time availability.</p>
                        <a href="<?php echo URLROOT; ?>/users/login" class="btn btn-primary rounded-pill px-4 btn-sm">
                            Log In / Register
                        </a>
                    </div>
                <?php elseif (isAdmin()) : ?>
                    <!-- Admin View -->
                    <div class="alert alert-warning border-0 shadow-sm d-flex align-items-center" role="alert">
                        <i class="fa-solid fa-triangle-exclamation me-2 fs-5"></i>
                        <div>
                            Administrators cannot book rental equipment.
                        </div>
                    </div>
                <?php else : ?>
                    <!-- Logged-in Customer View -->
                    <?php if ($data['stats']['available'] <= 0) : ?>
                        <!-- Equipment Unavailable -->
                        <div class="alert alert-danger border-0 shadow-sm d-flex align-items-center" role="alert">
                            <i class="fa-solid fa-circle-xmark me-2 fs-5"></i>
                            <div>
                                This equipment is currently <strong>out of stock</strong> or under maintenance, and cannot be booked.
                            </div>
                        </div>
                    <?php else : ?>
                        <!-- Standard Booking Form -->
                        <form action="<?php echo URLROOT; ?>/bookings/request" method="POST">
                            <!-- Hidden Fields -->
                            <input type="hidden" name="equipment_id" value="<?php echo $data['item']['id']; ?>">
                            <input type="hidden" id="rental_rate" value="<?php echo $data['item']['rental_rate']; ?>">

                            <!-- Dates Picker -->
                            <div class="mb-3">
                                <label for="start_date" class="form-label fw-semibold">Start Date</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="fa-regular fa-calendar-check"></i></span>
                                    <input type="date" name="start_date" id="start_date" class="form-control" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="end_date" class="form-label fw-semibold">End Date</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="fa-regular fa-calendar-xmark"></i></span>
                                    <input type="date" name="end_date" id="end_date" class="form-control" required>
                                </div>
                            </div>

                            <!-- Quantity Selector -->
                            <div class="mb-4">
                                <label for="quantity" class="form-label fw-semibold">Quantity to Rent</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="fa-solid fa-calculator"></i></span>
                                    <select name="quantity" id="quantity" class="form-select" required>
                                        <?php for ($i = 1; $i <= $data['stats']['available']; $i++) : ?>
                                            <option value="<?php echo $i; ?>"><?php echo $i; ?> item<?php echo $i > 1 ? 's' : ''; ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Interactive Price Box (managed via JS) -->
                            <div id="price_summary_box" class="p-3 bg-light border rounded-3 mb-4 d-none">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Daily Rental Rate:</span>
                                    <span class="fw-semibold">PKR <?php echo number_format($data['item']['rental_rate'], 2); ?></span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Duration:</span>
                                    <span><strong id="calc_days">0</strong> Days</span>
                                </div>
                                <hr class="my-2">
                                <div class="d-flex justify-content-between">
                                    <span class="fw-bold text-dark">Estimated Total:</span>
                                    <span class="fw-bold text-primary-color fs-5" id="calc_total" style="color: var(--primary-color);">PKR 0.00</span>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 rounded-pill py-2.5">
                                Submit Request <i class="fa-solid fa-paper-plane ms-1"></i>
                            </button>
                        </form>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/inc/footer.php'; ?>
