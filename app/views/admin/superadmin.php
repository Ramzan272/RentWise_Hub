<?php require APPROOT . '/views/inc/header.php'; ?>

<div class="admin-wrapper">
    <!-- Admin Sidebar -->
    <aside class="admin-sidebar shadow">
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
        <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom flex-wrap gap-3">
            <div>
                <h1 class="fw-extrabold mb-1"><i class="fa-solid fa-user-shield text-warning me-2"></i>Super Admin Requests</h1>
                <p class="text-muted mb-0">Approve or reject requests from system administrators to edit completed and closed bookings.</p>
            </div>
        </div>

        <!-- Flash messages -->
        <?php flash('superadmin_msg'); ?>

        <div class="custom-table-container border shadow-sm bg-white p-3 rounded-4">
            <div class="table-responsive">
                <table class="table table-custom align-middle">
                    <thead>
                        <tr>
                            <th scope="col">Request ID</th>
                            <th scope="col">Booking Details</th>
                            <th scope="col">Request Details</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data['requests'])) : ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-shield display-4 mb-3" style="opacity: 0.3;"></i>
                                    <h5>No Requests Pending Review</h5>
                                    <p class="mb-0">There are currently no requests submitted to unlock closed booking logs.</p>
                                </td>
                            </tr>
                        <?php else : ?>
                            <?php foreach ($data['requests'] as $req) : ?>
                                <tr>
                                    <td><strong>#REQ-<?php echo str_pad($req['id'], 3, '0', STR_PAD_LEFT); ?></strong></td>
                                    <td>
                                        <div class="small">
                                            <strong>Booking ID:</strong> #RW-<?php echo str_pad($req['booking_id'], 4, '0', STR_PAD_LEFT); ?><br>
                                            <strong>Customer:</strong> <?php echo $req['customer_name']; ?> (<?php echo $req['customer_email']; ?>)<br>
                                            <strong>Equipment:</strong> <?php echo $req['equipment_name']; ?> (x<?php echo $req['quantity']; ?>)<br>
                                            <strong>Dates:</strong> <?php echo date('M d, Y', strtotime($req['start_date'])); ?> to <?php echo date('M d, Y', strtotime($req['end_date'])); ?><br>
                                            <strong>Charges:</strong> PKR <?php echo number_format($req['total_price'] + $req['extra_charges'], 2); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small">
                                            <span class="text-muted small">Submitted on: <?php echo date('M d, Y H:i', strtotime($req['created_at'])); ?></span>
                                            <div class="p-2.5 bg-light border rounded mt-1 font-monospace text-dark small" style="white-space: pre-wrap; font-size: 0.85rem; max-width: 320px;"><strong>Admin Justification:</strong><br><?php echo htmlspecialchars($req['reason']); ?></div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($req['status'] === 'pending') : ?>
                                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-3 py-1 rounded-pill small"><i class="fa-solid fa-spinner fa-spin me-1"></i> Pending Approval</span>
                                        <?php elseif ($req['status'] === 'approved') : ?>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1 rounded-pill small"><i class="fa-solid fa-circle-check me-1"></i> Approved</span>
                                        <?php else : ?>
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-1 rounded-pill small"><i class="fa-solid fa-ban me-1"></i> Rejected</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <?php if ($req['status'] === 'pending') : ?>
                                            <a href="<?php echo URLROOT; ?>/admin/approve_reopen_request/<?php echo $req['id']; ?>" class="btn btn-success btn-sm rounded-pill px-3 me-1">
                                                Approve
                                            </a>
                                            <a href="<?php echo URLROOT; ?>/admin/reject_reopen_request/<?php echo $req['id']; ?>" class="btn btn-outline-danger btn-sm rounded-pill px-3 confirm-delete" data-item="this reopen request">
                                                Reject
                                            </a>
                                        <?php else : ?>
                                            <span class="text-muted small">Closed</span>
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

<?php require APPROOT . '/views/inc/footer.php'; ?>
