<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <h5><i class="fas fa-school me-2" style="color:var(--primary)"></i><?= htmlspecialchars($school['name']) ?></h5>
                <p class="mt-2 mb-3" style="color:#94a3b8;font-size:.88rem;line-height:1.7;"><?= htmlspecialchars($school['about_school'] ?? '') ?></p>
                <div class="d-flex gap-2">
                    <span style="width:34px;height:34px;border-radius:50%;background:rgba(255,255,255,.08);display:flex;align-items:center;justify-content:center;color:#94a3b8;font-size:.85rem;"><i class="fab fa-facebook-f"></i></span>
                    <span style="width:34px;height:34px;border-radius:50%;background:rgba(255,255,255,.08);display:flex;align-items:center;justify-content:center;color:#94a3b8;font-size:.85rem;"><i class="fab fa-youtube"></i></span>
                    <span style="width:34px;height:34px;border-radius:50%;background:rgba(255,255,255,.08);display:flex;align-items:center;justify-content:center;color:#94a3b8;font-size:.85rem;"><i class="fab fa-twitter"></i></span>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Quick Links</h6>
                <ul class="list-unstyled mt-2">
                    <li><a href="<?= $root_path ?>index.php?school=<?= $school_id ?>">Home</a></li>
                    <li><a href="<?= $root_path ?>school/about.php?school=<?= $school_id ?>">About Us</a></li>
                    <li><a href="<?= $root_path ?>school/notices.php?school=<?= $school_id ?>">Notices</a></li>
                    <li><a href="<?= $root_path ?>school/events.php?school=<?= $school_id ?>">Events</a></li>
                    <li><a href="<?= $root_path ?>school/gallery.php?school=<?= $school_id ?>">Gallery</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h6>More</h6>
                <ul class="list-unstyled mt-2">
                    <li><a href="<?= $root_path ?>school/contact.php?school=<?= $school_id ?>">Contact</a></li>
                    <li><a href="<?= $root_path ?>school/result_check.php?school=<?= $school_id ?>">Result Check</a></li>
                    <li><a href="<?= $root_path ?>admin/login.php">Admin Login</a></li>
                    <li><a href="<?= $root_path ?>superadmin/login.php">Super Admin</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h6>Contact</h6>
                <ul class="list-unstyled mt-2 contact-list">
                    <li><i class="fas fa-map-marker-alt" style="color:var(--primary)"></i><?= htmlspecialchars($school['address'] ?? 'N/A') ?></li>
                    <li><i class="fas fa-phone" style="color:var(--primary)"></i><?= htmlspecialchars($school['phone'] ?? 'N/A') ?></li>
                    <li><i class="fas fa-envelope" style="color:var(--primary)"></i><?= htmlspecialchars($school['email'] ?? 'N/A') ?></li>
                </ul>
            </div>
        </div>
        <hr style="border-color:rgba(255,255,255,.08);margin:25px 0 15px;">
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <p class="small mb-0" style="color:#64748b;">&copy; <?= date('Y') ?> <?= htmlspecialchars($school['name']) ?>. All rights reserved.</p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <p class="small mb-0" style="color:#64748b;">Powered by <a href="<?= $root_path ?>index.php" style="color:var(--primary);text-decoration:none;">SchoolSewa</a></p>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= $root_path ?>assets/js/script.js"></script>
</body>
</html>
