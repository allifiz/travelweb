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
const tableBody = document.getElementById('driverTableBody');

if (searchInput) {
    searchInput.addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const rows = tableBody.querySelectorAll('tr');
        
        rows.forEach(row => {
            const driverName = row.querySelector('.driver-name')?.textContent.toLowerCase() || '';
            const driverAddress = row.querySelector('.driver-address')?.textContent.toLowerCase() || '';
            const driverContact = row.querySelector('.driver-contact')?.textContent.toLowerCase() || '';
            const driverCarType = row.querySelector('.driver-car-type')?.textContent.toLowerCase() || '';
            const driverCommunity = row.querySelector('.driver-community')?.textContent.toLowerCase() || '';
            
            if (driverName.includes(searchTerm) || 
                driverAddress.includes(searchTerm) || 
                driverContact.includes(searchTerm) ||
                driverCarType.includes(searchTerm) ||
                driverCommunity.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
}

// Modal Management
const modalDriver = document.getElementById('modalDriver');
const btnAddDriver = document.getElementById('btnAddDriver');
const formDriver = document.getElementById('formDriver');
const modalTitle = document.getElementById('modalTitle');
const driverIdInput = document.getElementById('driverId');

// Open Modal for Adding New Driver
if (btnAddDriver) {
    btnAddDriver.addEventListener('click', function() {
        openModal();
        modalTitle.textContent = 'Tambah Driver';
        formDriver.reset();
        driverIdInput.value = '';
    });
}

// Open Modal Function
function openModal() {
    if (modalDriver) {
        modalDriver.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

// Close Modal Function
function closeModal() {
    if (modalDriver) {
        modalDriver.classList.remove('active');
        document.body.style.overflow = 'auto';
        formDriver.reset();
    }
}

// Close modal when clicking outside
if (modalDriver) {
    modalDriver.addEventListener('click', function(e) {
        if (e.target === modalDriver) {
            closeModal();
        }
    });
}

// Get Initials from Name
function getInitials(name) {
    const words = name.trim().split(' ');
    if (words.length === 1) {
        return words[0].substring(0, 2).toUpperCase();
    }
    return (words[0][0] + words[words.length - 1][0]).toUpperCase();
}

// Edit Driver Function
function editDriver(id) {
    openModal();
    modalTitle.textContent = 'Edit Driver';
    
    // Find the row with this ID
    const checkbox = document.querySelector(`.row-checkbox[data-id="${id}"]`);
    if (checkbox) {
        const row = checkbox.closest('tr');
        
        // Extract data from the row
        const namaDriver = row.querySelector('.driver-name')?.textContent || '';
        const alamat = row.querySelector('.driver-address')?.textContent || '';
        const kontak = row.querySelector('.driver-contact')?.textContent || '';
        const tipeMobil = row.querySelector('.driver-car-type')?.textContent || '';
        const komunitas = row.querySelector('.driver-community')?.textContent || '';
        
        // Populate form
        driverIdInput.value = id;
        document.getElementById('namaDriver').value = namaDriver;
        document.getElementById('alamat').value = alamat;
        document.getElementById('kontak').value = kontak;
        document.getElementById('tipeMobil').value = tipeMobil;
        document.getElementById('komunitas').value = komunitas;
    }
}

// Delete Driver Function
function deleteDriver(id) {
    // Find the driver name for confirmation message
    const checkbox = document.querySelector(`.row-checkbox[data-id="${id}"]`);
    let driverName = 'driver ini';
    
    if (checkbox) {
        const row = checkbox.closest('tr');
        driverName = row.querySelector('.driver-name')?.textContent || 'driver ini';
    }
    
    if (confirm(`Apakah Anda yakin ingin menghapus ${driverName}?`)) {
        // In real application, this would make an AJAX call to delete the record
        console.log(`Menghapus driver dengan ID: ${id}`);
        
        // For now, just remove the row from the table
        if (checkbox) {
            const row = checkbox.closest('tr');
            row.style.transition = 'opacity 0.3s ease';
            row.style.opacity = '0';
            
            setTimeout(() => {
                row.remove();
                
                // Show success message
                showNotification('Driver berhasil dihapus', 'success');
                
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
if (formDriver) {
    formDriver.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Get form values
        const driverId = driverIdInput.value;
        const namaDriver = document.getElementById('namaDriver').value;
        const alamat = document.getElementById('alamat').value;
        const kontak = document.getElementById('kontak').value;
        const tipeMobil = document.getElementById('tipeMobil').value;
        const komunitas = document.getElementById('komunitas').value;
        
        if (driverId) {
            // Update existing driver
            const checkbox = document.querySelector(`.row-checkbox[data-id="${driverId}"]`);
            if (checkbox) {
                const row = checkbox.closest('tr');
                const initials = getInitials(namaDriver);
                
                row.querySelector('.driver-icon').textContent = initials;
                row.querySelector('.driver-name').textContent = namaDriver;
                row.querySelector('.driver-address').textContent = alamat;
                row.querySelector('.driver-contact').textContent = kontak;
                row.querySelector('.driver-car-type').textContent = tipeMobil;
                row.querySelector('.driver-community').textContent = komunitas;
                
                showNotification('Driver berhasil diupdate', 'success');
            }
        } else {
            // Add new driver
            const newId = Math.max(...Array.from(rowCheckboxes).map(cb => parseInt(cb.dataset.id))) + 1;
            const initials = getInitials(namaDriver);
            
            const newRow = document.createElement('tr');
            newRow.innerHTML = `
                <td class="checkbox-cell">
                    <input type="checkbox" class="custom-checkbox row-checkbox" data-id="${newId}">
                </td>
                <td>
                    <div class="driver-info">
                        <div class="driver-icon">${initials}</div>
                        <span class="driver-name">${namaDriver}</span>
                    </div>
                </td>
                <td class="driver-address">${alamat}</td>
                <td class="driver-contact">${kontak}</td>
                <td class="driver-car-type">${tipeMobil}</td>
                <td><span class="driver-community">${komunitas}</span></td>
                <td>
                    <div class="action-buttons">
                        <button class="btn-action btn-edit" onclick="editDriver(${newId})">
                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                            </svg>
                        </button>
                        <button class="btn-action btn-delete" onclick="deleteDriver(${newId})">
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
            
            showNotification('Driver berhasil ditambahkan', 'success');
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
