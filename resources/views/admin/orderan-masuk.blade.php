<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orderan Masuk - WOB</title>
    <link rel="stylesheet" href="{{ asset('admin/css/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/orderan-masuk.css') }}">
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        @include('components.admin.sidebar')
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Navbar -->
            @include('components.admin.navbar')
            
            <!-- Content Area -->
            <div class="content-area">
                <!-- Page Header -->
                <div class="page-header">
                    <h1>Orderan Masuk</h1>
                    
                    <!-- Search Box -->
                    <div class="search-container">
                        <div class="search-box">
                            <svg class="search-icon" width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
                            </svg>
                            <input type="text" placeholder="Search" id="searchInput">
                        </div>
                    </div>
                </div>

                <!-- Orders Container -->
                <div class="orders-container" id="ordersContainer">
                    <!-- Order Card 1 -->
                    <div class="order-card" data-order-id="1" data-customer="Riska Susanti" data-package="Pesanan Paket Gunung Guntur Sunrise">
                        <div class="order-icon">
                            <svg width="24" height="24" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="order-info">
                            <h3 class="order-title">
                                Pesanan Paket Gunung Guntur Sunrise
                                <span class="order-id">#gt11</span>
                            </h3>
                            <div class="order-meta">
                                <span class="order-date">10 Agustus 2024</span>
                                <span class="order-customer">Riska Susanti</span>
                            </div>
                        </div>
                        <div class="order-actions">
                            <button class="btn-action btn-cancel" onclick="cancelOrder(1)">Cancel</button>
                            <button class="btn-action btn-accept" onclick="acceptOrder(1)">Terima</button>
                        </div>
                        <div class="customer-avatar-placeholder">RS</div>
                        <button class="btn-message" onclick="openMessage(1)">
                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 5a2 2 0 012-2h12a2 2 0 012 2v10a2 2 0 01-2 2H4a2 2 0 01-2-2V5zm3.293 1.293a1 1 0 011.414 0l3.293 3.293 3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Order Card 2 -->
                    <div class="order-card" data-order-id="2" data-customer="Yana Mulyana" data-package="Pesanan Paket Cirorek">
                        <div class="order-icon">
                            <svg width="24" height="24" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="order-info">
                            <h3 class="order-title">
                                Pesanan Paket Cirorek
                                <span class="order-id">#cr22</span>
                            </h3>
                            <div class="order-meta">
                                <span class="order-date">17 Agustus 2025</span>
                                <span class="order-customer">Yana Mulyana</span>
                            </div>
                        </div>
                        <div class="order-actions">
                            <button class="btn-action btn-cancel" onclick="cancelOrder(2)">Cancel</button>
                            <button class="btn-action btn-accept" onclick="acceptOrder(2)">Terima</button>
                        </div>
                        <div class="customer-avatar-placeholder">YM</div>
                        <button class="btn-message" onclick="openMessage(2)">
                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 5a2 2 0 012-2h12a2 2 0 012 2v10a2 2 0 01-2 2H4a2 2 0 01-2-2V5zm3.293 1.293a1 1 0 011.414 0l3.293 3.293 3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Order Card 3 -->
                    <div class="order-card" data-order-id="3" data-customer="Budi Santoso" data-package="Pesanan Paket Cihanyawar">
                        <div class="order-icon">
                            <svg width="24" height="24" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="order-info">
                            <h3 class="order-title">
                                Pesanan Paket Cihanyawar
                                <span class="order-id">#ch33</span>
                            </h3>
                            <div class="order-meta">
                                <span class="order-date">20 Agustus 2025</span>
                                <span class="order-customer">Budi Santoso</span>
                            </div>
                        </div>
                        <div class="order-actions">
                            <button class="btn-action btn-cancel" onclick="cancelOrder(3)">Cancel</button>
                            <button class="btn-action btn-accept" onclick="acceptOrder(3)">Terima</button>
                        </div>
                        <div class="customer-avatar-placeholder">BS</div>
                        <button class="btn-message" onclick="openMessage(3)">
                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 5a2 2 0 012-2h12a2 2 0 012 2v10a2 2 0 01-2 2H4a2 2 0 01-2-2V5zm3.293 1.293a1 1 0 011.414 0l3.293 3.293 3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Order Card 4 -->
                    <div class="order-card" data-order-id="4" data-customer="Siti Nurhaliza" data-package="Pesanan Paket Cibeureum">
                        <div class="order-icon">
                            <svg width="24" height="24" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="order-info">
                            <h3 class="order-title">
                                Pesanan Paket Cibeureum
                                <span class="order-id">#cb44</span>
                            </h3>
                            <div class="order-meta">
                                <span class="order-date">22 Agustus 2025</span>
                                <span class="order-customer">Siti Nurhaliza</span>
                            </div>
                        </div>
                        <div class="order-actions">
                            <button class="btn-action btn-cancel" onclick="cancelOrder(4)">Cancel</button>
                            <button class="btn-action btn-accept" onclick="acceptOrder(4)">Terima</button>
                        </div>
                        <div class="customer-avatar-placeholder">SN</div>
                        <button class="btn-message" onclick="openMessage(4)">
                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 5a2 2 0 012-2h12a2 2 0 012 2v10a2 2 0 01-2 2H4a2 2 0 01-2-2V5zm3.293 1.293a1 1 0 011.414 0l3.293 3.293 3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Order Card 5 -->
                    <div class="order-card" data-order-id="5" data-customer="Ahmad Dahlan" data-package="Pesanan Paket Gunung Guntur">
                        <div class="order-icon">
                            <svg width="24" height="24" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="order-info">
                            <h3 class="order-title">
                                Pesanan Paket Gunung Guntur
                                <span class="order-id">#gg55</span>
                            </h3>
                            <div class="order-meta">
                                <span class="order-date">25 Agustus 2025</span>
                                <span class="order-customer">Ahmad Dahlan</span>
                            </div>
                        </div>
                        <div class="order-actions">
                            <button class="btn-action btn-cancel" onclick="cancelOrder(5)">Cancel</button>
                            <button class="btn-action btn-accept" onclick="acceptOrder(5)">Terima</button>
                        </div>
                        <div class="customer-avatar-placeholder">AD</div>
                        <button class="btn-message" onclick="openMessage(5)">
                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 5a2 2 0 012-2h12a2 2 0 012 2v10a2 2 0 01-2 2H4a2 2 0 01-2-2V5zm3.293 1.293a1 1 0 011.414 0l3.293 3.293 3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Empty State (hidden by default) -->
                <div class="empty-state" id="emptyState" style="display: none;">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                    </svg>
                    <h3>Tidak ada orderan</h3>
                    <p>Belum ada orderan masuk saat ini</p>
                </div>
            </div>
        </div>
    </div>
    
    <script src="{{ asset('admin/js/navbar.js') }}"></script>
    <script src="{{ asset('admin/js/dashboard.js') }}"></script>
    <script src="{{ asset('admin/js/orderan-masuk.js') }}"></script>
</body>
</html>
