<?php
require_once __DIR__ . '/../../tcpdf/tcpdf.php';
class Order {
    private $conn;
    private $table_orders = "orders";
    private $table_order_items = "order_items";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create a new order
    public function createOrder($user_id) {
        $query = "INSERT INTO {$this->table_orders} (user_id) VALUES (:user_id)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    // Add item to order
    public function addItem($order_id, $product_id, $quantity) {
        $query = "INSERT INTO {$this->table_order_items} (order_id, product_id, quantity, date_added)
                  VALUES (:order_id, :product_id, :quantity, NOW())";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':order_id', $order_id);
        $stmt->bindParam(':product_id', $product_id);
        $stmt->bindParam(':quantity', $quantity);
        return $stmt->execute();
    }

    // Update total for an order
    public function updateOrderTotal($order_id) {
        $query = "UPDATE {$this->table_orders} o
                  SET o.total_amount = (
                      SELECT SUM(oi.quantity * p.price)
                      FROM order_items oi
                      JOIN products p ON oi.product_id = p.product_id
                      WHERE oi.order_id = o.order_id
                  )
                  WHERE o.order_id = :order_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':order_id', $order_id);
        return $stmt->execute();
    }

    public function getAllOrders() {
    $query = "
        SELECT o.order_id, o.total_amount, o.date_added, u.username AS cashier
        FROM orders o
        JOIN users u ON o.cashier_id = u.id
        ORDER BY o.order_id DESC
    ";
    $stmt = $this->conn->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
    public function getOrderItems($order_id) {
    $query = "
        SELECT 
            p.name, p.image_path, oi.quantity, oi.price, oi.subtotal
        FROM order_items oi
        JOIN products p ON oi.product_id = p.product_id
        WHERE oi.order_id = ?
    ";
    $stmt = $this->conn->prepare($query);
    $stmt->execute([$order_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}   
    //Insert Order
    public function insertOrder($cashierId, $items, $total) {
    $stmt = $this->conn->prepare("
        INSERT INTO orders (items, total_amount, cashier_id)
        VALUES (:items, :total, :cashier_id)
    ");
    $stmt->execute([
        ':items' => $items,
        ':total' => $total,
        ':cashier_id' => $cashierId
    ]);
}


    // Get all transactions (for report table)
    public function getTransactions($start_date = null, $end_date = null) {
        $query = "SELECT 
                    o.order_id,
                    u.username AS cashier,
                    o.total_amount,
                    o.date_added
                  FROM orders o
                  JOIN users u ON o.user_id = u.user_id";

        if ($start_date && $end_date) {
            $query .= " WHERE o.date_added BETWEEN :start_date AND :end_date";
        }

        $query .= " ORDER BY o.date_added DESC";
        $stmt = $this->conn->prepare($query);

        if ($start_date && $end_date) {
            $stmt->bindParam(':start_date', $start_date);
            $stmt->bindParam(':end_date', $end_date);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get total sales in PHP // SCRAPPED
    public function getTotalSales($start_date = null, $end_date = null) {
        $query = "SELECT SUM(total_amount) AS total_sales FROM {$this->table_orders}";
        if ($start_date && $end_date) {
            $query .= " WHERE date_added BETWEEN :start_date AND :end_date";
        }
        $stmt = $this->conn->prepare($query);
        if ($start_date && $end_date) {
            $stmt->bindParam(':start_date', $start_date);
            $stmt->bindParam(':end_date', $end_date);
        }
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total_sales'] ?? 0;
    }

    // Generate PDF Report of Transactions //SCRAPPED
    public function generatePDFReport($start_date = null, $end_date = null) {
        $transactions = $this->getTransactions($start_date, $end_date);
        $totalSales = $this->getTotalSales($start_date, $end_date);

        // Initialize PDF
        $pdf = new TCPDF();
        $pdf->SetCreator('POS System');
        $pdf->SetAuthor('POS Report Module');
        $pdf->SetTitle('Sales Report');
        $pdf->SetHeaderData('', 0, 'Sales Report', "Generated on: " . date('Y-m-d H:i:s'));
        $pdf->setHeaderFont(Array('helvetica', '', 12));
        $pdf->setFooterFont(Array('helvetica', '', 10));
        $pdf->AddPage();

        // Report Header
        $pdf->SetFont('helvetica', 'B', 14);
        $pdf->Cell(0, 10, 'Transaction History', 0, 1, 'C');
        if ($start_date && $end_date) {
            $pdf->SetFont('helvetica', '', 11);
            $pdf->Cell(0, 8, "Date Range: $start_date to $end_date", 0, 1, 'C');
        }
        $pdf->Ln(5);

        // Table Header
        $pdf->SetFont('helvetica', 'B', 11);
        $pdf->Cell(30, 8, 'Order ID', 1);
        $pdf->Cell(60, 8, 'Cashier', 1);
        $pdf->Cell(50, 8, 'Date', 1);
        $pdf->Cell(40, 8, 'Total (₱)', 1);
        $pdf->Ln();

        // Table Data
        $pdf->SetFont('helvetica', '', 10);
        foreach ($transactions as $row) {
            $pdf->Cell(30, 8, $row['order_id'], 1);
            $pdf->Cell(60, 8, $row['cashier'], 1);
            $pdf->Cell(50, 8, $row['date_added'], 1);
            $pdf->Cell(40, 8, number_format($row['total_amount'], 2), 1, 1, 'R');
        }

        // Total Row
        $pdf->SetFont('helvetica', 'B', 11);
        $pdf->Cell(140, 8, 'TOTAL SALES', 1);
        $pdf->Cell(40, 8, '₱' . number_format($totalSales, 2), 1, 1, 'R');

        // Output PDF
        $pdf->Output('sales_report.pdf', 'I'); // 'I' = inline view, 'D' = force download
    }
}
?>
