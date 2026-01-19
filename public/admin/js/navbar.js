// Navbar JavaScript

// Toggle Profile Dropdown
const profileDropdownBtn = document.getElementById('profileDropdownBtn');
const profileDropdownMenu = document.getElementById('profileDropdownMenu');

if (profileDropdownBtn && profileDropdownMenu) {
    profileDropdownBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        profileDropdownMenu.classList.toggle('show');
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!profileDropdownMenu.contains(e.target) && !profileDropdownBtn.contains(e.target)) {
            profileDropdownMenu.classList.remove('show');
        }
    });

    // Prevent dropdown from closing when clicking inside
    profileDropdownMenu.addEventListener('click', function(e) {
        e.stopPropagation();
    });
}

// Hamburger Menu Toggle (if needed for mobile sidebar)
const hamburgerMenu = document.getElementById('hamburgerMenu');
const sidebar = document.querySelector('.sidebar');

if (hamburgerMenu && sidebar) {
    hamburgerMenu.addEventListener('click', function() {
        sidebar.classList.toggle('active');
    });
}
