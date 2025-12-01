<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Kasir - Kasir</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    :root {
        --primary-color: #4e73df;
        --secondary-color: #f8f9fc;
        --text-color: #5a5c69;
        --border-color: #e3e6f0;
        --success-color: #1cc88a;
        --info-color: #36b9cc;
        --warning-color: #f6c23e;
        --danger-color: #e74a3b;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Inter', sans-serif;
    }

    body {
        background-color: #f8f9fc;
        color: var(--text-color);
        font-size: 14px;
    }

    .container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 20px;
    }

    header {
        background-color: white;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        margin-bottom: 20px;
        position: sticky;
        top: 0;
        z-index: 1000;
    }

    nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 30px;
    }

    .logo {
        font-size: 20px;
        font-weight: 700;
        color: var(--primary-color);
    }

    .nav-links {
        display: flex;
        list-style: none;
    }

    .nav-links li {
        margin-left: 20px;
    }

    .nav-links a {
        color: var(--text-color);
        text-decoration: none;
        font-weight: 500;
        transition: color 0.3s;
    }

    .nav-links a:hover,
    .nav-links a.active {
        color: var(--primary-color);
    }

    .page-title {
        margin-bottom: 20px;
        font-size: 24px;
        font-weight: 600;
        color: #333;
    }

    /* Kasir Styles */
    .kasir-content {
        display: grid;
        grid-template-columns: 1fr 1.5fr;
        gap: 20px;
    }

    .product-search {
        margin-bottom: 20px;
        position: relative;
    }

    .product-search input {
        width: 100%;
        padding: 10px 15px 10px 40px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        font-size: 14px;
    }

    .product-search i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-color);
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 15px;
        max-height: 600px;
        overflow-y: auto;
        padding: 5px;
    }

    .product-card {
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 15px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
        position: relative;
    }

    .product-card.out-of-stock {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .product-card.out-of-stock .btn-add {
        background-color: var(--text-color);
        cursor: not-allowed;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.2);
    }

    .product-card img {
        max-width: 100%;
        height: 80px;
        object-fit: contain;
        margin-bottom: 10px;
    }

    .product-name {
        font-weight: 600;
        margin-bottom: 5px;
    }

    .product-price {
        color: var(--primary-color);
        font-weight: 700;
        margin-bottom: 5px;
    }

    .product-stock {
        font-size: 12px;
        color: var(--text-color);
        margin-bottom: 10px;
    }

    .btn-add {
        background-color: var(--primary-color);
        color: white;
        border: none;
        padding: 8px 15px;
        border-radius: 5px;
        cursor: pointer;
        width: 100%;
        font-weight: 500;
        transition: background-color 0.3s;
    }

    .btn-add:hover {
        background-color: #2e59d9;
    }

    .transaction-details {
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .transaction-table-container {
        flex-grow: 1;
        overflow-y: auto;
    }

    .transaction-summary {
        border-top: 2px solid var(--border-color);
        padding-top: 15px;
        margin-top: 15px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
        font-size: 16px;
    }

    .summary-row.total {
        font-weight: 700;
        font-size: 18px;
        color: var(--primary-color);
    }

    .payment-input {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
    }

    .payment-input label {
        margin-right: 10px;
        font-weight: 500;
    }

    .payment-input input {
        flex-grow: 1;
        padding: 8px 12px;
        border: 1px solid var(--border-color);
        border-radius: 5px;
    }

    .btn-pay {
        background-color: var(--success-color);
        color: white;
        border: none;
        padding: 12px 20px;
        border-radius: 5px;
        cursor: pointer;
        width: 100%;
        font-weight: 600;
        font-size: 16px;
        transition: background-color 0.3s;
    }

    .btn-pay:hover {
        background-color: #17a673;
    }

    .btn-clear {
        background-color: var(--warning-color);
        color: white;
        border: none;
        padding: 8px 15px;
        border-radius: 5px;
        cursor: pointer;
        width: 100%;
        font-weight: 500;
        margin-bottom: 10px;
        transition: background-color 0.3s;
    }

    .btn-clear:hover {
        background-color: #f4b619;
    }

    /* Common Styles */
    .card {
        background-color: white;
        border-radius: 8px;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        padding: 20px;
        margin-bottom: 20px;
    }

    .card-title {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 15px;
        color: #333;
    }

    .transaction-table {
        width: 100%;
        border-collapse: collapse;
    }

    .transaction-table th {
        text-align: left;
        padding: 12px 5px;
        border-bottom: 1px solid var(--border-color);
        font-weight: 600;
        color: #333;
    }

    .transaction-table td {
        padding: 12px 5px;
        border-bottom: 1px solid var(--border-color);
    }

    .transaction-table tr:last-child td {
        border-bottom: none;
    }

    .empty-state {
        text-align: center;
        padding: 20px;
        color: #999;
    }

    /* Toast Notification */
    .toast-container {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 2000;
    }

    .toast {
        background-color: white;
        border-radius: 8px;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        padding: 15px 20px;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        min-width: 300px;
        transform: translateX(100%);
        transition: transform 0.3s ease-in-out;
    }

    .toast.show {
        transform: translateX(0);
    }

    .toast.success {
        border-left: 4px solid var(--success-color);
    }

    .toast.error {
        border-left: 4px solid var(--danger-color);
    }

    .toast.info {
        border-left: 4px solid var(--info-color);
    }

    .toast i {
        margin-right: 10px;
        font-size: 18px;
    }

    .toast.success i {
        color: var(--success-color);
    }

    .toast.error i {
        color: var(--danger-color);
    }

    .toast.info i {
        color: var(--info-color);
    }

    /* Receipt Modal */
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
    }

    .modal-content {
        background-color: white;
        margin: 5% auto;
        padding: 20px;
        border-radius: 8px;
        width: 50%;
        max-width: 400px;
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        border-bottom: 1px solid var(--border-color);
        padding-bottom: 10px;
    }

    .modal-title {
        font-size: 18px;
        font-weight: 600;
    }

    .close {
        color: #aaa;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
    }

    .close:hover {
        color: var(--text-color);
    }

    .receipt-body {
        font-family: 'Courier New', Courier, monospace;
    }

    .receipt-header {
        text-align: center;
        margin-bottom: 20px;
    }

    .receipt-header h2 {
        margin-bottom: 5px;
    }

    .receipt-details {
        margin-bottom: 20px;
    }

    .receipt-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 5px;
    }

    .receipt-footer {
        text-align: center;
        margin-top: 20px;
        font-size: 12px;
    }

    .modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 20px;
    }

    .btn-print {
        background-color: var(--info-color);
        color: white;
        border: none;
        padding: 8px 15px;
        border-radius: 5px;
        cursor: pointer;
        font-weight: 500;
    }

    @media (max-width: 1024px) {
        .kasir-content {
            grid-template-columns: 1fr;
        }
    }
    </style>
</head>

<body>
    <header>
        <nav>
            <div class="logo">Aplikasi Kasir</div>
            <ul class="nav-links">
                <li><a href="index.html">Dashboard</a></li>
                <li><a href="kasir.html" class="active">Kasir</a></li>
                <li><a href="stok_barang.php">Stok barang</a></li>
                <li><a href="#">Laporan</a></li>
                <li><a href="#">Pengaturan</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h1 class="page-title">Kasir</h1>
        <div class="kasir-content">
            <div>
                <div class="card">
                    <div class="card-title">Pilih Produk</div>
                    <div class="product-search">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Cari produk..." id="searchProduct">
                    </div>
                    <div class="product-grid" id="productGrid">
                        <!-- Products will be loaded here by JavaScript -->
                    </div>
                </div>
            </div>
            <div>
                <div class="card transaction-details">
                    <div class="card-title">Detail Transaksi</div>
                    <div class="transaction-table-container">
                        <table class="transaction-table" id="transactionTable">
                            <thead>
                                <tr>
                                    <th>Nama Barang</th>
                                    <th>Qty</th>
                                    <th>Harga</th>
                                    <th>Subtotal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="transactionItems">
                                <!-- Transaction items will be added here by JavaScript -->
                            </tbody>
                        </table>
                        <div class="empty-state" id="emptyState">
                            <i class="fas fa-shopping-cart fa-3x"></i>
                            <p>Belum ada item yang ditambahkan</p>
                        </div>
                    </div>
                    <div class="transaction-summary">
                        <div class="summary-row">
                            <span>Total:</span>
                            <span id="totalPrice">Rp 0</span>
                        </div>
                        <div class="payment-input">
                            <label>Jumlah Bayar:</label>
                            <input type="number" id="paymentAmount" placeholder="0">
                        </div>
                        <div class="summary-row">
                            <span>Kembalian:</span>
                            <span id="changeAmount">Rp 0</span>
                        </div>
                        <button class="btn-clear" onclick="clearTransaction()">Batal</button>
                        <button class="btn-pay" onclick="processPayment()">Bayar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Receipt Modal -->
    <div id="receiptModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Struk Pembayaran</h2>
                <span class="close" onclick="closeReceiptModal()">&times;</span>
            </div>
            <div class="receipt-body" id="receiptBody">
                <!-- Receipt details will be generated here by JavaScript -->
            </div>
            <div class="modal-footer">
                <button class="btn-print" onclick="printReceipt()"><i class="fas fa-print"></i> Cetak</button>
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <div class="toast-container" id="toastContainer"></div>

    <script>
    // Kasir functionality
    let transactionItems = [];
    let products = [{
            id: 1,
            name: 'Nasi Goreng',
            price: 15000,
            stock: 50,
            image: 'https://i.imgur.com/2s2s2s2.jpg'
        },
        {
            id: 2,
            name: 'Mie Ayam',
            price: 18000,
            stock: 30,
            image: 'https://i.imgur.com/3s3s3s3.jpg'
        },
        {
            id: 3,
            name: 'Es Teh Manis',
            price: 5000,
            stock: 100,
            image: 'https://i.imgur.com/4s4s4s4.jpg'
        },
        {
            id: 4,
            name: 'Jus Jeruk',
            price: 12000,
            stock: 20,
            image: 'https://i.imgur.com/5s5s5s5.jpg'
        },
        {
            id: 5,
            name: 'Kentang Goreng',
            price: 15000,
            stock: 40,
            image: 'https://i.imgur.com/6s6s6s6.jpg'
        },
        {
            id: 6,
            name: 'Pisang Goreng',
            price: 12000,
            stock: 0, // Example of out-of-stock item
            image: 'https://i.imgur.com/7s7s7s7.jpg'
        },
        {
            id: 7,
            name: 'Ayam Bakar',
            price: 25000,
            stock: 15,
            image: 'https://i.imgur.com/8s8s8s8.jpg'
        },
        {
            id: 8,
            name: 'Soto Ayam',
            price: 20000,
            stock: 25,
            image: 'https://i.imgur.com/9s9s9s9.jpg'
        }
    ];

    // Initialize the page
    document.addEventListener('DOMContentLoaded', function() {
        renderProducts();
        updateTransactionTable();
        setupEventListeners();
    });

    function setupEventListeners() {
        document.getElementById('paymentAmount').addEventListener('input', calculateChange);
        document.getElementById('searchProduct').addEventListener('input', filterProducts);
    }

    function renderProducts(productsToRender = products) {
        const productGrid = document.getElementById('productGrid');
        productGrid.innerHTML = '';

        productsToRender.forEach(product => {
            const productCard = document.createElement('div');
            // Add 'out-of-stock' class if stock is 0
            productCard.className = `product-card ${product.stock === 0 ? 'out-of-stock' : ''}`;
            productCard.innerHTML = `
                <img src="${product.image}" alt="${product.name}">
                <div class="product-name">${product.name}</div>
                <div class="product-price">Rp ${product.price.toLocaleString('id-ID')}</div>
                <div class="product-stock">Stok: ${product.stock}</div>
                <button class="btn-add" onclick="addToTransaction(${product.id})" ${product.stock === 0 ? 'disabled' : ''}>
                    ${product.stock === 0 ? 'Habis' : 'Tambah'}
                </button>
            `;
            productGrid.appendChild(productCard);
        });
    }

    function filterProducts() {
        const searchTerm = document.getElementById('searchProduct').value.toLowerCase();
        const filteredProducts = products.filter(product =>
            product.name.toLowerCase().includes(searchTerm)
        );
        renderProducts(filteredProducts);
    }

    function addToTransaction(productId) {
        const product = products.find(p => p.id === productId);

        // Check if product is in stock
        if (product.stock === 0) {
            showToast('Maaf, stok produk ini habis.', 'error');
            return;
        }

        const existingItem = transactionItems.find(item => item.id === productId);

        if (existingItem) {
            // Check if adding one more exceeds available stock
            if (existingItem.quantity >= product.stock) {
                showToast('Maaf, stok tidak mencukupi.', 'error');
                return;
            }
            existingItem.quantity++;
        } else {
            transactionItems.push({
                id: product.id,
                name: product.name,
                price: product.price,
                quantity: 1
            });
        }

        // Decrease product stock
        product.stock--;

        renderProducts(); // Re-render to update stock display
        updateTransactionTable();
    }

    function removeFromTransaction(index) {
        const item = transactionItems[index];
        const product = products.find(p => p.id === item.id);

        // Restore product stock
        product.stock += item.quantity;

        transactionItems.splice(index, 1);
        renderProducts(); // Re-render to update stock display
        updateTransactionTable();
    }

    function updateQuantity(index, change) {
        const item = transactionItems[index];
        const product = products.find(p => p.id === item.id);
        const newQuantity = item.quantity + change;

        // Check if new quantity is valid
        if (newQuantity <= 0) {
            removeFromTransaction(index);
        } else if (newQuantity > product.stock + item.quantity) {
            showToast('Maaf, stok tidak mencukupi.', 'error');
        } else {
            item.quantity = newQuantity;
            product.stock -= change; // Adjust stock based on the change
            renderProducts(); // Re-render to update stock display
            updateTransactionTable();
        }
    }

    function updateTransactionTable() {
        const transactionItemsBody = document.getElementById('transactionItems');
        const emptyState = document.getElementById('emptyState');
        const totalPriceElement = document.getElementById('totalPrice');

        transactionItemsBody.innerHTML = '';

        if (transactionItems.length === 0) {
            emptyState.style.display = 'block';
            totalPriceElement.textContent = 'Rp 0';
            return;
        }

        emptyState.style.display = 'none';

        let totalPrice = 0;

        transactionItems.forEach((item, index) => {
            const subtotal = item.price * item.quantity;
            totalPrice += subtotal;

            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${item.name}</td>
                <td>
                    <div style="display: flex; align-items: center;">
                        <button onclick="updateQuantity(${index}, -1)" style="background: none; border: none; cursor: pointer; margin-right: 5px;">-</button>
                        ${item.quantity}
                        <button onclick="updateQuantity(${index}, 1)" style="background: none; border: none; cursor: pointer; margin-left: 5px;">+</button>
                    </div>
                </td>
                <td>Rp ${item.price.toLocaleString('id-ID')}</td>
                <td>Rp ${subtotal.toLocaleString('id-ID')}</td>
                <td><button onclick="removeFromTransaction(${index})" style="background: none; border: none; color: var(--danger-color); cursor: pointer;"><i class="fas fa-trash"></i></button></td>
            `;
            transactionItemsBody.appendChild(row);
        });

        totalPriceElement.textContent = `Rp ${totalPrice.toLocaleString('id-ID')}`;
        calculateChange();
    }

    function calculateChange() {
        const totalPrice = transactionItems.reduce((total, item) => total + (item.price * item.quantity), 0);
        const paymentAmount = parseFloat(document.getElementById('paymentAmount').value) || 0;
        const changeAmount = paymentAmount - totalPrice;

        document.getElementById('changeAmount').textContent = `Rp ${changeAmount.toLocaleString('id-ID')}`;
    }

    function clearTransaction() {
        if (transactionItems.length === 0) {
            showToast('Tidak ada transaksi untuk dibatalkan.', 'info');
            return;
        }

        // Restore stock for all items in the transaction
        transactionItems.forEach(item => {
            const product = products.find(p => p.id === item.id);
            product.stock += item.quantity;
        });

        transactionItems = [];
        renderProducts(); // Re-render to update stock display
        updateTransactionTable();
        document.getElementById('paymentAmount').value = '';
        showToast('Transaksi dibatalkan.', 'info');
    }

    function processPayment() {
        const totalPrice = transactionItems.reduce((total, item) => total + (item.price * item.quantity), 0);
        const paymentAmount = parseFloat(document.getElementById('paymentAmount').value) || 0;

        if (transactionItems.length === 0) {
            showToast('Tidak ada item dalam transaksi. Silakan tambahkan produk terlebih dahulu.', 'error');
            return;
        }

        if (paymentAmount < totalPrice) {
            showToast('Jumlah pembayaran tidak mencukupi!', 'error');
            return;
        }

        // Show receipt modal
        showReceiptModal(totalPrice, paymentAmount);
    }

    function showReceiptModal(totalPrice, paymentAmount) {
        const changeAmount = paymentAmount - totalPrice;
        const receiptBody = document.getElementById('receiptBody');
        const now = new Date();
        const dateStr = now.toLocaleDateString('id-ID');
        const timeStr = now.toLocaleTimeString('id-ID');

        let receiptItems = '';
        transactionItems.forEach(item => {
            const subtotal = item.price * item.quantity;
            receiptItems += `
                <div class="receipt-item">
                    <span>${item.name} (${item.quantity}x)</span>
                    <span>Rp ${subtotal.toLocaleString('id-ID')}</span>
                </div>
            `;
        });

        receiptBody.innerHTML = `
            <div class="receipt-header">
                <h2>Aplikasi Kasir</h2>
                <p>Terima Kasih</p>
            </div>
            <div class="receipt-details">
                <p>${dateStr} ${timeStr}</p>
                <hr>
                ${receiptItems}
                <hr>
                <div class="receipt-item">
                    <strong>Total:</strong>
                    <strong>Rp ${totalPrice.toLocaleString('id-ID')}</strong>
                </div>
                <div class="receipt-item">
                    <strong>Bayar:</strong>
                    <strong>Rp ${paymentAmount.toLocaleString('id-ID')}</strong>
                </div>
                <div class="receipt-item">
                    <strong>Kembalian:</strong>
                    <strong>Rp ${changeAmount.toLocaleString('id-ID')}</strong>
                </div>
            </div>
            <div class="receipt-footer">
                <p>Barang yang sudah dibeli tidak dapat dikembalikan</p>
            </div>
        `;

        document.getElementById('receiptModal').style.display = 'block';
    }

    function closeReceiptModal() {
        document.getElementById('receiptModal').style.display = 'none';

        // Reset transaksi setelah menutup modal
        transactionItems = [];
        updateTransactionTable();
        document.getElementById('paymentAmount').value = '';
        showToast('Pembayaran berhasil!', 'success');
    }

    function printReceipt() {
        window.print();
    }

    function showToast(message, type = 'info') {
        const toastContainer = document.getElementById('toastContainer');
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;

        let icon = '';
        if (type === 'success') {
            icon = '<i class="fas fa-check-circle"></i>';
        } else if (type === 'error') {
            icon = '<i class="fas fa-exclamation-circle"></i>';
        } else {
            icon = '<i class="fas fa-info-circle"></i>';
        }

        toast.innerHTML = `${icon} ${message}`;
        toastContainer.appendChild(toast);

        // Trigger the animation
        setTimeout(() => {
            toast.classList.add('show');
        }, 100);

        // Remove the toast after 3 seconds
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => {
                toastContainer.removeChild(toast);
            }, 300);
        }, 3000);
    }
    </script>
</body>

</html>