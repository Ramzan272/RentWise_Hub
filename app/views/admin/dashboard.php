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
                    <?php if ($data['finance_stats']['pending_approvals'] > 0) : ?>
                        <span class="badge bg-danger ms-auto rounded-pill"><?php echo $data['finance_stats']['pending_approvals']; ?></span>
                    <?php endif; ?>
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
                <h1 class="fw-extrabold mb-1">Dashboard Overview</h1>
                <p class="text-muted mb-0">Welcome back, Admin. Here is the operational overview of your equipment rentals.</p>
            </div>
            <div class="d-flex align-items-center">
                <span class="text-muted me-3">
                    <i class="fa-regular fa-clock me-1"></i> Local System Time: <strong><?php echo date('d M Y, h:i A'); ?></strong>
                </span>
            </div>
        </div>

        <!-- Flash messages -->
        <?php flash('login_success'); ?>
        <?php flash('bookings_msg'); ?>

        <!-- Stat Cards Grid -->
        <div class="row g-4 mb-5">
            <!-- Total Revenue -->
            <div class="col-xl-3 col-md-6">
                <div class="stat-card shadow-sm border border-light">
                    <div class="stat-icon success">
                        <i class="fa-solid fa-hand-holding-dollar"></i>
                    </div>
                    <div>
                        <div class="stat-number">PKR <?php echo number_format($data['finance_stats']['total_revenue'], 2); ?></div>
                        <div class="stat-label">Total Earned Revenue</div>
                    </div>
                </div>
            </div>

            <!-- Active Rentals -->
            <div class="col-xl-3 col-md-6">
                <div class="stat-card shadow-sm border border-light">
                    <div class="stat-icon primary" style="background-color: var(--primary-light); color: var(--primary-color);">
                        <i class="fa-solid fa-truck-ramp-box"></i>
                    </div>
                    <div>
                        <div class="stat-number"><?php echo $data['finance_stats']['active_rentals']; ?></div>
                        <div class="stat-label">Active Rented Gear</div>
                    </div>
                </div>
            </div>

            <!-- Pending Approvals -->
            <div class="col-xl-3 col-md-6">
                <div class="stat-card shadow-sm border border-light">
                    <div class="stat-icon warning">
                        <i class="fa-solid fa-spinner fa-spin"></i>
                    </div>
                    <div>
                        <div class="stat-number"><?php echo $data['finance_stats']['pending_approvals']; ?></div>
                        <div class="stat-label">Pending Approval Requests</div>
                    </div>
                </div>
            </div>

            <!-- Registered Customers -->
            <div class="col-xl-3 col-md-6">
                <div class="stat-card shadow-sm border border-light">
                    <div class="stat-icon danger" style="background-color: #f3e5f5; color: #7b1fa2;">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div>
                        <div class="stat-number"><?php echo $data['customer_count']; ?></div>
                        <div class="stat-label">Registered Customers</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Left: Recent Bookings list -->
            <div class="col-lg-8">
                <div class="bg-white p-4 rounded-4 border shadow-sm h-100">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold mb-0">Recent Booking Requests</h4>
                        <a href="<?php echo URLROOT; ?>/admin/bookings" class="btn btn-outline-primary btn-sm rounded-pill">Manage All</a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr class="text-muted small">
                                    <th>Customer</th>
                                    <th>Equipment</th>
                                    <th>Rental Dates</th>
                                    <th>Total Cost</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($data['recent_bookings'])) : ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">No booking requests submitted yet.</td>
                                    </tr>
                                <?php else : ?>
                                    <?php foreach ($data['recent_bookings'] as $bk) : ?>
                                        <tr>
                                            <td>
                                                <div class="fw-semibold text-dark"><?php echo $bk['customer_name']; ?></div>
                                            </td>
                                            <td><?php echo $bk['equipment_name']; ?></td>
                                            <td class="small">
                                                <?php echo date('M d', strtotime($bk['start_date'])); ?> - <?php echo date('M d', strtotime($bk['end_date'])); ?>
                                            </td>
                                            <td class="fw-bold text-dark">PKR <?php echo number_format($bk['total_price'], 2); ?></td>
                                            <td>
                                                <?php if ($bk['status'] === 'pending') : ?>
                                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill py-1 px-2.5 small">Pending</span>
                                                <?php elseif ($bk['status'] === 'approved') : ?>
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill py-1 px-2.5 small">Approved</span>
                                                <?php elseif ($bk['status'] === 'rented') : ?>
                                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill py-1 px-2.5 small">Rented</span>
                                                <?php elseif ($bk['status'] === 'returned') : ?>
                                                    <span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill py-1 px-2.5 small">Returned</span>
                                                <?php else : ?>
                                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill py-1 px-2.5 small"><?php echo ucfirst($bk['status']); ?></span>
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

            <!-- Right: Stock Status Breakdowns -->
            <div class="col-lg-4">
                <div class="bg-white p-4 rounded-4 border shadow-sm h-100">
                    <h4 class="fw-bold mb-4">Stock Utilization</h4>
                    
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted"><i class="fa-solid fa-circle text-success me-1 small"></i> Available Stock:</span>
                            <span class="fw-bold"><?php echo $data['stock_stats']['available']; ?></span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <?php 
                            $availPercent = $data['stock_stats']['total'] > 0 ? ($data['stock_stats']['available'] / $data['stock_stats']['total']) * 100 : 0;
                            ?>
                            <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo $availPercent; ?>%"></div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted"><i class="fa-solid fa-circle text-primary me-1 small"></i> Currently Rented:</span>
                            <span class="fw-bold"><?php echo $data['stock_stats']['rented']; ?></span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <?php 
                            $rentedPercent = $data['stock_stats']['total'] > 0 ? ($data['stock_stats']['rented'] / $data['stock_stats']['total']) * 100 : 0;
                            ?>
                            <div class="progress-bar bg-primary" role="progressbar" style="width: <?php echo $rentedPercent; ?>%"></div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted"><i class="fa-solid fa-circle text-danger me-1 small"></i> Under Maintenance:</span>
                            <span class="fw-bold"><?php echo $data['stock_stats']['maintenance']; ?></span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <?php 
                            $maintPercent = $data['stock_stats']['total'] > 0 ? ($data['stock_stats']['maintenance'] / $data['stock_stats']['total']) * 100 : 0;
                            ?>
                            <div class="progress-bar bg-danger" role="progressbar" style="width: <?php echo $maintPercent; ?>%"></div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="p-3 bg-light rounded-3 text-center border">
                        <div class="text-muted small">Total Catalog Items</div>
                        <h2 class="fw-extrabold text-secondary-color mt-1 mb-0"><?php echo $data['stock_stats']['total']; ?></h2>
                        <a href="<?php echo URLROOT; ?>/admin/equipment" class="btn btn-primary rounded-pill btn-sm mt-3 w-100">Manage Catalog</a>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<?php require APPROOT . '/views/inc/footer.php'; ?>
