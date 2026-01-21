</main> <footer class="footer mt-auto py-3">
    <div class="container text-center">
        <span class="text-muted">&copy; <?= date('Y'); ?> <?= htmlspecialchars($info_toko['nama_toko']); ?>. All Rights Reserved.</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const path = window.location.pathname.split("/").pop();
    const currentPage = path === '' ? 'index.php' : path;
    const navLinks = document.querySelectorAll('.navbar-custom .nav-link');

    navLinks.forEach(function(link) {
        const linkPage = link.getAttribute('href');
        if (linkPage === currentPage) {
            link.classList.add('active');
        }
    });
});
</script>

</body>
</html>