// Search Functionality
const searchInput = document.getElementById('searchInput');
const tableBody = document.getElementById('jadwalTableBody');
const emptyState = document.getElementById('emptyState');
const tableContainer = document.querySelector('.jadwal-table-container');

if (searchInput) {
    searchInput.addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const rows = tableBody.querySelectorAll('tr');
        let visibleCount = 0;
        
        rows.forEach(row => {
            const orderId = row.dataset.id?.toLowerCase() || '';
            const paketName = row.dataset.paket?.toLowerCase() || '';
            const customerName = row.dataset.customer?.toLowerCase() || '';
            const driverName = row.dataset.driver?.toLowerCase() || '';
            const tipe = row.querySelector('.tipe-cell')?.textContent.toLowerCase() || '';
            const tanggal = row.querySelector('.tanggal-cell')?.textContent.toLowerCase() || '';
            const status = row.dataset.status?.toLowerCase() || '';
            
            if (orderId.includes(searchTerm) || 
                paketName.includes(searchTerm) || 
                customerName.includes(searchTerm) ||
                driverName.includes(searchTerm) ||
                tipe.includes(searchTerm) ||
                tanggal.includes(searchTerm) ||
                status.includes(searchTerm)) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });
        
        // Show/hide empty state and table
        if (visibleCount === 0) {
            tableContainer.style.display = 'none';
            emptyState.style.display = 'block';
            emptyState.querySelector('h3').textContent = 'Tidak ada hasil';
            emptyState.querySelector('p').textContent = `Tidak ditemukan jadwal dengan kata kunci "${searchTerm}"`;
        } else {
            tableContainer.style.display = 'block';
            emptyState.style.display = 'none';
        }
    });
}

// Check if table has any rows on load
function checkEmptyState() {
    const rows = tableBody.querySelectorAll('tr');
    const visibleRows = Array.from(rows).filter(row => row.style.display !== 'none');
    
    if (visibleRows.length === 0) {
        tableContainer.style.display = 'none';
        emptyState.style.display = 'block';
        emptyState.querySelector('h3').textContent = 'Tidak ada jadwal';
        emptyState.querySelector('p').textContent = 'Belum ada jadwal orderan saat ini';
    } else {
        tableContainer.style.display = 'block';
        emptyState.style.display = 'none';
    }
}

// Filter by Status
function filterByStatus(status) {
    const rows = tableBody.querySelectorAll('tr');
    let visibleCount = 0;
    
    rows.forEach(row => {
        if (status === 'all' || row.dataset.status === status) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    // Show/hide empty state
    if (visibleCount === 0) {
        tableContainer.style.display = 'none';
        emptyState.style.display = 'block';
        emptyState.querySelector('h3').textContent = 'Tidak ada jadwal';
        emptyState.querySelector('p').textContent = `Tidak ada jadwal dengan status "${status}"`;
    } else {
        tableContainer.style.display = 'block';
        emptyState.style.display = 'none';
    }
}

// Sort Table
function sortTable(columnIndex, direction = 'asc') {
    const rows = Array.from(tableBody.querySelectorAll('tr'));
    
    rows.sort((a, b) => {
        const aValue = a.cells[columnIndex].textContent.trim();
        const bValue = b.cells[columnIndex].textContent.trim();
        
        // Try to parse as number for deposits
        const aNum = parseFloat(aValue.replace(/[^\d]/g, ''));
        const bNum = parseFloat(bValue.replace(/[^\d]/g, ''));
        
        if (!isNaN(aNum) && !isNaN(bNum)) {
            return direction === 'asc' ? aNum - bNum : bNum - aNum;
        }
        
        // String comparison
        if (direction === 'asc') {
            return aValue.localeCompare(bValue);
        } else {
            return bValue.localeCompare(aValue);
        }
    });
    
    // Re-append sorted rows
    rows.forEach(row => tableBody.appendChild(row));
}

// View Order Details (optional)
function viewOrderDetails(orderId) {
    console.log(`Viewing details for order: ${orderId}`);
    showNotification(`Membuka detail order #${orderId}`, 'info');
    // TODO: Implement modal or redirect to detail page
}

// Update Order Status (optional)
function updateOrderStatus(orderId, newStatus) {
    const row = tableBody.querySelector(`tr[data-id="${orderId}"]`);
    
    if (!row) return;
    
    if (confirm(`Ubah status order #${orderId} menjadi "${newStatus}"?`)) {
        // In real application, this would make an AJAX call
        console.log(`Updating order ${orderId} to status: ${newStatus}`);
        
        // Update the status badge
        const statusCell = row.querySelector('.status-badge');
        if (statusCell) {
            // Remove all status classes
            statusCell.className = 'status-badge';
            
            // Add new status class
            statusCell.classList.add(`status-${newStatus.toLowerCase()}`);
            statusCell.textContent = newStatus;
            
            // Update data attribute
            row.dataset.status = newStatus.toLowerCase();
        }
        
        showNotification(`Status order #${orderId} berhasil diubah`, 'success');
    }
}

// Delete/Cancel Order (optional)
function deleteOrder(orderId) {
    const row = tableBody.querySelector(`tr[data-id="${orderId}"]`);
    
    if (!row) return;
    
    if (confirm(`Hapus order #${orderId}?`)) {
        // In real application, this would make an AJAX call
        console.log(`Deleting order: ${orderId}`);
        
        // Animate removal
        row.style.transition = 'opacity 0.3s ease';
        row.style.opacity = '0';
        
        setTimeout(() => {
            row.remove();
            showNotification(`Order #${orderId} berhasil dihapus`, 'success');
            checkEmptyState();
        }, 300);
    }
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
        max-width: 400px;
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

// Add animation styles if not already present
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

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    checkEmptyState();
    
    // Add entrance animation to rows
    const rows = tableBody.querySelectorAll('tr');
    rows.forEach((row, index) => {
        row.style.opacity = '0';
        row.style.transform = 'translateY(10px)';
        
        setTimeout(() => {
            row.style.transition = 'all 0.3s ease';
            row.style.opacity = '1';
            row.style.transform = 'translateY(0)';
        }, index * 50);
    });
    
    // Optional: Add click handler to table rows for viewing details
    rows.forEach(row => {
        row.style.cursor = 'pointer';
        row.addEventListener('click', function(e) {
            // Don't trigger if clicking on action buttons
            if (!e.target.closest('.action-buttons')) {
                const orderId = this.dataset.id;
                // viewOrderDetails(orderId);
            }
        });
    });
});

// Export functions for use in HTML onclick attributes
window.viewOrderDetails = viewOrderDetails;
window.updateOrderStatus = updateOrderStatus;
window.deleteOrder = deleteOrder;
window.filterByStatus = filterByStatus;
window.sortTable = sortTable;
