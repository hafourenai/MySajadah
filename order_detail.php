<?php
// order_detail.php
require_once 'config.php';

$orderId = $_GET['id'] ?? 0;

if (!$orderId) {
    header('Location: view_orders.php');
    exit;
}

$conn = getDBConnection();

// Ambil data order
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->bind_param("i", $orderId);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();

if (!$order) {
    header('Location: view_orders.php');
    exit;
}

// Ambil order items
$stmtItems = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmtItems->bind_param("i", $orderId);
$stmtItems->execute();
$itemsResult = $stmtItems->get_result();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan <?= htmlspecialchars($order['order_number']) ?> - MySajadah</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
            padding: 2rem;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .back-btn {
            display: inline-block;
            margin-bottom: 1.5rem;
            padding: 0.75rem 1.5rem;
            background: #4ECDC4;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .back-btn:hover {
            background: #3db5ad;
        }

        h1 {
            color: #2C3E50;
            margin-bottom: 0.5rem;
        }

        .order-number {
            color: #FF6B6B;
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 2rem;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .info-box {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
        }

        .info-box h3 {
            color: #2C3E50;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-box h3 i {
            color: #FF6B6B;
        }

        .info-box p {
            margin-bottom: 0.5rem;
            line-height: 1.6;
        }

        .info-label {
            font-weight: 600;
            color: #555;
        }

        .items-section {
            margin-top: 2rem;
        }

        .items-section h3 {
            color: #2C3E50;
            margin-bottom: 1rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #2C3E50;
            color: white;
        }

        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .total-section {
            margin-top: 2rem;
            text-align: right;
        }

        .total-amount {
            font-size: 1.5rem;
            font-weight: bold;
            color: #FF6B6B;
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            display: inline-block;
            margin-top: 1rem;
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-weight: 600;
            display: inline-block;
        }

        .status-pending {
            background: #FFF3CD;
            color: #856404;
        }

        .print-btn {
            background: #28a745;
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 2rem;
        }

        .print-btn:hover {
            background: #218838;
        }

        @media print {
            .back-btn, .print-btn {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="view_orders.php" class="back-btn">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Pesanan
        </a>

        <h1>Detail Pesanan</h1>
        <div class="order-number">
            <i class="fas fa-receipt"></i> <?= htmlspecialchars($order['order_number']) ?>
        </div>

        <div class="info-grid">
            <div class="info-box">
                <h3><i class="fas fa-user"></i> Informasi Customer</h3>
                <p><span class="info-label">Nama:</span> <?= htmlspecialchars($order['customer_name']) ?></p>
                <p><span class="info-label">Email:</span> <?= htmlspecialchars($order['customer_email']) ?></p>
                <p><span class="info-label">Telepon:</span> <?= htmlspecialchars($order['customer_phone']) ?></p>
            </div>

            <div class="info-box">
                <h3><i class="fas fa-map-marker-alt"></i> Alamat Pengiriman</h3>
                <p><?= nl2br(htmlspecialchars($order['shipping_address'])) ?></p>
            </div>
        </div>

        <div class="info-grid">
            <div class="info-box">
                <h3><i class="fas fa-credit-card"></i> Informasi Pembayaran</h3>
                <p><span class="info-label">Metode:</span> <?= strtoupper(htmlspecialchars($order['payment_method'])) ?></p>
                <p><span class="info-label">Status:</span> 
                    <span class="status-badge status-<?= $order['status'] ?>">
                        <?= ucfirst($order['status']) ?>
                    </span>
                </p>
            </div>

            <div class="info-box">
                <h3><i class="fas fa-calendar"></i> Tanggal & Waktu</h3>
                <p><span class="info-label">Dibuat:</span> <?= date('d F Y, H:i', strtotime($order['created_at'])) ?> WIB</p>
                <p><span class="info-label">Terakhir Update:</span> <?= date('d F Y, H:i', strtotime($order['updated_at'])) ?> WIB</p>
            </div>
        </div>

        <div class="items-section">
            <h3><i class="fas fa-shopping-cart"></i> Produk yang Dipesan</h3>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while ($item = $itemsResult->fetch_assoc()): 
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($item['product_name']) ?></td>
                        <td>Rp <?= number_format($item['product_price'], 0, ',', '.') ?></td>
                        <td><?= $item['quantity'] ?></td>
                        <td><strong>Rp <?= number_format($item['product_price'] * $item['quantity'], 0, ',', '.') ?></strong></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="total-section">
            <p><strong>Total Pembayaran:</strong></p>
            <div class="total-amount">
                Rp <?= number_format($order['total_amount'], 0, ',', '.') ?>
            </div>
        </div>

        <button class="print-btn" onclick="window.print()">
            <i class="fas fa-print"></i> Cetak Pesanan
        </button>
    </div>
</body>
</html>
<?php 
$stmt->close();
$stmtItems->close();
$conn->close(); 
?>