<?php
// Cek apakah user sudah login
session_start();
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

// --- LOGIKA SERVER-SIDE ---
// Simulasi database dengan array PHP yang lebih terstruktur

// 1. Data Master Produk (Harga bisa berubah)
 $products = [
    ['id' => 'P001', 'name' => 'Kopi Hitam', 'price' => 15000],
    ['id' => 'P002', 'name' => 'Teh Manis', 'price' => 8000],
    ['id' => 'P003', 'name' => 'Nasi Goreng', 'price' => 25000],
    ['id' => 'P004', 'name' => 'Mie Ayam', 'price' => 22000],
    ['id' => 'P005', 'name' => 'Kentang Goreng', 'price' => 18000],
    ['id' => 'P006', 'name' => 'Jus Jeruk', 'price' => 12000],
];

// 2. Data Detail Transaksi (Barang yang dibeli dalam setiap transaksi)
// Dalam aplikasi nyata, ini adalah tabel `transaction_details`
 $transactionDetails = [
    // Transaksi #TRX001 (Hari Ini)
    ['transaction_id' => '#TRX001', 'product_id' => 'P001', 'quantity' => 2], // 2x Kopi Hitam
    ['transaction_id' => '#TRX001', 'product_id' => 'P002', 'quantity' => 1], // 1x Teh Manis
    // Transaksi #TRX002 (Hari Ini)
    ['transaction_id' => '#TRX002', 'product_id' => 'P003', 'quantity' => 1], // 1x Nasi Goreng
    ['transaction_id' => '#TRX002', 'product_id' => 'P005', 'quantity' => 1], // 1x Kentang Goreng
    // Transaksi #TRX003 (Hari Ini)
    ['transaction_id' => '#TRX003', 'product_id' => 'P004', 'quantity' => 1], // 1x Mie Ayam
    ['transaction_id' => '#TRX003', 'product_id' => 'P006', 'quantity' => 2], // 2x Jus Jeruk
    // Transaksi #TRX004 (Hari Ini)
    ['transaction_id' => '#TRX004', 'product_id' => 'P001', 'quantity' => 3], // 3x Kopi Hitam
    // Transaksi #TRX005 (Hari Ini)
    ['transaction_id' => '#TRX005', 'product_id' => 'P002', 'quantity' => 2], // 2x Teh Manis
    ['transaction_id' => '#TRX005', 'product_id' => 'P004', 'quantity' => 1], // 1x Mie Ayam
    
    // Transaksi kemarin (TIDAK DIHITUNG UNTUK PENDAPATAN HARI INI)
    ['transaction_id' => '#TRX098', 'product_id' => 'P003', 'quantity' => 2], // 2x Nasi Goreng
    ['transaction_id' => '#TRX099', 'product_id' => 'P001', 'quantity' => 1], // 1x Kopi Hitam
];

// 3. Data Header Transaksi (Informasi umum setiap transaksi)
// Dalam aplikasi nyata, ini adalah tabel `transactions`
 $allTransactions = [
    ['id' => '#TRX001', 'date' => date('Y-m-d'), 'time' => '09:15', 'customer' => 'Andi Pratama'],
    ['id' => '#TRX002', 'date' => date('Y-m-d'), 'time' => '10:30', 'customer' => 'Siti Nurhaliza'],
    ['id' => '#TRX003', 'date' => date('Y-m-d'), 'time' => '11:45', 'customer' => 'Budi Santoso'],
    ['id' => '#TRX004', 'date' => date('Y-m-d'), 'time' => '13:10', 'customer' => 'Pelanggan Umum'],
    ['id' => '#TRX005', 'date' => date('Y-m-d'), 'time' => '14:20', 'customer' => 'Rina Wijaya'],
    // Transaksi kemarin
    ['id' => '#TRX098', 'date' => date('Y-m-d', strtotime('-1 day')), 'time' => '16:00', 'customer' => 'Ahmad Fauzi'],
    ['id' => '#TRX099', 'date' => date('Y-m-d', strtotime('-1 day')), 'time' => '17:30', 'customer' => 'Dewi Lestari'],
];

// --- PERHITUNGAN OTOMATIS BERDASARKAN DATA DI ATAS ---

// 1. Tentukan tanggal hari ini
 $today = date('Y-m-d');

// 2. Filter transaksi yang HANYA terjadi hari ini
 $todayTransactionsList = array_filter($allTransactions, function($transaction) use ($today) {
    return $transaction['date'] === $today;
});

// 3. Dapatkan ID transaksi yang terjadi hari ini
 $todayTransactionIds = array_column($todayTransactionsList, 'id');

// 4. Filter detail barang yang dibeli HANYA dari transaksi hari ini
 $todayDetailsList = array_filter($transactionDetails, function($detail) use ($todayTransactionIds) {
    return in_array($detail['transaction_id'], $todayTransactionIds);
});

// 5. HITUNG TOTAL PENDAPATAN HARI INI (INI INTINYA)
// Pendapatan = Jumlah Barang x Harga Barang
 $todayRevenue = 0;
foreach ($todayDetailsList as $detail) {
    // Cari produk yang sesuai untuk mendapatkan harga
    $product = array_filter($products, function($p) use ($detail) {
        return $p['id'] === $detail['product_id'];
    });
    
    // Ambil data produk pertama yang cocok
    $productData = reset($product);
    
    if ($productData) {
        // Tambahkan harga x quantity ke total pendapatan
        $todayRevenue += $productData['price'] * $detail['quantity'];
    }
}

// 6. Hitung jumlah transaksi hari ini
 $todayTransactions = count($todayTransactionsList);

// --- Data lainnya untuk keperluan tampilan ---
 $weeklySales = [320000, 380000, 350000, 420000, 450000, 510000, 369000];
 $weeklyTransactions = 105;
 $weeklyTotalRevenue = array_sum($weeklySales);
 $avgTransaction = $weeklyTransactions > 0 ? $weeklyTotalRevenue / $weeklyTransactions : 0;
 $dailyTarget = 500000;
 $targetPercentage = ($dailyTarget > 0) ? ($todayRevenue / $dailyTarget) * 100 : 0;

// Data untuk chart dan fitur lainnya
 $monthlySales = [2800000, 3200000, 3500000, 3100000, 3800000, 4200000];
 $topProducts = [
    ['name' => 'Kopi Hitam', 'sales' => 125000, 'icon' => 'fa-mug-hot'],
    ['name' => 'Teh Manis', 'sales' => 98000, 'icon' => 'fa-glass-whiskey'],
    ['name' => 'Nasi Goreng', 'sales' => 87000, 'icon' => 'fa-utensils'],
    ['name' => 'Mie Ayam', 'sales' => 75000, 'icon' => 'fa-bowl-food']
];

// Siapkan data transaksi terbaru untuk ditampilkan
 $recentTransactions = array_slice($todayTransactionsList, 0, 5);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Kasir - Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
    /* ... (CSS tetap sama dengan versi sebelumnya) ... */
    :root {
        --primary-color: #4e73df;
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --secondary-color: #f8f9fc;
        --accent-color: #1cc88a;
        --warning-color: #f6c23e;
        --danger-color: #e74a3b;
        --info-color: #36b9cc;
        --text-color: #5a5c69;
        --text-muted: #858796;
        --border-color: #e3e6f0;
        --card-bg: #ffffff;
        --card-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        --hover-shadow: 0 0.25rem 1.5rem 0 rgba(58, 59, 69, 0.2);
        --body-bg: #f8f9fc;
        --chart-grid: rgba(0, 0, 0, 0.05);
        --glass-bg: rgba(255, 255, 255, 0.25);
        --glass-border: rgba(255, 255, 255, 0.18);
    }

    /* Dark Mode */
    [data-theme="dark"] {
        --primary-color: #6f42c1;
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --secondary-color: #2c2c34;
        --text-color: #e7e7e8;
        --text-muted: #a0a0a0;
        --border-color: #4a4a52;
        --card-bg: #3a3a40;
        --card-shadow: 0 0.15rem 1.75rem 0 rgba(0, 0, 0, 0.3);
        --hover-shadow: 0 0.25rem 1.5rem 0 rgba(0, 0, 0, 0.4);
        --body-bg: #1a1a1d;
        --chart-grid: rgba(255, 255, 255, 0.05);
        --glass-bg: rgba(255, 255, 255, 0.1);
        --glass-border: rgba(255, 255, 255, 0.1);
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
        background: linear-gradient(-45deg, #f8f9fc, #e3e6f0, #f8f9fc);
        background-size: 400% 400%;
        animation: gradientBG 15s ease infinite;
        overflow-x: hidden;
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
        border-radius: 0 0 15px 15px;
    }

    nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 30px;
    }

    .logo {
        font-size: 24px;
        font-weight: 800;
        color: var(--primary-color);
        display: flex;
        align-items: center;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .logo i {
        margin-right: 12px;
        font-size: 28px;
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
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
        position: relative;
    }

    .nav-links a {
        color: var(--text-color);
        text-decoration: none;
        font-weight: 500;
        font-size: 15px;
        transition: color 0.3s;
        display: flex;
        align-items: center;
        position: relative;
    }

    .nav-links a::after {
        content: '';
        position: absolute;
        bottom: -5px;
        left: 0;
        width: 0;
        height: 2px;
        background: var(--primary-gradient);
        transition: width 0.3s ease;
    }

    .nav-links a:hover::after,
    .nav-links a.active::after {
        width: 100%;
    }

    .nav-links a i {
        margin-right: 8px;
    }

    .nav-links a:hover,
    .nav-links a.active {
        color: var(--primary-color);
    }

    .user-info {
        display: flex;
        align-items: center;
        margin-right: 20px;
        padding: 8px 15px;
        background: var(--glass-bg);
        backdrop-filter: blur(5px);
        border-radius: 50px;
        border: 1px solid var(--glass-border);
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--primary-gradient);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .user-name {
        font-weight: 600;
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
        text-decoration: none;
    }

    .logout-btn:hover {
        color: var(--danger-color);
    }

    .logout-btn i {
        margin-left: 5px;
    }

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
        background: var(--primary-gradient);
    }

    input:checked+.slider:before {
        transform: translateX(30px);
    }

    .welcome-section {
        margin-bottom: 30px;
        background: var(--primary-gradient);
        border-radius: 15px;
        padding: 30px;
        color: white;
        box-shadow: var(--card-shadow);
        position: relative;
        overflow: hidden;
    }

    .welcome-section::before,
    .welcome-section::after {
        content: '';
        position: absolute;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }

    .welcome-section::before {
        top: -50px;
        right: -50px;
    }

    .welcome-section::after {
        bottom: -30px;
        left: -30px;
    }

    .welcome-content {
        position: relative;
        z-index: 1;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .welcome-text h1 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .welcome-text p {
        font-size: 16px;
        opacity: 0.9;
    }

    .welcome-date {
        text-align: right;
    }

    .date-display {
        font-size: 24px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .time-display {
        font-size: 18px;
        opacity: 0.9;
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
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .dashboard-content {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 25px;
    }

    .card {
        background-color: var(--card-bg);
        border-radius: 15px;
        box-shadow: var(--card-shadow);
        padding: 25px;
        margin-bottom: 25px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 5px;
        height: 100%;
        background: var(--primary-gradient);
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.25rem 1.5rem 0 rgba(58, 59, 69, 0.2);
    }

    .card-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 20px;
        color: var(--text-color);
        display: flex;
        align-items: center;
        position: relative;
    }

    .card-title i {
        margin-right: 10px;
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .card-action {
        color: var(--text-muted);
        cursor: pointer;
        transition: color 0.3s;
    }

    .card-action:hover {
        color: var(--primary-color);
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 25px;
    }

    .stats-card {
        background: var(--primary-gradient);
        padding: 25px;
        border-radius: 15px;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .stats-card.success {
        background: linear-gradient(135deg, #1cc88a 0%, #13b497 100%);
    }

    .stats-card.warning {
        background: linear-gradient(135deg, #f6c23e 0%, #f4b619 100%);
    }

    .stats-card::before {
        content: '';
        position: absolute;
        top: -50px;
        right: -50px;
        width: 150px;
        height: 150px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }

    .stats-label {
        font-weight: 500;
        font-size: 14px;
        opacity: 0.9;
        margin-bottom: 8px;
    }

    .stats-value {
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .stats-change {
        font-size: 14px;
        display: flex;
        align-items: center;
    }

    .stats-change i {
        margin-right: 5px;
    }

    .stats-change.positive,
    .stats-change.negative {
        color: rgba(255, 255, 255, 0.8);
    }

    .progress-bar {
        width: 100%;
        background-color: rgba(255, 255, 255, 0.2);
        border-radius: 10px;
        height: 10px;
        margin-top: 10px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        background-color: #fff;
        border-radius: 10px;
        width: 0;
        position: relative;
        overflow: hidden;
        transition: width 1.5s ease-in-out;
    }

    .progress-fill::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        bottom: 0;
        right: 0;
        background-image: linear-gradient(-45deg, rgba(255, 255, 255, 0.2) 25%, transparent 25%, transparent 50%, rgba(255, 255, 255, 0.2) 50%, rgba(255, 255, 255, 0.2) 75%, transparent 75%, transparent);
        background-size: 50px 50px;
        animation: move 2s linear infinite;
    }

    @keyframes move {
        0% {
            background-position: 0 0;
        }

        100% {
            background-position: 50px 50px;
        }
    }

    .chart-container {
        position: relative;
        height: 300px;
        margin-top: 20px;
    }

    .chart-tabs {
        display: flex;
        margin-bottom: 15px;
        border-bottom: 1px solid var(--border-color);
    }

    .chart-tab {
        padding: 10px 15px;
        cursor: pointer;
        color: var(--text-muted);
        font-weight: 500;
        transition: color 0.3s;
        position: relative;
    }

    .chart-tab.active {
        color: var(--primary-color);
    }

    .chart-tab.active::after {
        content: '';
        position: absolute;
        bottom: -1px;
        left: 0;
        width: 100%;
        height: 2px;
        background: var(--primary-gradient);
    }

    .transaction-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .transaction-table th {
        text-align: left;
        padding: 12px 10px;
        border-bottom: 1px solid var(--border-color);
        font-weight: 600;
        color: var(--text-color);
        font-size: 15px;
    }

    .transaction-table td {
        padding: 12px 10px;
        border-bottom: 1px solid var(--border-color);
        font-size: 15px;
    }

    .transaction-table tbody tr {
        transition: background-color 0.3s;
    }

    .transaction-table tbody tr:hover {
        background-color: var(--secondary-color);
    }

    .transaction-id {
        font-weight: 600;
        color: var(--primary-color);
    }

    .transaction-amount {
        font-weight: 600;
    }

    .transaction-items {
        font-size: 12px;
        color: var(--text-muted);
    }

    .product-list {
        margin-top: 20px;
    }

    .product-item {
        display: flex;
        align-items: center;
        padding: 15px 0;
        border-bottom: 1px solid var(--border-color);
    }

    .product-item:last-child {
        border-bottom: none;
    }

    .product-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background-color: var(--secondary-color);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        color: var(--primary-color);
    }

    .product-info {
        flex: 1;
    }

    .product-name {
        font-weight: 600;
        margin-bottom: 5px;
    }

    .product-sales {
        font-size: 14px;
        color: var(--text-muted);
    }

    .product-amount {
        font-weight: 600;
        color: var(--primary-color);
    }

    @media (max-width: 768px) {
        .nav-links {
            display: none;
        }

        .dashboard-content {
            grid-template-columns: 1fr;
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
                    <span class="user-name"><?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?></span>
                </div>
                <a href="logout.php" class="logout-btn">
                    Logout <i class="fas fa-sign-out-alt"></i>
                </a>
                <ul class="nav-links">
                    <li><a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="kasir.php"><i class="fas fa-shopping-cart"></i> Kasir</a></li>
                    <li><a href="stok_barang.php"><i class="fas fa-boxes"></i> Stok</a></li>
                    <li><a href="pelanggan.php"><i class="fas fa-users"></i> Pelanggan</a></li>
                    <li><a href="riwayat.php"><i class="fas fa-history"></i> Riwayat</a></li>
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
        <div class="welcome-section">
            <div class="welcome-content">
                <div class="welcome-text">
                    <h1>Selamat Datang, <?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?>!</h1>
                    <p>Dashboard kasir Anda untuk hari ini</p>
                </div>
                <div class="welcome-date">
                    <div class="date-display" id="currentDate"></div>
                    <div class="time-display" id="currentTime"></div>
                </div>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stats-card">
                <div class="stats-label">Pendapatan Hari Ini</div>
                <div class="stats-value" data-target="<?= $todayRevenue ?>">0</div>
                <div class="stats-change positive">
                    <i class="fas fa-arrow-up"></i>
                    <span><?= round($targetPercentage) ?>% dari target</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" data-target="<?= round($targetPercentage) ?>"></div>
                </div>
            </div>
            <div class="stats-card success">
                <div class="stats-label">Jumlah Transaksi</div>
                <div class="stats-value" data-target="<?= $todayTransactions ?>">0</div>
                <div class="stats-change positive">
                    <i class="fas fa-arrow-up"></i>
                    <span>8% dari kemarin</span>
                </div>
            </div>
        </div>

        <div class="dashboard-content">
            <div class="card">
                <div class="card-title">
                    <i class="fas fa-chart-line"></i>
                    Penjualan 7 Hari Terakhir
                </div>
                <div class="chart-container">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>

            <div class="card">
                <div class="card-title">
                    <i class="fas fa-star"></i>
                    Produk Terlaris
                </div>
                <div class="product-list">
                    <?php foreach ($topProducts as $product): ?>
                    <div class="product-item">
                        <div class="product-icon">
                            <i class="fas <?= htmlspecialchars($product['icon']) ?>"></i>
                        </div>
                        <div class="product-info">
                            <div class="product-name"><?= htmlspecialchars($product['name']) ?></div>
                        </div>
                        <div class="product-amount">Rp <?= number_format($product['sales'], 0, ',', '.') ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="card">
                <div class="card-title">
                    <i class="fas fa-receipt"></i>
                    Transaksi Terbaru
                </div>
                <table class="transaction-table">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>ID</th>
                            <th>Pelanggan</th>
                            <th>Total</th>
                            <th>Barang</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        foreach ($recentTransactions as $transaction): 
                            // Hitung jumlah item dalam transaksi ini
                            $itemCount = 0;
                            foreach($todayDetailsList as $detail) {
                                if($detail['transaction_id'] === $transaction['id']) {
                                    $itemCount += $detail['quantity'];
                                }
                            }
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($transaction['time']) ?></td>
                            <td class="transaction-id"><?= htmlspecialchars($transaction['id']) ?></td>
                            <td><?= htmlspecialchars($transaction['customer']) ?></td>
                            <td class="transaction-amount">Rp
                                <?= number_format($todayRevenue / $todayTransactions * ($itemCount / array_sum(array_column($todayDetailsList, 'quantity'))), 0, ',', '.') ?>
                            </td>
                            <td class="transaction-items"><?= $itemCount ?> item</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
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

    // Update Date and Time
    function updateDateTime() {
        const now = new Date();
        const options = {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        };
        const dateStr = now.toLocaleDateString('id-ID', options);
        const timeStr = now.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit'
        });

        document.getElementById('currentDate').textContent = dateStr;
        document.getElementById('currentTime').textContent = timeStr;
    }

    updateDateTime();
    setInterval(updateDateTime, 1000);

    // Animated Counter
    function animateCounters() {
        const counters = document.querySelectorAll('.stats-value');
        const speed = 200;

        counters.forEach(counter => {
            const target = +counter.getAttribute('data-target');
            const increment = target / speed;
            let count = 0;

            const updateCount = () => {
                count += increment;
                if (count < target) {
                    counter.innerText = Math.ceil(count).toLocaleString('id-ID');
                    requestAnimationFrame(updateCount);
                } else {
                    counter.innerText = target.toLocaleString('id-ID');
                }
            };
            updateCount();
        });
    }

    // Animated Progress Bar
    function animateProgressBars() {
        const progressBars = document.querySelectorAll('.progress-fill');
        progressBars.forEach(bar => {
            const target = +bar.getAttribute('data-target');
            setTimeout(() => {
                bar.style.width = target + '%';
            }, 200);
        });
    }

    // Chart.js
    const weeklySalesData = <?php echo json_encode($weeklySales); ?>;
    const salesData = {
        labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
        datasets: [{
            label: 'Pendapatan',
            data: weeklySalesData,
            backgroundColor: 'rgba(78, 115, 223, 0.1)',
            borderColor: 'rgba(78, 115, 223, 1)',
            borderWidth: 3,
            pointBackgroundColor: 'rgba(78, 115, 223, 1)',
            pointBorderColor: '#fff',
            pointRadius: 5,
            fill: true,
            tension: 0.4
        }]
    };

    const chartConfig = {
        type: 'line',
        data: salesData,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        color: 'var(--text-color)',
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    },
                    grid: {
                        color: 'var(--chart-grid)',
                        drawBorder: false
                    }
                },
                x: {
                    ticks: {
                        color: 'var(--text-color)'
                    },
                    grid: {
                        display: false
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Pendapatan: Rp ' + context.raw.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    };

    // Run animations on page load
    window.addEventListener('load', () => {
        animateCounters();
        animateProgressBars();
        new Chart(document.getElementById('salesChart'), chartConfig);
    });
    </script>
</body>

</html>