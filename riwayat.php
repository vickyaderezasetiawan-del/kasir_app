<?php
// Cek apakah user sudah login
session_start();
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

// --- LOGIKA SERVER-SIDE ---
// Dalam aplikasi nyata, data ini akan diambil dari database MySQL.
// Untuk saat ini, kita menggunakan array PHP sebagai sumber data.

// Data riwayat transaksi (contoh data)
 $transactionHistory = [
    ['date' => '2023-06-15', 'time' => '09:15', 'id' => '#TRX001', 'customer' => 'Pelanggan Umum', 'total' => 15000, 'payment' => 'Cash', 'status' => 'Selesai'],
    ['date' => '2023-06-15', 'time' => '10:23', 'id' => '#TRX002', 'customer' => 'Pelanggan Umum', 'total' => 18000, 'payment' => 'Debit', 'status' => 'Selesai'],
    ['date' => '2023-06-15', 'time' => '11:05', 'id' => '#TRX003', 'customer' => 'Pelanggan Umum', 'total' => 15000, 'payment' => 'Cash', 'status' => 'Selesai'],
    ['date' => '2023-06-15', 'time' => '13:42', 'id' => '#TRX004', 'customer' => 'Pelanggan Umum', 'total' => 18000, 'payment' => 'E-Wallet', 'status' => 'Selesai'],
    ['date' => '2023-06-15', 'time' => '14:18', 'id' => '#TRX005', 'customer' => 'Pelanggan Umum', 'total' => 12000, 'payment' => 'Cash', 'status' => 'Selesai'],
    ['date' => '2023-06-14', 'time' => '08:45', 'id' => '#TRX006', 'customer' => 'Budi Santoso', 'total' => 75000, 'payment' => 'Cash', 'status' => 'Selesai'],
    ['date' => '2023-06-14', 'time' => '09:30', 'id' => '#TRX007', 'customer' => 'Siti Nurhaliza', 'total' => 45000, 'payment' => 'Debit', 'status' => 'Selesai'],
    ['date' => '2023-06-14', 'time' => '10:15', 'id' => '#TRX008', 'customer' => 'Ahmad Fauzi', 'total' => 95000, 'payment' => 'E-Wallet', 'status' => 'Selesai'],
    ['date' => '2023-06-14', 'time' => '11:20', 'id' => '#TRX009', 'customer' => 'Pelanggan Umum', 'total' => 35000, 'payment' => 'Cash', 'status' => 'Selesai'],
    ['date' => '2023-06-14', 'time' => '13:45', 'id' => '#TRX010', 'customer' => 'Rina Wijaya', 'total' => 65000, 'payment' => 'Debit', 'status' => 'Selesai'],
    ['date' => '2023-06-13', 'time' => '08:30', 'id' => '#TRX011', 'customer' => 'Pelanggan Umum', 'total' => 25000, 'payment' => 'Cash', 'status' => 'Selesai'],
    ['date' => '2023-06-13', 'time' => '09:15', 'id' => '#TRX012', 'customer' => 'Joko Prasetyo', 'total' => 85000, 'payment' => 'E-Wallet', 'status' => 'Selesai'],
    ['date' => '2023-06-13', 'time' => '10:30', 'id' => '#TRX013', 'customer' => 'Dewi Lestari', 'total' => 55000, 'payment' => 'Cash', 'status' => 'Selesai'],
    ['date' => '2023-06-13', 'time' => '11:45', 'id' => '#TRX014', 'customer' => 'Pelanggan Umum', 'total' => 40000, 'payment' => 'Debit', 'status' => 'Selesai'],
    ['date' => '2023-06-13', 'time' => '13:20', 'id' => '#TRX015', 'customer' => 'Hadi Saputra', 'total' => 70000, 'payment' => 'E-Wallet', 'status' => 'Selesai']
];

// Filter data berdasarkan parameter GET (jika ada)
 $filterDate = $_GET['filter_date'] ?? '';
 $filterCustomer = $_GET['filter_customer'] ?? '';

if (!empty($filterDate)) {
    $transactionHistory = array_filter($transactionHistory, function($transaction) use ($filterDate) {
        return strpos($transaction['date'], $filterDate) !== false;
    });
}

if (!empty($filterCustomer)) {
    $transactionHistory = array_filter($transactionHistory, function($transaction) use ($filterCustomer) {
        return strpos(strtolower($transaction['customer']), strtolower($filterCustomer)) !== false;
    });
}

// Hitung total transaksi dan pendapatan
 $totalTransactions = count($transactionHistory);
 $totalRevenue = array_sum(array_column($transactionHistory, 'total'));
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Kasir - Riwayat Transaksi</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    /* Light Mode Variables */
    :root {
        --primary-color: #4e73df;
        --secondary-color: #f8f9fc;
        --text-color: #5a5c69;
        --border-color: #e3e6f0;
        --card-bg: #ffffff;
        --card-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        --hover-shadow: 0 0.25rem 1.5rem 0 rgba(58, 59, 69, 0.2);
        --body-bg: #f8f9fc;
    }

    /* Dark Mode Variables */
    [data-theme="dark"] {
        --primary-color: #6f42c1;
        --secondary-color: #2c2c34;
        --text-color: #e7e7e8;
        --border-color: #4a4a52;
        --card-bg: #3a3a40;
        --card-shadow: 0 0.15rem 1.75rem 0 rgba(0, 0, 0, 0.3);
        --hover-shadow: 0 0.25rem 1.5rem 0 rgba(0, 0, 0, 0.4);
        --body-bg: #1a1a1d;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Inter', sans-serif;
    }

    body {
        background-color: var(--body-bg);
        color: var(--text-color);
        font-size: 14px;
        transition: background-color 0.3s, color 0.3s;
        /* Animated gradient background */
        background: linear-gradient(-45deg, #f8f9fc, #e3e6f0, #f8f9fc);
        background-size: 400% 400%;
        animation: gradientBG 15s ease infinite;
    }

    @keyframes gradientBG {
        0% {
            background-position: 0% 50%;
        }

        50% {
            background-position: 100% 50%;
        }

        100% {
            background-position: 0% 50%;
        }
    }

    .container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 20px;
    }

    header {
        background-color: var(--card-bg);
        box-shadow: var(--card-shadow);
        margin-bottom: 25px;
        position: sticky;
        top: 0;
        z-index: 1000;
        backdrop-filter: blur(10px);
    }

    nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 30px;
    }

    .logo {
        font-size: 22px;
        font-weight: 700;
        color: var(--primary-color);
        display: flex;
        align-items: center;
    }

    .logo i {
        margin-right: 12px;
        font-size: 24px;
    }

    .nav-controls {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .nav-links {
        display: flex;
        list-style: none;
    }

    .nav-links li {
        margin-left: 25px;
    }

    .nav-links a {
        color: var(--text-color);
        text-decoration: none;
        font-weight: 500;
        font-size: 15px;
        transition: color 0.3s;
        display: flex;
        align-items: center;
    }

    .nav-links a i {
        margin-right: 8px;
    }

    .nav-links a:hover,
    .nav-links a.active {
        color: var(--primary-color);
    }

    /* Dark Mode Toggle */
    .theme-switch-wrapper {
        display: flex;
        align-items: center;
    }

    .theme-switch {
        position: relative;
        display: inline-block;
        width: 60px;
        height: 30px;
    }

    .theme-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: .4s;
        border-radius: 34px;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 22px;
        width: 22px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
    }

    input:checked+.slider {
        background-color: var(--primary-color);
    }

    input:checked+.slider:before {
        transform: translateX(30px);
    }

    .page-title {
        margin-bottom: 25px;
        font-size: 28px;
        font-weight: 700;
        color: var(--text-color);
        display: flex;
        align-items: center;
    }

    .page-title i {
        margin-right: 15px;
        color: var(--primary-color);
    }

    /* Common Styles */
    .card {
        background-color: var(--card-bg);
        border-radius: 12px;
        box-shadow: var(--card-shadow);
        padding: 25px;
        margin-bottom: 25px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-8px);
        box-shadow: var(--hover-shadow);
    }

    .card-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 20px;
        color: var(--text-color);
        display: flex;
        align-items: center;
    }

    .card-title i {
        margin-right: 10px;
        color: var(--primary-color);
    }

    /* Stats Cards */
    .stats-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
        margin-bottom: 25px;
    }

    .stats-card {
        display: flex;
        align-items: center;
        padding: 20px;
        border-radius: 12px;
        background: linear-gradient(135deg, var(--primary-color), #6f42c1);
        color: white;
        transition: transform 0.3s ease;
    }

    .stats-card:hover {
        transform: scale(1.05);
    }

    .stats-icon {
        font-size: 36px;
        margin-right: 20px;
        opacity: 0.8;
    }

    .stats-info {
        flex: 1;
    }

    .stats-label {
        font-weight: 500;
        font-size: 14px;
        opacity: 0.8;
        margin-bottom: 5px;
    }

    .stats-value {
        font-size: 28px;
        font-weight: 700;
    }

    /* Filter Form */
    .filter-form {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 20px;
    }

    .form-group {
        flex: 1;
        min-width: 200px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
    }

    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 14px;
        transition: border-color 0.3s;
        background-color: var(--card-bg);
        color: var(--text-color);
    }

    .form-control:focus {
        border-color: var(--primary-color);
        outline: none;
        box-shadow: 0 0 0 3px rgba(78, 115, 223, 0.1);
    }

    .btn {
        display: inline-block;
        background-color: var(--primary-color);
        color: white;
        border: none;
        border-radius: 6px;
        padding: 12px 20px;
        font-weight: 500;
        cursor: pointer;
        transition: background-color 0.3s;
        font-size: 14px;
    }

    .btn:hover {
        background-color: #2e59d9;
    }

    .btn-secondary {
        background-color: #6c757d;
    }

    .btn-secondary:hover {
        background-color: #5a6268;
    }

    /* Table Styles */
    .table-container {
        overflow-x: auto;
    }

    .transaction-table {
        width: 100%;
        border-collapse: collapse;
    }

    .transaction-table th {
        text-align: left;
        padding: 15px 10px;
        border-bottom: 1px solid var(--border-color);
        font-weight: 600;
        color: var(--text-color);
        font-size: 15px;
        position: sticky;
        top: 0;
        background-color: var(--card-bg);
    }

    .transaction-table td {
        padding: 15px 10px;
        border-bottom: 1px solid var(--border-color);
        font-size: 15px;
    }

    .transaction-table tr:last-child td {
        border-bottom: none;
    }

    .transaction-table tbody tr:hover {
        background-color: var(--secondary-color);
    }

    .status-badge {
        display: inline-block;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 500;
    }

    .status-completed {
        background-color: #d4edda;
        color: #155724;
    }

    .status-pending {
        background-color: #fff3cd;
        color: #856404;
    }

    .status-cancelled {
        background-color: #f8d7da;
        color: #721c24;
    }

    .action-btn {
        background: none;
        border: none;
        color: var(--primary-color);
        cursor: pointer;
        font-size: 16px;
        margin-right: 10px;
        transition: color 0.3s;
    }

    .action-btn:hover {
        color: #2e59d9;
    }

    .user-info {
        display: flex;
        align-items: center;
        margin-right: 20px;
    }

    .user-avatar {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        background-color: var(--primary-color);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 10px;
    }

    .logout-btn {
        background: none;
        border: none;
        color: var(--text-color);
        cursor: pointer;
        font-size: 15px;
        display: flex;
        align-items: center;
        transition: color 0.3s;
    }

    .logout-btn:hover {
        color: var(--primary-color);
    }

    .logout-btn i {
        margin-left: 5px;
    }

    /* Pagination */
    .pagination {
        display: flex;
        justify-content: center;
        margin-top: 20px;
    }

    .pagination a {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        margin: 0 5px;
        border-radius: 6px;
        background-color: var(--card-bg);
        color: var(--text-color);
        text-decoration: none;
        transition: background-color 0.3s, color 0.3s;
    }

    .pagination a:hover,
    .pagination a.active {
        background-color: var(--primary-color);
        color: white;
    }

    /* Modal */
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 1000;
        justify-content: center;
        align-items: center;
    }

    .modal-content {
        background-color: var(--card-bg);
        border-radius: 12px;
        padding: 25px;
        width: 90%;
        max-width: 600px;
        max-height: 80vh;
        overflow-y: auto;
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .modal-title {
        font-size: 20px;
        font-weight: 600;
        color: var(--text-color);
    }

    .close-btn {
        background: none;
        border: none;
        font-size: 24px;
        color: var(--text-color);
        cursor: pointer;
    }

    .detail-row {
        display: flex;
        margin-bottom: 15px;
    }

    .detail-label {
        font-weight: 500;
        width: 150px;
    }

    .detail-value {
        flex: 1;
    }

    @media (max-width: 768px) {
        .stats-container {
            grid-template-columns: 1fr;
        }

        .filter-form {
            flex-direction: column;
        }

        .form-group {
            width: 100%;
        }

        .table-container {
            font-size: 12px;
        }

        .transaction-table th,
        .transaction-table td {
            padding: 10px 5px;
        }
    }
    </style>
</head>

<body>
    <header>
        <nav>
            <div class="logo">
                <i class="fas fa-cash-register"></i>
                Aplikasi Kasir
            </div>
            <div class="nav-controls">
                <div class="user-info">
                    <div class="user-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <span><?= $_SESSION['username'] ?? 'Admin' ?></span>
                </div>
                <a href="logout.php" class="logout-btn">
                    Logout <i class="fas fa-sign-out-alt"></i>
                </a>
                <ul class="nav-links">
                    <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="kasir.php"><i class="fas fa-shopping-cart"></i> Kasir</a></li>
                    <li><a href="stok_barang.php"><i class="fas fa-boxes"></i> Stok barang</a></li>
                    <li><a href="pelanggan.php"><i class="fas fa-users"></i> Pelanggan</a></li>
                    <li><a href="riwayat.php" class="active"><i class="fas fa-history"></i> Riwayat</a></li>
                    <li><a href="#"><i class="fas fa-cog"></i> Pengaturan</a></li>
                </ul>
                <div class="theme-switch-wrapper">
                    <label class="theme-switch" for="checkbox">
                        <input type="checkbox" id="checkbox" />
                        <span class="slider"></span>
                    </label>
                </div>
            </div>
        </nav>
    </header>

    <div class="container">
        <h1 class="page-title">
            <i class="fas fa-history"></i>
            Riwayat Transaksi
        </h1>

        <div class="stats-container">
            <div class="stats-card">
                <div class="stats-icon">
                    <i class="fas fa-receipt"></i>
                </div>
                <div class="stats-info">
                    <div class="stats-label">Total Transaksi</div>
                    <div class="stats-value"><?= $totalTransactions ?></div>
                </div>
            </div>
            <div class="stats-card">
                <div class="stats-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stats-info">
                    <div class="stats-label">Total Pendapatan</div>
                    <div class="stats-value">Rp <?= number_format($totalRevenue, 0, ',', '.') ?></div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-title">
                <i class="fas fa-filter"></i>
                Filter Transaksi
            </div>
            <form method="get" action="" class="filter-form">
                <div class="form-group">
                    <label for="filter_date">Tanggal</label>
                    <input type="date" id="filter_date" name="filter_date" class="form-control"
                        value="<?= $filterDate ?>">
                </div>
                <div class="form-group">
                    <label for="filter_customer">Pelanggan</label>
                    <input type="text" id="filter_customer" name="filter_customer" class="form-control"
                        placeholder="Cari nama pelanggan" value="<?= $filterCustomer ?>">
                </div>
                <div class="form-group" style="display: flex; align-items: flex-end;">
                    <button type="submit" class="btn">Terapkan Filter</button>
                    <a href="riwayat.php" class="btn btn-secondary" style="margin-left: 10px;">Reset</a>
                </div>
            </form>
        </div>

        <div class="card">
            <div class="card-title">
                <i class="fas fa-list"></i>
                Daftar Transaksi
            </div>
            <div class="table-container">
                <table class="transaction-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th>No. Transaksi</th>
                            <th>Pelanggan</th>
                            <th>Total</th>
                            <th>Pembayaran</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transactionHistory as $transaction): ?>
                        <tr>
                            <td><?= $transaction['date'] ?></td>
                            <td><?= $transaction['time'] ?></td>
                            <td><?= $transaction['id'] ?></td>
                            <td><?= $transaction['customer'] ?></td>
                            <td>Rp <?= number_format($transaction['total'], 0, ',', '.') ?></td>
                            <td><?= $transaction['payment'] ?></td>
                            <td>
                                <span class="status-badge status-completed"><?= $transaction['status'] ?></span>
                            </td>
                            <td>
                                <button class="action-btn view-detail" data-id="<?= $transaction['id'] ?>"
                                    title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="action-btn" title="Cetak">
                                    <i class="fas fa-print"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="pagination">
                <a href="#" class="active">1</a>
                <a href="#">2</a>
                <a href="#">3</a>
                <a href="#">4</a>
                <a href="#">5</a>
            </div>
        </div>
    </div>

    <!-- Modal Detail Transaksi -->
    <div id="detailModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Detail Transaksi</h2>
                <button class="close-btn">&times;</button>
            </div>
            <div class="modal-body">
                <div class="detail-row">
                    <div class="detail-label">No. Transaksi:</div>
                    <div class="detail-value" id="detail-id">#TRX001</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Tanggal:</div>
                    <div class="detail-value" id="detail-date">2023-06-15</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Waktu:</div>
                    <div class="detail-value" id="detail-time">09:15</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Pelanggan:</div>
                    <div class="detail-value" id="detail-customer">Pelanggan Umum</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Metode Pembayaran:</div>
                    <div class="detail-value" id="detail-payment">Cash</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Status:</div>
                    <div class="detail-value" id="detail-status">
                        <span class="status-badge status-completed">Selesai</span>
                    </div>
                </div>
                <hr style="margin: 20px 0; border: none; border-top: 1px solid var(--border-color);">
                <h3 style="margin-bottom: 15px;">Detail Barang</h3>
                <div class="table-container">
                    <table class="transaction-table">
                        <thead>
                            <tr>
                                <th>Nama Barang</th>
                                <th>Qty</th>
                                <th>Harga</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Produk A</td>
                                <td>2</td>
                                <td>Rp 5.000</td>
                                <td>Rp 10.000</td>
                            </tr>
                            <tr>
                                <td>Produk B</td>
                                <td>1</td>
                                <td>Rp 5.000</td>
                                <td>Rp 5.000</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <hr style="margin: 20px 0; border: none; border-top: 1px solid var(--border-color);">
                <div class="detail-row">
                    <div class="detail-label">Total:</div>
                    <div class="detail-value" style="font-weight: 700; font-size: 18px;">Rp 15.000</div>
                </div>
            </div>
        </div>
    </div>

    <script>
    // Dark Mode Toggle
    const checkbox = document.getElementById('checkbox');
    const currentTheme = localStorage.getItem('theme') || 'light';
    if (currentTheme === 'dark') {
        document.documentElement.setAttribute('data-theme', 'dark');
        checkbox.checked = true;
    }

    checkbox.addEventListener('change', function() {
        if (this.checked) {
            document.documentElement.setAttribute('data-theme', 'dark');
            localStorage.setItem('theme', 'dark');
        } else {
            document.documentElement.removeAttribute('data-theme');
            localStorage.setItem('theme', 'light');
        }
    });

    // Modal Detail Transaksi
    const modal = document.getElementById('detailModal');
    const viewDetailBtns = document.querySelectorAll('.view-detail');
    const closeBtn = document.querySelector('.close-btn');

    viewDetailBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Dalam aplikasi nyata, data akan diambil dari database berdasarkan ID
            // Untuk contoh ini, kita hanya menampilkan modal dengan data statis
            modal.style.display = 'flex';
        });
    });

    closeBtn.addEventListener('click', function() {
        modal.style.display = 'none';
    });

    window.addEventListener('click', function(event) {
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    });
    </script>
</body>

</html>