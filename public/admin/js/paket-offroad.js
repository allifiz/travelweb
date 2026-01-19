// Select All Checkbox Functionality
const selectAllCheckbox = document.getElementById('selectAll');
const rowCheckboxes = document.querySelectorAll('.row-checkbox');

if (selectAllCheckbox) {
    selectAllCheckbox.addEventListener('change', function() {
        rowCheckboxes.forEach(checkbox => {
            checkbox.checked = selectAllCheckbox.checked;
        });
    });
}

// Individual checkbox change handler
rowCheckboxes.forEach(checkbox => {
    checkbox.addEventListener('change', function() {
        const allChecked = Array.from(rowCheckboxes).every(cb => cb.checked);
        const someChecked = Array.from(rowCheckboxes).some(cb => cb.checked);
        
        if (selectAllCheckbox) {
            selectAllCheckbox.checked = allChecked;
            selectAllCheckbox.indeterminate = someChecked && !allChecked;
        }
    });
});

// Search Functionality
const searchInput = document.getElementById('searchInput');
const tableBody = document.getElementById('paketTableBody');

if (searchInput) {
    searchInput.addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const rows = tableBody.querySelectorAll('tr');
        
        rows.forEach(row => {
            const paketName = row.querySelector('.paket-name')?.textContent.toLowerCase() || '';
            const paketType = row.querySelector('.paket-type')?.textContent.toLowerCase() || '';
            const paketLocation = row.querySelector('.paket-location')?.textContent.toLowerCase() || '';
            
            if (paketName.includes(searchTerm) || 
                paketType.includes(searchTerm) || 
                paketLocation.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
}

// Modal Management
const modalPaket = document.getElementById('modalPaket');
const btnAddPaket = document.getElementById('btnAddPaket');
const formPaket = document.getElementById('formPaket');
const modalTitle = document.getElementById('modalTitle');
const paketIdInput = document.getElementById('paketId');

// Open Modal for Adding New Paket
if (btnAddPaket) {
    btnAddPaket.addEventListener('click', function() {
        openModal();
        modalTitle.textContent = 'Tambah Paket Offroad';
        formPaket.reset();
        paketIdInput.value = '';
    });
}

// Open Modal Function
function openModal() {
    if (modalPaket) {
        modalPaket.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

// Close Modal Function
function closeModal() {
    if (modalPaket) {
        modalPaket.classList.remove('active');
        document.body.style.overflow = 'auto';
        formPaket.reset();
    }
}

// Close modal when clicking outside
if (modalPaket) {
    modalPaket.addEventListener('click', function(e) {
        if (e.target === modalPaket) {
            closeModal();
        }
    });
}

// Edit Paket Function
function editPaket(id) {
    openModal();
    modalTitle.textContent = 'Edit Paket Offroad';
    
    // Find the row with this ID
    const checkbox = document.querySelector(`.row-checkbox[data-id="${id}"]`);
    if (checkbox) {
        const row = checkbox.closest('tr');
        
        // Extract data from the row
        const namaPaket = row.querySelector('.paket-name')?.textContent || '';
        const tipePaket = row.querySelector('.paket-type')?.textContent || '';
        const durasi = row.querySelector('.paket-duration')?.textContent || '';
        const lokasi = row.querySelector('.paket-location')?.textContent || '';
        const hargaText = row.querySelector('.paket-price')?.textContent || '';
        
        // Extract number from price (remove "Rp. " and dots)
        const harga = hargaText.replace(/[^\d]/g, '');
        
        // Populate form
        paketIdInput.value = id;
        document.getElementById('namaPaket').value = namaPaket;
        document.getElementById('tipePaket').value = tipePaket;
        document.getElementById('durasi').value = durasi;
        document.getElementById('lokasi').value = lokasi;
        document.getElementById('harga').value = harga;
    }
}

// Delete Paket Function
function deletePaket(id) {
    // Find the paket name for confirmation message
    const checkbox = document.querySelector(`.row-checkbox[data-id="${id}"]`);
    let paketName = 'paket ini';
    
    if (checkbox) {
        const row = checkbox.closest('tr');
        paketName = row.querySelector('.paket-name')?.textContent || 'paket ini';
    }
    
    if (confirm(`Apakah Anda yakin ingin menghapus ${paketName}?`)) {
        // In real application, this would make an AJAX call to delete the record
        console.log(`Menghapus paket dengan ID: ${id}`);
        
        // For now, just remove the row from the table
        if (checkbox) {
            const row = checkbox.closest('tr');
            row.style.transition = 'opacity 0.3s ease';
            row.style.opacity = '0';
            
            setTimeout(() => {
                row.remove();
                
                // Show success message
                showNotification('Paket berhasil dihapus', 'success');
                
                // Update select all checkbox state
                const remainingCheckboxes = document.querySelectorAll('.row-checkbox');
                if (remainingCheckboxes.length === 0 && selectAllCheckbox) {
                    selectAllCheckbox.checked = false;
                    selectAllCheckbox.indeterminate = false;
                }
            }, 300);
        }
    }
}

// Form Submit Handler
if (formPaket) {
    formPaket.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Get form values
        const paketId = paketIdInput.value;
        const namaPaket = document.getElementById('namaPaket').value;
        const tipePaket = document.getElementById('tipePaket').value;
        const durasi = document.getElementById('durasi').value;
        const lokasi = document.getElementById('lokasi').value;
        const harga = document.getElementById('harga').value;
        
        // Format harga
        const hargaFormatted = `Rp. ${parseInt(harga).toLocaleString('id-ID')}`;
        
        if (paketId) {
            // Update existing paket
            const checkbox = document.querySelector(`.row-checkbox[data-id="${paketId}"]`);
            if (checkbox) {
                const row = checkbox.closest('tr');
                row.querySelector('.paket-name').textContent = namaPaket;
                row.querySelector('.paket-type').textContent = tipePaket;
                row.querySelector('.paket-duration').textContent = durasi;
                row.querySelector('.paket-location').textContent = lokasi;
                row.querySelector('.paket-price').textContent = hargaFormatted;
                
                showNotification('Paket berhasil diupdate', 'success');
            }
        } else {
            // Add new paket
            const newId = Math.max(...Array.from(rowCheckboxes).map(cb => parseInt(cb.dataset.id))) + 1;
            
            const newRow = document.createElement('tr');
            newRow.innerHTML = `
                <td class="checkbox-cell">
                    <input type="checkbox" class="custom-checkbox row-checkbox" data-id="${newId}">
                </td>
                <td>
                    <div class="paket-info">
                        <div class="paket-icon">
                            <svg width="24" height="24" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M5.5 16a3.5 3.5 0 01-.369-6.98 4 4 0 117.753-1.977A4.5 4.5 0 1113.5 16h-8z"/>
                            </svg>
                        </div>
                        <span class="paket-name">${namaPaket}</span>
                    </div>
                </td>
                <td class="paket-type">${tipePaket}</td>
                <td class="paket-duration">${durasi}</td>
                <td class="paket-location">${lokasi}</td>
                <td class="paket-price">${hargaFormatted}</td>
                <td>
                    <div class="action-buttons">
                        <button class="btn-action btn-edit" onclick="editPaket(${newId})">
                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                            </svg>
                        </button>
                        <button class="btn-action btn-delete" onclick="deletePaket(${newId})">
                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </button>
                    </div>
                </td>
            `;
            
            tableBody.appendChild(newRow);
            
            // Attach event listener to new checkbox
            const newCheckbox = newRow.querySelector('.row-checkbox');
            newCheckbox.addEventListener('change', function() {
                const allChecked = Array.from(document.querySelectorAll('.row-checkbox')).every(cb => cb.checked);
                const someChecked = Array.from(document.querySelectorAll('.row-checkbox')).some(cb => cb.checked);
                
                if (selectAllCheckbox) {
                    selectAllCheckbox.checked = allChecked;
                    selectAllCheckbox.indeterminate = someChecked && !allChecked;
                }
            });
            
            showNotification('Paket berhasil ditambahkan', 'success');
        }
        
        // Close modal
        closeModal();
    });
}

// Notification Function
function showNotification(message, type = 'info') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        background: ${type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : '#3b82f6'};
        color: white;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        z-index: 10000;
        font-size: 14px;
        font-weight: 500;
        animation: slideIn 0.3s ease;
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 3000);
}

// Add animation styles
if (!document.getElementById('notification-styles')) {
    const style = document.createElement('style');
    style.id = 'notification-styles';
    style.textContent = `
        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(400px);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);
}
