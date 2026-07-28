<?php require APPROOT . '/views/inc/header.php'; ?>

<!-- Print Styles -->
<style>
@media print {
    .admin-sidebar, .print-hide, .btn, .navbar, .admin-mobile-header, .table td:last-child, .table th:last-child {
        display: none !important;
    }
    .admin-wrapper {
        display: block !important;
        padding: 0 !important;
        margin: 0 !important;
    }
    .admin-content {
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    body {
        background-color: white !important;
        color: black !important;
    }
    .custom-table-container {
        border: none !important;
        box-shadow: none !important;
    }
}
</style>

<div class="admin-wrapper">
    <!-- Admin Sidebar -->
    <aside class="admin-sidebar shadow print-hide">
        <a href="<?php echo URLROOT; ?>/admin/dashboard" class="sidebar-logo">
            <i class="fa-solid fa-screwdriver-wrench me-2"></i><span>Admin</span>Panel
        </a>
        <ul class="sidebar-menu">
            <li>
                <a href="<?php echo URLROOT; ?>/admin/dashboard" class="sidebar-link <?php echo ($data['active_tab'] === 'dashboard') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-chart-line"></i> Dashboard Overview
                </a>
            </li>
            <li>
                <a href="<?php echo URLROOT; ?>/admin/equipment" class="sidebar-link <?php echo ($data['active_tab'] === 'equipment') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-boxes-stacked"></i> Manage Equipment
                </a>
            </li>
            <li>
                <a href="<?php echo URLROOT; ?>/admin/bookings" class="sidebar-link <?php echo ($data['active_tab'] === 'bookings') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-calendar-check"></i> Manage Bookings
                </a>
            </li>
            <li>
                <a href="<?php echo URLROOT; ?>/admin/customers" class="sidebar-link <?php echo ($data['active_tab'] === 'customers') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-users"></i> View Customers
                </a>
            </li>
            <li>
                <a href="<?php echo URLROOT; ?>/admin/reports" class="sidebar-link <?php echo ($data['active_tab'] === 'reports') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-file-invoice-dollar"></i> Reports Dashboard
                </a>
            </li>
            <?php if (isSuperAdmin()) : ?>
            <li>
                <a href="<?php echo URLROOT; ?>/admin/superadmin_requests" class="sidebar-link <?php echo ($data['active_tab'] === 'superadmin') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-user-shield text-warning"></i> Super Admin Requests
                </a>
            </li>
            <?php endif; ?>
            <hr class="text-white opacity-25 my-4">
            <li>
                <a href="<?php echo URLROOT; ?>" class="sidebar-link text-white-50">
                    <i class="fa-solid fa-store"></i> View Storefront
                </a>
            </li>
            <li>
                <a href="<?php echo URLROOT; ?>/users/logout" class="sidebar-link text-danger">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </li>
        </ul>
    </aside>

    <!-- Admin Content Area -->
    <main class="admin-content">
        <!-- Top bar -->
        <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom flex-wrap g-3">
            <div>
                <h1 class="fw-extrabold mb-1">Manage Bookings</h1>
                <p class="text-muted mb-0">Track bookings approvals, update equipment states, and record customer payments.</p>
            </div>
        </div>

        <!-- Filters & Date Search -->
        <div class="row align-items-end mb-4 pb-3 border-bottom g-3 print-hide">
            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted mb-1">Filter by Status</label>
                <div class="btn-group w-100 shadow-sm rounded-pill overflow-hidden bg-white border">
                    <a href="<?php echo URLROOT; ?>/admin/bookings" class="btn btn-sm px-2 <?php echo ($data['filter_status'] === '') ? 'btn-dark' : 'btn-light'; ?>">All</a>
                    <a href="<?php echo URLROOT; ?>/admin/bookings?status=pending" class="btn btn-sm px-2 <?php echo ($data['filter_status'] === 'pending') ? 'btn-dark' : 'btn-light'; ?>">Pending</a>
                    <a href="<?php echo URLROOT; ?>/admin/bookings?status=approved" class="btn btn-sm px-2 <?php echo ($data['filter_status'] === 'approved') ? 'btn-dark' : 'btn-light'; ?>">Approved</a>
                    <a href="<?php echo URLROOT; ?>/admin/bookings?status=rented" class="btn btn-sm px-2 <?php echo ($data['filter_status'] === 'rented') ? 'btn-dark' : 'btn-light'; ?>">Rented</a>
                    <a href="<?php echo URLROOT; ?>/admin/bookings?status=returned" class="btn btn-sm px-2 <?php echo ($data['filter_status'] === 'returned') ? 'btn-dark' : 'btn-light'; ?>">Returned</a>
                </div>
            </div>
            <div class="col-md-7">
                <form action="<?php echo URLROOT; ?>/admin/bookings" method="GET" class="row g-2 align-items-end">
                    <?php if (!empty($data['filter_status'])) : ?>
                        <input type="hidden" name="status" value="<?php echo $data['filter_status']; ?>">
                    <?php endif; ?>
                    <div class="col-sm-5">
                        <label class="form-label small fw-bold text-muted mb-1">Start Date</label>
                        <input type="date" name="start_date" class="form-control form-control-sm" value="<?php echo $data['filter_start']; ?>">
                    </div>
                    <div class="col-sm-5">
                        <label class="form-label small fw-bold text-muted mb-1">End Date</label>
                        <input type="date" name="end_date" class="form-control form-control-sm" value="<?php echo $data['filter_end']; ?>">
                    </div>
                    <div class="col-sm-2">
                        <button type="submit" class="btn btn-primary btn-sm w-100 rounded-pill"><i class="fa-solid fa-filter me-1"></i> Filter</button>
                    </div>
                </form>
            </div>
            <div class="col-md-2 text-end">
                <button type="button" onclick="window.print()" class="btn btn-outline-danger btn-sm w-100 rounded-pill"><i class="fa-solid fa-print me-1"></i> Print PDF</button>
            </div>
        </div>

        <!-- Flash messages -->
        <?php flash('bookings_msg'); ?>

        <!-- Table Listing -->
        <div class="custom-table-container border shadow-sm">
            <div class="table-responsive">
                <table class="table table-custom align-middle">
                    <thead>
                        <tr>
                            <th scope="col">Booking ID</th>
                            <th scope="col">Customer</th>
                            <th scope="col">Equipment</th>
                            <th scope="col">Rental Dates</th>
                            <th scope="col">Total Price</th>
                            <th scope="col">Booking Status</th>
                            <th scope="col">Payment</th>
                            <th scope="col" class="text-end print-hide">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data['bookings'])) : ?>
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-calendar-xmark display-4 mb-3" style="opacity: 0.5;"></i>
                                    <h5>No Booking Logs Found</h5>
                                    <p>No bookings match the selected filters.</p>
                                </td>
                            </tr>
                        <?php else : ?>
                            <?php foreach ($data['bookings'] as $bk) : ?>
                                <tr>
                                    <td><strong>#RW-<?php echo str_pad($bk['id'], 4, '0', STR_PAD_LEFT); ?></strong></td>
                                    <td>
                                        <div class="fw-bold text-dark mb-0"><?php echo $bk['customer_name']; ?></div>
                                        <span class="text-muted small"><?php echo $bk['customer_email']; ?></span>
                                    </td>
                                    <td>
                                        <div class="fw-bold"><?php echo $bk['equipment_name']; ?></div>
                                        <span class="badge bg-secondary-subtle text-secondary small">Qty: <?php echo $bk['quantity']; ?></span>
                                    </td>
                                    <td>
                                        <div class="small">
                                            <strong>From:</strong> <?php echo date('M d, Y', strtotime($bk['start_date'])); ?><br>
                                            <strong>To:</strong> <?php echo date('M d, Y', strtotime($bk['end_date'])); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small">
                                            <span class="text-muted">Base:</span> PKR <?php echo number_format($bk['total_price'], 2); ?><br>
                                            <?php if ($bk['extra_charges'] > 0) : ?>
                                                <span class="text-danger">Extra: PKR <?php echo number_format($bk['extra_charges'], 2); ?></span><br>
                                                <span class="badge bg-warning-subtle text-warning-emphasis small my-1">Reason: <?php echo ucfirst($bk['extra_charges_reason']); ?></span><br>
                                            <?php endif; ?>
                                            <strong>Total:</strong> PKR <?php echo number_format($bk['total_price'] + $bk['extra_charges'], 2); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <!-- Editable booking status dropdown -->
                                        <form action="<?php echo URLROOT; ?>/admin/update_booking_status" method="POST" class="d-inline">
                                            <input type="hidden" name="booking_id" value="<?php echo $bk['id']; ?>">
                                            <select name="status" class="form-select form-select-sm w-auto d-inline-block fw-semibold text-dark bg-light border-secondary-subtle" onchange="this.form.submit()" <?php echo ($bk['is_closed'] == 1) ? 'disabled' : ''; ?>>
                                                <option value="pending" <?php echo $bk['status'] === 'pending' ? 'selected' : ''; ?>>Pending Approval</option>
                                                <option value="approved" <?php echo $bk['status'] === 'approved' ? 'selected' : ''; ?>>Approved</option>
                                                <option value="rejected" <?php echo $bk['status'] === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                                <option value="rented" <?php echo $bk['status'] === 'rented' ? 'selected' : ''; ?>>Out on Rent</option>
                                                <option value="returned" <?php echo $bk['status'] === 'returned' ? 'selected' : ''; ?>>Returned</option>
                                                <option value="cancelled" <?php echo $bk['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                            </select>
                                        </form>
                                    </td>
                                    <td>
                                        <!-- Paid details and dropdown -->
                                        <div class="small mb-1">
                                            <span class="text-muted">Paid:</span> PKR <?php echo number_format($bk['paid_amount'], 2); ?><br>
                                            <span class="text-muted">Due:</span> PKR <?php echo number_format(($bk['total_price'] + $bk['extra_charges']) - $bk['paid_amount'], 2); ?>
                                        </div>
                                        <form action="<?php echo URLROOT; ?>/admin/update_payment_status" method="POST" class="d-inline">
                                            <input type="hidden" name="booking_id" value="<?php echo $bk['id']; ?>">
                                            <select name="payment_status" class="form-select form-select-sm w-auto d-inline-block mb-1 bg-light text-dark border-secondary-subtle" onchange="this.form.submit()" <?php echo ($bk['is_closed'] == 1) ? 'disabled' : ''; ?>>
                                                <option value="pending" <?php echo $bk['payment_status'] === 'pending' ? 'selected' : ''; ?>>Unpaid</option>
                                                <option value="partial" <?php echo $bk['payment_status'] === 'partial' ? 'selected' : ''; ?>>Partial</option>
                                                <option value="paid" <?php echo $bk['payment_status'] === 'paid' ? 'selected' : ''; ?>>Paid</option>
                                            </select>
                                        </form>
                                        <?php if (!empty($bk['payment_methods'])) : ?>
                                            <div class="small text-muted mt-1"><i class="fa-solid fa-credit-card me-1"></i><?php echo $bk['payment_methods']; ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end print-hide">
                                        <?php if ($bk['is_closed'] == 1) : ?>
                                            <!-- Closed Case View -->
                                            <span class="badge bg-secondary px-3 py-1.5 rounded-pill mb-1">Completed</span><br>
                                            
                                            <?php if ($bk['reopen_status'] === 'pending') : ?>
                                                <span class="badge bg-warning text-dark px-3 py-1.5 rounded-pill mb-1"><i class="fa-solid fa-spinner fa-spin me-1"></i> Reopen Pending</span>
                                            <?php else : ?>
                                                <button type="button" class="btn btn-danger btn-sm rounded-pill px-3 request-reopen-trigger-btn mb-1" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#reopenModal"
                                                        data-id="<?php echo $bk['id']; ?>"
                                                        data-customer="<?php echo htmlspecialchars($bk['customer_name']); ?>"
                                                        data-email="<?php echo htmlspecialchars($bk['customer_email']); ?>"
                                                        data-equipment="<?php echo htmlspecialchars($bk['equipment_name']); ?> (x<?php echo $bk['quantity']; ?>)"
                                                        data-dates="<?php echo date('M d, Y', strtotime($bk['start_date'])); ?> to <?php echo date('M d, Y', strtotime($bk['end_date'])); ?>"
                                                        data-total="<?php echo number_format($bk['total_price'] + $bk['extra_charges'], 2); ?>"
                                                        data-paid="<?php echo number_format($bk['paid_amount'], 2); ?>"
                                                        data-extra="<?php echo number_format($bk['extra_charges'], 2); ?>"
                                                        data-reason="<?php echo htmlspecialchars($bk['extra_charges_reason'] ?? 'None'); ?>"
                                                        data-notes="<?php echo htmlspecialchars($bk['extra_charges_notes'] ?? ''); ?>">
                                                    Request Edit
                                                </button>
                                            <?php endif; ?>
                                        <?php else : ?>
                                            <!-- Open Case View -->
                                            
                                            <!-- If action has been taken, render small pen edit icon. Otherwise render full text button -->
                                            <?php if ($bk['extra_charges'] > 0 && $bk['extra_charges_reason'] !== 'None') : ?>
                                                <button type="button" class="btn btn-outline-warning btn-sm rounded-circle p-2 action-trigger-btn me-1 mb-1" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#actionModal"
                                                        title="Edit Action / Fine"
                                                        data-id="<?php echo $bk['id']; ?>"
                                                        data-charges="<?php echo $bk['extra_charges']; ?>"
                                                        data-reason="<?php echo $bk['extra_charges_reason']; ?>"
                                                        data-notes="<?php echo htmlspecialchars($bk['extra_charges_notes'] ?? ''); ?>">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </button>
                                            <?php else : ?>
                                                <button type="button" class="btn btn-outline-warning btn-sm rounded-pill px-3 action-trigger-btn me-1 mb-1" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#actionModal"
                                                        data-id="<?php echo $bk['id']; ?>"
                                                        data-charges="<?php echo $bk['extra_charges']; ?>"
                                                        data-reason="<?php echo $bk['extra_charges_reason']; ?>"
                                                        data-notes="<?php echo htmlspecialchars($bk['extra_charges_notes'] ?? ''); ?>">
                                                    Set Action / Fine
                                                </button>
                                            <?php endif; ?>
                                            
                                            <?php 
                                            $remainingBalance = ($bk['total_price'] + $bk['extra_charges']) - $bk['paid_amount'];
                                            if ($remainingBalance > 0.01 && !in_array($bk['status'], ['rejected', 'cancelled'])) : 
                                            ?>
                                                <button type="button" class="btn btn-success btn-sm rounded-pill px-3 pay-trigger-btn mb-1" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#paymentModal"
                                                        data-id="<?php echo $bk['id']; ?>"
                                                        data-remaining="<?php echo $remainingBalance; ?>">
                                                    Record Pay
                                                </button>
                                            <?php endif; ?>

                                            <a href="<?php echo URLROOT; ?>/admin/close_booking_case/<?php echo $bk['id']; ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3 confirm-close mb-1" data-item="this case completely? This will lock it and prevent further edits">
                                                Close Case
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<!-- Modal for Recording Payments -->
<div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <div class="modal-header bg-dark text-white border-0 py-3" style="border-top-left-radius: 16px; border-top-right-radius: 16px;">
                <h5 class="modal-title fw-bold" id="paymentModalLabel"><i class="fa-solid fa-receipt me-2 text-warning"></i>Record Cash/Card Payment</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="<?php echo URLROOT; ?>/admin/record_payment" method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="booking_id" id="payment_booking_id" value="">
                    
                    <div class="mb-3">
                        <label for="payment_amount" class="form-label fw-semibold">Amount Received (PKR)</label>
                        <div class="input-group">
                            <span class="input-group-text">PKR</span>
                            <input type="number" step="0.01" min="0.01" name="amount" id="payment_amount" class="form-control" placeholder="0.00" required>
                        </div>
                        <small class="text-danger d-block mt-1 fw-semibold" id="payment_amount_help"></small>
                    </div>

                    <div class="mb-3">
                        <label for="payment_method" class="form-label fw-semibold">Payment Method</label>
                        <select name="payment_method" id="payment_method" class="form-select" required>
                            <option value="Cash">Cash Payment</option>
                            <option value="Bank Transfer">Bank Transfer / Deposit</option>
                            <option value="Credit/Debit Card">Credit/Debit Card</option>
                        </select>
                    </div>
                </div>
                
                <div class="modal-footer border-0 p-3 bg-light" style="border-bottom-left-radius: 16px; border-bottom-right-radius: 16px;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Record Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal for Booking Actions & Fines -->
<div class="modal fade" id="actionModal" tabindex="-1" aria-labelledby="actionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <div class="modal-header bg-dark text-white border-0 py-3" style="border-top-left-radius: 16px; border-top-right-radius: 16px;">
                <h5 class="modal-title fw-bold" id="actionModalLabel"><i class="fa-solid fa-triangle-exclamation me-2 text-warning"></i>Set Fine / Unexpected Incident</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="<?php echo URLROOT; ?>/admin/set_booking_action" method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="booking_id" id="action_booking_id" value="">
                    
                    <div class="mb-3">
                        <label for="action_extra_charges" class="form-label fw-semibold">Extra Charge / Fine (PKR)</label>
                        <div class="input-group">
                            <span class="input-group-text">PKR</span>
                            <input type="number" step="0.01" min="0" name="extra_charges" id="action_extra_charges" class="form-control" placeholder="0.00" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="action_reason" class="form-label fw-semibold">Reason for Charges</label>
                        <select name="extra_charges_reason" id="action_reason" class="form-select" required>
                            <option value="None">None</option>
                            <option value="damaging">Damaged Equipment</option>
                            <option value="late-returning">Late Return Fee</option>
                            <option value="stolen">Stolen Equipment</option>
                            <option value="other">Other Incident</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="action_notes" class="form-label fw-semibold">Action Incident Notes</label>
                        <textarea name="extra_charges_notes" id="action_notes" rows="3" class="form-control" placeholder="Details of damage, late hours, stolen details..."></textarea>
                    </div>
                </div>
                
                <div class="modal-footer border-0 p-3 bg-light" style="border-bottom-left-radius: 16px; border-bottom-right-radius: 16px;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">Apply Action & Fine</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal for Requesting Reopen of Closed Case -->
<div class="modal fade" id="reopenModal" tabindex="-1" aria-labelledby="reopenModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <div class="modal-header bg-danger text-white border-0 py-3" style="border-top-left-radius: 16px; border-top-right-radius: 16px;">
                <h5 class="modal-title fw-bold" id="reopenModalLabel"><i class="fa-solid fa-unlock me-2"></i>Discrepancy Reopen Request</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="<?php echo URLROOT; ?>/admin/request_booking_reopen" method="POST" onsubmit="return confirmSubmitReopen()">
                <div class="modal-body p-4" style="max-height: 450px; overflow-y: auto;">
                    <input type="hidden" name="booking_id" id="reopen_booking_id" value="">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">Super-Admin Email (Locked)</label>
                        <input type="email" class="form-control bg-light" value="superadmin@rentwise.com" readonly disabled>
                    </div>

                    <div class="p-3 bg-light border rounded-3 mb-3 small">
                        <h6 class="fw-bold mb-2 text-secondary"><i class="fa-solid fa-file-invoice me-1"></i>Booking Specifications (Locked)</h6>
                        <div class="row g-2">
                            <div class="col-6"><strong>Booking ID:</strong> <span id="reopen_spec_id"></span></div>
                            <div class="col-6"><strong>Customer:</strong> <span id="reopen_spec_customer"></span></div>
                            <div class="col-12"><strong>Equipment:</strong> <span id="reopen_spec_equipment"></span></div>
                            <div class="col-12"><strong>Dates:</strong> <span id="reopen_spec_dates"></span></div>
                            <div class="col-6"><strong>Total Price:</strong> PKR <span id="reopen_spec_total"></span></div>
                            <div class="col-6"><strong>Paid Amount:</strong> PKR <span id="reopen_spec_paid"></span></div>
                            <div class="col-6"><strong>Extra Fines:</strong> PKR <span id="reopen_spec_extra"></span></div>
                            <div class="col-6"><strong>Fine Reason:</strong> <span id="reopen_spec_reason"></span></div>
                            <div class="col-12"><strong>Incident Notes:</strong> <span id="reopen_spec_notes"></span></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="reopen_reason" class="form-label fw-semibold">Discrepancy Justification (Required)</label>
                        <textarea name="reason" id="reopen_reason" rows="3" class="form-control" placeholder="Provide justification detailing why editing this closed case is necessary..." required></textarea>
                    </div>
                </div>
                
                <div class="modal-footer border-0 p-3 bg-light" style="border-bottom-left-radius: 16px; border-bottom-right-radius: 16px;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Submit Request</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal triggers setup script -->
<script>
function confirmSubmitReopen() {
    return confirm("Are you sure you want to submit this reopening request to the Super Admin? The details provided will be audited.");
}

document.addEventListener('DOMContentLoaded', function() {
    // Recording payment setup
    const payTriggers = document.querySelectorAll('.pay-trigger-btn');
    payTriggers.forEach(btn => {
        btn.addEventListener('click', function() {
            const remaining = parseFloat(this.getAttribute('data-remaining'));
            document.getElementById('payment_booking_id').value = this.getAttribute('data-id');
            document.getElementById('payment_amount').value = remaining.toFixed(2);
            document.getElementById('payment_amount').max = remaining;
            document.getElementById('payment_amount_help').textContent = `Remaining balance: PKR ${remaining.toFixed(2)}. Recorded amount cannot exceed this.`;
        });
    });

    // Action setup
    const actionTriggers = document.querySelectorAll('.action-trigger-btn');
    actionTriggers.forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('action_booking_id').value = this.getAttribute('data-id');
            document.getElementById('action_extra_charges').value = this.getAttribute('data-charges');
            document.getElementById('action_reason').value = this.getAttribute('data-reason');
            document.getElementById('action_notes').value = this.getAttribute('data-notes');
        });
    });

    // Reopen setup
    const reopenTriggers = document.querySelectorAll('.request-reopen-trigger-btn');
    reopenTriggers.forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('reopen_booking_id').value = this.getAttribute('data-id');
            document.getElementById('reopen_spec_id').textContent = '#RW-' + this.getAttribute('data-id').padStart(4, '0');
            document.getElementById('reopen_spec_customer').textContent = this.getAttribute('data-customer');
            document.getElementById('reopen_spec_equipment').textContent = this.getAttribute('data-equipment');
            document.getElementById('reopen_spec_dates').textContent = this.getAttribute('data-dates');
            document.getElementById('reopen_spec_total').textContent = this.getAttribute('data-total');
            document.getElementById('reopen_spec_paid').textContent = this.getAttribute('data-paid');
            document.getElementById('reopen_spec_extra').textContent = this.getAttribute('data-extra');
            document.getElementById('reopen_spec_reason').textContent = this.getAttribute('data-reason');
            document.getElementById('reopen_spec_notes').textContent = this.getAttribute('data-notes') || 'No notes logged.';
        });
    });
});
</script>

<?php require APPROOT . '/views/inc/footer.php'; ?>
