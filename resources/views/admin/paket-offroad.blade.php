<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paket Offroad - WOB</title>
    <link rel="stylesheet" href="{{ asset('admin/css/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/paket-offroad.css') }}">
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
                    <h1>Paket Offroad</h1>
                    <div class="header-right">
                        <div class="header-search">
                            <svg class="search-icon" width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
                            </svg>
                            <input type="text" placeholder="Search" id="searchInput">
                        </div>
                        <button class="btn-add" id="btnAddPaket">
                            Tambah Paket
                        </button>
                    </div>
                </div>

                <!-- Paket Table -->
                <div class="paket-table-container">
                    <table class="paket-table">
                        <thead>
                            <tr>
                                <th>
                                    <input type="checkbox" class="custom-checkbox" id="selectAll">
                                </th>
                                <th>Paket Offroad (Jalur)</th>
                                <th>Tipe</th>
                                <th>Durasi</th>
                                <th>Lokasi</th>
                                <th>Harga Paket</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="paketTableBody">
                            <!-- Row 1 - Gunung Guntur -->
                            <tr>
                                <td class="checkbox-cell">
                                    <input type="checkbox" class="custom-checkbox row-checkbox" data-id="1">
                                </td>
                                <td>
                                    <div class="paket-info">
                                        <div class="paket-icon">
                                            <svg width="24" height="24" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M5.5 16a3.5 3.5 0 01-.369-6.98 4 4 0 117.753-1.977A4.5 4.5 0 1113.5 16h-8z"/>
                                            </svg>
                                        </div>
                                        <span class="paket-name">Gunung Guntur</span>
                                    </div>
                                </td>
                                <td class="paket-type">Long dan Medium</td>
                                <td class="paket-duration">4 Jam</td>
                                <td class="paket-location">Tarogong Kaler, Kabupaten Garut</td>
                                <td class="paket-price">Rp. 450.000</td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-action btn-edit" onclick="editPaket(1)">
                                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                                            </svg>
                                        </button>
                                        <button class="btn-action btn-delete" onclick="deletePaket(1)">
                                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Row 2 - Cirorek -->
                            <tr>
                                <td class="checkbox-cell">
                                    <input type="checkbox" class="custom-checkbox row-checkbox" data-id="2">
                                </td>
                                <td>
                                    <div class="paket-info">
                                        <div class="paket-icon">
                                            <svg width="24" height="24" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                        <span class="paket-name">Cirorek</span>
                                    </div>
                                </td>
                                <td class="paket-type">Long dan Medium</td>
                                <td class="paket-duration">4 Jam</td>
                                <td class="paket-location">Kec. Cilawu, Kabupaten Garut</td>
                                <td class="paket-price">Rp. 450.000</td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-action btn-edit" onclick="editPaket(2)">
                                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                                            </svg>
                                        </button>
                                        <button class="btn-action btn-delete" onclick="deletePaket(2)">
                                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Row 3 - Cihanyawar -->
                            <tr>
                                <td class="checkbox-cell">
                                    <input type="checkbox" class="custom-checkbox row-checkbox" data-id="3">
                                </td>
                                <td>
                                    <div class="paket-info">
                                        <div class="paket-icon">
                                            <svg width="24" height="24" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M5.5 2a3.5 3.5 0 101.665 6.58L8.585 10l-1.42 1.42a3.5 3.5 0 101.414 1.414l8.128-8.127a1 1 0 00-1.414-1.414L7.165 11.42a3.5 3.5 0 10-1.665-6.58z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                        <span class="paket-name">Cihanyawar</span>
                                    </div>
                                </td>
                                <td class="paket-type">Long dan Medium</td>
                                <td class="paket-duration">4 Jam</td>
                                <td class="paket-location">Sukamurni, Cilawu, Kab. Garut</td>
                                <td class="paket-price">Rp. 450.000</td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-action btn-edit" onclick="editPaket(3)">
                                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                                            </svg>
                                        </button>
                                        <button class="btn-action btn-delete" onclick="deletePaket(3)">
                                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Row 4 - Cibeureum -->
                            <tr>
                                <td class="checkbox-cell">
                                    <input type="checkbox" class="custom-checkbox row-checkbox" data-id="4">
                                </td>
                                <td>
                                    <div class="paket-info">
                                        <div class="paket-icon">
                                            <svg width="24" height="24" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z"/>
                                            </svg>
                                        </div>
                                        <span class="paket-name">Cibeureum</span>
                                    </div>
                                </td>
                                <td class="paket-type">Long dan Medium</td>
                                <td class="paket-duration">4 Jam</td>
                                <td class="paket-location">Sukaraya, Kec. Samarang</td>
                                <td class="paket-price">Rp. 450.000</td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-action btn-edit" onclick="editPaket(4)">
                                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                                            </svg>
                                        </button>
                                        <button class="btn-action btn-delete" onclick="deletePaket(4)">
                                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Row 5 - Gunung Guntur Sunrise -->
                            <tr>
                                <td class="checkbox-cell">
                                    <input type="checkbox" class="custom-checkbox row-checkbox" data-id="5">
                                </td>
                                <td>
                                    <div class="paket-info">
                                        <div class="paket-icon">
                                            <svg width="24" height="24" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                        <span class="paket-name">Gunung Guntur Sunrise</span>
                                    </div>
                                </td>
                                <td class="paket-type">Long dan Medium</td>
                                <td class="paket-duration">3 Jam</td>
                                <td class="paket-location">Tarogong Kaler, Kabupaten Garut</td>
                                <td class="paket-price">Rp. 450.000</td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-action btn-edit" onclick="editPaket(5)">
                                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                                            </svg>
                                        </button>
                                        <button class="btn-action btn-delete" onclick="deletePaket(5)">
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

    <!-- Modal for Add/Edit Paket -->
    <div class="modal-overlay" id="modalPaket">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Tambah Paket Offroad</h2>
                <button class="btn-close" onclick="closeModal()">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <form id="formPaket">
                <input type="hidden" id="paketId">
                
                <div class="form-group">
                    <label for="namaPaket">Nama Paket</label>
                    <input type="text" id="namaPaket" placeholder="Contoh: Gunung Guntur" required>
                </div>

                <div class="form-group">
                    <label for="tipePaket">Tipe Paket</label>
                    <input type="text" id="tipePaket" placeholder="Contoh: Long dan Medium" required>
                </div>

                <div class="form-group">
                    <label for="durasi">Durasi</label>
                    <input type="text" id="durasi" placeholder="Contoh: 4 Jam" required>
                </div>

                <div class="form-group">
                    <label for="lokasi">Lokasi</label>
                    <textarea id="lokasi" placeholder="Masukkan lokasi lengkap" required></textarea>
                </div>

                <div class="form-group">
                    <label for="harga">Harga Paket</label>
                    <input type="number" id="harga" placeholder="450000" required>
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
    <script src="{{ asset('admin/js/paket-offroad.js') }}"></script>
</body>
</html>
