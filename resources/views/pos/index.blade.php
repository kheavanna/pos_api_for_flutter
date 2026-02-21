<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>POS</title>
    <link href="https://fonts.googleapis.com/css2?family=Rubik:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Rubik', sans-serif;
        }

        body {
            background-color: #f5f5f5;
            height: 100vh;
            overflow: hidden;
        }

        .search-bar {
            width: 100%;
            padding: 12px 20px;
            border: 2px solid #edf2f7;
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s ease;
            background-color: #f8fafc;
            outline: none;
        }

        .search-bar:focus {
            border-color: #3182ce;
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(66, 153, 225, 0.15);
        }

        /* រៀបចំ Tab Navigation */
        .tab-navigation {
            display: flex;
            align-items: center;
            margin-top: 15px;
            background: #f1f5f9;
            padding: 6px;
            border-radius: 14px;
            gap: 5px;
        }

        /* ប៊ូតុងឆ្វេង-ស្តាំ */
        .tab-nav-btn {
            width: 36px;
            height: 36px;
            background: #fff;
            border: none;
            border-radius: 10px;
            color: #4a5568;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
            cursor: pointer;
        }

        .tab-nav-btn:hover {
            background: #3182ce;
            color: #fff;
        }

        /* Tab Container */
        .tab-container {
            display: flex;
            overflow-x: auto;
            scroll-behavior: smooth;
            scrollbar-width: none;
            /* សម្រាប់ Firefox */
            gap: 8px;
            flex: 1;
        }

        .tab-container::-webkit-scrollbar {
            display: none;
            /* លាក់ Scrollbar សម្រាប់ Chrome/Safari */
        }

        /* ស្ទីលរបស់ Tab នីមួយៗ */
        .tab {
            padding: 8px 18px;
            background: transparent;
            border-radius: 10px;
            white-space: nowrap;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            color: #4a5568;
            transition: all 0.3s ease;
        }

        /* នៅពេល Tab Active */
        .tab.active {
            background-color: #ffffff;
            color: #3182ce;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            transform: translateY(-1px);
        }

        .tab:hover:not(.active) {
            background-color: rgba(255, 255, 255, 0.5);
            color: #2d3748;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #0559c8;
            color: white;
            padding: 10px 20px;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo {
            font-size: 22px;
            font-weight: 500;
            display: flex;
            align-items: center;
        }

        .icons {
            display: flex;
            gap: 20px;
        }

        .icon {
            font-size: 20px;
        }

        .order-table-container {
            display: block;
            overflow-y: auto;
            height: calc(100vh - 300px);
        }

        .food-item {
            cursor: pointer;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 5px;
            justify-content: center;
        }

        .quantity-btn {
            cursor: pointer;
            padding: 0 10px;
        }

        .remove-btn {
            cursor: pointer;
            text-align: center;
        }

        .main-container {
            display: flex;
            padding: 10px;
            gap: 10px;
            margin: 0 auto;
            flex-wrap: wrap;
            height: calc(100vh - 60px);
        }

        .menu-section {
            flex: 1;
            min-width: 300px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            height: 100%;
            overflow: hidden;
        }

        .menu-header {
            padding: 10px;
        }

        .menu-content {
            flex: 1;
            overflow-y: auto;
            padding: 0 10px 10px 10px;
        }

        .order-section {
            flex: 1;
            min-width: 300px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            height: 100%;
            overflow: hidden;
        }

        .menu-header,
        .order-header {
            padding: 10px;
        }

        .menu-content,
        .order-content {
            flex: 1;
            overflow-y: auto;
            /* padding: 0 10px; */
        }

        .order-footer {
            /* padding: 15px; */
            background-color: #f9f9f9;
            /* position: relative; */
            min-height: 100px;
            /* margin-top: -45px; */
            overflow-y: auto;
            /* max-height: 200px; */
        }

        .discount-section {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            flex-wrap: wrap;
            gap: 5px;
            position: sticky;
            bottom: 10px;
            background-color: #f9f9f9;
            padding: 10px 0;
            z-index: 10;
        }

        .status-section {
            flex: 0.5;
            min-width: 250px;
            overflow-y: auto;
            padding: 10px;
        }

        .search-bar {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 10px;
        }

        .tab-navigation {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .tab-container {
            display: flex;
            overflow-x: hidden;
            flex: 1;
            scroll-behavior: smooth;
        }

        .tab {
            flex: 0 0 auto;
            text-align: center;
            padding: 8px 15px;
            border-bottom: 2px solid transparent;
            cursor: pointer;
            white-space: nowrap;
            min-width: 80px;
        }

        .tab.active {
            background-color: #f9c9bd;
            border-radius: 5px;
            font-weight: 500;
        }

        .tab-nav-btn {
            width: 30px;
            height: 30px;
            background-color: rgb(68, 183, 26);
            color: white;
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-weight: bold;
            margin: 0 5px;
        }

        .food-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
            gap: 10px;
        }

        .food-item {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .food-item img {
            height: 150px;
            width: 100%;
        }

        .food-info {
            padding: 5px;
            text-align: center;
        }

        .food-name {
            font-size: 12px;
            font-weight: 500;
        }

        .food-price {
            font-size: 14px;
            color: #ff5722;
            font-weight: 600;
        }

        .order-type {
            display: flex;
            background-color: #f0f0f0;
            border-radius: 5px;
            overflow: hidden;
            margin-bottom: 15px;
            overflow-x: auto;
        }

        .order-type-option {
            flex: 1;
            text-align: center;
            padding: 10px;
            cursor: pointer;
            white-space: nowrap;
            min-width: 80px;
        }

        .order-type-option.active {
            background-color: white;
            font-weight: 500;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 500px;
        }

        th,
        td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            font-weight: 500;
            position: sticky;
            top: 0;
            background-color: #1d6ef0;
            color: white;
            z-index: 10;
        }

        .quantity-btn {
            width: 24px;
            height: 24px;
            border: 1px solid #ddd;
            background-color: #f0f0f0;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            border-radius: 12px;
        }

        .quantity {
            margin: 0 10px;
        }

        .remove-btn {
            color: #999;
            cursor: pointer;
            font-weight: bold;
        }

        .total-section {
            margin-top: 10px;
            padding: 10px;
            background-color: #222;
            color: white;
            border-radius: 5px;
            text-align: right;
        }

        .action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
        }

        .action-btn {
            flex: 1;
            min-width: 115px;
            padding: 12px;
            border: none;
            border-radius: 5px;
            color: white;
            font-weight: 500;
            cursor: pointer;
        }

        .payment-btn {
            background-color: #7c4dff;
        }

        .print-btn {
            background-color: #2196f3;
        }

        .cancel-btn {
            background-color: #f44336;
        }

        .confirm-btn {
            background-color: #4caf50;
        }

        .confirm-btn:disabled {
            background-color: #a5d6a7;
            cursor: not-allowed;
            +opacity: 0.6;
        }

        .notification {
            position: relative;
        }

        .notification-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: #ff5722;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 500;
        }

        .order-card {
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 10px;
            margin-bottom: 10px;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
            margin-bottom: 5px;
        }

        .order-detail {
            display: flex;
            justify-content: space-between;
            color: #666;
            font-size: 14px;
            margin-bottom: 2px;
        }

        .running-orders {
            background-color: #f0f0f0;
            padding: 8px;
            text-align: center;
            border-radius: 5px;
            margin-bottom: 10px;
            font-weight: 500;
        }

        .discount-label {
            margin-right: 10px;
        }

        .discount-input {
            width: 100px;
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 3px;
        }

        .apply-discount {
            width: 30px;
            height: 30px;
            background-color: #4caf50;
            color: white;
            border: none;
            border-radius: 3px;
            margin-left: 5px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .item-name {
            color: #333;
            padding: 10px;
        }

        .item-price {
            color: #2e7d32;
            padding: 10px;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 5px;
            border-radius: 5px;
        }

        .quantity-btn {
            padding: 5px 10px;
            cursor: pointer;
            border-radius: 4px;
            color: white;
        }

        .quantity-minus {
            background-color: #ef5350;
        }

        .quantity-plus {
            background-color: #4caf50;
        }

        .quantity {
            color: #1976d2;
            font-weight: bold;
        }

        .item-total {
            color: #d81b60;
            padding: 10px;
        }

        .remove-btn {
            color: #b71c1c;
            font-size: 1.2em;
            cursor: pointer;
            padding: 10px;
            text-align: center;
        }

        .quantity-btn:hover {
            opacity: 0.9;
        }

        .remove-btn:hover {
            color: #ff1744;
        }

        .payment-status {
            margin-bottom: 10px;
            font-weight: 500;
        }

        @media (max-width: 1024px) {
            .main-container {
                flex-direction: column;
                height: auto;
                overflow: visible;
            }

            .menu-section,
            .order-content,
            .status-section {
                min-width: 100%;
                height: 500px;
                margin-bottom: 10px;
            }

            .order-table-container {
                max-height: calc(100vh - 300px);
            }

            .order-footer {
                max-height: 250px;
            }
        }

        @media (max-width: 600px) {
            .food-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .action-buttons {
                flex-direction: column;
            }

            .action-btn {
                width: 100%;
            }

            .header {
                flex-direction: column;
                gap: 10px;
            }

            body {
                height: auto;
                overflow: visible;
            }

            .order-table-container {
                max-height: calc(100vh - 250px);
            }

            .order-footer {
                max-height: 200px;
            }
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="icons">
            <div class="icon">
                <a href="{{ url('/') }}" class="nav-link @yield('dashboard')" role="menuitem"
                    @if (request()->is('/')) aria-current="page" @endif>
                    ☰</a>
            </div>
            <div class="icon">
                <!-- reports -->
                <a href="{{ route('reports.days') }}" class="nav-link @yield('reports')" role="menuitem"
                    @if (request()->is('/')) aria-current="page" @endif>
                    📅</a>
            </div>
            <div class="icon">
                <!-- products -->
                <a href="{{ url('/product') }}" class="nav-link @yield('products')" role="menuitem">
                    <i class="nav-icon bi bi-cart-fill"></i>
                </a>
            </div>
            <div class="icon">
                <!--user  -->
                <a href="{{ route('users.index') }}" class="nav-link @yield('users')" role="menuitem"
                    @if (request()->is('/')) aria-current="page" @endif>
                    <!-- icon people -->
                    <i class="nav-icon bi bi-people-fill"></i>
                </a>
            </div>
        </div>
        <div class="logo">ប្រព័ន្ធ POS</div>
    </div>
    <div class="main-container">
        <div class="menu-section">
            <div class="menu-header" style="padding: 15px; background: white; border-bottom: 1px solid #e2e8f0;">
                <div class="tab-navigation">
                    <button class="tab-nav-btn prev-btn">
                        <i class="bi bi-chevron-left"></i>
                    </button>
                    <div class="tab-container" id="tabContainer">
                        <div class="tab active" data-category="all">🍽️ ទាំងអស់</div>
                        @foreach ($categories as $cat)
                            <div class="tab" data-category="{{ $cat->id }}">
                                {{ $cat->name }}
                            </div>
                        @endforeach
                    </div>
                    <button class="tab-nav-btn next-btn">
                        <i class="bi bi-chevron-right"></i>
                    </button>
                    <div style="position: relative;">
                        <input type="text" class="search-bar" id="searchBar"
                            placeholder="ស្វែងរកមុខម្ហូប ឬភេសជ្ជៈ...">
                    </div>
                </div>
            </div>
            <div class="menu-content">
                <div class="food-grid" id="foodGrid">
                    @foreach ($products as $product)
                        <div class="food-item" data-product-id="{{ $product->id }}"
                            data-product-name="{{ $product->name }}" data-product-price="{{ $product->price }}">
                            @php
                                $imagePath = $product->image ? asset($product->image) : asset('imaga/image-no.jpg');
                            @endphp
                            <img src="{{ $imagePath }}" alt="{{ $product->name }}"
                                style="width: 100%; height: 150px; object-fit: cover;"
                                onerror="this.onerror=null; this.src='{{ asset('imaga/image-no.jpg') }}';">
                            <div class="food-info">
                                <div class="food-name" style="font-size: 15px">{{ $product->name }}</div>
                                <div class="food-price" style="font-size: 15px; color: #0d6efd; font-weight: bold;">
                                    ${{ number_format($product->price, 2) }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="order-section">
            <div class="order-content">
                <div class="order-table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ល.រ</th>
                                <th>ឈ្មោះផលិតផល</th>
                                <th>តម្លៃ</th>
                                <th>ចំនួន</th>
                                <th>សរុប</th>
                                <th>លុប</th>
                            </tr>
                        </thead>
                        <tbody id="orderTable">
                        </tbody>
                    </table>
                </div>
                <div class="order-footer">
                    <div class="payment-status" id="paymentStatus" style="color: red;">
                        សូមបញ្ចប់ការទូទាត់មុននឹងបញ្ជាក់
                    </div>
                    <div class="discount-section">
                        <div class="discount-label">បញ្ចុះតម្លៃ:</div>
                        <input type="text" class="discount-input" id="discountInput" placeholder="0">
                        <button class="apply-discount" id="applyDiscount">✓</button>
                    </div>
                    <div class="total-section">
                        <h4 id="grandTotal">សរុបសុទ្ធ: 0$</h4>
                    </div>
                    <div class="action-buttons">
                        <button class="action-btn payment-btn">ទូទាត់</button>
                        <button class="action-btn print-btn">បោះពុម្ពវិក័យប័ត្រ</button>
                        <button class="action-btn cancel-btn" id="cancelOrder">បោះបង់ការបញ្ជាទិញ</button>
                        <button class="action-btn confirm-btn" id="confirmOrder">បញ្ជាក់ការបញ្ជាទិញ</button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tabContainer = document.getElementById('tabContainer');
            const prevBtn = document.querySelector('.prev-btn');
            const nextBtn = document.querySelector('.next-btn');
            const tabs = document.querySelectorAll('.tab');
            const orderTable = document.getElementById('orderTable');
            const discountInput = document.getElementById('discountInput');
            const applyDiscount = document.getElementById('applyDiscount');
            const grandTotalElement = document.getElementById('grandTotal');
            const confirmOrderBtn = document.getElementById('confirmOrder');
            const cancelOrderBtn = document.getElementById('cancelOrder');
            const paymentBtn = document.querySelector('.payment-btn');
            const printBtn = document.querySelector('.print-btn');
            const searchBar = document.getElementById('searchBar');
            const foodGrid = document.getElementById('foodGrid');
            const foodItems = document.querySelectorAll('.food-item');
            const paymentStatus = document.getElementById('paymentStatus');

            let orderItems = [];
            let paymentCompleted = false; // Track payment status
            confirmOrderBtn.disabled = true;
            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    tabs.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');
                });
            });
            prevBtn.addEventListener('click', () => tabContainer.scrollLeft -= 200);
            nextBtn.addEventListener('click', () => tabContainer.scrollLeft += 200);
            searchBar.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                foodItems.forEach(item => {
                    const productName = item.getAttribute('data-product-name').toLowerCase();
                    item.style.display = productName.includes(searchTerm) ? 'block' : 'none';
                });
            });
            foodItems.forEach(item => {
                item.addEventListener('click', function() {
                    const productId = this.getAttribute('data-product-id');
                    const productName = this.getAttribute('data-product-name');
                    const productPrice = parseFloat(this.getAttribute('data-product-price'));

                    if (!orderItems.some(item => item.id === productId)) {
                        orderItems.push({
                            id: productId,
                            name: productName,
                            price: productPrice,
                            quantity: 1
                        });
                        updateOrderTable();
                    } else {
                        const existingItem = orderItems.find(item => item.id === productId);
                        existingItem.quantity++;
                        updateOrderTable();
                    }
                });
            });

            function updateOrderTable() {
                orderTable.innerHTML = '';
                let total = 0;

                orderItems.forEach((item, index) => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>P0${index + 1}</td>
                        <td class="item-name">${item.name}</td>
                        <td class="item-price">$${item.price.toFixed(2)}</td>
                        <td>
                            <div class="quantity-control">
                                <div class="quantity-btn quantity-minus" data-index="${index}" data-action="minus">-</div>
                                <div class="quantity">${item.quantity}</div>
                                <div class="quantity-btn quantity-plus" data-index="${index}" data-action="plus">+</div>
                            </div>
                        </td>
                        <td class="item-total">$${(item.price * item.quantity).toFixed(2)}</td>
                        <td class="remove-btn" data-index="${index}">×</td>
                    `;
                    orderTable.appendChild(row);
                    total += item.price * item.quantity;
                });

                const discount = parseFloat(discountInput.value) || 0;
                const grandTotal = total - discount;
                grandTotalElement.textContent = `សរុបសុទ្ធ: ${grandTotal.toFixed(2)}$`;
                confirmOrderBtn.disabled = !paymentCompleted || orderItems.length === 0;
                paymentStatus.textContent = paymentCompleted ?
                    'ការទូទាត់បានបញ្ចប់' :
                    'សូមបញ្ចប់ការទូទាត់មុននឹងបញ្ជាក់';
                paymentStatus.style.color = paymentCompleted ? 'green' : 'red';
                attachTableEventListeners();
            }

            function attachTableEventListeners() {
                document.querySelectorAll('.quantity-btn').forEach(button => {
                    button.addEventListener('click', function() {
                        const index = parseInt(this.getAttribute('data-index'));
                        const action = this.getAttribute('data-action');
                        if (action === 'plus') {
                            orderItems[index].quantity++;
                        } else if (action === 'minus' && orderItems[index].quantity > 1) {
                            orderItems[index].quantity--;
                        }
                        updateOrderTable();
                    });
                });
                document.querySelectorAll('.remove-btn').forEach(button => {
                    button.addEventListener('click', function() {
                        const index = parseInt(this.getAttribute('data-index'));
                        const itemName = orderItems[index].name;
                        Swal.fire({
                            title: `តើអ្នកប្រាកដទេចង់លុប ${itemName}?`,
                            showCancelButton: true,
                            confirmButtonText: 'បាទ/ចាស',
                            cancelButtonText: 'ទេ',
                            icon: 'warning'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                orderItems.splice(index, 1);
                                updateOrderTable();
                                Swal.fire('បានលុប!', `${itemName} ត្រូវបានលុបចេញ។`,
                                    'success');
                            }
                        });
                    });
                });
            }
            applyDiscount.addEventListener('click', function() {
                const discount = parseFloat(discountInput.value) || 0;
                if (discount < 0) {
                    Swal.fire('កំហុស', 'បញ្ចុះតម្លៃមិនអាចជាលេខអវិជ្ជមានបានទេ!', 'error');
                    discountInput.value = '';
                    return;
                }
                updateOrderTable();
            });
            cancelOrderBtn.addEventListener('click', function() {
                if (orderItems.length === 0) {
                    Swal.fire('កំហុស', 'មិនមានទំនិញនៅក្នុងការបញ្ជាទិញ!', 'error');
                    return;
                }
                Swal.fire({
                    title: 'តើអ្នកប្រាកដទេចង់បោះបង់ការបញ្ជាទិញ?',
                    showCancelButton: true,
                    confirmButtonText: 'បាទ/ចាស',
                    cancelButtonText: 'ទេ',
                    icon: 'warning'
                }).then((result) => {
                    if (result.isConfirmed) {
                        orderItems = [];
                        discountInput.value = '';
                        paymentCompleted = false;
                        updateOrderTable();
                        Swal.fire('បានបោះបង់!', 'ការបញ្ជាទិញត្រូវបានបោះបង់។', 'success');
                    }
                });
            });
            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    tabs.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');
                    const selectedCategory = this.getAttribute('data-category');
                    foodItems.forEach(item => {
                        const itemCategory = item.getAttribute('data-category');

                        if (selectedCategory === 'all' || itemCategory ===
                            selectedCategory) {
                            item.style.display = 'block';
                        } else {
                            item.style.display = 'none';
                        }
                    });
                });
            });
            paymentBtn.addEventListener('click', function() {
                if (orderItems.length === 0) {
                    Swal.fire('កំហុស', 'មិនមានទំនិញនៅក្នុងការបញ្ជាទិញ!', 'error');
                    return;
                }
                const grandTotal = parseFloat(grandTotalElement.textContent.replace('សរុបសុទ្ធ: ', ''));
                Swal.fire({
                    title: 'ជ្រើសរើសវិធីទូទាត់',
                    input: 'select',
                    inputOptions: {
                        'cash': 'សាច់ប្រាក់',
                        'card': 'កាតឥណទាន',
                        'mobile': 'ទូទាត់តាមទូរស័ព្ទ'
                    },
                    inputPlaceholder: 'ជ្រើសរើសវិធីទូទាត់',
                    showCancelButton: true,
                    confirmButtonText: 'បន្ត',
                    cancelButtonText: 'បោះបង់'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            title: 'បញ្ចូលចំនួនទឹកប្រាក់',
                            input: 'number',
                            inputPlaceholder: 'ចំនួនទឹកប្រាក់',
                            inputValue: grandTotal.toFixed(2),
                            showCancelButton: true,
                            confirmButtonText: 'បញ្ជាក់',
                            cancelButtonText: 'បោះបង់'
                        }).then((paymentResult) => {
                            if (paymentResult.isConfirmed) {
                                const paidAmount = parseFloat(paymentResult.value);
                                if (isNaN(paidAmount) || paidAmount < grandTotal) {
                                    Swal.fire('កំហុស', 'ចំនួនទឹកប្រាក់មិនគ្រប់គ្រាន់!',
                                        'error');
                                    return;
                                }
                                paymentCompleted = true;
                                updateOrderTable();
                                Swal.fire('ជោគជ័យ!',
                                    `បានជ្រើសរើសវិធីទូទាត់: ${result.value}`, 'success');
                            }
                        });
                    }
                });
            });
            printBtn.addEventListener('click', function() {
                if (orderItems.length === 0) {
                    Swal.fire('កំហុស', 'មិនមានទំនិញនៅក្នុងការបញ្ជាទិញ!', 'error');
                    return;
                }
                const discount = parseFloat(discountInput.value) || 0;
                const subtotal = orderItems.reduce((sum, item) => sum + item.price * item.quantity, 0);
                const totalQuantity = orderItems.reduce((sum, item) => sum + item.quantity, 0);
                const grandTotal = (subtotal - discount).toFixed(2);

                let orderTableHTML = '';
                orderItems.forEach(item => {
                    const sanitizedName = item.name.replace(/</g, '&lt;').replace(/>/g, '&gt;');
                    orderTableHTML += `
                        <tr>
                            <td>P0${orderItems.indexOf(item) + 1}</td>
                            <td>${sanitizedName}</td>
                            <td>${item.quantity}</td>
                            <td>$${item.price.toFixed(2)}</td>
                            <td>$${(item.price * item.quantity).toFixed(2)}</td>
                        </tr>
                    `;
                });
                orderTableHTML += `
                    <tr>
                        <td colspan="4" class="total-section">បរិមាណសរុប:</td>
                        <td>${totalQuantity}</td>
                    </tr>
                    <tr>
                        <td colspan="4" class="total-section">សរុបរង:</td>
                        <td>$${subtotal.toFixed(2)}</td>
                    </tr>
                    <tr>
                        <td colspan="4" class="total-section">បញ្ចុះតម្លៃ:</td>
                        <td>$${discount.toFixed(2)}</td>
                    </tr>
                    <tr>
                        <td colspan="4" class="total-section grand-total"><strong>សរុបសុទ្ធ:</strong></td>
                        <td class="grand-total"><strong>$${grandTotal}</strong></td>
                    </tr>
                `;
                const currentDate = new Date().toLocaleString('km-KH', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });
                const invoiceNumber = `INV-${Math.floor(Math.random() * 1000000)}`;
                const printWindow = window.open('', '_blank');
                printWindow.document.write(`
                    <html>
                        <head>
                            <title>វិក័យប័ត្រ</title>
                            <style>
                                @page {
                                    size: A5;
                                    margin: 10mm;
                                }
                                body {
                                    font-family: 'Rubik', sans-serif;
                                    padding: 10mm;
                                    margin: 0;
                                    font-size: 12px;
                                    direction: ltr;
                                }
                                table {
                                    width: 100%;
                                    border-collapse: collapse;
                                    margin-bottom: 10px;
                                }
                                th, td {
                                    border: 1px solid #000;
                                    padding: 4px;
                                    text-align: left;
                                }
                                th {
                                    background-color: #323131;
                                    color: white;
                                    font-weight: 500;
                                    font-size: 12px;
                                }
                                td {
                                    font-size: 12px;
                                }
                                h2 {
                                    text-align: center;
                                    font-size: 16px;
                                    margin-bottom: 10mm;
                                }
                                .invoice-info {
                                    margin-bottom: 10px;
                                    font-size: 10px;
                                }
                                .total-section {
                                    text-align: right;
                                    font-size: 12px;
                                }
                                .grand-total {
                                    font-weight: bold;
                                }
                            </style>
                            <link href="https://fonts.googleapis.com/css2?family=Rubik:wght@300;400;500;600;700&display=swap" rel="stylesheet">
                        </head>
                        <body>
                            <h2>វិក័យប័ត្រ</h2>
                            <div class="invoice-info">
                                <p>លេខវិក័យប័ត្រ: ${invoiceNumber}</p>
                                <p>កាលបរិច្ឆេទ: ${currentDate}</p>
                            </div>
                            <table>
                                <tr>
                                    <th>ល.រ</th>
                                    <th>ឈ្មោះទំនិញ</th>
                                    <th>បរិមាណ</th>
                                    <th>តម្លៃឯកតា</th>
                                    <th>សរុប</th>
                                </tr>
                                ${orderTableHTML}
                            </table>
                        </body>
                    </html>
                `);
                printWindow.document.close();
                printWindow.focus();
                printWindow.print();
                printWindow.close();
            });
            confirmOrderBtn.addEventListener('click', async function() {
                if (orderItems.length === 0) {
                    Swal.fire('កំហុស', 'មិនមានទំនិញនៅក្នុងការបញ្ជាទិញ!', 'error');
                    return;
                }
                if (!paymentCompleted) {
                    Swal.fire('កំហុស', 'សូមបញ្ចប់ការទូទាត់មុននឹងបញ្ជាក់ការបញ្ជាទិញ!', 'error');
                    return;
                }
                Swal.fire({
                    title: 'ជ្រើសរើសអតិថិជន',
                    input: 'select',
                    inputOptions: {
                        @foreach ($customers as $customer)
                            '{{ $customer->id }}': '{{ $customer->first_name }} {{ $customer->last_name }}',
                        @endforeach
                    },
                    inputPlaceholder: 'ជ្រើសរើសអតិថិជន',
                    showCancelButton: true,
                    confirmButtonText: 'បញ្ជាក់',
                    cancelButtonText: 'បោះបង់',
                    icon: 'question'
                }).then(async (result) => {
                    if (result.isConfirmed) {
                        confirmOrderBtn.disabled = true;
                        confirmOrderBtn.textContent = 'កំពុងដំណើរការ...';
                        const orderData = {
                            customer_id: result.value,
                            products: orderItems,
                            discount: parseFloat(discountInput.value) || 0,
                            grandTotal: parseFloat(grandTotalElement.textContent
                                .replace('សរុបសុទ្ធ: ', '')),
                            sale_date: new Date().toISOString()
                        };
                        try {
                            const response = await fetch('{{ route('sales.store') }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector(
                                        'meta[name="csrf-token"]').content,
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify(orderData)
                            });

                            if (!response.ok) {
                                const errorData = await response.json();
                                throw new Error(errorData.message ||
                                    `Server error: ${response.status}`);
                            }
                            const result = await response.json();
                            Swal.fire('ជោគជ័យ!',
                                `ការបញ្ជាទិញបានដាក់ជោគជ័យ! លេខការបញ្ជាទិញ: ${result.sale_id}`,
                                'success');
                            orderItems = [];
                            discountInput.value = '';
                            paymentCompleted = false;
                            updateOrderTable();
                        } catch (error) {
                            console.error('Fetch error:', error);
                            Swal.fire('កំហុស',
                                `បរាជ័យក្នុងការដាក់ការបញ្ជាទិញ: ${error.message}`,
                                'error');
                        } finally {
                            confirmOrderBtn.disabled = true;
                            confirmOrderBtn.textContent = 'បញ្ជាក់ការបញ្ជាទិញ';
                        }
                    }
                });
            });
            updateOrderTable();
        });
    </script>
</body>

</html>
