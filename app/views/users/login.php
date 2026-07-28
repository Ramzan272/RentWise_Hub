<?php require APPROOT . '/views/inc/header.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center my-5">
        <div class="col-lg-5 col-md-8 col-sm-10">
            <!-- Flash Message -->
            <?php flash('register_success'); ?>
            <?php flash('logout_success'); ?>
            
            <div class="auth-container border shadow-lg">
                <div class="text-center mb-4">
                    <i class="fa-solid fa-lock text-primary-color fs-1 mb-2" style="color: var(--primary-color);"></i>
                    <h2 class="fw-bold">Welcome Back</h2>
                    <p class="text-muted">Sign in to book gear or manage inventory</p>
                </div>
                
                <form action="<?php echo URLROOT; ?>/users/login" method="POST">
                    <!-- Email field -->
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email Address</label>
                        <input type="email" name="email" id="email" class="form-control <?php echo (!empty($data['email_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['email']; ?>" placeholder="name@example.com" required>
                        <span class="invalid-feedback"><?php echo $data['email_err']; ?></span>
                    </div>
                    
                    <!-- Password field -->
                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <input type="password" name="password" id="password" class="form-control <?php echo (!empty($data['password_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo isset($data['password']) ? htmlspecialchars($data['password']) : ''; ?>" placeholder="••••••••" required>
                            <button class="btn btn-outline-secondary" type="button" id="togglePassword" style="border-top-right-radius: 8px; border-bottom-right-radius: 8px; border-color: rgba(0, 0, 0, 0.1); border-left: none;">
                                <i class="fa-regular fa-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                        <?php if (!empty($data['password_err'])) : ?>
                            <span class="text-danger small mt-1 d-block"><?php echo $data['password_err']; ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-2.5 mb-3">
                        Sign In <i class="fa-solid fa-sign-in-alt ms-1"></i>
                    </button>
                    
                    <div class="text-center text-muted fs-6">
                        Don't have an account? <a href="<?php echo URLROOT; ?>/users/register" style="color: var(--primary-color); text-decoration: none;" class="fw-semibold">Register here</a>
                    </div>
                </form>

                <!-- Admin Credential tip for local testing convenience -->
                <!-- <div class="mt-4 p-3 bg-light rounded-3 border">
                    <h6 class="fw-bold text-secondary mb-1"><i class="fa-solid fa-circle-info me-1 text-primary-color" style="color: var(--primary-color);"></i> Test Credentials:</h6>
                    <ul class="mb-0 text-muted ps-3 small">
                        <li><strong>Admin:</strong> <code>admin@rentwise.com</code> / <code>admin123</code></li>
                        <li><strong>Customer:</strong> <code>customer@gmail.com</code> / <code>admin123</code></li>
                    </ul>
                </div> -->
            </div>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/inc/footer.php'; ?>
