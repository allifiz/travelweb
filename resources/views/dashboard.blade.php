<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - WOB</title>
    <link rel="stylesheet" href="{{ asset('admin/css/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/dashboard.css') }}">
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
                
                

                <!-- Stats Cards -->
                <div class="stats-grid">
                    <!-- Pendapatan Card -->
                    <div class="stat-card">
                        <div class="stat-icon green">
                            <svg width="24" height="24" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"/>
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Pendapatan</div>
                            <div class="stat-value">Rp. 500.000</div>
                            <div class="stat-change positive">+6.50% Sebulan Terakhir</div>
                        </div>
                    </div>
                    
                    <!-- Jumlah Driver Card -->
                    <div class="stat-card">
                        <div class="stat-icon pink">
                            <svg width="24" height="24" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                            </svg>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Jumlah Driver</div>
                            <div class="stat-value">34</div>
                            <div class="stat-change positive">+2.50% Sebulan terakhir</div>
                        </div>
                    </div>
                    
                    <!-- Jumlah Trip Card -->
                    <div class="stat-card">
                        <div class="stat-icon blue">
                            <svg width="24" height="24" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Jumlah Trip</div>
                            <div class="stat-value">20</div>
                            <div class="stat-change positive">+4.70% Sebulan Terakhir</div>
                        </div>
                    </div>
                </div>
                
                <!-- Main Grid: Driver List, Calendar, Detail -->
                <div class="main-grid">
                    <!-- Driver List -->
                    <div class="driver-card">
                        <div class="card-header">
                            <h3 class="card-title">Driver</h3>
                            <button class="card-options">
                                <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"/>
                                </svg>
                            </button>
                        </div>
                        <table class="driver-list-table">
                            <thead>
                                <tr>
                                    <th>Nama Driver</th>
                                    <th>Jumlah Trip</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="driver-info">
                                            <img src="https://ui-avatars.com/api/?name=Soni+Dewa&background=3b82f6&color=fff" alt="Soni Dewa" class="driver-avatar">
                                            <div class="driver-details">
                                                <span class="driver-name">Soni Dewa</span>
                                                <span class="driver-time">5 minutes ago</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="driver-trips">2</td>
                                    <td>
                                        <span class="status-badge online">
                                            <span class="status-dot"></span>
                                            Online
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="driver-info">
                                            <img src="https://ui-avatars.com/api/?name=Septa&background=ec4899&color=fff" alt="Septa" class="driver-avatar">
                                            <div class="driver-details">
                                                <span class="driver-name">Septa</span>
                                                <span class="driver-time">35 minutes ago</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="driver-trips">3</td>
                                    <td>
                                        <span class="status-badge online">
                                            <span class="status-dot"></span>
                                            Online
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="driver-info">
                                            <img src="https://ui-avatars.com/api/?name=Hilmi&background=10b981&color=fff" alt="Hilmi" class="driver-avatar">
                                            <div class="driver-details">
                                                <span class="driver-name">Hilmi</span>
                                                <span class="driver-time">1 hour ago</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="driver-trips">2</td>
                                    <td>
                                        <span class="status-badge inactive">
                                            <span class="status-dot"></span>
                                            Di Jalur
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="driver-info">
                                            <img src="https://ui-avatars.com/api/?name=Rangga&background=f59e0b&color=fff" alt="Rangga" class="driver-avatar">
                                            <div class="driver-details">
                                                <span class="driver-name">Rangga</span>
                                                <span class="driver-time">4 day ago</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="driver-trips">1</td>
                                    <td>
                                        <span class="status-badge online">
                                            <span class="status-dot"></span>
                                            Online
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="driver-info">
                                            <img src="https://ui-avatars.com/api/?name=Badrul&background=ef4444&color=fff" alt="Badrul" class="driver-avatar">
                                            <div class="driver-details">
                                                <span class="driver-name">Badrul</span>
                                                <span class="driver-time">1 day ago</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="driver-trips">3</td>
                                    <td>
                                        <span class="status-badge offline">
                                            <span class="status-dot"></span>
                                            Off
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Calendar Jadwal -->
                    <div class="calendar-card">
                        <div class="card-header">
                            <h3 class="card-title">Jadwal</h3>
                        </div>
                        <div class="calendar-header">
                            <div class="calendar-month">Agustus, 2025</div>
                            <div class="calendar-nav">
                                <button>&lt;</button>
                                <button>&gt;</button>
                            </div>
                        </div>
                        <div class="calendar-grid">
                            <div class="calendar-day-header">S</div>
                            <div class="calendar-day-header">M</div>
                            <div class="calendar-day-header">T</div>
                            <div class="calendar-day-header">W</div>
                            <div class="calendar-day-header">T</div>
                            <div class="calendar-day-header">F</div>
                            <div class="calendar-day-header">S</div>
                            
                            <div class="calendar-day inactive">28</div>
                            <div class="calendar-day inactive">29</div>
                            <div class="calendar-day">30</div>
                            <div class="calendar-day">1</div>
                            <div class="calendar-day">2</div>
                            <div class="calendar-day">3</div>
                            <div class="calendar-day">4</div>
                            
                            <div class="calendar-day">5</div>
                            <div class="calendar-day">6</div>
                            <div class="calendar-day">7</div>
                            <div class="calendar-day">8</div>
                            <div class="calendar-day">9</div>
                            <div class="calendar-day">10</div>
                            <div class="calendar-day">11</div>
                            
                            <div class="calendar-day">12</div>
                            <div class="calendar-day">13</div>
                            <div class="calendar-day">14</div>
                            <div class="calendar-day">15</div>
                            <div class="calendar-day">16</div>
                            <div class="calendar-day">17</div>
                            <div class="calendar-day today">18</div>
                            
                            <div class="calendar-day">19</div>
                            <div class="calendar-day">20</div>
                            <div class="calendar-day">21</div>
                            <div class="calendar-day">22</div>
                            <div class="calendar-day">23</div>
                            <div class="calendar-day">24</div>
                            <div class="calendar-day">25</div>
                            
                            <div class="calendar-day">26</div>
                            <div class="calendar-day">27</div>
                            <div class="calendar-day">28</div>
                            <div class="calendar-day">29</div>
                            <div class="calendar-day">30</div>
                            <div class="calendar-day">31</div>
                            <div class="calendar-day inactive"></div>
                        </div>
                    </div>
                    
                    <!-- Detail Jadwal -->
                    <div class="detail-card">
                        <div class="card-header">
                            <h3 class="card-title">Detail</h3>
                        </div>
                        <div class="schedule-list">
                            <div class="schedule-item">
                                <div class="schedule-icon beige">
                                    <svg width="24" height="24" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div class="schedule-info">
                                    <div class="schedule-name">Gunung Guntur Sunrise</div>
                                    <div class="schedule-time">02 Agustus, 10:30 WIB</div>
                                </div>
                                <span class="schedule-status dijual">Dijual</span>
                            </div>
                            
                            <div class="schedule-item">
                                <div class="schedule-icon lime">
                                    <svg width="24" height="24" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div class="schedule-info">
                                    <div class="schedule-name">Cirorek</div>
                                    <div class="schedule-time">5 Agustus, 13:30 WIB</div>
                                </div>
                                <span class="schedule-status selesai">Selesai</span>
                            </div>
                            
                            <div class="schedule-item">
                                <div class="schedule-icon beige">
                                    <svg width="24" height="24" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div class="schedule-info">
                                    <div class="schedule-name">Cihanyawar</div>
                                    <div class="schedule-time">18 Agustus, 07:40 WIB</div>
                                </div>
                                <span class="schedule-status terjadwal">terjadwal</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- TOP JALUR Table -->
                <div class="top-jalur-card">
                    <div class="card-header">
                        <h3 class="card-title">TOP JALUR</h3>
                        <button class="card-options">
                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"/>
                            </svg>
                        </button>
                    </div>
                    <table class="top-jalur-table">
                        <thead>
                            <tr>
                                <th>Paket</th>
                                <th>Harga</th>
                                <th>Total Trip</th>
                                <th>Pendapatan</th>
                                <th>Graphik Bulan Ini</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="jalur-info">
                                        <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=100&h=100&fit=crop" alt="Gunung Guntur" class="jalur-img">
                                        <span class="jalur-name">LAVA TOUR GUNUNG GUNTUR</span>
                                    </div>
                                </td>
                                <td class="jalur-price">Rp. 450.000</td>
                                <td class="jalur-trips">55</td>
                                <td class="jalur-revenue">Rp. 24.750.000</td>
                                <td>
                                    <div class="jalur-graph">
                                        <div class="progress-bar">
                                            <div class="progress-fill" style="width: 55%;"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="jalur-percentage">55%</td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="jalur-info">
                                        <img src="https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=100&h=100&fit=crop" alt="Hutan Pinus" class="jalur-img">
                                        <span class="jalur-name">HUTAN PINUS CIROREK</span>
                                    </div>
                                </td>
                                <td class="jalur-price">Rp. 450.000</td>
                                <td class="jalur-trips">20</td>
                                <td class="jalur-revenue">Rp. 9.000.000</td>
                                <td>
                                    <div class="jalur-graph">
                                        <div class="progress-bar">
                                            <div class="progress-fill" style="width: 18%;"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="jalur-percentage">18%</td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="jalur-info">
                                        <img src="https://images.unsplash.com/photo-1483728642387-6c3bdd6c93e5?w=100&h=100&fit=crop" alt="Curug" class="jalur-img">
                                        <span class="jalur-name">CURUG CIHANYAWAR</span>
                                    </div>
                                </td>
                                <td class="jalur-price">Rp. 450.000</td>
                                <td class="jalur-trips">15</td>
                                <td class="jalur-revenue">Rp. 6.750.000</td>
                                <td>
                                    <div class="jalur-graph">
                                        <div class="progress-bar">
                                            <div class="progress-fill" style="width: 8%;"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="jalur-percentage">8%</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <script src="{{ asset('admin/js/navbar.js') }}"></script>
    <script src="{{ asset('admin/js/dashboard.js') }}"></script>
</body>
</html>
