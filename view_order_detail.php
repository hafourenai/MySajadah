<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Koneksi database langsung
$host = "localhost";
$username = "root";
$password = "";
$database = "mysajadah";
$port = 8111;

$conn = new mysqli($host, $username, $password, $database, $port);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil ID dari URL
$orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($orderId <= 0) {
    die("ID pesanan tidak valid. Silakan kembali ke <a href='view_orders.php'>daftar pesanan</a>");
}

// Query
$sql = "SELECT * FROM orders WHERE id = $orderId";
$result = $conn->query($sql);

if (!$result) {
    die("Error query: " . $conn->error);
}

if ($result->num_rows == 0) {
    die("Pesanan tidak ditemukan. Kembali ke <a href='view_orders.php'>daftar pesanan</a>");
}

$order = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: linear-gradient(rgba(26, 51, 42, 0.5), rgba(26, 51, 42, 0.5)), url('bg.jpg') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            padding: 40px 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
        }
        h1 {
            color: var(--primary-color);
            margin-bottom: 30px;
            text-align: center;
        }
        .btn-back {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 24px;
            background: white;
            color: var(--primary-color);
            text-decoration: none;
            border-radius: 50px;
            border: 1px solid var(--primary-color);
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-back:hover {
            background: var(--primary-color);
            color: white;
        }
        .info-box {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #eee;
        }
        .info-row {
            padding: 10px 0;
            border-bottom: 1px solid #ddd;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-label {
            font-weight: 600;
            color: #555;
            margin-bottom: 5px;
        }
        .info-value {
            color: #333;
        }
        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-processing { background: #d1ecf1; color: #0c5460; }
        .status-completed { background: #d4edda; color: #155724; }
        .status-cancelled { background: #f8d7da; color: #721c24; }
        .total {
            font-size: 24px;
            font-weight: bold;
            color: var(--primary-color);
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="view_orders.php" class="btn-back">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        
        <h1><i class="fas fa-receipt"></i> Detail Pesanan</h1>
        
        <div class="info-box">
            <h3 style="margin-bottom: 15px; color: #333;">Informasi Pesanan</h3>
            <div class="info-row">
                <div class="info-label">Nomor Pesanan:</div>
                <div class="info-value"><strong><?php echo htmlspecialchars($order['order_number']); ?></strong></div>
            </div>
            <div class="info-row">
                <div class="info-label">Tanggal:</div>
                <div class="info-value"><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?> WIB</div>
            </div>
            <div class="info-row">
                <div class="info-label">Status:</div>
                <div class="info-value">
                    <span class="status status-<?php echo $order['status']; ?>">
                        <?php echo $order['status']; ?>
                    </span>
                </div>
            </div>
        </div>
        
        <div class="info-box">
            <h3 style="margin-bottom: 15px; color: #333;">Data Pelanggan</h3>
            <div class="info-row">
                <div class="info-label">Nama:</div>
                <div class="info-value"><?php echo htmlspecialchars($order['customer_name']); ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">Email:</div>
                <div class="info-value"><?php echo htmlspecialchars($order['customer_email']); ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">Telepon:</div>
                <div class="info-value"><?php echo htmlspecialchars($order['customer_phone']); ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">Alamat:</div>
                <div class="info-value"><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></div>
            </div>
        </div>
        
        <div class="info-box">
            <h3 style="margin-bottom: 15px; color: #333;">Pembayaran</h3>
            <div class="info-row">
                <div class="info-label">Metode:</div>
                <div class="info-value"><?php echo htmlspecialchars($order['payment_method']); ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">Total:</div>
                <div class="info-value">
                    <span class="total">Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></span>
                </div>
            </div>
        </div>
    </div>
        x
    <?php $conn->close(); ?>
</body>
</html>
