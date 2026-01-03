<?php

class BarangModel  {
    private $table = 'product';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getBarang($limit = null, $offset = 0, $search = '') {
        $query = "SELECT p.*, c.category_name, s.size_name, col.color_name
                  FROM {$this->table} p
                  LEFT JOIN category c ON p.category_id = c.category_id
                  LEFT JOIN size s ON p.size_id = s.size_id
                  LEFT JOIN color col ON p.color_id = col.color_id";
        $whereClause = '';
        if (!empty($search)) {
            $whereClause = " WHERE p.product_code LIKE :search OR p.product_name LIKE :search OR c.category_name LIKE :search OR s.size_name LIKE :search OR col.color_name LIKE :search";
        }
        $query .= $whereClause;
        $query .= " ORDER BY p.product_id DESC";
        if ($limit !== null) {
            $query .= " LIMIT :limit OFFSET :offset";
        }
        $this->db->query($query);
        if (!empty($search)) {
            $this->db->bind(':search', '%' . $search . '%');
        }
        if ($limit !== null) {
            $this->db->bind(':limit', $limit, PDO::PARAM_INT);
            $this->db->bind(':offset', $offset, PDO::PARAM_INT);
        }
        return $this->db->resultSet();
    }

    public function getTotalBarang($search = '') {
        $query = "SELECT COUNT(*) as total FROM {$this->table} p
                  LEFT JOIN category c ON p.category_id = c.category_id
                  LEFT JOIN size s ON p.size_id = s.size_id
                  LEFT JOIN color col ON p.color_id = col.color_id";
        if (!empty($search)) {
            $query .= " WHERE p.product_code LIKE :search OR p.product_name LIKE :search OR c.category_name LIKE :search OR s.size_name LIKE :search OR col.color_name LIKE :search";
        }
        $this->db->query($query);
        if (!empty($search)) {
            $this->db->bind(':search', '%' . $search . '%');
        }
        $result = $this->db->single();
        return $result['total'];
    }

    public function tambahBarang($data){
        $query = "INSERT INTO {$this->table} (product_code, product_name, category_id, size_id, color_id, stock)
                  VALUES (:product_code, :product_name, :category_id, :size_id, :color_id, :stock)";
        $this->db->query($query);
        $this->db->bind(':product_code', $data['product_code']);
        $this->db->bind(':product_name', $data['product_name']);
        $this->db->bind(':category_id', $data['category_id']);
        $this->db->bind(':size_id', $data['size_id']);
        $this->db->bind(':color_id', $data['color_id']);
        $this->db->bind(':stock', 0);
        $this->db->execute();
        return $this->db->rowCount();
    }


public function tambahBarangMasuk($product_id, $quantity, $notes){
    $query = "INSERT INTO product_transaction (product_id, transaction_type, quantity, destination, notes, transaction_date)
              VALUES (:product_id, 'IN', :quantity, '', :notes, NOW())";
    $this->db->query($query);
    $this->db->bind(':product_id', $product_id);
    $this->db->bind(':quantity', $quantity);
    $this->db->bind(':notes', $notes);
    $this->db->execute();
    $this->updateStok($product_id, $quantity);
    return $this->db->rowCount();
}

public function updateStok($product_id, $quantity){
    $query = "UPDATE {$this->table}
              SET stock = stock + :quantity
              WHERE product_id = :product_id";
    $this->db->query($query);
    $this->db->bind(':quantity', $quantity);
    $this->db->bind(':product_id', $product_id);
    $this->db->execute();
    return $this->db->rowCount();
}

    public function ubahBarang($data) {
        $query = "UPDATE {$this->table}
                  SET product_code = :product_code, product_name = :product_name, category_id = :category_id,
                      size_id = :size_id, color_id = :color_id
                  WHERE product_id = :product_id";

        $this->db->query($query);
        $this->db->bind(':product_code', $data['product_code']);
        $this->db->bind(':product_name', $data['product_name']);
        $this->db->bind(':category_id', $data['category_id']);
        $this->db->bind(':size_id', $data['size_id']);
        $this->db->bind(':color_id', $data['color_id']);
        $this->db->bind(':product_id', $data['product_id']);

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function getCategories() {
        $this->db->query("SELECT * FROM category ORDER BY category_name");
        return $this->db->resultSet();
    }

    public function getSizes() {
        $this->db->query("SELECT * FROM size ORDER BY size_name");
        return $this->db->resultSet();
    }

    public function getColors() {
        $this->db->query("SELECT * FROM color ORDER BY color_name");
        return $this->db->resultSet();
    }

    // CRUD for Categories
    public function addCategory($name) {
        $this->db->query("INSERT INTO category (category_name) VALUES (:name)");
        $this->db->bind(':name', $name);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function updateCategory($id, $name) {
        $this->db->query("UPDATE category SET category_name = :name WHERE category_id = :id");
        $this->db->bind(':name', $name);
        $this->db->bind(':id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function deleteCategory($id) {
        $this->db->query("DELETE FROM category WHERE category_id = :id");
        $this->db->bind(':id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function getCategoryById($id) {
        $this->db->query("SELECT * FROM category WHERE category_id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // CRUD for Sizes
    public function addSize($name) {
        $this->db->query("INSERT INTO size (size_name) VALUES (:name)");
        $this->db->bind(':name', $name);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function updateSize($id, $name) {
        $this->db->query("UPDATE size SET size_name = :name WHERE size_id = :id");
        $this->db->bind(':name', $name);
        $this->db->bind(':id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function deleteSize($id) {
        $this->db->query("DELETE FROM size WHERE size_id = :id");
        $this->db->bind(':id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function getSizeById($id) {
        $this->db->query("SELECT * FROM size WHERE size_id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // CRUD for Colors
    public function addColor($name) {
        $this->db->query("INSERT INTO color (color_name) VALUES (:name)");
        $this->db->bind(':name', $name);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function updateColor($id, $name) {
        $this->db->query("UPDATE color SET color_name = :name WHERE color_id = :id");
        $this->db->bind(':name', $name);
        $this->db->bind(':id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function deleteColor($id) {
        $this->db->query("DELETE FROM color WHERE color_id = :id");
        $this->db->bind(':id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function getColorById($id) {
        $this->db->query("SELECT * FROM color WHERE color_id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function hapusBarang($id) {
        $this->db->query("DELETE FROM {$this->table} WHERE product_id = :product_id");
        $this->db->bind(':product_id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function hapusBarangMasuk($id) {
        // Ambil data masuk untuk restore stok
        $this->db->query("SELECT product_id, quantity FROM product_transaction WHERE transaction_id = :id AND transaction_type = 'IN'");
        $this->db->bind(':id', $id);
        $data = $this->db->single();
        if ($data) {
            $this->updateStok($data['product_id'], -$data['quantity']);
            // Hapus record
            $this->db->query("DELETE FROM product_transaction WHERE transaction_id = :id");
            $this->db->bind(':id', $id);
            $this->db->execute();
            return $this->db->rowCount();
        }
        return 0;
    }

    public function hapusBarangKeluar($id) {
        // Ambil data keluar untuk restore stok
        $this->db->query("SELECT product_id, quantity FROM product_transaction WHERE transaction_id = :id AND transaction_type = 'OUT'");
        $this->db->bind(':id', $id);
        $data = $this->db->single();
        if ($data) {
            // Restore stok
            $this->updateStok($data['product_id'], $data['quantity']);
            // Hapus record
            $this->db->query("DELETE FROM product_transaction WHERE transaction_id = :id");
            $this->db->bind(':id', $id);
            $this->db->execute();
            return $this->db->rowCount();
        }
        return 0;
    }



    public function getBarangById($id) {
        $query = "SELECT p.*, c.category_name, s.size_name, col.color_name
                  FROM {$this->table} p
                  LEFT JOIN category c ON p.category_id = c.category_id
                  LEFT JOIN size s ON p.size_id = s.size_id
                  LEFT JOIN color col ON p.color_id = col.color_id
                  WHERE p.product_id = :id";
        $this->db->query($query);
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function getBarangMasuk() {
        $query = "SELECT pt.*, p.product_code, p.product_name
                  FROM product_transaction pt
                  JOIN product p ON pt.product_id = p.product_id
                  WHERE pt.transaction_type = 'IN'
                  ORDER BY pt.transaction_date DESC";
        $this->db->query($query);
        return $this->db->resultSet();
    }

    public function tambahBarangKeluar($product_id, $quantity, $destination, $notes){
        $query = "INSERT INTO product_transaction (product_id, transaction_type, quantity, destination, notes, transaction_date)
                  VALUES (:product_id, 'OUT', :quantity, :destination, :notes, NOW())";
        $this->db->query($query);
        $this->db->bind(':product_id', $product_id);
        $this->db->bind(':quantity', $quantity);
        $this->db->bind(':destination', $destination);
        $this->db->bind(':notes', $notes);
        $this->db->execute();
        $this->updateStok($product_id, -$quantity);
        return $this->db->rowCount();
    }

    public function getBarangKeluar() {
        $query = "SELECT pt.*, p.product_code, p.product_name
                  FROM product_transaction pt
                  JOIN product p ON pt.product_id = p.product_id
                  WHERE pt.transaction_type = 'OUT'
                  ORDER BY pt.transaction_date DESC";
        $this->db->query($query);
        return $this->db->resultSet();
    }

    // Dashboard statistics methods
    public function getTotalProducts() {
        $this->db->query("SELECT COUNT(*) as total FROM product");
        $result = $this->db->single();
        return $result['total'];
    }

    public function getTotalStock() {
        $this->db->query("SELECT SUM(stock) as total FROM product");
        $result = $this->db->single();
        return $result['total'] ?? 0;
    }

    public function getTotalInTransactions() {
        $this->db->query("SELECT SUM(quantity) as total FROM product_transaction WHERE transaction_type = 'IN'");
        $result = $this->db->single();
        return $result['total'] ?? 0;
    }

    public function getTotalOutTransactions() {
        $this->db->query("SELECT SUM(quantity) as total FROM product_transaction WHERE transaction_type = 'OUT'");
        $result = $this->db->single();
        return $result['total'] ?? 0;
    }

    public function getStockByCategory() {
        $this->db->query("
            SELECT c.category_name, SUM(p.stock) as total_stock
            FROM product p
            JOIN category c ON p.category_id = c.category_id
            GROUP BY c.category_id, c.category_name
            ORDER BY total_stock DESC
        ");
        return $this->db->resultSet();
    }

    public function getRecentTransactions($limit = 5) {
        $this->db->query("
            SELECT pt.*, p.product_code, p.product_name, c.category_name
            FROM product_transaction pt
            JOIN product p ON pt.product_id = p.product_id
            LEFT JOIN category c ON p.category_id = c.category_id
            ORDER BY pt.transaction_date DESC
            LIMIT :limit
        ");
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }

    public function getLowStockProducts($threshold = 10) {
        $this->db->query("
            SELECT p.product_code, p.product_name, p.stock, c.category_name
            FROM product p
            LEFT JOIN category c ON p.category_id = c.category_id
            WHERE p.stock <= :threshold
            ORDER BY p.stock ASC
        ");
        $this->db->bind(':threshold', $threshold);
        return $this->db->resultSet();
    }
}
