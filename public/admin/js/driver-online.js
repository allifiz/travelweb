// Driver Online Page JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Elements
    const selectAllCheckbox = document.getElementById('selectAll');
    const rowCheckboxes = document.querySelectorAll('.row-checkbox');
    const selectedCountElement = document.getElementById('selectedCount');
    const btnCancel = document.getElementById('btnCancel');
    const btnAssign = document.getElementById('btnAssign');
    const searchInput = document.getElementById('searchInput');
    const driverTableBody = document.getElementById('driverTableBody');

    // Update selected count
    function updateSelectedCount() {
        const checkedCount = document.querySelectorAll('.row-checkbox:checked').length;
        selectedCountElement.textContent = checkedCount;
        
        // Update select all checkbox state
        const allChecked = rowCheckboxes.length > 0 && checkedCount === rowCheckboxes.length;
        const someChecked = checkedCount > 0 && checkedCount < rowCheckboxes.length;
        
        selectAllCheckbox.checked = allChecked;
        selectAllCheckbox.indeterminate = someChecked;
    }

    // Select All functionality
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            const isChecked = this.checked;
            rowCheckboxes.forEach(checkbox => {
                checkbox.checked = isChecked;
            });
            updateSelectedCount();
        });
    }

    // Individual checkbox change
    rowCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            updateSelectedCount();
        });
    });

    // Cancel button - uncheck all
    if (btnCancel) {
        btnCancel.addEventListener('click', function() {
            rowCheckboxes.forEach(checkbox => {
                checkbox.checked = false;
            });
            selectAllCheckbox.checked = false;
            updateSelectedCount();
        });
    }

    // Assign button - show selected drivers
    if (btnAssign) {
        btnAssign.addEventListener('click', function() {
            const selectedDrivers = [];
            rowCheckboxes.forEach(checkbox => {
                if (checkbox.checked) {
                    const driverId = checkbox.getAttribute('data-id');
                    const row = checkbox.closest('tr');
                    const driverName = row.querySelector('.driver-name').textContent;
                    selectedDrivers.push({ id: driverId, name: driverName });
                }
            });

            if (selectedDrivers.length === 0) {
                alert('Silakan pilih driver terlebih dahulu');
                return;
            }

            // Show confirmation
            const driverNames = selectedDrivers.map(d => d.name).join(', ');
            const confirmed = confirm(`Tugaskan ${selectedDrivers.length} driver?\n\n${driverNames}`);
            
            if (confirmed) {
                // Here you can send data to server
                console.log('Assigned drivers:', selectedDrivers);
                alert('Driver berhasil ditugaskan!');
                
                // Reset checkboxes
                btnCancel.click();
            }
        });
    }

    // Search functionality
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            const rows = driverTableBody.querySelectorAll('tr');

            rows.forEach(row => {
                const driverId = row.querySelector('.driver-id').textContent.toLowerCase();
                const driverName = row.querySelector('.driver-name').textContent.toLowerCase();
                const community = row.querySelector('.community-name').textContent.toLowerCase();
                const communityDesc = row.querySelector('.community-desc').textContent.toLowerCase();
                const contact = row.querySelector('.contact-number').textContent.toLowerCase();

                const isMatch = driverId.includes(searchTerm) ||
                               driverName.includes(searchTerm) ||
                               community.includes(searchTerm) ||
                               communityDesc.includes(searchTerm) ||
                               contact.includes(searchTerm);

                if (isMatch) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });

            // Show empty state if no results
            const visibleRows = Array.from(rows).filter(row => row.style.display !== 'none');
            if (visibleRows.length === 0 && searchTerm !== '') {
                showEmptyState('Tidak ada driver yang ditemukan');
            } else {
                hideEmptyState();
            }
        });
    }

    // Show empty state
    function showEmptyState(message) {
        let emptyState = driverTableBody.querySelector('.empty-state-row');
        if (!emptyState) {
            emptyState = document.createElement('tr');
            emptyState.className = 'empty-state-row';
            emptyState.innerHTML = `
                <td colspan="7">
                    <div class="empty-state">
                        <svg fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        <h3>${message}</h3>
                        <p>Coba gunakan kata kunci yang berbeda</p>
                    </div>
                </td>
            `;
            driverTableBody.appendChild(emptyState);
        }
    }

    // Hide empty state
    function hideEmptyState() {
        const emptyState = driverTableBody.querySelector('.empty-state-row');
        if (emptyState) {
            emptyState.remove();
        }
    }

    // Click on driver ID to show details (optional)
    const driverIds = document.querySelectorAll('.driver-id');
    driverIds.forEach(id => {
        id.addEventListener('click', function() {
            const driverId = this.textContent;
            console.log('View driver details:', driverId);
            // You can navigate to driver detail page or show modal
            // window.location.href = `/admin/driver/${driverId}`;
        });
    });

    // Initialize
    updateSelectedCount();
});
