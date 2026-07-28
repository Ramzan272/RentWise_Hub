<?php
$isAdminPanel = isset($data['is_admin_panel']) && $data['is_admin_panel'] === true;

if (!$isAdminPanel) :
?>
<!-- Footer Section -->
<footer class="footer-section">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center mb-3">
                    <i class="fa-solid fa-screwdriver-wrench text-white me-2 fs-3" style="color: var(--primary-color);"></i>
                    <span class="navbar-brand-text text-white">Rent<span style="color: var(--primary-color);">Wise</span></span>
                </div>
                <p class="text-white-50">Automating the equipment rental process. Fast, simple, and double-booking safe. Manage generators, cameras, construction gear, and more.</p>
                <div class="mt-4">
                    <a href="#" class="text-white-50 me-3"><i class="fa-brands fa-facebook fs-5"></i></a>
                    <a href="#" class="text-white-50 me-3"><i class="fa-brands fa-twitter fs-5"></i></a>
                    <a href="#" class="text-white-50 me-3"><i class="fa-brands fa-instagram fs-5"></i></a>
                    <a href="#" class="text-white-50"><i class="fa-brands fa-linkedin fs-5"></i></a>
                </div>
            </div>
            
            <div class="col-lg-2 col-md-6 col-6">
                <h5 class="footer-title">Categories</h5>
                <ul class="footer-links">
                    <li><a href="<?php echo URLROOT; ?>?category=Construction">Construction</a></li>
                    <li><a href="<?php echo URLROOT; ?>?category=Agricultural">Agricultural</a></li>
                    <li><a href="<?php echo URLROOT; ?>?category=Camera %26 Media">Camera & Media</a></li>
                    <li><a href="<?php echo URLROOT; ?>?category=Generators">Generators</a></li>
                    <li><a href="<?php echo URLROOT; ?>?category=Events">Events</a></li>
                </ul>
            </div>
            
            <div class="col-lg-2 col-md-6 col-6">
                <h5 class="footer-title">Quick Links</h5>
                <ul class="footer-links">
                    <li><a href="<?php echo URLROOT; ?>">Browse Catalog</a></li>
                    <li><a href="<?php echo URLROOT; ?>/users/login">Admin Login</a></li>
                    <li><a href="<?php echo URLROOT; ?>/users/register">Register Client</a></li>
                    <li><a href="<?php echo URLROOT; ?>/bookings/my_bookings">Track Order</a></li>
                </ul>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <h5 class="footer-title">Contact & Support</h5>
                <ul class="footer-links text-white-50">
                    <li class="d-flex align-items-start mb-2">
                        <i class="fa-solid fa-map-marker-alt mt-1 me-2 text-white"></i>
                        <span>Lahore, Pakistan</span>
                    </li>
                    <li class="d-flex align-items-center mb-2">
                        <i class="fa-solid fa-phone me-2 text-white"></i>
                        <span>+92 306 9710038</span>
                    </li>
                    <li class="d-flex align-items-center">
                        <i class="fa-solid fa-envelope me-2 text-white"></i>
                        <span>supportrentwise@gmail.com</span>
                    </li>
                </ul>
            </div>
        </div>
        
        <div class="row copyright-bar">
            <div class="col-md-6 text-center text-md-start">
                <p class="mb-0 text-white-50">&copy; 2026 RentWise Equipment Rental. All rights reserved.</p>
            </div>
            <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
                <p class="mb-0 text-white-50">Designed with <i class="fa-solid fa-heart text-danger"></i> by <strong>Ramzan Mustafa</strong></p>
            </div>
        </div>
    </div>
</footer>
<?php endif; ?>

<!-- Bootstrap 5 JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom JS -->
<script src="<?php echo URLROOT; ?>/js/main.js"></script>
</body>
</html>
