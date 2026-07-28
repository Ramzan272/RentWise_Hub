<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="RentWise - The Smart Equipment Rental Management System. Browse, book, and manage construction, agricultural, cameras, events, and generator gear easily.">
    <title><?php echo isset($data['title']) ? $data['title'] . ' | ' . SITENAME : SITENAME . ' - Smart Equipment Rental'; ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome 6 Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    
    <!-- Google Fonts: Outfit & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo URLROOT; ?>/css/style.css">
</head>
<body>

<?php
// Determine if we are inside the admin panel view.
// If it is an admin page, we render the admin sidebar inside the page, rather than standard navbar.
$isAdminPanel = isset($data['is_admin_panel']) && $data['is_admin_panel'] === true;

if ($isAdminPanel) :
?>
<!-- Admin Mobile Header -->
<div class="admin-mobile-header d-lg-none d-flex justify-content-between align-items-center bg-dark text-white px-4 py-3 sticky-top">
    <a href="<?php echo URLROOT; ?>/admin/dashboard" class="text-white text-decoration-none fw-bold fs-5">
        <i class="fa-solid fa-screwdriver-wrench text-primary-color me-2" style="color: var(--primary-color);"></i><span>Admin</span>Panel
    </a>
    <button class="btn btn-outline-light border-0 fs-4 py-0 px-2" id="adminSidebarToggle" aria-label="Toggle admin sidebar">
        <i class="fa-solid fa-bars"></i>
    </button>
</div>
<!-- Sidebar Overlay for mobile clicking to close -->
<div class="sidebar-overlay d-none" id="sidebarOverlay"></div>
<?php
endif;

if (!$isAdminPanel) :
?>
<!-- Main Customer/Guest Navbar -->
<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="<?php echo URLROOT; ?>">
            <i class="fa-solid fa-screwdriver-wrench text-primary-color me-2 fs-3" style="color: var(--primary-color);"></i>
            <span class="navbar-brand-text">Rent<span>Wise</span></span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link nav-link-custom <?php echo (!isset($data['active_tab']) || $data['active_tab'] === 'home') ? 'active' : ''; ?>" href="<?php echo URLROOT; ?>">
                        <i class="fa-solid fa-house me-1"></i> Catalog
                    </a>
                </li>
                <?php if (isLoggedIn() && !isAdmin()) : ?>
                <li class="nav-item">
                    <a class="nav-link nav-link-custom <?php echo (isset($data['active_tab']) && $data['active_tab'] === 'my_bookings') ? 'active' : ''; ?>" href="<?php echo URLROOT; ?>/bookings/my_bookings">
                        <i class="fa-solid fa-list-check me-1"></i> My Bookings
                    </a>
                </li>
                <?php endif; ?>
                
                <?php if (isAdmin()) : ?>
                <li class="nav-item">
                    <a class="nav-link nav-link-custom text-primary" href="<?php echo URLROOT; ?>/admin/dashboard">
                        <i class="fa-solid fa-gauge me-1"></i> Go to Admin Panel
                    </a>
                </li>
                <?php endif; ?>
            </ul>
            
            <div class="d-flex align-items-center mt-3 mt-lg-0 flex-wrap gap-2">
                <?php if (isLoggedIn()) : ?>
                    <span class="text-muted me-3">
                        <i class="fa-solid fa-user-circle me-1" style="color: var(--primary-color);"></i> Hello, <strong><?php echo $_SESSION['user_name']; ?></strong>
                    </span>
                    <a href="<?php echo URLROOT; ?>/users/logout" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                        <i class="fa-solid fa-sign-out-alt me-1"></i> Logout
                    </a>
                <?php else : ?>
                    <a href="<?php echo URLROOT; ?>/users/login" class="btn btn-link nav-link-custom me-2 text-decoration-none">
                        Login
                    </a>
                    <a href="<?php echo URLROOT; ?>/users/register" class="btn btn-primary rounded-pill">
                        Get Started <i class="fa-solid fa-arrow-right ms-1"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
<?php endif; ?>
