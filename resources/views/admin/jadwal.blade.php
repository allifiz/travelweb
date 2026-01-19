<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Orderan - WOB</title>
    <link rel="stylesheet" href="{{ asset('admin/css/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/jadwal.css') }}">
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
                    <h1>Detail Orderan</h1>
                    <div class="header-search">
                        <svg class="search-icon" width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
                        </svg>
                        <input type="text" placeholder="Search" id="searchInput">
                    </div>
                </div>

                <!-- Jadwal Table -->
                <div class="jadwal-table-container">
                    <table class="jadwal-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Paket Offroad (Jalur)</th>
                                <th>Nama Pelanggan</th>
                                <th>Tipe</th>
                                <th>Tanggal</th>
                                <th>Jumlah Peserta</th>
                                <th>Driver</th>
                                <th>Deposit</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="jadwalTableBody">
                            <!-- Row 1 -->
                            <tr data-id="222" data-paket="Gunung Guntur" data-customer="Riska Susanti" data-driver="Soni Dewa" data-status="terjadwal">
                                <td class="order-id-cell">#222</td>
                                <td>
                                    <div class="paket-info">
                                        <div class="paket-icon">
                                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M5.5 16a3.5 3.5 0 01-.369-6.98 4 4 0 117.753-1.977A4.5 4.5 0 1113.5 16h-8z"/>
                                            </svg>
                                        </div>
                                        <span class="paket-name">Gunung Guntur</span>
                                    </div>
                                </td>
                                <td class="customer-name">Riska Susanti</td>
                                <td class="tipe-cell">Sunrise</td>
                                <td class="tanggal-cell">10 Agustus 2025</td>
                                <td class="peserta-cell">4 Orang</td>
                                <td class="driver-cell">Soni Dewa</td>
                                <td class="deposit-cell">Rp. 250.000</td>
                                <td>
                                    <span class="status-badge status-terjadwal">Terjadwal</span>
                                </td>
                            </tr>

                            <!-- Row 2 -->
                            <tr data-id="333" data-paket="Cirorek" data-customer="Yana Mulyana" data-driver="Septa" data-status="ditolak">
                                <td class="order-id-cell">#333</td>
                                <td>
                                    <div class="paket-info">
                                        <div class="paket-icon">
                                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                        <span class="paket-name">Cirorek</span>
                                    </div>
                                </td>
                                <td class="customer-name">Yana Mulyana</td>
                                <td class="tipe-cell">Long</td>
                                <td class="tanggal-cell">17 Agustus 2025</td>
                                <td class="peserta-cell">6 Orang</td>
                                <td class="driver-cell">Septa</td>
                                <td class="deposit-cell">Rp. 250.000</td>
                                <td>
                                    <span class="status-badge status-ditolak">Ditolak driver</span>
                                </td>
                            </tr>

                            <!-- Row 3 -->
                            <tr data-id="444" data-paket="Cihanyawar" data-customer="Budi Santoso" data-driver="Jajang" data-status="terjadwal">
                                <td class="order-id-cell">#444</td>
                                <td>
                                    <div class="paket-info">
                                        <div class="paket-icon">
                                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M5.5 2a3.5 3.5 0 101.665 6.58L8.585 10l-1.42 1.42a3.5 3.5 0 101.414 1.414l8.128-8.127a1 1 0 00-1.414-1.414L7.165 11.42a3.5 3.5 0 10-1.665-6.58z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                        <span class="paket-name">Cihanyawar</span>
                                    </div>
                                </td>
                                <td class="customer-name">Budi Santoso</td>
                                <td class="tipe-cell">Medium</td>
                                <td class="tanggal-cell">15 Agustus 2025</td>
                                <td class="peserta-cell">5 Orang</td>
                                <td class="driver-cell">Jajang</td>
                                <td class="deposit-cell">Rp. 300.000</td>
                                <td>
                                    <span class="status-badge status-terjadwal">Terjadwal</span>
                                </td>
                            </tr>

                            <!-- Row 4 -->
                            <tr data-id="555" data-paket="Cibeureum" data-customer="Siti Nurhaliza" data-driver="Sahrul" data-status="selesai">
                                <td class="order-id-cell">#555</td>
                                <td>
                                    <div class="paket-info">
                                        <div class="paket-icon">
                                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z"/>
                                            </svg>
                                        </div>
                                        <span class="paket-name">Cibeureum</span>
                                    </div>
                                </td>
                                <td class="customer-name">Siti Nurhaliza</td>
                                <td class="tipe-cell">Long</td>
                                <td class="tanggal-cell">12 Agustus 2025</td>
                                <td class="peserta-cell">3 Orang</td>
                                <td class="driver-cell">Sahrul</td>
                                <td class="deposit-cell">Rp. 200.000</td>
                                <td>
                                    <span class="status-badge status-selesai">Selesai</span>
                                </td>
                            </tr>

                            <!-- Row 5 -->
                            <tr data-id="666" data-paket="Gunung Guntur Sunrise" data-customer="Ahmad Dahlan" data-driver="Mulyana" data-status="menunggu">
                                <td class="order-id-cell">#666</td>
                                <td>
                                    <div class="paket-info">
                                        <div class="paket-icon">
                                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                        <span class="paket-name">Gunung Guntur Sunrise</span>
                                    </div>
                                </td>
                                <td class="customer-name">Ahmad Dahlan</td>
                                <td class="tipe-cell">Sunrise</td>
                                <td class="tanggal-cell">20 Agustus 2025</td>
                                <td class="peserta-cell">7 Orang</td>
                                <td class="driver-cell">Mulyana</td>
                                <td class="deposit-cell">Rp. 350.000</td>
                                <td>
                                    <span class="status-badge status-menunggu">Menunggu</span>
                                </td>
                            </tr>

                            <!-- Row 6 -->
                            <tr data-id="777" data-paket="Cirorek" data-customer="Dewi Lestari" data-driver="Zaki" data-status="dibatalkan">
                                <td class="order-id-cell">#777</td>
                                <td>
                                    <div class="paket-info">
                                        <div class="paket-icon">
                                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                        <span class="paket-name">Cirorek</span>
                                    </div>
                                </td>
                                <td class="customer-name">Dewi Lestari</td>
                                <td class="tipe-cell">Medium</td>
                                <td class="tanggal-cell">18 Agustus 2025</td>
                                <td class="peserta-cell">4 Orang</td>
                                <td class="driver-cell">Zaki</td>
                                <td class="deposit-cell">Rp. 250.000</td>
                                <td>
                                    <span class="status-badge status-dibatalkan">Dibatalkan</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Empty State (hidden by default) -->
                <div class="empty-state" id="emptyState" style="display: none;">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <h3>Tidak ada jadwal</h3>
                    <p>Belum ada jadwal orderan saat ini</p>
                </div>
            </div>
        </div>
    </div>
    
    <script src="{{ asset('admin/js/navbar.js') }}"></script>
    <script src="{{ asset('admin/js/dashboard.js') }}"></script>
    <script src="{{ asset('admin/js/jadwal.js') }}"></script>
</body>
</html>
