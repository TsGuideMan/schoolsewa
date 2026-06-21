    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function(){
    var btn = document.getElementById('superSidebarToggle');
    var sidebar = document.getElementById('superSidebar');
    if(btn && sidebar) {
        btn.addEventListener('click', function(){
            if(window.innerWidth <= 768) {
                sidebar.classList.toggle('show');
            } else {
                sidebar.classList.toggle('collapsed');
            }
        });
    }
});
</script>
<?php ob_end_flush(); ?>
</body>
</html>
