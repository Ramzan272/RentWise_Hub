<?php require APPROOT . '/views/inc/header.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-9">
            <div class="auth-container border shadow-lg my-4">
                <div class="text-center mb-4">
                    <i class="fa-solid fa-user-plus text-primary-color fs-1 mb-2" style="color: var(--primary-color);"></i>
                    <h2 class="fw-bold">Create Account</h2>
                    <p class="text-muted">Register to start requesting equipment rentals online</p>
                </div>
                
                <form action="<?php echo URLROOT; ?>/users/register" method="POST">
                    <div class="row">
                        <!-- Name field -->
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label fw-semibold">Full Name</label>
                            <input type="text" name="name" id="name" class="form-control <?php echo (!empty($data['name_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['name']; ?>" placeholder="Danish Riasat" required>
                            <span class="invalid-feedback"><?php echo $data['name_err']; ?></span>
                        </div>
                        
                        <!-- Email field -->
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label fw-semibold">Email Address</label>
                            <input type="email" name="email" id="email" class="form-control <?php echo (!empty($data['email_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['email']; ?>" placeholder="danish@gmail.com" required>
                            <span class="invalid-feedback"><?php echo $data['email_err']; ?></span>
                        </div>
                    </div>
                    
                    <div class="row">
                        <!-- Phone field -->
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label fw-semibold">Phone Number</label>
                            <input type="tel" name="phone" id="phone" class="form-control" value="<?php echo $data['phone']; ?>" placeholder="e.g. +92 3xx-xxxxxxx">
                        </div>
                        
                        <!-- Address field -->
                        <div class="col-md-6 mb-3">
                            <label for="address" class="form-label fw-semibold">Delivery Address</label>
                            <input type="text" name="address" id="address" class="form-control" value="<?php echo $data['address']; ?>" placeholder="e.g. Vehari, Punjab, Pakistan">
                        </div>
                    </div>
                    
                    <div class="row">
                        <!-- Password field -->
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label fw-semibold">Password</label>
                            <div class="input-group">
                                <input type="password" name="password" id="password" class="form-control <?php echo (!empty($data['password_err'])) ? 'is-invalid' : ''; ?>" placeholder="Min. 6 characters" required>
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                                <?php if (!empty($data['password_err'])) : ?>
                                    <span class="invalid-feedback d-block"><?php echo $data['password_err']; ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Confirm Password field -->
                        <div class="col-md-6 mb-4">
                            <label for="confirm_password" class="form-label fw-semibold">Confirm Password</label>
                            <div class="input-group">
                                <input type="password" name="confirm_password" id="confirm_password" class="form-control <?php echo (!empty($data['confirm_password_err'])) ? 'is-invalid' : ''; ?>" placeholder="Re-enter password" required>
                                <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                                <?php if (!empty($data['confirm_password_err'])) : ?>
                                    <span class="invalid-feedback d-block"><?php echo $data['confirm_password_err']; ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-2.5 mb-3">
                        Register Account <i class="fa-solid fa-arrow-right ms-1"></i>
                    </button>
                    
                    <div class="text-center text-muted fs-6">
                        Already have an account? <a href="<?php echo URLROOT; ?>/users/login" style="color: var(--primary-color); text-decoration: none;" class="fw-semibold">Sign in here</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');
    const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
    const confirmPassword = document.getElementById('confirm_password');

    togglePassword.addEventListener('click', function() {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        this.querySelector('i').classList.toggle('fa-eye');
        this.querySelector('i').classList.toggle('fa-eye-slash');
    });

    toggleConfirmPassword.addEventListener('click', function() {
        const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
        confirmPassword.setAttribute('type', type);
        this.querySelector('i').classList.toggle('fa-eye');
        this.querySelector('i').classList.toggle('fa-eye-slash');
    });
});
</script>

<?php require APPROOT . '/views/inc/footer.php'; ?>
