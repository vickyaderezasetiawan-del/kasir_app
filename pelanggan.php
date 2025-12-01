<?php
// --- LOGIKA SERVER-SIDE ---
// Dalam aplikasi nyata, data ini akan diambil dari database MySQL.
// Untuk saat ini, kita menggunakan array PHP sebagai sumber data.

// Inisialisasi array pelanggan
 $pelangganItems = [
    [
        'id' => 1,
        'nama' => 'Katika',
        'noTelepon' => '08123456789',
        'alamat' => 'Jl. Merdeka No. 123, Jakarta',
        'email' => 'katika@example.com',
        'tanggalDaftar' => '2023-01-15'
    ],
    [
        'id' => 2,
        'nama' => 'Budi Santoso',
        'noTelepon' => '08987654321',
        'alamat' => 'Jl. Sudirman No. 456, Bandung',
        'email' => 'budi@example.com',
        'tanggalDaftar' => '2023-02-20'
    ],
    [
        'id' => 3,
        'nama' => 'Siti Nurhaliza',
        'noTelepon' => '08211223344',
        'alamat' => 'Jl. Gatot Subroto No. 789, Surabaya',
        'email' => 'siti@example.com',
        'tanggalDaftar' => '2023-03-10'
    ],
    [
        'id' => 4,
        'nama' => 'Ahmad Fauzi',
        'noTelepon' => '08567891234',
        'alamat' => 'Jl. Pahlawan No. 321, Medan',
        'email' => 'ahmad@example.com',
        'tanggalDaftar' => '2023-04-05'
    ],
    [
        'id' => 5,
        'nama' => 'Rina Wijaya',
        'noTelepon' => '08765432109',
        'alamat' => 'Jl. Diponegoro No. 654, Semarang',
        'email' => 'rina@example.com',
        'tanggalDaftar' => '2023-05-12'
    ]
];

// Logika untuk menangani aksi (tambah, edit, hapus)
// Dalam aplikasi nyata, ini akan memicu query database
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Logika untuk menyimpan pelanggan (baru atau edit)
    $nama = $_POST['nama'] ?? '';
    $noTelepon = $_POST['noTelepon'] ?? '';
    $alamat = $_POST['alamat'] ?? '';
    $email = $_POST['email'] ?? '';
    $editId = $_POST['editId'] ?? null;

    if ($nama && $noTelepon && $alamat) {
        if ($editId) {
            // Edit pelanggan yang ada
            foreach ($pelangganItems as $key => $pelanggan) {
                if ($pelanggan['id'] == $editId) {
                    $pelangganItems[$key]['nama'] = $nama;
                    $pelangganItems[$key]['noTelepon'] = $noTelepon;
                    $pelangganItems[$key]['alamat'] = $alamat;
                    $pelangganItems[$key]['email'] = $email;
                    break;
                }
            }
        } else {
            // Tambah pelanggan baru
            $newId = end($pelangganItems)['id'] + 1;
            $pelangganItems[] = [
                'id' => $newId,
                'nama' => $nama,
                'noTelepon' => $noTelepon,
                'alamat' => $alamat,
                'email' => $email,
                'tanggalDaftar' => date('Y-m-d')
            ];
        }
    }
} elseif (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    // Logika untuk menghapus pelanggan
    $deleteId = $_GET['id'];
    $pelangganItems = array_filter($pelangganItems, function($pelanggan) use ($deleteId) {
        return $pelanggan['id'] != $deleteId;
    });
}

// Cari pelanggan yang akan diedit (jika ada)
 $editPelanggan = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $editId = $_GET['id'];
    foreach ($pelangganItems as $pelanggan) {
        if ($pelanggan['id'] == $editId) {
            $editPelanggan = $pelanggan;
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Kasir - Pelanggan</title>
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

    /* Common Styles */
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

    .pelanggan-search {
        position: relative;
        width: 300px;
    }

    .pelanggan-search input {
        width: 100%;
        padding: 12px 15px 12px 40px;
        border: 1px solid var(--border-color);
        border-radius: 10px;
        font-size: 14px;
        background-color: var(--card-bg);
        color: var(--text-color);
        transition: border-color 0.3s, box-shadow 0.3s;
    }

    .pelanggan-search input:focus {
        border-color: var(--primary-color);
        outline: none;
        box-shadow: 0 0 0 3px rgba(78, 115, 223, 0.1);
    }

    .pelanggan-search i {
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
    .pelanggan-table-container {
        overflow-x: auto;
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
    }

    .pelanggan-table {
        width: 100%;
        border-collapse: collapse;
    }

    .pelanggan-table th {
        text-align: left;
        padding: 15px;
        background-color: var(--secondary-color);
        color: var(--text-color);
        font-weight: 600;
        font-size: 14px;
        border-bottom: 1px solid var(--border-color);
    }

    .pelanggan-table td {
        padding: 15px;
        border-bottom: 1px solid var(--border-color);
        font-size: 14px;
    }

    .pelanggan-table tr:last-child td {
        border-bottom: none;
    }

    .pelanggan-table tbody tr {
        transition: background-color 0.3s ease;
    }

    .pelanggan-table tbody tr:hover {
        background-color: var(--secondary-color);
    }

    .customer-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--primary-gradient);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        margin-right: 12px;
    }

    .customer-info {
        display: flex;
        align-items: center;
    }

    .customer-name {
        font-weight: 600;
        color: var(--text-color);
    }

    .customer-email {
        font-size: 12px;
        color: var(--text-muted);
    }

    .customer-phone {
        display: flex;
        align-items: center;
        color: var(--text-color);
    }

    .customer-phone i {
        margin-right: 8px;
        color: var(--primary-color);
    }

    .customer-address {
        max-width: 300px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .customer-date {
        font-size: 12px;
        color: var(--text-muted);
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
    .form-group textarea {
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
    .form-group textarea:focus {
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

        .pelanggan-search {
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
                    <li><a href="stok_barang.php"><i class="fas fa-boxes"></i> Stok barang</a></li>
                    <li><a href="pelanggan.php" class="active"><i class="fas fa-users"></i> Pelanggan</a></li>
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
                <i class="fas fa-users"></i>
                Data Pelanggan
            </h1>
            <div class="page-actions">
                <button class="btn btn-primary" onclick="openModal()">
                    <i class="fas fa-plus"></i>
                    Tambah Pelanggan
                </button>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="stats-container">
            <div class="stats-card">
                <div class="stats-card-header">
                    <div>
                        <div class="stats-value" id="totalCustomers"><?php echo count($pelangganItems); ?></div>
                        <div class="stats-label">Total Pelanggan</div>
                    </div>
                    <div class="stats-icon primary">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>
            <div class="stats-card">
                <div class="stats-card-header">
                    <div>
                        <div class="stats-value" id="newCustomers">2</div>
                        <div class="stats-label">Pelanggan Baru (Bulan Ini)</div>
                    </div>
                    <div class="stats-icon success">
                        <i class="fas fa-user-plus"></i>
                    </div>
                </div>
            </div>
            <div class="stats-card">
                <div class="stats-card-header">
                    <div>
                        <div class="stats-value" id="activeCustomers">4</div>
                        <div class="stats-label">Pelanggan Aktif</div>
                    </div>
                    <div class="stats-icon warning">
                        <i class="fas fa-user-check"></i>
                    </div>
                </div>
            </div>
            <div class="stats-card">
                <div class="stats-card-header">
                    <div>
                        <div class="stats-value" id="loyalCustomers">3</div>
                        <div class="stats-label">Pelanggan Loyal</div>
                    </div>
                    <div class="stats-icon danger">
                        <i class="fas fa-star"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customer Table -->
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fas fa-list"></i>
                    Daftar Pelanggan
                </div>
                <div class="pelanggan-search">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Cari pelanggan..." id="searchPelanggan">
                </div>
            </div>
            <div class="pelanggan-table-container">
                <table class="pelanggan-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>No. Telepon</th>
                            <th>Email</th>
                            <th>Alamat</th>
                            <th>Tanggal Daftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($pelangganItems as $pelanggan) {
                            echo "<tr>";
                            echo "<td>" . $no++ . "</td>";
                            echo "<td>";
                            echo "<div class='customer-info'>";
                            echo "<div class='customer-avatar'>" . substr($pelanggan['nama'], 0, 1) . "</div>";
                            echo "<div>";
                            echo "<div class='customer-name'>" . htmlspecialchars($pelanggan['nama']) . "</div>";
                            echo "<div class='customer-email'>" . htmlspecialchars($pelanggan['email'] ?? 'N/A') . "</div>";
                            echo "</div>";
                            echo "</div>";
                            echo "</td>";
                            echo "<td>";
                            echo "<div class='customer-phone'>";
                            echo "<i class='fas fa-phone'></i>";
                            echo htmlspecialchars($pelanggan['noTelepon']);
                            echo "</div>";
                            echo "</td>";
                            echo "<td>" . htmlspecialchars($pelanggan['email'] ?? 'N/A') . "</td>";
                            echo "<td><div class='customer-address' title='" . htmlspecialchars($pelanggan['alamat']) . "'>" . htmlspecialchars($pelanggan['alamat']) . "</div></td>";
                            echo "<td><div class='customer-date'>" . date('d M Y', strtotime($pelanggan['tanggalDaftar'])) . "</div></td>";
                            echo "<td>";
                            echo "<div class='action-buttons'>";
                            echo "<button class='btn btn-info btn-sm btn-icon' onclick='editPelanggan(" . $pelanggan['id'] . ")' title='Edit'>";
                            echo "<i class='fas fa-edit'></i>";
                            echo "</button>";
                            echo "<button class='btn btn-danger btn-sm btn-icon' onclick='deletePelanggan(" . $pelanggan['id'] . ")' title='Hapus'>";
                            echo "<i class='fas fa-trash'></i>";
                            echo "</button>";
                            echo "</div>";
                            echo "</td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal for Add/Edit Customer -->
    <div id="pelangganModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="modalTitle">
                    <i class="fas fa-user-plus"></i>
                    Tambah Pelanggan
                </h2>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <div class="modal-body">
                <form id="pelangganForm" action="pelanggan.php" method="post">
                    <div class="form-group">
                        <label for="namaLengkap">Nama Lengkap</label>
                        <input type="text" id="namaLengkap" name="nama" required
                            value="<?= htmlspecialchars($editPelanggan['nama'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="noTelepon">No. Telepon</label>
                        <input type="text" id="noTelepon" name="noTelepon" required
                            value="<?= htmlspecialchars($editPelanggan['noTelepon'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email"
                            value="<?= htmlspecialchars($editPelanggan['email'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="alamat">Alamat</label>
                        <textarea id="alamat" name="alamat" rows="3"
                            required><?= htmlspecialchars($editPelanggan['alamat'] ?? '') ?></textarea>
                    </div>
                    <input type="hidden" name="editId" id="editId" value="<?= $editPelanggan['id'] ?? '' ?>">
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn btn-success" form="pelangganForm">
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

    function openModal() {
        document.getElementById('pelangganModal').style.display = 'block';
        document.getElementById('modalTitle').innerHTML = '<i class="fas fa-user-plus"></i> Tambah Pelanggan';
        document.getElementById('pelangganForm').reset();
        document.getElementById('editId').value = '';
    }

    function closeModal() {
        document.getElementById('pelangganModal').style.display = 'none';
    }

    function editPelanggan(id) {
        window.location.href = 'pelanggan.php?action=edit&id=' + id;
    }

    function deletePelanggan(id) {
        if (confirm('Apakah Anda yakin ingin menghapus pelanggan ini?')) {
            window.location.href = 'pelanggan.php?action=delete&id=' + id;
        }
    }

    // Fungsi pencarian sederhana (dapat ditingkatkan dengan AJAX)
    document.getElementById('searchPelanggan').addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const rows = document.querySelectorAll('.pelanggan-table tbody tr');

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });

    // Close modal when clicking outside of it
    window.onclick = function(event) {
        const modal = document.getElementById('pelangganModal');
        if (event.target === modal) {
            closeModal();
        }
    }
    </script>
</body>

</html>