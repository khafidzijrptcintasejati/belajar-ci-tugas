<aside class="sidebar">
    <div>
        <div class="brand">
            <svg class="brand-mark" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="20" cy="20" r="17" stroke="currentColor" stroke-width="1.4"/>
                <path d="M9 19c2.5-4 5-4 7.5 0s5 4 7.5 0 5-4 7.5 0" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
                <path d="M9 25c2.5-4 5-4 7.5 0s5 4 7.5 0 5-4 7.5 0" stroke="currentColor" stroke-width="1.1" stroke-linecap="round" opacity="0.55"/>
            </svg>
            <div class="brand-text">
                <span class="brand-name">Laundrykan</span>
                <span class="brand-tagline">Admin Panel</span>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a href="dashboard.php" class="nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'aktif' : ''; ?>">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="3" y="3" width="7" height="7" rx="1" stroke="currentColor" stroke-width="1.6"/>
                    <rect x="14" y="3" width="7" height="7" rx="1" stroke="currentColor" stroke-width="1.6"/>
                    <rect x="3" y="14" width="7" height="7" rx="1" stroke="currentColor" stroke-width="1.6"/>
                    <rect x="14" y="14" width="7" height="7" rx="1" stroke="currentColor" stroke-width="1.6"/>
                </svg>
                <span>Dashboard</span>
            </a>
            <a href="layanan.php" class="nav-item <?php echo (in_array(basename($_SERVER['PHP_SELF']), ['layanan.php','tambah_layanan.php','edit_layanan.php'])) ? 'aktif' : ''; ?>">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <line x1="8" y1="6" x2="21" y2="6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                    <line x1="8" y1="12" x2="21" y2="12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                    <line x1="8" y1="18" x2="21" y2="18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                    <circle cx="4" cy="6" r="1.4" fill="currentColor"/>
                    <circle cx="4" cy="12" r="1.4" fill="currentColor"/>
                    <circle cx="4" cy="18" r="1.4" fill="currentColor"/>
                </svg>
                <span>Data Layanan</span>
            </a>
        </nav>
    </div>

    <div class="sidebar-footer">
        <div class="user-box">
            <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['nama_lengkap'], 0, 1)); ?></div>
            <div class="user-info">
                <span class="user-name"><?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></span>
                <span class="user-role">Administrator</span>
            </div>
        </div>
        <a href="logout.php" class="btn-logout">Keluar</a>
    </div>
</aside>
