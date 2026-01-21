</div> </div> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Fungsi untuk toggle (lipat/buka) sidebar
    const sidebarCollapse = document.getElementById('sidebarCollapse');
    if (sidebarCollapse) {
        sidebarCollapse.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });
    }

    // Fungsi untuk menandai menu yang aktif
    const currentLocation = window.location.href;
    const menuItems = document.querySelectorAll('#sidebar .nav-link');
    
    menuItems.forEach(function(item) {
        // Hapus class 'active' dari semua link, kecuali yang ada di dalam dropdown
        if (!item.closest('.sidebar-submenu')) {
            item.classList.remove('active');
        }

        // Jika URL link sama dengan URL halaman saat ini
        if (item.href === currentLocation) {
            item.classList.add('active');

            // Jika item ada di dalam submenu, buka juga dropdown parent-nya
            const parentCollapse = item.closest('.collapse');
            if (parentCollapse) {
                new bootstrap.Collapse(parentCollapse, {
                    toggle: true
                });
            }
        }
    });
});
</script>

</body>
</html>