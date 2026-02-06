<?php if (isset($_SESSION['user'])): ?>
    </main>
    </div> <!-- End Page Content Wrapper -->
    </div> <!-- End Row -->
    </div> <!-- End Container-Fluid -->
<?php endif; ?>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz"
    crossorigin="anonymous"></script>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<!-- Custom JS -->
<script src="<?= BASEURL; ?>/assets/js/script.js?v=<?= time(); ?>"></script>
<style>
    .transition-width {
        transition: all 0.3s ease;
    }
</style>

<script>
    document.getElementById('sidebarToggle').addEventListener('click', function () {
        var sidebar = document.getElementById('sidebarMenu');
        var content = document.getElementById('mainContentWrapper');

        // Toggle Sidebar Visibility
        if (sidebar.classList.contains('d-none')) {
            sidebar.classList.remove('d-none');
            // Restore layout
            sidebar.classList.add('d-md-block');

            content.classList.remove('col-md-12');
            content.classList.add('col-md-9', 'col-lg-10');
        } else {
            sidebar.classList.add('d-none');
            sidebar.classList.remove('d-md-block'); // Ensure it hides on desktop

            content.classList.remove('col-md-9', 'col-lg-10');
            content.classList.add('col-md-12');
        }
    });
</script>
</body>

</html>