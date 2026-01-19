// Search Functionality
const searchInput = document.getElementById('searchInput');
const ordersContainer = document.getElementById('ordersContainer');
const emptyState = document.getElementById('emptyState');

if (searchInput) {
    searchInput.addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const orderCards = ordersContainer.querySelectorAll('.order-card');
        let visibleCount = 0;
        
        orderCards.forEach(card => {
            const packageName = card.dataset.package?.toLowerCase() || '';
            const customerName = card.dataset.customer?.toLowerCase() || '';
            const orderId = card.querySelector('.order-id')?.textContent.toLowerCase() || '';
            const orderDate = card.querySelector('.order-date')?.textContent.toLowerCase() || '';
            
            if (packageName.includes(searchTerm) || 
                customerName.includes(searchTerm) || 
                orderId.includes(searchTerm) ||
                orderDate.includes(searchTerm)) {
                card.style.display = '';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });
        
        // Show empty state if no results
        if (visibleCount === 0) {
            emptyState.style.display = 'block';
            emptyState.querySelector('h3').textContent = 'Tidak ada hasil';
            emptyState.querySelector('p').textContent = `Tidak ditemukan orderan dengan kata kunci "${searchTerm}"`;
        } else {
            emptyState.style.display = 'none';
        }
    });
}

// Accept Order Function
function acceptOrder(orderId) {
    const orderCard = document.querySelector(`.order-card[data-order-id="${orderId}"]`);
    
    if (!orderCard) return;
    
    const packageName = orderCard.dataset.package || 'paket ini';
    const customerName = orderCard.dataset.customer || 'customer';
    
    if (confirm(`Terima orderan ${packageName} dari ${customerName}?`)) {
        // In real application, this would make an AJAX call to accept the order
        console.log(`Menerima order ID: ${orderId}`);
        
        // Add animation and remove the card
        orderCard.style.transition = 'all 0.3s ease';
        orderCard.style.opacity = '0';
        orderCard.style.transform = 'translateX(20px)';
        
        setTimeout(() => {
            orderCard.remove();
            
            // Show success notification
            showNotification(`Order ${packageName} berhasil diterima`, 'success');
            
            // Check if there are any orders left
            checkEmptyState();
        }, 300);
    }
}

// Cancel Order Function
function cancelOrder(orderId) {
    const orderCard = document.querySelector(`.order-card[data-order-id="${orderId}"]`);
    
    if (!orderCard) return;
    
    const packageName = orderCard.dataset.package || 'paket ini';
    const customerName = orderCard.dataset.customer || 'customer';
    
    if (confirm(`Batalkan orderan ${packageName} dari ${customerName}?`)) {
        // In real application, this would make an AJAX call to cancel the order
        console.log(`Membatalkan order ID: ${orderId}`);
        
        // Add animation and remove the card
        orderCard.style.transition = 'all 0.3s ease';
        orderCard.style.opacity = '0';
        orderCard.style.transform = 'translateX(-20px)';
        
        setTimeout(() => {
            orderCard.remove();
            
            // Show notification
            showNotification(`Order ${packageName} telah dibatalkan`, 'error');
            
            // Check if there are any orders left
            checkEmptyState();
        }, 300);
    }
}

// Open Message Function
function openMessage(orderId) {
    const orderCard = document.querySelector(`.order-card[data-order-id="${orderId}"]`);
    
    if (!orderCard) return;
    
    const customerName = orderCard.dataset.customer || 'Customer';
    
    // In real application, this would open a message/chat modal or redirect to chat page
    console.log(`Membuka pesan untuk order ID: ${orderId}`);
    showNotification(`Membuka pesan dengan ${customerName}`, 'info');
    
    // TODO: Implement chat/message functionality
}

// Check Empty State
function checkEmptyState() {
    const orderCards = ordersContainer.querySelectorAll('.order-card');
    const visibleCards = Array.from(orderCards).filter(card => card.style.display !== 'none');
    
    if (visibleCards.length === 0) {
        emptyState.style.display = 'block';
        emptyState.querySelector('h3').textContent = 'Tidak ada orderan';
        emptyState.querySelector('p').textContent = 'Belum ada orderan masuk saat ini';
    } else {
        emptyState.style.display = 'none';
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
    
    // Add entrance animation to cards
    const orderCards = ordersContainer.querySelectorAll('.order-card');
    orderCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateX(20px)';
        
        setTimeout(() => {
            card.style.transition = 'all 0.3s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateX(0)';
        }, index * 100);
    });
});

// Optional: Auto-refresh orders (for real-time updates)
// Uncomment if you want to implement real-time order updates
/*
function refreshOrders() {
    // Fetch new orders from server
    // Update the orders container
    console.log('Refreshing orders...');
}

// Refresh every 30 seconds
setInterval(refreshOrders, 30000);
*/
