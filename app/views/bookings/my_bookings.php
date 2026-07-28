<?php require APPROOT . '/views/inc/header.php'; ?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h1 class="fw-extrabold text-secondary-color">My Rental Orders</h1>
            <p class="text-muted">Track the approval, payment, and collection status of your requested equipment rentals.</p>
        </div>
        <a href="<?php echo URLROOT; ?>" class="btn btn-outline-primary rounded-pill">
            <i class="fa-solid fa-plus me-1"></i> Rent More Equipment
        </a>
    </div>

    <!-- Flash message -->
    <?php flash('booking_success'); ?>
    <?php flash('booking_msg'); ?>

    <div class="custom-table-container border shadow-sm">
        <div class="table-responsive">
            <table class="table table-custom align-middle">
                <thead>
                    <tr>
                        <th scope="col" style="width: 100px;">Item</th>
                        <th scope="col">Equipment Details</th>
                        <th scope="col">Rental Dates</th>
                        <th scope="col">Duration</th>
                        <th scope="col">Total Price</th>
                        <th scope="col">Booking Status</th>
                        <th scope="col">Payment Status</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data['bookings'])) : ?>
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-receipt display-4 mb-3" style="opacity: 0.5;"></i>
                                <h5 class="fw-bold">No Bookings Yet</h5>
                                <p class="mb-0">You have not submitted any equipment rental requests yet.</p>
                                <a href="<?php echo URLROOT; ?>" class="btn btn-primary rounded-pill btn-sm mt-3">Browse Equipment</a>
                            </td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($data['bookings'] as $booking) : ?>
                            <tr>
                                <td>
                                    <?php 
                                    $imagePath = URLROOT . '/uploads/equipment/' . $booking['image_path'];
                                    if (empty($booking['image_path']) || !file_exists(APPROOT . '/../public/uploads/equipment/' . $booking['image_path'])) {
                                        $imagePath = URLROOT . '/uploads/equipment/placeholder.jpg';
                                    }
                                    ?>
                                    <img src="<?php echo $imagePath; ?>" alt="<?php echo $booking['equipment_name']; ?>" class="rounded shadow-sm" style="width: 70px; height: 50px; object-fit: cover;">
                                </td>
                                <td>
                                    <h6 class="fw-bold mb-0 text-dark"><?php echo $booking['equipment_name']; ?></h6>
                                    <div class="d-flex align-items-center gap-2 mt-1">
                                        <span class="badge bg-secondary-subtle text-secondary small"><?php echo $booking['category']; ?></span>
                                        <span class="badge bg-dark-subtle text-dark-emphasis small">Qty: <?php echo $booking['quantity']; ?></span>
                                    </div>
                                    
                                    <!-- Applied fines/incident alert notices -->
                                    <?php if ($booking['extra_charges'] > 0) : ?>
                                        <div class="alert alert-warning border-0 p-2.5 mt-2 rounded shadow-sm small mb-0" style="font-size: 0.85rem;">
                                            <i class="fa-solid fa-triangle-exclamation text-warning me-1"></i>
                                            <strong>Action/Fine Applied:</strong> <?php echo ucfirst($booking['extra_charges_reason']); ?> fine of 
                                            <strong>PKR <?php echo number_format($booking['extra_charges'], 2); ?></strong> applied.<br>
                                            <span class="text-muted">Reason/Notes: <?php echo htmlspecialchars($booking['extra_charges_notes'] ?? ''); ?></span>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="small">
                                        <strong>Start:</strong> <?php echo date('M d, Y', strtotime($booking['start_date'])); ?><br>
                                        <strong>End:</strong> <?php echo date('M d, Y', strtotime($booking['end_date'])); ?>
                                    </div>
                                </td>
                                <td>
                                    <?php 
                                    $days = round((strtotime($booking['end_date']) - strtotime($booking['start_date'])) / (60 * 60 * 24)) + 1;
                                    echo $days . ($days > 1 ? ' days' : ' day');
                                    ?>
                                </td>
                                <td>
                                    <div class="small">
                                        <span class="text-muted">Base:</span> PKR <?php echo number_format($booking['total_price'], 2); ?><br>
                                        <?php if ($booking['extra_charges'] > 0) : ?>
                                            <span class="text-danger">Extra: PKR <?php echo number_format($booking['extra_charges'], 2); ?></span><br>
                                        <?php endif; ?>
                                        <strong>Total:</strong> PKR <?php echo number_format($booking['total_price'] + $booking['extra_charges'], 2); ?>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($booking['is_closed'] == 1) : ?>
                                        <span class="badge bg-success text-white px-2.5 py-1 rounded-pill small"><i class="fa-solid fa-circle-check me-1"></i> Completed</span>
                                    <?php elseif ($booking['status'] === 'pending') : ?>
                                        <span class="badge badge-pending"><i class="fa-solid fa-clock me-1"></i> Pending Approval</span>
                                    <?php elseif ($booking['status'] === 'approved') : ?>
                                        <span class="badge badge-approved text-success bg-success-subtle border border-success-subtle"><i class="fa-solid fa-circle-check me-1"></i> Request Approved</span>
                                    <?php elseif ($booking['status'] === 'rejected') : ?>
                                        <span class="badge badge-rejected"><i class="fa-solid fa-circle-xmark me-1"></i> Request Rejected</span>
                                    <?php elseif ($booking['status'] === 'rented') : ?>
                                        <span class="badge badge-rented"><i class="fa-solid fa-truck-ramp-box me-1"></i> Out on Rent</span>
                                    <?php elseif ($booking['status'] === 'returned') : ?>
                                        <span class="badge badge-returned"><i class="fa-solid fa-circle-left me-1"></i> Returned</span>
                                    <?php elseif ($booking['status'] === 'cancelled') : ?>
                                        <span class="badge badge-cancelled"><i class="fa-solid fa-ban me-1"></i> Cancelled</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="mb-1">
                                        <?php if ($booking['payment_status'] === 'paid') : ?>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1 rounded-pill"><i class="fa-solid fa-wallet me-1"></i> Paid</span>
                                        <?php elseif ($booking['payment_status'] === 'partial') : ?>
                                            <span class="badge bg-info-subtle text-info border border-info-subtle px-3 py-1 rounded-pill"><i class="fa-solid fa-adjust me-1"></i> Partially Paid</span>
                                        <?php else : ?>
                                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-1 rounded-pill"><i class="fa-solid fa-circle-exclamation me-1"></i> Pending</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="small text-muted" style="font-size: 0.8rem;">
                                        Paid: PKR <?php echo number_format($booking['paid_amount'], 2); ?><br>
                                        Due: PKR <?php echo number_format(($booking['total_price'] + $booking['extra_charges']) - $booking['paid_amount'], 2); ?>
                                    </div>
                                </td>
                                <td class="text-end">
                                    <?php if ($booking['is_closed'] == 1) : ?>
                                        <span class="badge bg-secondary px-3 py-1.5 rounded-pill mb-1">Completed</span>
                                    <?php elseif ($booking['status'] === 'pending') : ?>
                                        <a href="<?php echo URLROOT; ?>/bookings/cancel/<?php echo $booking['id']; ?>" class="btn btn-outline-danger btn-sm rounded-pill px-3 confirm-delete" data-item="this rental request">
                                            Cancel <i class="fa-solid fa-trash ms-1"></i>
                                        </a>
                                    <?php elseif ($booking['status'] === 'approved' && $booking['payment_status'] !== 'paid') : ?>
                                        <span class="text-muted small"><i class="fa-solid fa-circle-info text-info me-1"></i> Pay remaining on collection</span>
                                    <?php else : ?>
                                        <span class="text-muted small">No actions</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/inc/footer.php'; ?>
