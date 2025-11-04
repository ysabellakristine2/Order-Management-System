<?php
require_once 'Database.php';

class Product extends Database {

    /* adds product */
    public function addProduct(array $data): bool {
        return $this->create('products', $data);
    }

    /*get all product with info*/
    public function getAllProducts(): array {
        $sql = "
            SELECT p.*, u.username AS added_by_name
            FROM products p
            JOIN users u ON p.added_by = u.user_id
            ORDER BY p.date_added DESC
        ";
        return $this->customQuery($sql);
    }

    /* Get product by ID */
    public function getById(int $id): ?array {
        $sql = "SELECT * FROM products WHERE product_id = ?";
        $result = $this->executeQuerySingle($sql, [$id]);
        return $result ?: null;
    }

    /*Update product info*/
    public function updateProduct(int $id, array $data): bool {
        $condition = "product_id = :id";
        $data['id'] = $id;
        return $this->update('products', $data, $condition);
    }

    /* Delete a product */
    public function deleteProduct(int $id): bool {
        return $this->delete('products', "product_id = $id");
    }
}
?>
