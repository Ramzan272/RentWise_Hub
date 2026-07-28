<?php require APPROOT . '/views/inc/header.php'; ?>

<!-- Chart.js CDN (Loaded for Reports Page) -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Print Styles -->
<style>
@media print {
    .admin-sidebar, .print-hide, .btn, .navbar, .admin-mobile-header {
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
        font-size: 12px !important;
    }
    .card, .bg-white {
        border: 1px solid #ddd !important;
        box-shadow: none !important;
        margin-bottom: 15px !important;
    }
    .canvas-container {
        height: 250px !important;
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
                <h1 class="fw-extrabold mb-1">Reports & Analytics</h1>
                <p class="text-muted mb-0">Review financial performance, item utilization metrics, and stock distribution logs.</p>
            </div>
            <div class="print-hide">
                <button type="button" onclick="window.print()" class="btn btn-outline-danger rounded-pill px-4">
                    <i class="fa-solid fa-print me-1"></i> Print / Export PDF
                </button>
            </div>
        </div>

        <!-- Analytical Totals -->
        <div class="row g-4 mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="bg-white p-4 rounded-4 border shadow-sm h-100 d-flex flex-column justify-content-between">
                    <div>
                        <span class="text-muted small fw-bold text-uppercase"><i class="fa-solid fa-wallet text-success me-1"></i> Earned Revenue</span>
                        <h2 class="fw-extrabold text-secondary-color mt-2 mb-0">PKR <?php echo number_format($data['totals']['total_revenue'], 2); ?></h2>
                    </div>
                    <div class="text-muted small mt-2">Sum of all payments received</div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="bg-white p-4 rounded-4 border shadow-sm h-100 d-flex flex-column justify-content-between">
                    <div>
                        <span class="text-muted small fw-bold text-uppercase"><i class="fa-solid fa-calculator text-primary me-1"></i> Active Inventory</span>
                        <h2 class="fw-extrabold text-secondary-color mt-2 mb-0"><?php echo $data['inventory']['total']; ?> Items</h2>
                    </div>
                    <div class="text-muted small mt-2">Total active items in catalog</div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="bg-white p-4 rounded-4 border shadow-sm h-100 d-flex flex-column justify-content-between">
                    <div>
                        <span class="text-muted small fw-bold text-uppercase"><i class="fa-solid fa-clock text-warning me-1"></i> Avg Rental Duration</span>
                        <h2 class="fw-extrabold text-secondary-color mt-2 mb-0"><?php echo $data['avg_duration']; ?> Days</h2>
                    </div>
                    <div class="text-muted small mt-2">Average duration of booking rentals</div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="bg-white p-4 rounded-4 border shadow-sm h-100 d-flex flex-column justify-content-between">
                    <div>
                        <span class="text-muted small fw-bold text-uppercase"><i class="fa-solid fa-users text-info me-1"></i> Active Customers</span>
                        <h2 class="fw-extrabold text-secondary-color mt-2 mb-0"><?php echo $data['active_customers']; ?> users</h2>
                    </div>
                    <div class="text-muted small mt-2">Customers with logged bookings</div>
                </div>
            </div>
        </div>

        <!-- Inventory Status Breakdown -->
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="bg-white p-4 rounded-4 border shadow-sm h-100">
                    <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-chart-pie me-2 text-primary"></i>Stock Status Summary</h5>
                    <div class="row align-items-center">
                        <div class="col-sm-6">
                            <div class="mb-3">
                                <span class="text-muted small">Available items:</span>
                                <h4 class="fw-bold text-success mb-0"><?php echo $data['inventory']['available']; ?> <span class="fs-6 fw-normal">items</span></h4>
                            </div>
                            <div class="mb-3">
                                <span class="text-muted small">Rented items:</span>
                                <h4 class="fw-bold text-primary mb-0"><?php echo $data['inventory']['rented']; ?> <span class="fs-6 fw-normal">items</span></h4>
                            </div>
                            <div class="mb-3">
                                <span class="text-muted small">Under Maintenance:</span>
                                <h4 class="fw-bold text-danger mb-0"><?php echo $data['inventory']['maintenance']; ?> <span class="fs-6 fw-normal">items</span></h4>
                            </div>
                        </div>
                        <div class="col-sm-6 text-center">
                            <div class="p-4 bg-light rounded-circle d-inline-block border border-secondary-subtle" style="width: 130px; height: 130px;">
                                <span class="text-muted small d-block mt-2">Asset Value</span>
                                <span class="fw-bold text-dark fs-5">PKR <?php echo number_format($data['catalog_value'], 0); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="bg-white p-4 rounded-4 border shadow-sm h-100">
                    <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-list-check me-2 text-success"></i>Bookings by Category</h5>
                    <div style="height: 180px; position: relative;" class="canvas-container">
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Monthly Earnings History Chart -->
        <div class="bg-white p-4 rounded-4 border shadow-sm mb-4">
            <h5 class="fw-bold text-dark mb-4"><i class="fa-solid fa-chart-column me-2 text-success"></i>Monthly Revenue History</h5>
            <div style="height: 300px; position: relative;" class="canvas-container">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <!-- Equipment Performance Breakdown Table -->
        <div class="bg-white p-4 rounded-4 border shadow-sm">
            <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-table-list me-2 text-info"></i>Equipment Performance & Earnings Breakdown</h5>
            <p class="text-muted small mb-3">Table lists the performance, times booked, and aggregate revenue generated per equipment catalog item.</p>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr class="table-dark small">
                            <th>Equipment ID</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Rental Rate</th>
                            <th class="text-center">Total Duration</th>
                            <th class="text-center">Total Qty Rented</th>
                            <th class="text-center">Times Booked</th>
                            <th class="text-end">Total Earnings</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data['equipment_performance'])) : ?>
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">No equipment performance logs available.</td>
                            </tr>
                        <?php else : ?>
                            <?php foreach ($data['equipment_performance'] as $perf) : ?>
                                <tr>
                                    <td><strong>#EQ-<?php echo str_pad($perf['id'], 3, '0', STR_PAD_LEFT); ?></strong></td>
                                    <td><div class="fw-bold text-dark"><?php echo $perf['name']; ?></div></td>
                                    <td><span class="badge bg-secondary-subtle text-secondary-emphasis"><?php echo $perf['category']; ?></span></td>
                                    <td>PKR <?php echo number_format($perf['rental_rate'], 2); ?></td>
                                    <td class="text-center"><?php echo $perf['total_duration']; ?> day<?php echo $perf['total_duration'] != 1 ? 's' : ''; ?></td>
                                    <td class="text-center"><?php echo $perf['total_quantity']; ?> unit<?php echo $perf['total_quantity'] != 1 ? 's' : ''; ?></td>
                                    <td class="text-center fw-bold text-dark"><?php echo $perf['total_bookings']; ?> times</td>
                                    <td class="text-end fw-extrabold text-success-emphasis">PKR <?php echo number_format($perf['total_earnings'], 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<!-- Graph Processing Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Process Monthly Revenue Data from PHP
    const rawRevenue = <?php echo json_encode($data['monthly_revenue']); ?>;
    const revenueLabels = rawRevenue.length > 0 ? rawRevenue.map(item => item.month_name) : ['No Data'];
    const revenueValues = rawRevenue.length > 0 ? rawRevenue.map(item => parseFloat(item.revenue)) : [0];

    const ctxRevenue = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctxRevenue, {
        type: 'bar',
        data: {
            labels: revenueLabels,
            datasets: [{
                label: 'Monthly Earnings (PKR)',
                data: revenueValues,
                backgroundColor: '#3b82f6',
                borderColor: '#2563eb',
                borderWidth: 1,
                borderRadius: 6,
                maxBarThickness: 45
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    },
                    ticks: {
                        callback: function(value) {
                            return 'PKR ' + value;
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // 2. Process Categories utilization data from PHP
    const rawCategory = <?php echo json_encode($data['category_utilization']); ?>;
    const catLabels = rawCategory.length > 0 ? rawCategory.map(item => item.category) : ['No Rentals'];
    const catValues = rawCategory.length > 0 ? rawCategory.map(item => parseInt(item.booking_count)) : [0];

    const ctxCategory = document.getElementById('categoryChart').getContext('2d');
    new Chart(ctxCategory, {
        type: 'doughnut',
        data: {
            labels: catLabels,
            datasets: [{
                data: catValues,
                backgroundColor: [
                    '#10b981', // Emerald Green
                    '#3b82f6', // blue
                    '#f59e0b', // Amber
                    '#ef4444', // red
                    '#8b5cf6', // purple
                    '#ec4899'  // pink
                ],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right',
                    labels: {
                        boxWidth: 12,
                        padding: 10,
                        font: {
                            family: 'Inter',
                            size: 11
                        }
                    }
                }
            },
            cutout: '60%'
        }
    });
});
</script>

<?php require APPROOT . '/views/inc/footer.php'; ?>
