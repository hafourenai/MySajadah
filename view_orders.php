<?php

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.html");
    exit;
}
require_once 'config.php';


$sql = "SELECT * FROM orders ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pesanan - MySajadah</title>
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
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
        }
        /* Custom overrides if needed, but style.css handles most */
        h1 {
            color: var(--primary-color);
            margin-bottom: 30px;
            text-align: center;
            border-bottom: 2px solid var(--secondary-color);
            padding-bottom: 10px;
            display: inline-block;
        }
        .header-title { text-align: center; }
        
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
        /* Table Responsiveness */
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            margin-top: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap; /* Prevent wrapping causing weird heights */
        }
        th {
            background: var(--primary-color);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 500;
        }
        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            color: var(--text-color);
            vertical-align: middle;
        }
        tr:hover { background-color: #f8f9fa; }
        
        .status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-processing { background: #d1ecf1; color: #0c5460; }
        .status-completed { background: #d4edda; color: #155724; }
        .status-cancelled { background: #f8d7da; color: #721c24; }

        .btn-action {
            display: inline-block; /* Ensure margins work */
            padding: 8px 12px;
            border-radius: 8px;
            color: white;
            margin-right: 25px; /* Spacing */
            font-size: 0.9rem;
            text-decoration: none;
            transition: opacity 0.3s;
        }
        .btn-action:last-child { margin-right: 0; }
        
        .btn-view { background-color: var(--secondary-color); }
        .btn-delete { background-color: var(--danger-color); }
        .btn-view:hover { opacity: 0.9; }
        .btn-delete:hover { opacity: 0.9; }
        
        @media (max-width: 768px) {
            body { padding: 10px; }
            .container { padding: 15px; }
            th, td { padding: 10px; font-size: 0.9rem; }
            .btn-action { padding: 6px 10px; margin-right: 15px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="index.html" class="btn-back">
            <i class="fas fa-arrow-left"></i> Kembali ke Home
        </a>
        
        <div class="header-title">
            <h1><i class="fas fa-shopping-bag"></i> Daftar Pesanan</h1>
        </div>
        
        <?php if ($result && $result->num_rows > 0): ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th width="15%">No. Pesanan</th>
                            <th width="15%">Nama</th>
                            <th width="15%">Email</th>
                            <th width="12%">Telepon</th>
                            <th width="12%">Total</th>
                            <th width="10%">Status</th>
                            <th width="12%">Tanggal</th>
                            <th width="9%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['order_number']); ?></td>
                                <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['customer_email']); ?></td>
                                <td><?php echo htmlspecialchars($row['customer_phone']); ?></td>
                                <td><strong>Rp <?php echo number_format($row['total_amount'], 0, ',', '.'); ?></strong></td>
                                <td>
                                    <span class="status status-<?php echo $row['status']; ?>">
                                        <?php echo strtoupper($row['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></td>
                                <td>
                                    <a href="view_order_detail.php?id=<?php echo $row['id']; ?>" class="btn-action btn-view" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="delete_order.php?id=<?php echo $row['id']; ?>" class="btn-action btn-delete" onclick="return confirm('Yakin ingin menghapus pesanan ini?')" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="no-data">
                <i class="fas fa-inbox" style="font-size: 48px; margin-bottom: 20px; color: #ddd;"></i>
                <p style="font-size: 18px;">Belum ada pesanan</p>
            </div>
        <?php endif; ?>
        
        <?php $conn->close(); ?>
    </div>
</body>
</html>