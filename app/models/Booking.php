<?php
/**
 * Booking Model
 */
class Booking {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    /**
     * Check if equipment is available for a given date range
     * Overlapping booking check logic: (start_date <= :end_date) AND (end_date >= :start_date)
     * and status is not cancelled, rejected, or returned
     */
    public function checkAvailability($equipmentId, $startDate, $endDate, $requestedQty = 1) {
        // Get number of active (non-maintenance) items
        $this->db->query('SELECT COUNT(*) as count FROM equipment_items WHERE equipment_id = :equipment_id AND status != "maintenance"');
        $this->db->bind(':equipment_id', $equipmentId);
        $row = $this->db->single();
        $activeCount = (int)($row['count'] ?? 0);

        // Get count of overlapping booked items
        $this->db->query('SELECT SUM(quantity) as rented_count FROM bookings 
                          WHERE equipment_id = :equipment_id 
                          AND status IN ("pending", "approved", "rented")
                          AND (start_date <= :end_date AND end_date >= :start_date)');
        
        $this->db->bind(':equipment_id', $equipmentId);
        $this->db->bind(':start_date', $startDate);
        $this->db->bind(':end_date', $endDate);

        $rowOverlap = $this->db->single();
        $rentedCount = (int)($rowOverlap['rented_count'] ?? 0);

        $available = $activeCount - $rentedCount;
        return $requestedQty <= $available;
    }

    /**
     * Create new booking
     */
    public function createBooking($data) {
        $this->db->query('INSERT INTO bookings (user_id, equipment_id, quantity, start_date, end_date, total_price, status, payment_status) VALUES (:user_id, :equipment_id, :quantity, :start_date, :end_date, :total_price, "pending", "pending")');
        
        $this->db->bind(':user_id', $data['user_id']);
        $this->db->bind(':equipment_id', $data['equipment_id']);
        $this->db->bind(':quantity', $data['quantity'] ?? 1);
        $this->db->bind(':start_date', $data['start_date']);
        $this->db->bind(':end_date', $data['end_date']);
        $this->db->bind(':total_price', $data['total_price']);

        if ($this->db->execute()) {
            return $this->db->lastInsertId();
        } else {
            return false;
        }
    }

    /**
     * Get bookings made by a specific customer
     */
    public function getBookingsByUser($userId) {
        $this->db->query('SELECT b.*, e.name as equipment_name, e.image_path, e.category,
                          COALESCE((SELECT SUM(amount) FROM payments WHERE booking_id = b.id), 0.00) as paid_amount,
                          (SELECT GROUP_CONCAT(DISTINCT payment_method SEPARATOR ", ") FROM payments WHERE booking_id = b.id) as payment_methods,
                          (SELECT status FROM reopen_requests WHERE booking_id = b.id ORDER BY created_at DESC LIMIT 1) as reopen_status
                          FROM bookings b 
                          JOIN equipment e ON b.equipment_id = e.id 
                          WHERE b.user_id = :user_id 
                          ORDER BY b.created_at DESC');
        $this->db->bind(':user_id', $userId);
        return $this->db->resultSet();
    }

    /**
     * Get all bookings (Admin view)
     */
    public function getAllBookings($status = '', $startDate = '', $endDate = '') {
        $sql = 'SELECT b.*, e.name as equipment_name, u.name as customer_name, u.email as customer_email,
                COALESCE((SELECT SUM(amount) FROM payments WHERE booking_id = b.id), 0.00) as paid_amount,
                (SELECT GROUP_CONCAT(DISTINCT payment_method SEPARATOR ", ") FROM payments WHERE booking_id = b.id) as payment_methods,
                (SELECT status FROM reopen_requests WHERE booking_id = b.id ORDER BY created_at DESC LIMIT 1) as reopen_status
                FROM bookings b 
                JOIN equipment e ON b.equipment_id = e.id 
                JOIN users u ON b.user_id = u.id WHERE 1=1';
        
        $params = [];
        if (!empty($status)) {
            $sql .= ' AND b.status = :status';
            $params[':status'] = $status;
        }

        if (!empty($startDate)) {
            $sql .= ' AND b.start_date >= :start_date';
            $params[':start_date'] = $startDate;
        }

        if (!empty($endDate)) {
            $sql .= ' AND b.end_date <= :end_date';
            $params[':end_date'] = $endDate;
        }
        
        $sql .= ' ORDER BY b.created_at DESC';

        $this->db->query($sql);

        foreach ($params as $key => $val) {
            $this->db->bind($key, $val);
        }

        return $this->db->resultSet();
    }

    /**
     * Get specific booking details
     */
    public function getBookingById($id) {
        $this->db->query('SELECT b.*, e.name as equipment_name, e.rental_rate, u.name as customer_name, u.email as customer_email, u.phone as customer_phone,
                          COALESCE((SELECT SUM(amount) FROM payments WHERE booking_id = b.id), 0.00) as paid_amount,
                          (SELECT GROUP_CONCAT(DISTINCT payment_method SEPARATOR ", ") FROM payments WHERE booking_id = b.id) as payment_methods,
                          (SELECT status FROM reopen_requests WHERE booking_id = b.id ORDER BY created_at DESC LIMIT 1) as reopen_status
                          FROM bookings b 
                          JOIN equipment e ON b.equipment_id = e.id 
                          JOIN users u ON b.user_id = u.id 
                          WHERE b.id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    /**
     * Update booking status and handle equipment items state locks
     */
    public function updateBookingStatus($id, $status) {
        $booking = $this->getBookingById($id);
        if (!$booking) return false;

        $oldStatus = $booking['status'];
        if ($oldStatus === $status) return true;

        $this->db->query('UPDATE bookings SET status = :status WHERE id = :id');
        $this->db->bind(':id', $id);
        $this->db->bind(':status', $status);
        $updated = $this->db->execute();

        if ($updated) {
            // Locking items when renting out
            if ($status === 'rented' && $oldStatus !== 'rented') {
                $this->db->query('SELECT id FROM equipment_items WHERE equipment_id = :equipment_id AND status = "available" LIMIT :limit');
                $this->db->bind(':equipment_id', $booking['equipment_id']);
                $this->db->bind(':limit', (int)$booking['quantity']);
                $availItems = $this->db->resultSet();

                foreach ($availItems as $item) {
                    $this->db->query('UPDATE equipment_items SET status = "rented" WHERE id = :id');
                    $this->db->bind(':id', $item['id']);
                    $this->db->execute();

                    $this->db->query('INSERT INTO booking_items (booking_id, equipment_item_id) VALUES (:booking_id, :equipment_item_id)');
                    $this->db->bind(':booking_id', $id);
                    $this->db->bind(':equipment_item_id', $item['id']);
                    $this->db->execute();
                }
            }

            // Releasing items when returned/cancelled/rejected
            if ($oldStatus === 'rented' && in_array($status, ['returned', 'cancelled', 'rejected'])) {
                $this->db->query('SELECT equipment_item_id FROM booking_items WHERE booking_id = :booking_id');
                $this->db->bind(':booking_id', $id);
                $allocated = $this->db->resultSet();

                foreach ($allocated as $row) {
                    $itemStatus = 'available';
                    if ($booking['extra_charges_reason'] === 'damaging' || $booking['extra_charges_reason'] === 'stolen') {
                        $itemStatus = 'maintenance';
                    }
                    
                    $this->db->query('UPDATE equipment_items SET status = :status WHERE id = :id');
                    $this->db->bind(':id', $row['equipment_item_id']);
                    $this->db->bind(':status', $itemStatus);
                    $this->db->execute();
                }

                $this->db->query('DELETE FROM booking_items WHERE booking_id = :booking_id');
                $this->db->bind(':booking_id', $id);
                $this->db->execute();
            }

            return true;
        }
        return false;
    }

    /**
     * Update payment status
     */
    public function updatePaymentStatus($id, $paymentStatus) {
        $this->db->query('UPDATE bookings SET payment_status = :payment_status WHERE id = :id');
        $this->db->bind(':id', $id);
        $this->db->bind(':payment_status', $paymentStatus);
        return $this->db->execute();
    }

    /**
     * Record payment (Cash/Card/Transfer) - prevents paying more than remaining amount
     */
    public function recordPayment($bookingId, $amount, $paymentMethod) {
        $booking = $this->getBookingById($bookingId);
        if (!$booking) return false;

        $totalOwed = (float)$booking['total_price'] + (float)$booking['extra_charges'];
        $paidAmount = (float)$booking['paid_amount'];
        $remaining = $totalOwed - $paidAmount;

        if ($amount > ($remaining + 0.01)) {
            return false;
        }

        $this->db->query('INSERT INTO payments (booking_id, amount, payment_method) VALUES (:booking_id, :amount, :payment_method)');
        $this->db->bind(':booking_id', $bookingId);
        $this->db->bind(':amount', $amount);
        $this->db->bind(':payment_method', $paymentMethod);

        if ($this->db->execute()) {
            $newPaid = $paidAmount + $amount;
            $newStatus = 'pending';
            if ($newPaid >= ($totalOwed - 0.01)) {
                $newStatus = 'paid';
            } elseif ($newPaid > 0.01) {
                $newStatus = 'partial';
            }

            return $this->updatePaymentStatus($bookingId, $newStatus);
        }
        return false;
    }

    /**
     * Apply admin action fines / extra charges
     */
    public function updateExtraCharges($id, $amount, $reason, $notes) {
        $this->db->query('UPDATE bookings SET extra_charges = :extra_charges, extra_charges_reason = :reason, extra_charges_notes = :notes WHERE id = :id');
        $this->db->bind(':id', $id);
        $this->db->bind(':extra_charges', $amount);
        $this->db->bind(':reason', $reason);
        $this->db->bind(':notes', $notes);
        
        if ($this->db->execute()) {
            $booking = $this->getBookingById($id);
            $totalOwed = (float)$booking['total_price'] + (float)$booking['extra_charges'];
            $paidAmount = (float)$booking['paid_amount'];

            $newStatus = 'pending';
            if ($paidAmount >= ($totalOwed - 0.01) && $totalOwed > 0) {
                $newStatus = 'paid';
            } elseif ($paidAmount > 0.01) {
                $newStatus = 'partial';
            }
            $this->updatePaymentStatus($id, $newStatus);
            return true;
        }
        return false;
    }

    /**
     * Get recent bookings for dashboard
     */
    public function getRecentBookings($limit = 5) {
        $this->db->query('SELECT b.*, e.name as equipment_name, u.name as customer_name 
                          FROM bookings b 
                          JOIN equipment e ON b.equipment_id = e.id 
                          JOIN users u ON b.user_id = u.id 
                          ORDER BY b.created_at DESC LIMIT :limit');
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }

    /**
     * Get financial statistics
     */
    public function getFinanceStats() {
        $this->db->query('SELECT SUM(amount) as total_revenue FROM payments');
        $row = $this->db->single();
        $totalRevenue = $row['total_revenue'] ?? 0;

        $this->db->query('SELECT COUNT(*) as pending_count FROM bookings WHERE payment_status != "paid" AND status != "cancelled" AND status != "rejected"');
        $rowPending = $this->db->single();
        $pendingPayments = $rowPending['pending_count'] ?? 0;

        $this->db->query('SELECT COUNT(*) as active_count FROM bookings WHERE status IN ("approved", "rented")');
        $rowActive = $this->db->single();
        $activeRentals = $rowActive['active_count'] ?? 0;

        $this->db->query('SELECT COUNT(*) as pending_approvals FROM bookings WHERE status = "pending"');
        $rowPendingApp = $this->db->single();
        $pendingApprovals = $rowPendingApp['pending_approvals'] ?? 0;

        return [
            'total_revenue' => $totalRevenue,
            'pending_payments' => $pendingPayments,
            'active_rentals' => $activeRentals,
            'pending_approvals' => $pendingApprovals
        ];
    }

    /**
     * Get revenue grouped by month for chart plotting
     */
    public function getMonthlyRevenue() {
        $this->db->query('SELECT DATE_FORMAT(payment_date, "%b %Y") as month_name, SUM(amount) as revenue 
                          FROM payments 
                          GROUP BY YEAR(payment_date), MONTH(payment_date) 
                          ORDER BY YEAR(payment_date) ASC, MONTH(payment_date) ASC 
                          LIMIT 12');
        return $this->db->resultSet();
    }

    /**
     * Get volume of rentals by categories for chart plotting
     */
    public function getCategoryUtilization() {
        $this->db->query('SELECT e.category, COUNT(b.id) as booking_count 
                          FROM bookings b 
                          JOIN equipment e ON b.equipment_id = e.id 
                          GROUP BY e.category');
        return $this->db->resultSet();
    }

    /**
     * Close booking case completely
     */
    public function closeBookingCase($id) {
        $this->db->query('UPDATE bookings SET is_closed = 1 WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    /**
     * Submit request to reopen closed booking details edit process
     */
    public function submitReopenRequest($bookingId, $reason) {
        // First check if there's already a pending request for this booking
        $this->db->query('SELECT id FROM reopen_requests WHERE booking_id = :booking_id AND status = "pending"');
        $this->db->bind(':booking_id', $bookingId);
        if ($this->db->single()) {
            return true; // Already exists
        }

        $this->db->query('INSERT INTO reopen_requests (booking_id, reason, status) VALUES (:booking_id, :reason, "pending")');
        $this->db->bind(':booking_id', $bookingId);
        $this->db->bind(':reason', $reason);
        return $this->db->execute();
    }

    /**
     * Fetch all reopen requests for Super Admin review
     */
    public function getReopenRequests() {
        $this->db->query('SELECT r.*, b.total_price, b.start_date, b.end_date, b.quantity, b.extra_charges, b.extra_charges_reason, b.extra_charges_notes, b.is_closed,
                          e.name as equipment_name, u.name as customer_name, u.email as customer_email 
                          FROM reopen_requests r
                          JOIN bookings b ON r.booking_id = b.id
                          JOIN equipment e ON b.equipment_id = e.id
                          JOIN users u ON b.user_id = u.id
                          ORDER BY r.created_at DESC');
        return $this->db->resultSet();
    }

    /**
     * Approve or reject booking reopen requests
     */
    public function processReopenRequest($requestId, $action) {
        $this->db->query('SELECT * FROM reopen_requests WHERE id = :id');
        $this->db->bind(':id', $requestId);
        $request = $this->db->single();
        if (!$request) return false;

        $status = ($action === 'approve') ? 'approved' : 'rejected';
        
        $this->db->query('UPDATE reopen_requests SET status = :status WHERE id = :id');
        $this->db->bind(':id', $requestId);
        $this->db->bind(':status', $status);
        $processed = $this->db->execute();

        if ($processed && $action === 'approve') {
            $this->db->query('UPDATE bookings SET is_closed = 0 WHERE id = :id');
            $this->db->bind(':id', $request['booking_id']);
            $this->db->execute();
        }

        return $processed;
    }
}
