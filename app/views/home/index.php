<?php require APPROOT . '/views/inc/header.php'; ?>

<!-- Hero banner -->
<section class="hero-section text-center text-md-start">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="badge bg-white text-dark border shadow-sm px-3 py-2 rounded-pill mb-3" style="color: var(--primary-color) !important;">
                    <i class="fa-solid fa-star text-warning me-1"></i> Simple. Modern. Reliable.
                </span>
                <h1 class="display-4 fw-extrabold mb-3">Rent Premium Tools & Equipment Online</h1>
                <p class="lead text-muted mb-4">Select from high-quality construction machinery, professional event lighting, heavy-duty generators, and camera gear. Instant booking, real-time availability checks.</p>
                <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-md-start">
                    <a href="#catalog" class="btn btn-primary rounded-pill px-4 py-2.5">
                        Browse Inventory <i class="fa-solid fa-arrow-down ms-1"></i>
                    </a>
                    <?php if (!isLoggedIn()) : ?>
                    <a href="<?php echo URLROOT; ?>/users/register" class="btn btn-outline-primary rounded-pill px-4 py-2.5">
                        Create Account
                    </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block text-center">
                <i class="fa-solid fa-screwdriver-wrench text-muted" style="font-size: 15rem; opacity: 0.15; transform: rotate(-15deg);"></i>
            </div>
        </div>
    </div>
</section>

<!-- Main Catalog Container -->
<div class="container py-5" id="catalog">
    <!-- Flash Messages -->
    <?php flash('login_success'); ?>
    <?php flash('item_error'); ?>
    <?php flash('booking_success'); ?>

    <!-- Search and Filters Section -->
    <div class="row mb-5 justify-content-between align-items-center g-3">
        <div class="col-lg-5 col-md-6">
            <form action="<?php echo URLROOT; ?>" method="GET">
                <div class="input-group shadow-sm rounded-pill overflow-hidden bg-white border border-light">
                    <span class="input-group-text bg-white border-0 ps-3">
                        <i class="fa-solid fa-magnifying-glass text-muted"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-0 ps-1" placeholder="Search equipment by name or keyword..." value="<?php echo $data['current_search']; ?>">
                    <?php if (!empty($data['current_category'])) : ?>
                        <input type="hidden" name="category" value="<?php echo $data['current_category']; ?>">
                    <?php endif; ?>
                    <button class="btn btn-primary rounded-pill px-4 m-1" type="submit">Search</button>
                </div>
            </form>
        </div>
        
        <!-- Category Filters -->
        <div class="col-lg-7 col-md-6 text-md-end text-start">
            <a href="<?php echo URLROOT; ?><?php echo !empty($data['current_search']) ? '?search=' . $data['current_search'] : ''; ?>" 
               class="category-tab <?php echo (empty($data['current_category'])) ? 'active' : ''; ?>">
                All Equipment
            </a>
            <?php foreach ($data['categories'] as $cat) : ?>
                <a href="<?php echo URLROOT; ?>?category=<?php echo urlencode($cat); ?><?php echo !empty($data['current_search']) ? '&search=' . urlencode($data['current_search']) : ''; ?>" 
                   class="category-tab <?php echo ($data['current_category'] === $cat) ? 'active' : ''; ?>">
                    <?php echo $cat; ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Active Search Filter Summary -->
    <?php if (!empty($data['current_search']) || !empty($data['current_category'])) : ?>
        <div class="mb-4 d-flex align-items-center flex-wrap gap-2">
            <span class="text-muted me-2">Active filters:</span>
            <?php if (!empty($data['current_search'])) : ?>
                <span class="badge bg-white text-dark border px-3 py-2 rounded-pill shadow-sm">
                    Search: "<strong><?php echo $data['current_search']; ?></strong>"
                    <a href="<?php echo URLROOT; ?>?category=<?php echo urlencode($data['current_category']); ?>" class="text-danger ms-2 text-decoration-none fw-bold">&times;</a>
                </span>
            <?php endif; ?>
            <?php if (!empty($data['current_category'])) : ?>
                <span class="badge bg-white text-dark border px-3 py-2 rounded-pill shadow-sm">
                    Category: <strong><?php echo $data['current_category']; ?></strong>
                    <a href="<?php echo URLROOT; ?>?search=<?php echo urlencode($data['current_search']); ?>" class="text-danger ms-2 text-decoration-none fw-bold">&times;</a>
                </span>
            <?php endif; ?>
            <a href="<?php echo URLROOT; ?>" class="btn btn-link btn-sm text-secondary text-decoration-none">Clear all</a>
        </div>
    <?php endif; ?>

    <!-- Catalog Grid -->
    <div class="row">
        <?php if (empty($data['equipment'])) : ?>
            <div class="col-12 text-center py-5">
                <i class="fa-regular fa-folder-open text-muted display-1 mb-3"></i>
                <h3 class="fw-bold text-secondary">No Equipment Found</h3>
                <p class="text-muted">We couldn't find any equipment matching your criteria. Try adjusting your search query or filters.</p>
                <a href="<?php echo URLROOT; ?>" class="btn btn-outline-primary rounded-pill mt-2">Reset Catalog View</a>
            </div>
        <?php else : ?>
            <?php foreach ($data['equipment'] as $item) : ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="equipment-card h-100 shadow-sm border">
                        <div class="card-img-container">
                            <!-- Category Badge -->
                            <span class="badge card-badge text-white bg-dark">
                                <?php echo $item['category']; ?>
                            </span>
                            
                            <!-- Equipment Image -->
                            <?php 
                            $imagePath = URLROOT . '/uploads/equipment/' . $item['image_path'];
                            if (empty($item['image_path']) || !file_exists(APPROOT . '/../public/uploads/equipment/' . $item['image_path'])) {
                                $imagePath = URLROOT . '/uploads/equipment/placeholder.jpg'; // Fallback
                            }
                            ?>
                            <img src="<?php echo $imagePath; ?>" alt="<?php echo $item['name']; ?>">
                        </div>
                        
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h4 class="card-title fw-bold text-dark mb-0 fs-5">
                                    <?php echo $item['name']; ?>
                                </h4>
                            </div>
                            
                            <p class="text-muted card-text flex-grow-1 small">
                                <?php 
                                $desc = strip_tags($item['description']);
                                echo strlen($desc) > 110 ? substr($desc, 0, 110) . '...' : $desc; 
                                ?>
                            </p>
                            
                            <hr class="text-muted my-3 opacity-25">
                            
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <div class="equipment-rate">
                                    PKR <?php echo number_format($item['rental_rate'], 2); ?><span>/day</span>
                                </div>
                                
                                <div>
                                    <?php if ($item['status'] === 'available') : ?>
                                        <span class="badge badge-approved text-success border border-success-subtle bg-success-subtle rounded-pill small me-1">Available</span>
                                    <?php elseif ($item['status'] === 'rented') : ?>
                                        <span class="badge badge-rented text-primary border border-primary-subtle bg-primary-subtle rounded-pill small me-1">Rented</span>
                                    <?php else : ?>
                                        <span class="badge badge-rejected text-danger border border-danger-subtle bg-danger-subtle rounded-pill small me-1">Maintenance</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <a href="<?php echo URLROOT; ?>/home/detail/<?php echo $item['id']; ?>" class="btn btn-outline-primary rounded-pill w-100 mt-3 py-2">
                                View Details & Book <i class="fa-solid fa-calendar-days ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php require APPROOT . '/views/inc/footer.php'; ?>
