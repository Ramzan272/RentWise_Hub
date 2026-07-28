<?php
/**
 * Bookings Controller
 */
class BookingsController extends Controller {
    private $bookingModel;
    private $equipmentModel;

    public function __construct() {
        // Enforce general customer login check
        if (!isLoggedIn()) {
            flash('login_required', 'Please log in to continue.', 'alert alert-warning');
            redirect('users/login');
        }

        // Load models
        $this->bookingModel = $this->model('Booking');
        $this->equipmentModel = $this->model('Equipment');
    }

    /**
     * Submit a rental request
     */
    public function request() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Sanitize input
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);

            $equipmentId = (int)$_POST['equipment_id'];
            $startDate = trim($_POST['start_date']);
            $endDate = trim($_POST['end_date']);
            $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

            if ($quantity <= 0) {
                $quantity = 1;
            }

            // Validate that equipment exists
            $equipment = $this->equipmentModel->getEquipmentById($equipmentId);
            if (!$equipment) {
                flash('item_error', 'Requested equipment does not exist.', 'alert alert-danger');
                redirect('home');
            }

            // Check availability (double booking prevention)
            $isAvailable = $this->bookingModel->checkAvailability($equipmentId, $startDate, $endDate, $quantity);

            if (!$isAvailable) {
                flash('booking_error', 'This equipment does not have ' . $quantity . ' available items for the selected dates. Please choose a different date range or select a smaller quantity.', 'alert alert-danger');
                redirect('home/detail/' . $equipmentId);
            }

            // Calculate duration in days (inclusive)
            $start = strtotime($startDate);
            $end = strtotime($endDate);
            $dayDiff = round(($end - $start) / (60 * 60 * 24)) + 1;

            if ($dayDiff <= 0) {
                flash('booking_error', 'End date cannot be before start date.', 'alert alert-danger');
                redirect('home/detail/' . $equipmentId);
            }

            // Calculate total price
            $totalPrice = $dayDiff * (float)$equipment['rental_rate'] * $quantity;

            $bookingData = [
                'user_id' => $_SESSION['user_id'],
                'equipment_id' => $equipmentId,
                'quantity' => $quantity,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'total_price' => $totalPrice
            ];

            // Save booking
            $bookingId = $this->bookingModel->createBooking($bookingData);

            if ($bookingId) {
                flash('booking_success', 'Your booking request was submitted successfully! It is now pending owner approval.');
                redirect('bookings/my_bookings');
            } else {
                die('Something went wrong. Booking could not be processed.');
            }

        } else {
            redirect('home');
        }
    }

    /**
     * Show customer's personal booking panel
     */
    public function my_bookings() {
        $bookings = $this->bookingModel->getBookingsByUser($_SESSION['user_id']);

        $data = [
            'title' => 'My Rental Bookings',
            'active_tab' => 'my_bookings',
            'bookings' => $bookings
        ];

        $this->view('bookings/my_bookings', $data);
    }

    /**
     * Cancel booking request (if pending)
     */
    public function cancel($id = null) {
        if ($id === null) {
            redirect('bookings/my_bookings');
        }

        // Get booking and verify ownership
        $booking = $this->bookingModel->getBookingById($id);

        if (!$booking || $booking['user_id'] != $_SESSION['user_id']) {
            flash('booking_msg', 'Access denied or invalid booking ID.', 'alert alert-danger');
            redirect('bookings/my_bookings');
        }

        // Allow cancellation only if booking status is 'pending'
        if ($booking['status'] !== 'pending') {
            flash('booking_msg', 'Only pending booking requests can be cancelled.', 'alert alert-warning');
            redirect('bookings/my_bookings');
        }

        if ($this->bookingModel->updateBookingStatus($id, 'cancelled')) {
            flash('booking_msg', 'Your booking request has been successfully cancelled.');
        } else {
            flash('booking_msg', 'Something went wrong. Booking could not be cancelled.', 'alert alert-danger');
        }

        redirect('bookings/my_bookings');
    }
}
