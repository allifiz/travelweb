<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Driver - WOB</title>
    <link rel="stylesheet" href="{{ asset('admin/css/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/data-driver.css') }}">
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
                    <h1>Data Driver</h1>
                    <div class="header-right">
                        <div class="header-search">
                            <svg class="search-icon" width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
                            </svg>
                            <input type="text" placeholder="Search" id="searchInput">
                        </div>
                        <button class="btn-add" id="btnAddDriver">
                            Tambah Mitra
                        </button>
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
                                <th>Nama Driver</th>
                                <th>Alamat</th>
                                <th>Kontak</th>
                                <th>Tipe Mobil</th>
                                <th>Komunitas</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="driverTableBody">
                            <!-- Row 1 - Yopi Nugraha -->
                            <tr>
                                <td class="checkbox-cell">
                                    <input type="checkbox" class="custom-checkbox row-checkbox" data-id="1">
                                </td>
                                <td>
                                    <div class="driver-info">
                                        <div class="driver-icon">YN</div>
                                        <span class="driver-name">Yopi Nugraha</span>
                                    </div>
                                </td>
                                <td class="driver-address">Cibunar, Garut</td>
                                <td class="driver-contact">087611827318</td>
                                <td class="driver-car-type">Katana</td>
                                <td><span class="driver-community">WOG</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-action btn-edit" onclick="editDriver(1)">
                                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                                            </svg>
                                        </button>
                                        <button class="btn-action btn-delete" onclick="deleteDriver(1)">
                                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Row 2 - Soni Dewa -->
                            <tr>
                                <td class="checkbox-cell">
                                    <input type="checkbox" class="custom-checkbox row-checkbox" data-id="2">
                                </td>
                                <td>
                                    <div class="driver-info">
                                        <div class="driver-icon">SD</div>
                                        <span class="driver-name">Soni Dewa</span>
                                    </div>
                                </td>
                                <td class="driver-address">Cikelet, Garut</td>
                                <td class="driver-contact">089742671262</td>
                                <td class="driver-car-type">Katana</td>
                                <td><span class="driver-community">WOG</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-action btn-edit" onclick="editDriver(2)">
                                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                                            </svg>
                                        </button>
                                        <button class="btn-action btn-delete" onclick="deleteDriver(2)">
                                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Row 3 - Septa -->
                            <tr>
                                <td class="checkbox-cell">
                                    <input type="checkbox" class="custom-checkbox row-checkbox" data-id="3">
                                </td>
                                <td>
                                    <div class="driver-info">
                                        <div class="driver-icon">S</div>
                                        <span class="driver-name">Septa</span>
                                    </div>
                                </td>
                                <td class="driver-address">Sukaregeng, Garut</td>
                                <td class="driver-contact">089626352635</td>
                                <td class="driver-car-type">Katana</td>
                                <td><span class="driver-community">WOG</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-action btn-edit" onclick="editDriver(3)">
                                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                                            </svg>
                                        </button>
                                        <button class="btn-action btn-delete" onclick="deleteDriver(3)">
                                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Row 4 - Jajang -->
                            <tr>
                                <td class="checkbox-cell">
                                    <input type="checkbox" class="custom-checkbox row-checkbox" data-id="4">
                                </td>
                                <td>
                                    <div class="driver-info">
                                        <div class="driver-icon">J</div>
                                        <span class="driver-name">Jajang</span>
                                    </div>
                                </td>
                                <td class="driver-address">Banyuresmi, Garut</td>
                                <td class="driver-contact">085213623837</td>
                                <td class="driver-car-type">Katana</td>
                                <td><span class="driver-community">WOG</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-action btn-edit" onclick="editDriver(4)">
                                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                                            </svg>
                                        </button>
                                        <button class="btn-action btn-delete" onclick="deleteDriver(4)">
                                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Row 5 - Sahrul -->
                            <tr>
                                <td class="checkbox-cell">
                                    <input type="checkbox" class="custom-checkbox row-checkbox" data-id="5">
                                </td>
                                <td>
                                    <div class="driver-info">
                                        <div class="driver-icon">SH</div>
                                        <span class="driver-name">Sahrul</span>
                                    </div>
                                </td>
                                <td class="driver-address">Tarogong Kaler, Garut</td>
                                <td class="driver-contact">08971273632847</td>
                                <td class="driver-car-type">Taft</td>
                                <td><span class="driver-community">WOG</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-action btn-edit" onclick="editDriver(5)">
                                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                                            </svg>
                                        </button>
                                        <button class="btn-action btn-delete" onclick="deleteDriver(5)">
                                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Row 6 - Mulyana -->
                            <tr>
                                <td class="checkbox-cell">
                                    <input type="checkbox" class="custom-checkbox row-checkbox" data-id="6">
                                </td>
                                <td>
                                    <div class="driver-info">
                                        <div class="driver-icon">M</div>
                                        <span class="driver-name">Mulyana</span>
                                    </div>
                                </td>
                                <td class="driver-address">Suci, Garut</td>
                                <td class="driver-contact">089171272547474</td>
                                <td class="driver-car-type">Katana</td>
                                <td><span class="driver-community">WJG</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-action btn-edit" onclick="editDriver(6)">
                                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                                            </svg>
                                        </button>
                                        <button class="btn-action btn-delete" onclick="deleteDriver(6)">
                                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Row 7 - Zaki -->
                            <tr>
                                <td class="checkbox-cell">
                                    <input type="checkbox" class="custom-checkbox row-checkbox" data-id="7">
                                </td>
                                <td>
                                    <div class="driver-info">
                                        <div class="driver-icon">Z</div>
                                        <span class="driver-name">Zaki</span>
                                    </div>
                                </td>
                                <td class="driver-address">Cipanas, Garut</td>
                                <td class="driver-contact">089171534534432</td>
                                <td class="driver-car-type">Katana</td>
                                <td><span class="driver-community">Japjip</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-action btn-edit" onclick="editDriver(7)">
                                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                                            </svg>
                                        </button>
                                        <button class="btn-action btn-delete" onclick="deleteDriver(7)">
                                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Row 8 - Hillman -->
                            <tr>
                                <td class="checkbox-cell">
                                    <input type="checkbox" class="custom-checkbox row-checkbox" data-id="8">
                                </td>
                                <td>
                                    <div class="driver-info">
                                        <div class="driver-icon">H</div>
                                        <span class="driver-name">Hillman</span>
                                    </div>
                                </td>
                                <td class="driver-address">Banyuresmi, Garut</td>
                                <td class="driver-contact">089718121283522</td>
                                <td class="driver-car-type">Taft</td>
                                <td><span class="driver-community">WJG</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-action btn-edit" onclick="editDriver(8)">
                                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                                            </svg>
                                        </button>
                                        <button class="btn-action btn-delete" onclick="deleteDriver(8)">
                                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Row 9 - Ilham -->
                            <tr>
                                <td class="checkbox-cell">
                                    <input type="checkbox" class="custom-checkbox row-checkbox" data-id="9">
                                </td>
                                <td>
                                    <div class="driver-info">
                                        <div class="driver-icon">I</div>
                                        <span class="driver-name">Ilham</span>
                                    </div>
                                </td>
                                <td class="driver-address">Cikajang, Garut</td>
                                <td class="driver-contact">089718154226345</td>
                                <td class="driver-car-type">Taft</td>
                                <td><span class="driver-community">JapJip</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-action btn-edit" onclick="editDriver(9)">
                                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                                            </svg>
                                        </button>
                                        <button class="btn-action btn-delete" onclick="deleteDriver(9)">
                                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Row 10 - Biangbang -->
                            <tr>
                                <td class="checkbox-cell">
                                    <input type="checkbox" class="custom-checkbox row-checkbox" data-id="10">
                                </td>
                                <td>
                                    <div class="driver-info">
                                        <div class="driver-icon">B</div>
                                        <span class="driver-name">Biangbang</span>
                                    </div>
                                </td>
                                <td class="driver-address">Sukagalih, garut</td>
                                <td class="driver-contact">089718152162334</td>
                                <td class="driver-car-type">Katana</td>
                                <td><span class="driver-community">WJG</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-action btn-edit" onclick="editDriver(10)">
                                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                                            </svg>
                                        </button>
                                        <button class="btn-action btn-delete" onclick="deleteDriver(10)">
                                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Add/Edit Driver -->
    <div class="modal-overlay" id="modalDriver">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Tambah Driver</h2>
                <button class="btn-close" onclick="closeModal()">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <form id="formDriver">
                <input type="hidden" id="driverId">
                
                <div class="form-group">
                    <label for="namaDriver">Nama Driver</label>
                    <input type="text" id="namaDriver" placeholder="Masukkan nama driver" required>
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea id="alamat" placeholder="Masukkan alamat lengkap" required></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="kontak">Nomor Kontak</label>
                        <input type="text" id="kontak" placeholder="08xx xxxx xxxx" required>
                    </div>

                    <div class="form-group">
                        <label for="tipeMobil">Tipe Mobil</label>
                        <select id="tipeMobil" required>
                            <option value="">Pilih tipe mobil</option>
                            <option value="Katana">Katana</option>
                            <option value="Taft">Taft</option>
                            <option value="Jimny">Jimny</option>
                            <option value="Rocky">Rocky</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="komunitas">Komunitas</label>
                    <select id="komunitas" required>
                        <option value="">Pilih komunitas</option>
                        <option value="WOG">WOG</option>
                        <option value="WJG">WJG</option>
                        <option value="Japjip">Japjip</option>
                        <option value="JapJip">JapJip</option>
                    </select>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
                    <button type="submit" class="btn-submit">Simpan</button>
                </div>
            </form>
        </div>
    </div>
    
    <script src="{{ asset('admin/js/navbar.js') }}"></script>
    <script src="{{ asset('admin/js/dashboard.js') }}"></script>
    <script src="{{ asset('admin/js/data-driver.js') }}"></script>
</body>
</html>
