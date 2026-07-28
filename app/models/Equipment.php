<?php
/**
 * Equipment Model
 */
class Equipment {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    /**
     * Get all equipment with optional search and category filters
     */
    public function getEquipment($search = '', $category = '', $onlyAvailable = false) {
        $sql = 'SELECT * FROM equipment WHERE 1=1';
        $params = [];

        if (!empty($search)) {
            $sql .= ' AND (name LIKE :search OR description LIKE :search)';
            $params[':search'] = '%' . $search . '%';
        }

        if (!empty($category)) {
            $sql .= ' AND category = :category';
            $params[':category'] = $category;
        }

        if ($onlyAvailable) {
            $sql .= ' AND status = "available"';
        }

        $sql .= ' ORDER BY created_at DESC';

        $this->db->query($sql);

        // Bind parameters dynamically
        foreach ($params as $param => $value) {
            $this->db->bind($param, $value);
        }

        return $this->db->resultSet();
    }

    /**
     * Get equipment details by ID
     */
    public function getEquipmentById($id) {
        $this->db->query('SELECT * FROM equipment WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    /**
     * Add new equipment (Admin function)
     */
    public function addEquipment($data) {
        $this->db->query('INSERT INTO equipment (name, description, category, rental_rate, status, image_path) VALUES (:name, :description, :category, :rental_rate, :status, :image_path)');
        
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':description', $data['description']);
        $this->db->bind(':category', $data['category']);
        $this->db->bind(':rental_rate', $data['rental_rate']);
        $this->db->bind(':status', $data['status']);
        $this->db->bind(':image_path', $data['image_path']);

        if ($this->db->execute()) {
            $eqId = $this->db->lastInsertId();
            $this->addEquipmentItem($eqId, 'available');
            return true;
        } else {
            return false;
        }
    }

    /**
     * Update equipment details (Admin function)
     */
    public function updateEquipment($data) {
        if (!empty($data['image_path'])) {
            $this->db->query('UPDATE equipment SET name = :name, description = :description, category = :category, rental_rate = :rental_rate, status = :status, image_path = :image_path WHERE id = :id');
            $this->db->bind(':image_path', $data['image_path']);
        } else {
            $this->db->query('UPDATE equipment SET name = :name, description = :description, category = :category, rental_rate = :rental_rate, status = :status WHERE id = :id');
        }

        $this->db->bind(':id', $data['id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':description', $data['description']);
        $this->db->bind(':category', $data['category']);
        $this->db->bind(':rental_rate', $data['rental_rate']);
        $this->db->bind(':status', $data['status']);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * Delete equipment from catalog (Admin function)
     */
    public function deleteEquipment($id) {
        $this->db->query('DELETE FROM equipment WHERE id = :id');
        $this->db->bind(':id', $id);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * Update status of equipment (e.g. available, rented, maintenance)
     */
    public function updateStatus($id, $status) {
        $this->db->query('UPDATE equipment SET status = :status WHERE id = :id');
        $this->db->bind(':id', $id);
        $this->db->bind(':status', $status);
        
        return $this->db->execute();
    }

    /**
     * Get unique category list
     */
    public function getCategories() {
        $this->db->query('SELECT DISTINCT category FROM equipment ORDER BY category ASC');
        $rows = $this->db->resultSet();
        
        $categories = [];
        foreach ($rows as $row) {
            $categories[] = $row['category'];
        }
        return $categories;
    }

    /**
     * Get counts for admin dashboard
     */
    public function getStatusCounts() {
        $this->db->query('SELECT status, COUNT(*) as count FROM equipment_items GROUP BY status');
        $rows = $this->db->resultSet();

        $counts = [
            'total' => 0,
            'available' => 0,
            'rented' => 0,
            'maintenance' => 0
        ];

        foreach ($rows as $row) {
            $counts[$row['status']] = (int)$row['count'];
            $counts['total'] += (int)$row['count'];
        }

        return $counts;
    }

    /**
     * Get items of equipment
     */
    public function getEquipmentItems($equipmentId) {
        $this->db->query('SELECT * FROM equipment_items WHERE equipment_id = :equipment_id ORDER BY id ASC');
        $this->db->bind(':equipment_id', $equipmentId);
        return $this->db->resultSet();
    }

    /**
     * Get equipment item by ID
     */
    public function getEquipmentItemById($id) {
        $this->db->query('SELECT * FROM equipment_items WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    /**
     * Add new equipment item
     */
    public function addEquipmentItem($equipmentId, $status = 'available') {
        $this->db->query('INSERT INTO equipment_items (equipment_id, status) VALUES (:equipment_id, :status)');
        $this->db->bind(':equipment_id', $equipmentId);
        $this->db->bind(':status', $status);
        return $this->db->execute();
    }

    /**
     * Delete equipment item
     */
    public function deleteEquipmentItem($itemId) {
        $this->db->query('DELETE FROM equipment_items WHERE id = :id');
        $this->db->bind(':id', $itemId);
        return $this->db->execute();
    }

    /**
     * Update equipment item status
     */
    public function updateEquipmentItemStatus($itemId, $status) {
        $this->db->query('UPDATE equipment_items SET status = :status WHERE id = :id');
        $this->db->bind(':id', $itemId);
        $this->db->bind(':status', $status);
        return $this->db->execute();
    }

    /**
     * Get item metrics for specific equipment
     */
    public function getEquipmentItemStats($equipmentId) {
        $this->db->query('SELECT 
                          COUNT(*) as total,
                          SUM(CASE WHEN status = "available" THEN 1 ELSE 0 END) as available,
                          SUM(CASE WHEN status = "rented" THEN 1 ELSE 0 END) as rented,
                          SUM(CASE WHEN status = "maintenance" THEN 1 ELSE 0 END) as maintenance
                          FROM equipment_items WHERE equipment_id = :equipment_id');
        $this->db->bind(':equipment_id', $equipmentId);
        $stats = $this->db->single();
        return [
            'total' => (int)($stats['total'] ?? 0),
            'available' => (int)($stats['available'] ?? 0),
            'rented' => (int)($stats['rented'] ?? 0),
            'maintenance' => (int)($stats['maintenance'] ?? 0)
        ];
    }
}
