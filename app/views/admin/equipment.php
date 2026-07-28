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
        <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom flex-wrap g-3">
            <div>
                <h1 class="fw-extrabold mb-1">Manage Equipment</h1>
                <p class="text-muted mb-0">Add, edit, or remove rental equipment items from the customer catalog.</p>
            </div>
            <div>
                <button type="button" class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#equipmentModal" id="addEquipmentBtn">
                    <i class="fa-solid fa-plus me-1"></i> Add New Equipment
                </button>
            </div>
        </div>

        <!-- Flash messages -->
        <?php flash('equipment_msg'); ?>

        <!-- Table Listing -->
        <div class="custom-table-container border shadow-sm">
            <div class="table-responsive">
                <table class="table table-custom align-middle">
                    <thead>
                        <tr>
                            <th scope="col" style="width: 80px;">Item</th>
                            <th scope="col">Name</th>
                            <th scope="col">Category</th>
                            <th scope="col">Rental Rate</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data['equipment'])) : ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-boxes-stacked display-4 mb-3" style="opacity: 0.5;"></i>
                                    <h5>No Stock Available</h5>
                                    <p>Your equipment rental catalog is empty. Click "Add New Equipment" to get started.</p>
                                </td>
                            </tr>
                        <?php else : ?>
                            <?php foreach ($data['equipment'] as $item) : ?>
                                <tr>
                                    <td>
                                        <?php 
                                        $imagePath = URLROOT . '/uploads/equipment/' . $item['image_path'];
                                        if (empty($item['image_path']) || !file_exists(APPROOT . '/../public/uploads/equipment/' . $item['image_path'])) {
                                            $imagePath = URLROOT . '/uploads/equipment/placeholder.jpg';
                                        }
                                        ?>
                                        <img src="<?php echo $imagePath; ?>" alt="<?php echo $item['name']; ?>" class="rounded" style="width: 60px; height: 45px; object-fit: cover;">
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark mb-0"><?php echo $item['name']; ?></div>
                                        <span class="text-muted small d-inline-block text-truncate" style="max-width: 300px;"><?php echo strip_tags($item['description']); ?></span>
                                    </td>
                                    <td><span class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill px-2.5 py-1"><?php echo $item['category']; ?></span></td>
                                    <td><strong class="text-dark">PKR <?php echo number_format($item['rental_rate'], 2); ?>/day</strong></td>
                                    <td>
                                        <div class="small">
                                            <strong>Total:</strong> <?php echo $item['stats']['total']; ?><br>
                                            <span class="text-success"><i class="fa-solid fa-circle me-1 small"></i>Available: <?php echo $item['stats']['available']; ?></span><br>
                                            <span class="text-primary"><i class="fa-solid fa-truck-ramp-box me-1 small"></i>Rented: <?php echo $item['stats']['rented']; ?></span><br>
                                            <span class="text-danger"><i class="fa-solid fa-screwdriver-wrench me-1 small"></i>Maint: <?php echo $item['stats']['maintenance']; ?></span>
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <button class="btn btn-outline-primary btn-sm rounded-circle me-1 manage-items-btn" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#itemsModal"
                                                data-id="<?php echo $item['id']; ?>"
                                                data-name="<?php echo htmlspecialchars($item['name']); ?>"
                                                data-items='<?php echo json_encode($item['items']); ?>'
                                                title="Manage Physical Items">
                                            <i class="fa-solid fa-boxes-stacked fs-6 p-0.5"></i>
                                        </button>
                                        <button class="btn btn-outline-secondary btn-sm rounded-circle me-1 edit-btn" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#equipmentModal"
                                                data-id="<?php echo $item['id']; ?>"
                                                data-name="<?php echo htmlspecialchars($item['name']); ?>"
                                                data-category="<?php echo htmlspecialchars($item['category']); ?>"
                                                data-description="<?php echo htmlspecialchars($item['description']); ?>"
                                                data-rental_rate="<?php echo $item['rental_rate']; ?>"
                                                data-status="<?php echo $item['status']; ?>"
                                                title="Edit Item">
                                            <i class="fa-solid fa-pen fs-6 p-0.5"></i>
                                        </button>
                                        <a href="<?php echo URLROOT; ?>/admin/delete_equipment/<?php echo $item['id']; ?>" 
                                           class="btn btn-outline-danger btn-sm rounded-circle confirm-delete" 
                                           data-item="<?php echo htmlspecialchars($item['name']); ?>"
                                           title="Delete Item">
                                            <i class="fa-solid fa-trash fs-6 p-0.5"></i>
                                        </a>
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

<!-- Modal Form for Create / Edit -->
<div class="modal fade" id="equipmentModal" tabindex="-1" aria-labelledby="equipmentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <div class="modal-header bg-dark text-white border-0 py-3" style="border-top-left-radius: 16px; border-top-right-radius: 16px;">
                <h5 class="modal-title fw-bold" id="equipmentModalLabel">Add Equipment Item</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="<?php echo URLROOT; ?>/admin/equipment" method="POST" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <!-- ID Hidden Input -->
                    <input type="hidden" name="id" id="eq_id" value="">
                    
                    <div class="row">
                        <!-- Name -->
                        <div class="col-md-6 mb-3">
                            <label for="eq_name" class="form-label fw-semibold">Equipment Name</label>
                            <input type="text" name="name" id="eq_name" class="form-control" placeholder="e.g. Caterpillar Mini Excavator" required>
                        </div>
                        
                        <!-- Category -->
                        <div class="col-md-6 mb-3">
                            <label for="eq_category" class="form-label fw-semibold">Category</label>
                            <select name="category" id="eq_category" class="form-select" required>
                                <option value="" disabled selected>Select Category</option>
                                <option value="Construction">Construction</option>
                                <option value="Events">Events</option>
                                <option value="Camera & Media">Camera & Media</option>
                                <option value="Generators">Generators</option>
                                <option value="Agricultural">Agricultural</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Daily rate -->
                        <div class="col-md-6 mb-3">
                            <label for="eq_rental_rate" class="form-label fw-semibold">Daily Rental Rate (PKR)</label>
                            <div class="input-group">
                                <span class="input-group-text">PKR</span>
                                <input type="number" step="0.01" min="0.01" name="rental_rate" id="eq_rental_rate" class="form-control" placeholder="0.00" required>
                            </div>
                        </div>
                        
                        <!-- Status -->
                        <div class="col-md-6 mb-3">
                            <label for="eq_status" class="form-label fw-semibold">Availability Status</label>
                            <select name="status" id="eq_status" class="form-select" required>
                                <option value="available">Available</option>
                                <option value="rented">Rented</option>
                                <option value="maintenance">Maintenance</option>
                            </select>
                        </div>
                    </div>

                    <!-- Image Upload -->
                    <div class="mb-3">
                        <label for="eq_image" class="form-label fw-semibold">Equipment Image (JPG, PNG)</label>
                        <input type="file" name="image" id="eq_image" class="form-control">
                        <small class="text-muted d-block mt-1" id="image_help_text">Leave blank to keep existing image when editing.</small>
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label for="eq_description" class="form-label fw-semibold">Equipment Description</label>
                        <textarea name="description" id="eq_description" rows="4" class="form-control" placeholder="Provide features, technical specs, fuel type, or package contents..." required></textarea>
                    </div>
                </div>
                
                <div class="modal-footer border-0 p-3 bg-light" style="border-bottom-left-radius: 16px; border-bottom-right-radius: 16px;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="saveBtn">Save Equipment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal for Managing Physical Items -->
<div class="modal fade" id="itemsModal" tabindex="-1" aria-labelledby="itemsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <div class="modal-header bg-dark text-white border-0 py-3" style="border-top-left-radius: 16px; border-top-right-radius: 16px;">
                <h5 class="modal-title fw-bold" id="itemsModalLabel"><i class="fa-solid fa-boxes-stacked text-warning me-2"></i>Manage Physical Items: <span id="items_eq_name" class="text-info"></span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body p-4">
                <!-- Add New Item Inline Form -->
                <form action="<?php echo URLROOT; ?>/admin/add_equipment_item" method="POST" class="row align-items-center mb-4 g-2 border-bottom pb-4">
                    <input type="hidden" name="equipment_id" id="add_item_eq_id" value="">
                    <div class="col-auto">
                        <span class="fw-semibold">Add New Physical Item:</span>
                    </div>
                    <div class="col-auto">
                        <select name="status" class="form-select form-select-sm" required>
                            <option value="available">Available</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3">
                            <i class="fa-solid fa-plus me-1"></i> Add Item
                        </button>
                    </div>
                </form>

                <div class="table-responsive" style="max-height: 350px;">
                    <table class="table align-middle">
                        <thead>
                            <tr class="text-muted small">
                                <th>Item Code / ID</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="items_list_tbody">
                            <!-- Populated dynamically via JS -->
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="modal-footer border-0 p-3 bg-light" style="border-bottom-left-radius: 16px; border-bottom-right-radius: 16px;">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal value loading script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const addBtn = document.getElementById('addEquipmentBtn');
    const editBtns = document.querySelectorAll('.edit-btn');
    const modalTitle = document.getElementById('equipmentModalLabel');
    const saveBtn = document.getElementById('saveBtn');
    const imageHelpText = document.getElementById('image_help_text');
    
    // Reset modal fields for "Add"
    addBtn.addEventListener('click', function() {
        modalTitle.textContent = "Add Equipment Item";
        saveBtn.textContent = "Save Equipment";
        imageHelpText.textContent = "Upload a JPEG or PNG image representing this item.";
        
        document.getElementById('eq_id').value = "";
        document.getElementById('eq_name').value = "";
        document.getElementById('eq_category').value = "";
        document.getElementById('eq_rental_rate').value = "";
        document.getElementById('eq_status').value = "available";
        document.getElementById('eq_description').value = "";
        document.getElementById('eq_image').required = true; // Required for new item
    });

    // Populate modal fields for "Edit"
    editBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            modalTitle.textContent = "Edit Equipment Details";
            saveBtn.textContent = "Update Details";
            imageHelpText.textContent = "Select a new file only if you want to replace the current image.";
            
            document.getElementById('eq_id').value = this.getAttribute('data-id');
            document.getElementById('eq_name').value = this.getAttribute('data-name');
            document.getElementById('eq_category').value = this.getAttribute('data-category');
            document.getElementById('eq_rental_rate').value = this.getAttribute('data-rental_rate');
            document.getElementById('eq_status').value = this.getAttribute('data-status');
            document.getElementById('eq_description').value = this.getAttribute('data-description');
            document.getElementById('eq_image').required = false; // Optional when editing
        });
    });

    // Manage physical items modal population
    const manageItemsBtns = document.querySelectorAll('.manage-items-btn');
    
    manageItemsBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const eqId = this.getAttribute('data-id');
            const eqName = this.getAttribute('data-name');
            const items = JSON.parse(this.getAttribute('data-items') || '[]');
            
            document.getElementById('items_eq_name').textContent = eqName;
            document.getElementById('add_item_eq_id').value = eqId;
            
            const tbody = document.getElementById('items_list_tbody');
            tbody.innerHTML = '';
            
            if (items.length === 0) {
                tbody.innerHTML = `<tr><td colspan="3" class="text-center text-muted py-4">No physical items registered yet.</td></tr>`;
            } else {
                items.forEach((item, index) => {
                    const row = document.createElement('tr');
                    
                    let statusBadge = '';
                    if (item.status === 'available') {
                        statusBadge = `<span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill py-1 px-2.5 small">Available</span>`;
                    } else if (item.status === 'rented') {
                        statusBadge = `<span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill py-1 px-2.5 small">Rented</span>`;
                    } else {
                        statusBadge = `<span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill py-1 px-2.5 small">Maintenance</span>`;
                    }
                    
                    let actionsHtml = '';
                    if (item.status !== 'rented') {
                        actionsHtml = `
                            <form action="<?php echo URLROOT; ?>/admin/update_equipment_item_status" method="POST" class="d-inline-block me-1">
                                <input type="hidden" name="item_id" value="${item.id}">
                                <select name="status" class="form-select form-select-sm d-inline-block w-auto" onchange="this.form.submit()">
                                    <option value="available" ${item.status === 'available' ? 'selected' : ''}>Set Available</option>
                                    <option value="maintenance" ${item.status === 'maintenance' ? 'selected' : ''}>Set Maintenance</option>
                                </select>
                            </form>
                            <a href="<?php echo URLROOT; ?>/admin/delete_equipment_item/${item.id}" class="btn btn-outline-danger btn-sm rounded-circle confirm-delete-item" title="Delete Item">
                                <i class="fa-solid fa-trash fs-6 p-0.5"></i>
                            </a>
                        `;
                    } else {
                        actionsHtml = `<span class="text-muted small">Rented (Locked)</span>`;
                    }
                    
                    row.innerHTML = `
                        <td><strong>#EQ-ITM-${String(item.id).padStart(4, '0')}</strong></td>
                        <td>${statusBadge}</td>
                        <td class="text-end">${actionsHtml}</td>
                    `;
                    tbody.appendChild(row);
                });

                // Attach delete confirm to dynamically added buttons
                tbody.querySelectorAll('.confirm-delete-item').forEach(delBtn => {
                    delBtn.addEventListener('click', function(e) {
                        if (!confirm("Are you sure you want to delete this physical item?")) {
                            e.preventDefault();
                        }
                    });
                });
            }
        });
    });
});
</script>

<?php require APPROOT . '/views/inc/footer.php'; ?>
