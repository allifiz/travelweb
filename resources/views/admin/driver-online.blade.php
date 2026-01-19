<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driver Online - WOB</title>
    <link rel="stylesheet" href="{{ asset('admin/css/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/driver-online.css') }}">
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
                    <h1>Cari Driver</h1>
                    <div class="header-actions">
                        <span class="selection-count">Dipilih <strong id="selectedCount">0</strong></span>
                        <button class="btn-secondary" id="btnCancel">Batal</button>
                        <button class="btn-primary" id="btnAssign">Tugaskan</button>
                        <button class="btn-more">
                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Search Section -->
                <div class="search-section">
                    <div class="search-container">
                        <svg class="search-icon" width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
                        </svg>
                        <input type="text" placeholder="Search" id="searchInput">
                    </div>
                </div>

                <!-- Driver Table -->
                <div class="driver-table-container">
                    <table class="driver-table">
                        <thead>
                            <tr>
                                <th>
                                    <input type="checkbox" class="custom-checkbox" id="selectAll">
                                </th>
                                <th>ID</th>
                                <th>Komunitas</th>
                                <th>Nama Driver</th>
                                <th>Trip Hari Ini</th>
                                <th>Kontak</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="driverTableBody">
                            <!-- Row 1 -->
                            <tr>
                                <td class="checkbox-cell">
                                    <input type="checkbox" class="custom-checkbox row-checkbox" data-id="98090">
                                </td>
                                <td>
                                    <span class="driver-id">#98090</span>
                                </td>
                                <td>
                                    <div class="community-info">
                                        <span class="community-name">WOG</span>
                                        <span class="community-desc">Wisata Offroad Garut</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="driver-name-cell">
                                        <div class="driver-icon">
                                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                        <span class="driver-name">Yopi Nugraha</span>
                                    </div>
                                </td>
                                <td class="trip-count">2</td>
                                <td class="contact-number">085432437862</td>
                                <td>
                                    <span class="status-badge dijual">
                                        <span class="status-dot"></span>
                                        Dijual
                                    </span>
                                </td>
                            </tr>

                            <!-- Row 2 -->
                            <tr>
                                <td class="checkbox-cell">
                                    <input type="checkbox" class="custom-checkbox row-checkbox" data-id="98088">
                                </td>
                                <td>
                                    <span class="driver-id">#98088</span>
                                </td>
                                <td>
                                    <div class="community-info">
                                        <span class="community-name">WOG</span>
                                        <span class="community-desc">Wisata Offroad Garut</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="driver-name-cell">
                                        <div class="driver-icon">
                                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                        <span class="driver-name">Soni Dewa</span>
                                    </div>
                                </td>
                                <td class="trip-count">1</td>
                                <td class="contact-number">085432437862</td>
                                <td>
                                    <span class="status-badge off">
                                        <span class="status-dot"></span>
                                        Off
                                    </span>
                                </td>
                            </tr>

                            <!-- Row 3 -->
                            <tr>
                                <td class="checkbox-cell">
                                    <input type="checkbox" class="custom-checkbox row-checkbox" data-id="98072">
                                </td>
                                <td>
                                    <span class="driver-id">#98072</span>
                                </td>
                                <td>
                                    <div class="community-info">
                                        <span class="community-name">WOG</span>
                                        <span class="community-desc">Wisata Offroad Garut</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="driver-name-cell">
                                        <div class="driver-icon">
                                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                        <span class="driver-name">Septa</span>
                                    </div>
                                </td>
                                <td class="trip-count">3</td>
                                <td class="contact-number">085432437862</td>
                                <td>
                                    <span class="status-badge dijual">
                                        <span class="status-dot"></span>
                                        Dijual
                                    </span>
                                </td>
                            </tr>

                            <!-- Row 4 -->
                            <tr>
                                <td class="checkbox-cell">
                                    <input type="checkbox" class="custom-checkbox row-checkbox" data-id="98060">
                                </td>
                                <td>
                                    <span class="driver-id">#98060</span>
                                </td>
                                <td>
                                    <div class="community-info">
                                        <span class="community-name">WOG</span>
                                        <span class="community-desc">Wisata Offroad Garut</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="driver-name-cell">
                                        <div class="driver-icon">
                                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                        <span class="driver-name">Hilman</span>
                                    </div>
                                </td>
                                <td class="trip-count">4</td>
                                <td class="contact-number">085432437862</td>
                                <td>
                                    <span class="status-badge online">
                                        <span class="status-dot"></span>
                                        Online
                                    </span>
                                </td>
                            </tr>

                            <!-- Row 5 -->
                            <tr>
                                <td class="checkbox-cell">
                                    <input type="checkbox" class="custom-checkbox row-checkbox" data-id="97985">
                                </td>
                                <td>
                                    <span class="driver-id">#97985</span>
                                </td>
                                <td>
                                    <div class="community-info">
                                        <span class="community-name">WOG</span>
                                        <span class="community-desc">Wisata Offroad Garut</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="driver-name-cell">
                                        <div class="driver-icon">
                                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                        <span class="driver-name">Zaki</span>
                                    </div>
                                </td>
                                <td class="trip-count">1</td>
                                <td class="contact-number">085432437862</td>
                                <td>
                                    <span class="status-badge online">
                                        <span class="status-dot"></span>
                                        Online
                                    </span>
                                </td>
                            </tr>

                            <!-- Row 6 -->
                            <tr>
                                <td class="checkbox-cell">
                                    <input type="checkbox" class="custom-checkbox row-checkbox" data-id="97898">
                                </td>
                                <td>
                                    <span class="driver-id">#97898</span>
                                </td>
                                <td>
                                    <div class="community-info">
                                        <span class="community-name">WOG</span>
                                        <span class="community-desc">Wisata Offroad Garut</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="driver-name-cell">
                                        <div class="driver-icon">
                                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                        <span class="driver-name">Syahrul</span>
                                    </div>
                                </td>
                                <td class="trip-count">2</td>
                                <td class="contact-number">085432437862</td>
                                <td>
                                    <span class="status-badge online">
                                        <span class="status-dot"></span>
                                        Online
                                    </span>
                                </td>
                            </tr>

                            <!-- Row 7 -->
                            <tr>
                                <td class="checkbox-cell">
                                    <input type="checkbox" class="custom-checkbox row-checkbox" data-id="97887">
                                </td>
                                <td>
                                    <span class="driver-id">#97887</span>
                                </td>
                                <td>
                                    <div class="community-info">
                                        <span class="community-name">WJG</span>
                                        <span class="community-desc">Wisata Jeep Garut</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="driver-name-cell">
                                        <div class="driver-icon">
                                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                        <span class="driver-name">Ilham</span>
                                    </div>
                                </td>
                                <td class="trip-count">2</td>
                                <td class="contact-number">085432437862</td>
                                <td>
                                    <span class="status-badge online">
                                        <span class="status-dot"></span>
                                        Online
                                    </span>
                                </td>
                            </tr>

                            <!-- Row 8 -->
                            <tr>
                                <td class="checkbox-cell">
                                    <input type="checkbox" class="custom-checkbox row-checkbox" data-id="97653">
                                </td>
                                <td>
                                    <span class="driver-id">#97653</span>
                                </td>
                                <td>
                                    <div class="community-info">
                                        <span class="community-name">JapJip</span>
                                        <span class="community-desc">Jajap Jip Garut</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="driver-name-cell">
                                        <div class="driver-icon">
                                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                        <span class="driver-name">bangbang</span>
                                    </div>
                                </td>
                                <td class="trip-count">2</td>
                                <td class="contact-number">085432437862</td>
                                <td>
                                    <span class="status-badge off">
                                        <span class="status-dot"></span>
                                        Off
                                    </span>
                                </td>
                            </tr>

                            <!-- Row 9 -->
                            <tr>
                                <td class="checkbox-cell">
                                    <input type="checkbox" class="custom-checkbox row-checkbox" data-id="97452">
                                </td>
                                <td>
                                    <span class="driver-id">#97452</span>
                                </td>
                                <td>
                                    <div class="community-info">
                                        <span class="community-name">WJG</span>
                                        <span class="community-desc">Wisata Jeep Garut</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="driver-name-cell">
                                        <div class="driver-icon">
                                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                        <span class="driver-name">Mulyana</span>
                                    </div>
                                </td>
                                <td class="trip-count">2</td>
                                <td class="contact-number">085432437862</td>
                                <td>
                                    <span class="status-badge online">
                                        <span class="status-dot"></span>
                                        Online
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <script src="{{ asset('admin/js/navbar.js') }}"></script>
    <script src="{{ asset('admin/js/dashboard.js') }}"></script>
    <script src="{{ asset('admin/js/driver-online.js') }}"></script>
</body>
</html>
