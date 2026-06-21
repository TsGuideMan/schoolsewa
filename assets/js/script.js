// SchoolSewa - Main JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        document.querySelectorAll('.alert-dismissible').forEach(function(alert) {
            var bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);

    // Sidebar toggle
    var sidebarToggle = document.getElementById('sidebarToggle');
    var sidebar = document.querySelector('.sidebar');
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            if (window.innerWidth < 768) {
                sidebar.classList.toggle('show');
            } else {
                document.body.classList.toggle('sidebar-collapsed');
            }
        });
    }
    // Reset mobile show class when resizing to desktop
    window.addEventListener('resize', function() {
        if (window.innerWidth >= 768 && sidebar) {
            sidebar.classList.remove('show');
        }
    });

    // Confirm delete
    document.querySelectorAll('[data-confirm]').forEach(function(el) {
        el.addEventListener('click', function(e) {
            if (!confirm(this.dataset.confirm || 'Are you sure?')) {
                e.preventDefault();
            }
        });
    });

    // Dynamic class-section-subject loading
    const classSelects = document.querySelectorAll('[data-dynamic="sections"]');
    classSelects.forEach(function(select) {
        select.addEventListener('change', function() {
            const classId = this.value;
            const targetId = this.dataset.target;
            const target = document.getElementById(targetId);
            if (!target) return;

            target.innerHTML = '<option value="">Loading...</option>';

            fetch('../../api/get_sections.php?class_id=' + classId)
                .then(function(res) { return res.json(); })
                .then(function(data) {
                    target.innerHTML = '<option value="">Select Section</option>';
                    data.forEach(function(item) {
                        target.innerHTML += '<option value="' + item.id + '">' + item.name + '</option>';
                    });
                });
        });
    });

    // Print functionality
    document.querySelectorAll('[data-print]').forEach(function(el) {
        el.addEventListener('click', function() {
            window.print();
        });
    });
});

// Lightbox for gallery
document.querySelectorAll('[data-lightbox]').forEach(function(el) {
    el.addEventListener('click', function(e) {
        e.preventDefault();
        var imgSrc = this.getAttribute('href');
        var caption = this.dataset.caption;
        var overlay = document.createElement('div');
        overlay.style.cssText = 'position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.9);z-index:9999;display:flex;align-items:center;justify-content:center;cursor:pointer';
        overlay.innerHTML = '<div><img src="'+imgSrc+'" style="max-width:90vw;max-height:85vh;border-radius:8px;box-shadow:0 20px 60px rgba(0,0,0,0.5)">'+(caption ? '<p style="color:white;text-align:center;margin-top:12px;font-size:1rem">'+caption+'</p>' : '')+'</div>';
        overlay.addEventListener('click', function(){document.body.removeChild(overlay);});
        document.body.appendChild(overlay);
    });
});

// Sidebar dropdown toggle
document.querySelectorAll('[data-toggle="submenu"]').forEach(function(el) {
    el.addEventListener('click', function(e) {
        e.preventDefault();
        var group = this.closest('.nav-group');
        if (group) {
            group.classList.toggle('expanded');
        }
    });
});

// Search/filter table
function filterTable(inputId, tableId) {
    var input = document.getElementById(inputId);
    var filter = input.value.toUpperCase();
    var table = document.getElementById(tableId);
    var tr = table.getElementsByTagName('tr');

    for (var i = 0; i < tr.length; i++) {
        var td = tr[i].getElementsByTagName('td');
        var found = false;
        for (var j = 0; j < td.length; j++) {
            if (td[j]) {
                var txt = td[j].textContent || td[j].innerText;
                if (txt.toUpperCase().indexOf(filter) > -1) {
                    found = true;
                    break;
                }
            }
        }
        tr[i].style.display = found ? '' : 'none';
    }
}
