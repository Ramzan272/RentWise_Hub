<?php
/**
 * Admin Controller (Inventory, bookings, customers, payments, and reporting dashboard)
 */
class AdminController extends Controller {
    private $equipmentModel;
    private $bookingModel;
    private $userModel;

    public function __construct() {
        // Enforce administrative permissions check
        if (!isLoggedIn() || !isAdmin()) {
            flash('login_required', 'Access denied. Administrative credentials required.', 'alert alert-danger');
            redirect('users/login');
        }

        // Load models
        $this->equipmentModel = $this->model('Equipment');
        $this->bookingModel = $this->model('Booking');
        $this->userModel = $this->model('User');
    }

    /**
     * Admin Panel Home (Dashboard Stats)
     */
    public function dashboard() {
        // Fetch inventory status aggregates
        $stockStats = $this->equipmentModel->getStatusCounts();

        // Fetch booking aggregates & financial totals
        $financeStats = $this->bookingModel->getFinanceStats();

        // Fetch recent rental actions
        $recentBookings = $this->bookingModel->getRecentBookings(5);

        // Fetch total registered customers
        $customerCount = $this->userModel->getCustomerCount();

        $data = [
            'title' => 'Admin Dashboard',
            'is_admin_panel' => true,
            'active_tab' => 'dashboard',
            'stock_stats' => $stockStats,
            'finance_stats' => $financeStats,
            'recent_bookings' => $recentBookings,
            'customer_count' => $customerCount
        ];

        $this->view('admin/dashboard', $data);
    }

    /**
     * Equipment CRUD management
     */
    public function equipment() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Sanitize inputs
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);

            $id = isset($_POST['id']) ? (int)$_POST['id'] : null;
            $name = trim($_POST['name']);
            $category = trim($_POST['category']);
            $description = trim($_POST['description']);
            $rental_rate = (float)$_POST['rental_rate'];
            $status = trim($_POST['status']);

            // Validate fields
            if (empty($name) || empty($category) || empty($description) || $rental_rate <= 0) {
                flash('equipment_msg', 'Please fill in all fields with valid data.', 'alert alert-danger');
                redirect('admin/equipment');
            }

            // Image Upload Handler
            $imageName = '';
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $fileTmpPath = $_FILES['image']['tmp_name'];
                $fileName = $_FILES['image']['name'];
                $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                $allowedExtensions = ['jpg', 'jpeg', 'png'];

                if (in_array($fileExtension, $allowedExtensions)) {
                    // Create target upload folder if missing
                    $uploadDir = APPROOT . '/../public/uploads/equipment/';
                    if (!file_exists($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }

                    // Define unique filename to prevent overwrites
                    $imageName = uniqid('eq_', true) . '.' . $fileExtension;
                    $destPath = $uploadDir . $imageName;

                    if (!move_uploaded_file($fileTmpPath, $destPath)) {
                        flash('equipment_msg', 'Failed to save uploaded image.', 'alert alert-danger');
                        redirect('admin/equipment');
                    }
                } else {
                    flash('equipment_msg', 'Invalid file type. Only JPG, JPEG, and PNG are allowed.', 'alert alert-danger');
                    redirect('admin/equipment');
                }
            }

            $eqData = [
                'id' => $id,
                'name' => $name,
                'category' => $category,
                'description' => $description,
                'rental_rate' => $rental_rate,
                'status' => $status,
                'image_path' => $imageName
            ];

            if ($id) {
                // Update
                if ($this->equipmentModel->updateEquipment($eqData)) {
                    flash('equipment_msg', 'Equipment updated successfully.');
                } else {
                    flash('equipment_msg', 'Failed to update equipment details.', 'alert alert-danger');
                }
            } else {
                // Create
                if ($this->equipmentModel->addEquipment($eqData)) {
                    flash('equipment_msg', 'New equipment added to catalog.');
                } else {
                    flash('equipment_msg', 'Failed to add equipment to catalog.', 'alert alert-danger');
                }
            }

            redirect('admin/equipment');

        } else {
            // GET: Listing
            $equipment = $this->equipmentModel->getEquipment();
            foreach ($equipment as &$item) {
                $item['stats'] = $this->equipmentModel->getEquipmentItemStats($item['id']);
                $item['items'] = $this->equipmentModel->getEquipmentItems($item['id']);
            }
            $categories = $this->equipmentModel->getCategories();

            $data = [
                'title' => 'Manage Equipment',
                'is_admin_panel' => true,
                'active_tab' => 'equipment',
                'equipment' => $equipment,
                'categories' => $categories
            ];

            $this->view('admin/equipment', $data);
        }
    }

    /**
     * Delete equipment from inventory
     */
    public function delete_equipment($id = null) {
        if ($id === null) {
            redirect('admin/equipment');
        }

        // Fetch details (to delete uploaded image if needed)
        $item = $this->equipmentModel->getEquipmentById($id);
        if ($item) {
            // Remove local image file if present
            if (!empty($item['image_path'])) {
                $filePath = APPROOT . '/../public/uploads/equipment/' . $item['image_path'];
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }

            if ($this->equipmentModel->deleteEquipment($id)) {
                flash('equipment_msg', 'Equipment removed successfully.');
            } else {
                flash('equipment_msg', 'Failed to delete equipment.', 'alert alert-danger');
            }
        }

        redirect('admin/equipment');
    }

    /**
     * Admin Bookings list & status processor
     */
    public function bookings($action = null, $id = null) {
        // If query parameters define processing actions
        if ($action !== null && $id !== null) {
            $id = (int)$id;
            $booking = $this->bookingModel->getBookingById($id);

            if (!$booking) {
                flash('bookings_msg', 'Booking not found.', 'alert alert-danger');
                redirect('admin/bookings');
            }

            switch ($action) {
                case 'approve':
                    $this->bookingModel->updateBookingStatus($id, 'approved');
                    flash('bookings_msg', 'Rental booking approved.');
                    break;

                case 'reject':
                    $this->bookingModel->updateBookingStatus($id, 'rejected');
                    flash('bookings_msg', 'Rental booking rejected.');
                    break;

                case 'rent':
                    $this->bookingModel->updateBookingStatus($id, 'rented');
                    flash('bookings_msg', 'Equipment marked as Rented (Out of Stock).');
                    break;

                case 'return':
                    $this->bookingModel->updateBookingStatus($id, 'returned');
                    flash('bookings_msg', 'Equipment returned successfully and stock updated to Available.');
                    break;

                case 'cancel':
                    $this->bookingModel->updateBookingStatus($id, 'cancelled');
                    flash('bookings_msg', 'Rental order cancelled.');
                    break;
                
                default:
                    break;
            }

            redirect('admin/bookings');
        } else {
            // Render booking records table
            $_GET = filter_input_array(INPUT_GET, FILTER_SANITIZE_SPECIAL_CHARS);
            $filterStatus = isset($_GET['status']) ? trim($_GET['status']) : '';
            $filterStart = isset($_GET['start_date']) ? trim($_GET['start_date']) : '';
            $filterEnd = isset($_GET['end_date']) ? trim($_GET['end_date']) : '';

            $bookings = $this->bookingModel->getAllBookings($filterStatus, $filterStart, $filterEnd);

            $data = [
                'title' => 'Manage Rental Bookings',
                'is_admin_panel' => true,
                'active_tab' => 'bookings',
                'bookings' => $bookings,
                'filter_status' => $filterStatus,
                'filter_start' => $filterStart,
                'filter_end' => $filterEnd
            ];

            $this->view('admin/bookings', $data);
        }
    }

    /**
     * Handle direct status dropdown submit
     */
    public function update_booking_status() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);
            $bookingId = (int)$_POST['booking_id'];
            $status = trim($_POST['status']);

            $booking = $this->bookingModel->getBookingById($bookingId);
            if (!$booking) {
                flash('bookings_msg', 'Booking not found.', 'alert alert-danger');
                redirect('admin/bookings');
            }

            if ($this->bookingModel->updateBookingStatus($bookingId, $status)) {
                flash('bookings_msg', 'Booking #' . $bookingId . ' status updated to "' . ucfirst($status) . '" successfully.');
            } else {
                flash('bookings_msg', 'Failed to update booking status.', 'alert alert-danger');
            }
            redirect('admin/bookings');
        } else {
            redirect('admin/bookings');
        }
    }

    /**
     * Handle direct payment status dropdown submit
     */
    public function update_payment_status() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);
            $bookingId = (int)$_POST['booking_id'];
            $paymentStatus = trim($_POST['payment_status']);

            $booking = $this->bookingModel->getBookingById($bookingId);
            if (!$booking) {
                flash('bookings_msg', 'Booking not found.', 'alert alert-danger');
                redirect('admin/bookings');
            }

            if ($paymentStatus === 'paid') {
                $remaining = ((float)$booking['total_price'] + (float)$booking['extra_charges']) - (float)$booking['paid_amount'];
                if ($remaining > 0) {
                    $this->bookingModel->recordPayment($bookingId, $remaining, 'Cash');
                }
            } else {
                $this->bookingModel->updatePaymentStatus($bookingId, $paymentStatus);
            }

            flash('bookings_msg', 'Booking #' . $bookingId . ' payment status updated successfully.');
            redirect('admin/bookings');
        } else {
            redirect('admin/bookings');
        }
    }

    /**
     * Record cash/card payments for rental orders
     */
    public function record_payment() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);

            $bookingId = (int)$_POST['booking_id'];
            $amount = (float)$_POST['amount'];
            $paymentMethod = trim($_POST['payment_method']);

            if ($bookingId <= 0 || $amount <= 0 || empty($paymentMethod)) {
                flash('bookings_msg', 'Invalid payment data details.', 'alert alert-danger');
                redirect('admin/bookings');
            }

            $booking = $this->bookingModel->getBookingById($bookingId);
            if (!$booking) {
                flash('bookings_msg', 'Booking not found.', 'alert alert-danger');
                redirect('admin/bookings');
            }

            $remaining = ((float)$booking['total_price'] + (float)$booking['extra_charges']) - (float)$booking['paid_amount'];
            if ($amount > ($remaining + 0.01)) {
                flash('bookings_msg', 'Error: Recorded payment of PKR ' . number_format($amount, 2) . ' exceeds the remaining balance of PKR ' . number_format($remaining, 2) . '.', 'alert alert-danger');
                redirect('admin/bookings');
            }

            if ($this->bookingModel->recordPayment($bookingId, $amount, $paymentMethod)) {
                flash('bookings_msg', 'Payment of PKR ' . number_format($amount, 2) . ' recorded successfully.');
            } else {
                flash('bookings_msg', 'Failed to record payment.', 'alert alert-danger');
            }

            redirect('admin/bookings');
        } else {
            redirect('admin/bookings');
        }
    }

    /**
     * Apply fines or actions on a booking
     */
    public function set_booking_action() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);
            $bookingId = (int)$_POST['booking_id'];
            $amount = (float)$_POST['extra_charges'];
            $reason = trim($_POST['extra_charges_reason']);
            $notes = trim($_POST['extra_charges_notes']);

            if ($this->bookingModel->updateExtraCharges($bookingId, $amount, $reason, $notes)) {
                flash('bookings_msg', 'Booking action and fine applied successfully.');
            } else {
                flash('bookings_msg', 'Failed to apply booking action.', 'alert alert-danger');
            }
            redirect('admin/bookings');
        } else {
            redirect('admin/bookings');
        }
    }

    /**
     * Add physical equipment item to catalog
     */
    public function add_equipment_item() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);
            $equipmentId = (int)$_POST['equipment_id'];
            $status = trim($_POST['status']);

            if ($this->equipmentModel->addEquipmentItem($equipmentId, $status)) {
                flash('equipment_msg', 'New physical item added successfully.');
            } else {
                flash('equipment_msg', 'Failed to add item.', 'alert alert-danger');
            }
            redirect('admin/equipment');
        } else {
            redirect('admin/equipment');
        }
    }

    /**
     * Delete physical equipment item
     */
    public function delete_equipment_item($itemId = null) {
        if ($itemId === null) {
            redirect('admin/equipment');
        }
        $itemId = (int)$itemId;
        $item = $this->equipmentModel->getEquipmentItemById($itemId);
        
        if ($item) {
            if ($item['status'] === 'rented') {
                flash('equipment_msg', 'Cannot delete an item that is currently rented.', 'alert alert-danger');
            } elseif ($this->equipmentModel->deleteEquipmentItem($itemId)) {
                flash('equipment_msg', 'Physical item deleted successfully.');
            } else {
                flash('equipment_msg', 'Failed to delete item.', 'alert alert-danger');
            }
        }
        redirect('admin/equipment');
    }

    /**
     * Update status of physical item (available/maintenance)
     */
    public function update_equipment_item_status() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);
            $itemId = (int)$_POST['item_id'];
            $status = trim($_POST['status']);

            $item = $this->equipmentModel->getEquipmentItemById($itemId);
            if ($item) {
                if ($item['status'] === 'rented') {
                    flash('equipment_msg', 'Cannot change status of a rented item.', 'alert alert-danger');
                } elseif ($this->equipmentModel->updateEquipmentItemStatus($itemId, $status)) {
                    flash('equipment_msg', 'Physical item status updated successfully.');
                } else {
                    flash('equipment_msg', 'Failed to update item status.', 'alert alert-danger');
                }
            }
            redirect('admin/equipment');
        } else {
            redirect('admin/equipment');
        }
    }

    /**
     * View directory of clients
     */
    public function customers() {
        $customers = $this->userModel->getCustomers();

        $data = [
            'title' => 'Registered Customers',
            'is_admin_panel' => true,
            'active_tab' => 'customers',
            'customers' => $customers
        ];

        $this->view('admin/customers', $data);
    }

    /**
     * View Revenue & Utilization Reports Dashboard
     */
    public function reports() {
        // Retrieve monthly revenue stats
        $monthlyRevenue = $this->bookingModel->getMonthlyRevenue();
        
        // Retrieve category breakdown
        $categoryUtil = $this->bookingModel->getCategoryUtilization();

        // Calculate general totals
        $totals = $this->bookingModel->getFinanceStats();
        $inventoryCounts = $this->equipmentModel->getStatusCounts();

        // Fetch detailed analytics
        $db = new Database();

        // 1. Estimated Catalog Asset Value (Sum of daily rate * item counts)
        $db->query('SELECT SUM(e.rental_rate) as total_rate FROM equipment_items ei JOIN equipment e ON ei.equipment_id = e.id');
        $rowVal = $db->single();
        $catalogAssetValue = $rowVal['total_rate'] ?? 0;

        // 2. Average rental duration
        $db->query('SELECT AVG(DATEDIFF(end_date, start_date) + 1) as avg_duration FROM bookings WHERE status != "cancelled" AND status != "rejected"');
        $rowDur = $db->single();
        $avgDuration = round((float)($rowDur['avg_duration'] ?? 0), 1);

        // 3. Active customers count
        $db->query('SELECT COUNT(DISTINCT user_id) as active_customers FROM bookings');
        $rowCust = $db->single();
        $activeCustomers = $rowCust['active_customers'] ?? 0;

        // 4. Equipment performance breakdown (rentals count & revenue per equipment)
        $db->query('SELECT e.id, e.name, e.category, e.rental_rate,
                    COALESCE((SELECT SUM(DATEDIFF(end_date, start_date) + 1) FROM bookings WHERE equipment_id = e.id AND status != "cancelled" AND status != "rejected"), 0) as total_duration,
                    COALESCE((SELECT SUM(quantity) FROM bookings WHERE equipment_id = e.id AND status != "cancelled" AND status != "rejected"), 0) as total_quantity,
                    (SELECT COUNT(*) FROM bookings WHERE equipment_id = e.id AND status != "cancelled" AND status != "rejected") as total_bookings,
                    COALESCE((SELECT SUM(p.amount) FROM payments p JOIN bookings b ON p.booking_id = b.id WHERE b.equipment_id = e.id), 0.00) as total_earnings
                    FROM equipment e ORDER BY total_bookings DESC');
        $equipmentPerformance = $db->resultSet();

        $data = [
            'title' => 'Reports & Analytics',
            'is_admin_panel' => true,
            'active_tab' => 'reports',
            'monthly_revenue' => $monthlyRevenue,
            'category_utilization' => $categoryUtil,
            'totals' => $totals,
            'inventory' => $inventoryCounts,
            'catalog_value' => $catalogAssetValue,
            'avg_duration' => $avgDuration,
            'active_customers' => $activeCustomers,
            'equipment_performance' => $equipmentPerformance
        ];

        $this->view('admin/reports', $data);
    }

    /**
     * Close a booking case completely
     */
    public function close_booking_case($id = null) {
        if (!isAdmin()) {
            redirect('home');
        }
        if ($id === null) {
            redirect('admin/bookings');
        }
        if ($this->bookingModel->closeBookingCase($id)) {
            flash('bookings_msg', 'Booking case #' . $id . ' has been completely closed and locked.');
        } else {
            flash('bookings_msg', 'Could not close booking case.', 'alert alert-danger');
        }
        redirect('admin/bookings');
    }

    /**
     * Request superadmin to reopen a closed booking
     */
    public function request_booking_reopen() {
        if (!isAdmin()) {
            redirect('home');
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);
            $bookingId = (int)$_POST['booking_id'];
            $reason = trim($_POST['reason']);

            if ($bookingId > 0 && !empty($reason)) {
                if ($this->bookingModel->submitReopenRequest($bookingId, $reason)) {
                    flash('bookings_msg', 'Request to reopen booking #' . $bookingId . ' has been submitted to Super Admin.');
                } else {
                    flash('bookings_msg', 'Could not submit reopen request.', 'alert alert-danger');
                }
            } else {
                flash('bookings_msg', 'Invalid request parameters.', 'alert alert-danger');
            }
            redirect('admin/bookings');
        } else {
            redirect('admin/bookings');
        }
    }

    /**
     * Super-Admin Reopen Requests Dashboard
     */
    public function superadmin_requests() {
        if (!isSuperAdmin()) {
            flash('bookings_msg', 'Unauthorized access to Super Admin panel.', 'alert alert-danger');
            redirect('admin/bookings');
        }

        $requests = $this->bookingModel->getReopenRequests();

        $data = [
            'title' => 'Super Admin Requests',
            'is_admin_panel' => true,
            'active_tab' => 'superadmin',
            'requests' => $requests
        ];

        $this->view('admin/superadmin', $data);
    }

    /**
     * Approve reopen request
     */
    public function approve_reopen_request($id = null) {
        if (!isSuperAdmin()) {
            flash('bookings_msg', 'Unauthorized.', 'alert alert-danger');
            redirect('admin/bookings');
        }
        if ($id === null) {
            redirect('admin/superadmin_requests');
        }

        if ($this->bookingModel->processReopenRequest($id, 'approve')) {
            flash('superadmin_msg', 'Reopen request approved. Booking edit process is now unlocked.');
        } else {
            flash('superadmin_msg', 'Could not process request.', 'alert alert-danger');
        }
        redirect('admin/superadmin_requests');
    }

    /**
     * Reject reopen request
     */
    public function reject_reopen_request($id = null) {
        if (!isSuperAdmin()) {
            flash('bookings_msg', 'Unauthorized.', 'alert alert-danger');
            redirect('admin/bookings');
        }
        if ($id === null) {
            redirect('admin/superadmin_requests');
        }

        if ($this->bookingModel->processReopenRequest($id, 'reject')) {
            flash('superadmin_msg', 'Reopen request rejected.');
        } else {
            flash('superadmin_msg', 'Could not process request.', 'alert alert-danger');
        }
        redirect('admin/superadmin_requests');
    }
}
