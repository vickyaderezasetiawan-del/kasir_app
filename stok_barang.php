<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Kasir - Stok Barang</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    /* CSS Variables dengan tema yang lebih modern */
    :root {
        --primary-color: #4e73df;
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --secondary-color: #f8f9fc;
        --text-color: #5a5c69;
        --text-muted: #858796;
        --border-color: #e3e6f0;
        --success-color: #1cc88a;
        --info-color: #36b9cc;
        --warning-color: #f6c23e;
        --danger-color: #e74a3b;
        --card-bg: #ffffff;
        --card-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        --hover-shadow: 0 0.25rem 1.5rem 0 rgba(58, 59, 69, 0.2);
        --body-bg: #f8f9fc;
        --glass-bg: rgba(255, 255, 255, 0.25);
        --glass-border: rgba(255, 255, 255, 0.18);
    }

    /* Dark Mode Variables */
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
        /* Animated gradient background */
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

    /* Floating shapes for visual interest */
    .bg-shapes {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        overflow: hidden;
        z-index: -1;
    }

    .shape {
        position: absolute;
        opacity: 0.1;
        animation: float 20s infinite ease-in-out;
    }

    .shape-1 {
        width: 80px;
        height: 80px;
        background: var(--primary-color);
        border-radius: 50%;
        top: 20%;
        left: 10%;
        animation-delay: 0s;
    }

    .shape-2 {
        width: 120px;
        height: 120px;
        background: var(--success-color);
        border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
        top: 60%;
        right: 10%;
        animation-delay: 2s;
    }

    .shape-3 {
        width: 100px;
        height: 100px;
        background: var(--warning-color);
        clip-path: polygon(50% 0%, 0% 100%, 100% 100%);
        bottom: 20%;
        left: 30%;
        animation-delay: 4s;
    }

    @keyframes float {

        0%,
        100% {
            transform: translateY(0) rotate(0deg);
        }

        33% {
            transform: translateY(-20px) rotate(120deg);
        }

        66% {
            transform: translateY(20px) rotate(240deg);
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

    /* User Info Styles */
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
        padding: 8px 15px;
        border-radius: 50px;
        transition: all 0.3s ease;
    }

    .logout-btn:hover {
        color: var(--danger-color);
        background-color: rgba(231, 74, 59, 0.1);
    }

    .logout-btn i {
        margin-left: 5px;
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
        background: var(--primary-gradient);
    }

    input:checked+.slider:before {
        transform: translateX(30px);
    }

    /* Page Header */
    .page-header {
        margin-bottom: 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .page-title {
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

    .page-actions {
        display: flex;
        gap: 15px;
    }

    /* Stats Cards */
    .stats-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stats-card {
        background: var(--card-bg);
        border-radius: 15px;
        padding: 25px;
        box-shadow: var(--card-shadow);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .stats-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 5px;
        height: 100%;
        background: var(--primary-gradient);
    }

    .stats-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--hover-shadow);
    }

    .stats-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .stats-icon {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: white;
    }

    .stats-icon.primary {
        background: var(--primary-gradient);
    }

    .stats-icon.success {
        background: linear-gradient(135deg, #1cc88a 0%, #13b497 100%);
    }

    .stats-icon.warning {
        background: linear-gradient(135deg, #f6c23e 0%, #f4b619 100%);
    }

    .stats-icon.danger {
        background: linear-gradient(135deg, #e74a3b 0%, #c0392b 100%);
    }

    .stats-value {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .stats-label {
        font-size: 14px;
        color: var(--text-muted);
    }

    /* Stock Table Styles */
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
        width: 100%;
        height: 5px;
        background: var(--primary-gradient);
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
        flex-wrap: wrap;
        gap: 15px;
    }

    .product-search {
        position: relative;
        width: 300px;
    }

    .product-search input {
        width: 100%;
        padding: 12px 15px 12px 40px;
        border: 1px solid var(--border-color);
        border-radius: 10px;
        font-size: 14px;
        background-color: var(--card-bg);
        color: var(--text-color);
        transition: border-color 0.3s, box-shadow 0.3s;
    }

    .product-search input:focus {
        border-color: var(--primary-color);
        outline: none;
        box-shadow: 0 0 0 3px rgba(78, 115, 223, 0.1);
    }

    .product-search i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 20px;
        border-radius: 10px;
        font-weight: 500;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.3s ease;
        border: none;
        text-decoration: none;
    }

    .btn i {
        margin-right: 8px;
    }

    .btn-primary {
        background: var(--primary-gradient);
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(78, 115, 223, 0.3);
    }

    .btn-success {
        background: linear-gradient(135deg, #1cc88a 0%, #13b497 100%);
        color: white;
    }

    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(28, 200, 138, 0.3);
    }

    .btn-info {
        background: linear-gradient(135deg, #36b9cc 0%, #258391 100%);
        color: white;
    }

    .btn-info:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(54, 185, 204, 0.3);
    }

    .btn-danger {
        background: linear-gradient(135deg, #e74a3b 0%, #c0392b 100%);
        color: white;
    }

    .btn-danger:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(231, 74, 59, 0.3);
    }

    .btn-sm {
        padding: 8px 12px;
        font-size: 12px;
    }

    .btn-icon {
        padding: 8px;
        border-radius: 50%;
        width: 36px;
        height: 36px;
    }

    .action-buttons {
        display: flex;
        gap: 8px;
    }

    /* Table Styles */
    .stock-table-container {
        overflow-x: auto;
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
    }

    .stock-table {
        width: 100%;
        border-collapse: collapse;
    }

    .stock-table th {
        text-align: left;
        padding: 15px;
        background-color: var(--secondary-color);
        color: var(--text-color);
        font-weight: 600;
        font-size: 14px;
        border-bottom: 1px solid var(--border-color);
    }

    .stock-table td {
        padding: 15px;
        border-bottom: 1px solid var(--border-color);
        font-size: 14px;
    }

    .stock-table tr:last-child td {
        border-bottom: none;
    }

    .stock-table tbody tr {
        transition: background-color 0.3s ease;
    }

    .stock-table tbody tr:hover {
        background-color: var(--secondary-color);
    }

    .item-code {
        font-weight: 600;
        color: var(--primary-color);
    }

    .item-name {
        font-weight: 500;
    }

    .item-category {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
    }

    .category-makanan {
        background-color: rgba(28, 200, 138, 0.1);
        color: var(--success-color);
    }

    .category-minuman {
        background-color: rgba(54, 185, 204, 0.1);
        color: var(--info-color);
    }

    .category-snack {
        background-color: rgba(246, 194, 62, 0.1);
        color: var(--warning-color);
    }

    .category-lainnya {
        background-color: rgba(78, 115, 223, 0.1);
        color: var(--primary-color);
    }

    .item-stock {
        font-weight: 600;
    }

    .stock-low {
        color: var(--warning-color);
    }

    .stock-out {
        color: var(--danger-color);
    }

    .item-price {
        font-weight: 600;
    }

    /* Modal Styles */
    .modal {
        display: none;
        position: fixed;
        z-index: 1001;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.5);
        animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    .modal-content {
        background-color: var(--card-bg);
        margin: 5% auto;
        padding: 0;
        border-radius: 15px;
        width: 90%;
        max-width: 600px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        animation: slideIn 0.3s ease;
        overflow: hidden;
    }

    @keyframes slideIn {
        from {
            transform: translateY(-50px);
            opacity: 0;
        }

        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .modal-header {
        background: var(--primary-gradient);
        color: white;
        padding: 20px 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-title {
        font-size: 18px;
        font-weight: 600;
        display: flex;
        align-items: center;
    }

    .modal-title i {
        margin-right: 10px;
    }

    .close {
        color: white;
        font-size: 24px;
        font-weight: bold;
        cursor: pointer;
        transition: transform 0.3s ease;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
    }

    .close:hover {
        transform: rotate(90deg);
        background-color: rgba(255, 255, 255, 0.1);
    }

    .modal-body {
        padding: 25px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: var(--text-color);
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid var(--border-color);
        border-radius: 10px;
        font-size: 14px;
        background-color: var(--card-bg);
        color: var(--text-color);
        transition: border-color 0.3s, box-shadow 0.3s;
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: var(--primary-color);
        outline: none;
        box-shadow: 0 0 0 3px rgba(78, 115, 223, 0.1);
    }

    .modal-footer {
        padding: 20px 25px;
        background-color: var(--secondary-color);
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .stats-container {
            grid-template-columns: repeat(2, 1fr);
        }

        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .card-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .product-search {
            width: 100%;
        }
    }

    @media (max-width: 768px) {
        .nav-links {
            display: none;
        }

        .user-info {
            margin-right: 10px;
        }

        .user-name {
            display: none;
        }

        .stats-container {
            grid-template-columns: 1fr;
        }

        .modal-content {
            width: 95%;
            margin: 10% auto;
        }
    }
    </style>
</head>

<body>
    <!-- Background Shapes -->
    <div class="bg-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
    </div>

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
                    <span class="user-name">Admin</span>
                </div>
                <a href="index.php" class="logout-btn">
                    Logout <i class="fas fa-sign-out-alt"></i>
                </a>
                <ul class="nav-links">
                    <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="kasir.php"><i class="fas fa-shopping-cart"></i> Kasir</a></li>
                    <li><a href="stok_barang.php" class="active"><i class="fas fa-boxes"></i> Stok barang</a></li>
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
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-boxes"></i>
                Stok Barang
            </h1>
            <div class="page-actions">
                <button class="btn btn-primary" onclick="openModal()">
                    <i class="fas fa-plus"></i>
                    Tambah Barang
                </button>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="stats-container">
            <div class="stats-card">
                <div class="stats-card-header">
                    <div>
                        <div class="stats-value" id="totalItems">5</div>
                        <div class="stats-label">Total Barang</div>
                    </div>
                    <div class="stats-icon primary">
                        <i class="fas fa-box"></i>
                    </div>
                </div>
            </div>
            <div class="stats-card">
                <div class="stats-card-header">
                    <div>
                        <div class="stats-value" id="totalStock">240</div>
                        <div class="stats-label">Total Stok</div>
                    </div>
                    <div class="stats-icon success">
                        <i class="fas fa-layer-group"></i>
                    </div>
                </div>
            </div>
            <div class="stats-card">
                <div class="stats-card-header">
                    <div>
                        <div class="stats-value" id="lowStock">1</div>
                        <div class="stats-label">Stok Menipis</div>
                    </div>
                    <div class="stats-icon warning">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                </div>
            </div>
            <div class="stats-card">
                <div class="stats-card-header">
                    <div>
                        <div class="stats-value" id="totalValue">Rp 2.950.000</div>
                        <div class="stats-label">Nilai Total Stok</div>
                    </div>
                    <div class="stats-icon danger">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stock Table -->
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fas fa-list"></i>
                    Daftar Barang
                </div>
                <div class="product-search">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Cari barang..." id="searchStock">
                </div>
            </div>
            <div class="stock-table-container">
                <table class="stock-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="stockTableBody">
                        <!-- Stock items will be loaded here by JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal for Add/Edit Stock -->
    <div id="stockModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="modalTitle">
                    <i class="fas fa-box"></i>
                    Tambah Barang
                </h2>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <div class="modal-body">
                <form id="stockForm">
                    <div class="form-group">
                        <label for="itemCode">Kode Barang</label>
                        <input type="text" id="itemCode" required>
                    </div>
                    <div class="form-group">
                        <label for="itemName">Nama Barang</label>
                        <input type="text" id="itemName" required>
                    </div>
                    <div class="form-group">
                        <label for="itemCategory">Kategori</label>
                        <select id="itemCategory">
                            <option value="Makanan">Makanan</option>
                            <option value="Minuman">Minuman</option>
                            <option value="Snack">Snack</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="itemStock">Stok</label>
                        <input type="number" id="itemStock" required>
                    </div>
                    <div class="form-group">
                        <label for="itemPrice">Harga</label>
                        <input type="number" id="itemPrice" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Batal</button>
                <button type="button" class="btn btn-success" onclick="saveStockItem()">
                    <i class="fas fa-save"></i>
                    Simpan
                </button>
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

    // Stok Barang functionality
    let stockItems = [{
            id: 1,
            code: 'BRG001',
            name: 'Nasi Goreng',
            category: 'Makanan',
            stock: 50,
            price: 15000
        },
        {
            id: 2,
            code: 'BRG002',
            name: 'Mie Ayam',
            category: 'Makanan',
            stock: 30,
            price: 18000
        },
        {
            id: 3,
            code: 'BRG003',
            name: 'Es Teh Manis',
            category: 'Minuman',
            stock: 100,
            price: 5000
        },
        {
            id: 4,
            code: 'BRG004',
            name: 'Jus Jeruk',
            category: 'Minuman',
            stock: 20,
            price: 12000
        },
        {
            id: 5,
            code: 'BRG005',
            name: 'Kentang Goreng',
            category: 'Snack',
            stock: 40,
            price: 15000
        }
    ];

    let currentEditId = null;

    // Initialize the page
    document.addEventListener('DOMContentLoaded', function() {
        renderStockTable();
        updateStats();
        setupEventListeners();
    });

    function setupEventListeners() {
        document.getElementById('searchStock').addEventListener('input', filterStock);
    }

    function renderStockTable(stockToRender = stockItems) {
        const stockTableBody = document.getElementById('stockTableBody');
        stockTableBody.innerHTML = '';

        stockToRender.forEach(item => {
            const row = document.createElement('tr');

            // Determine stock status
            let stockClass = '';
            if (item.stock === 0) {
                stockClass = 'stock-out';
            } else if (item.stock < 25) {
                stockClass = 'stock-low';
            }

            // Determine category class
            let categoryClass = 'category-' + item.category.toLowerCase();

            row.innerHTML = `
                <td class="item-code">${item.code}</td>
                <td class="item-name">${item.name}</td>
                <td><span class="item-category ${categoryClass}">${item.category}</span></td>
                <td class="item-stock ${stockClass}">${item.stock}</td>
                <td class="item-price">Rp ${item.price.toLocaleString('id-ID')}</td>
                <td>
                    <div class="action-buttons">
                        <button class="btn btn-info btn-sm btn-icon" onclick="editStockItem(${item.id})" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-danger btn-sm btn-icon" onclick="deleteStockItem(${item.id})" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            `;
            stockTableBody.appendChild(row);
        });
    }

    function updateStats() {
        // Calculate stats
        const totalItems = stockItems.length;
        const totalStock = stockItems.reduce((sum, item) => sum + item.stock, 0);
        const lowStock = stockItems.filter(item => item.stock > 0 && item.stock < 25).length;
        const totalValue = stockItems.reduce((sum, item) => sum + (item.stock * item.price), 0);

        // Update DOM
        document.getElementById('totalItems').textContent = totalItems;
        document.getElementById('totalStock').textContent = totalStock;
        document.getElementById('lowStock').textContent = lowStock;
        document.getElementById('totalValue').textContent = 'Rp ' + totalValue.toLocaleString('id-ID');
    }

    function filterStock() {
        const searchTerm = document.getElementById('searchStock').value.toLowerCase();
        const filteredStock = stockItems.filter(item =>
            item.name.toLowerCase().includes(searchTerm) ||
            item.code.toLowerCase().includes(searchTerm) ||
            item.category.toLowerCase().includes(searchTerm)
        );
        renderStockTable(filteredStock);
    }

    function openModal() {
        document.getElementById('stockModal').style.display = 'block';
        document.getElementById('modalTitle').innerHTML = '<i class="fas fa-plus"></i> Tambah Barang';
        document.getElementById('stockForm').reset();
        currentEditId = null;
    }

    function closeModal() {
        document.getElementById('stockModal').style.display = 'none';
    }

    function editStockItem(id) {
        const item = stockItems.find(i => i.id === id);
        if (item) {
            document.getElementById('itemCode').value = item.code;
            document.getElementById('itemName').value = item.name;
            document.getElementById('itemCategory').value = item.category;
            document.getElementById('itemStock').value = item.stock;
            document.getElementById('itemPrice').value = item.price;

            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Edit Barang';
            document.getElementById('stockModal').style.display = 'block';
            currentEditId = id;
        }
    }

    function saveStockItem() {
        const code = document.getElementById('itemCode').value;
        const name = document.getElementById('itemName').value;
        const category = document.getElementById('itemCategory').value;
        const stock = parseInt(document.getElementById('itemStock').value);
        const price = parseInt(document.getElementById('itemPrice').value);

        if (!code || !name || isNaN(stock) || isNaN(price)) {
            alert('Mohon lengkapi semua field dengan benar');
            return;
        }

        if (currentEditId) {
            // Edit existing item
            const index = stockItems.findIndex(i => i.id === currentEditId);
            if (index !== -1) {
                stockItems[index] = {
                    id: currentEditId,
                    code,
                    name,
                    category,
                    stock,
                    price
                };
            }
        } else {
            // Add new item
            const newItem = {
                id: stockItems.length > 0 ? Math.max(...stockItems.map(i => i.id)) + 1 : 1,
                code,
                name,
                category,
                stock,
                price
            };
            stockItems.push(newItem);
        }

        renderStockTable();
        updateStats();
        closeModal();
    }

    function deleteStockItem(id) {
        if (confirm('Apakah Anda yakin ingin menghapus barang ini?')) {
            stockItems = stockItems.filter(item => item.id !== id);
            renderStockTable();
            updateStats();
        }
    }

    // Close modal when clicking outside of it
    window.onclick = function(event) {
        const modal = document.getElementById('stockModal');
        if (event.target === modal) {
            closeModal();
        }
    }
    </script>
</body>

</html>