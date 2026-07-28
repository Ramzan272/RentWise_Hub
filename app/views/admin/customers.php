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
                <h1 class="fw-extrabold mb-1">View Customers</h1>
                <p class="text-muted mb-0">List of all registered customer accounts who can request gear rentals online.</p>
            </div>
        </div>

        <!-- Table Listing -->
        <div class="custom-table-container border shadow-sm">
            <div class="table-responsive">
                <table class="table table-custom align-middle">
                    <thead>
                        <tr>
                            <th scope="col">Customer ID</th>
                            <th scope="col">Name</th>
                            <th scope="col">Email Address</th>
                            <th scope="col">Phone Number</th>
                            <th scope="col">Delivery Address</th>
                            <th scope="col">Registered Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data['customers'])) : ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-users display-4 mb-3" style="opacity: 0.5;"></i>
                                    <h5>No Registered Customers</h5>
                                    <p class="mb-0">Customers who create accounts on the website will be listed here.</p>
                                </td>
                            </tr>
                        <?php else : ?>
                            <?php foreach ($data['customers'] as $customer) : ?>
                                <tr>
                                    <td><strong>#CUST-<?php echo str_pad($customer['id'], 4, '0', STR_PAD_LEFT); ?></strong></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?php echo $customer['name']; ?></div>
                                    </td>
                                    <td><a href="mailto:<?php echo $customer['email']; ?>" class="text-secondary text-decoration-none"><i class="fa-regular fa-envelope me-1"></i> <?php echo $customer['email']; ?></a></td>
                                    <td><?php echo !empty($customer['phone']) ? $customer['phone'] : '<span class="text-muted small">Not provided</span>'; ?></td>
                                    <td>
                                        <div class="text-truncate" style="max-width: 250px;" title="<?php echo $customer['address']; ?>">
                                            <?php echo !empty($customer['address']) ? $customer['address'] : '<span class="text-muted small">Not provided</span>'; ?>
                                        </div>
                                    </td>
                                    <td><span class="text-muted small"><?php echo date('M d, Y h:i A', strtotime($customer['created_at'])); ?></span></td>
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
