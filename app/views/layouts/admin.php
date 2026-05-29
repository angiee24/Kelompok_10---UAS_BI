<?php
 

if (!isset($content)) {
    $content = '';
}

if (!defined('BASE_URL')) {
    define('BASE_URL', 'http://localhost/BlueBank/public');
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('flash')) {
    function flash($key) { return null; }
}

$currentUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$currentUri = str_replace('/BlueBank/public', '', $currentUri);
if (empty($currentUri) || $currentUri === '/') $currentUri = '/admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Admin - BlueBank CreditDSS' ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/admin.css">
</head>

<body class="admin-layout">

    <div class="admin-wrapper">

        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-brand-logo">B</div>
                <div>
                    <div class="sidebar-brand-name">BlueBank DSS</div>
                    <div class="sidebar-brand-tag" style="font-size: 9px; opacity: 0.6;">Decision Support System</div>
                </div>
            </div>

            <nav class="sidebar-nav">
                <a href="<?= BASE_URL ?>/admin" class="nav-item <?= $currentUri == '/admin' ? 'active' : '' ?>" style="margin-bottom: 12px; background: <?= $currentUri == '/admin' ? 'var(--blue-main)' : 'rgba(255,255,255,0.05)' ?>; color: white; border-radius: 8px;">
                    <i class="fa-solid fa-desktop"></i>
                    <span>DSS Dashboard</span>
                </a>

                <span class="nav-section-label">DSS MODULE</span>
                <a href="<?= BASE_URL ?>/admin/credit-scoring" class="nav-item <?= strpos($currentUri, '/admin/credit-scoring') === 0 ? 'active' : '' ?>">
                    <i class="fa-solid fa-gauge-high"></i>
                    <div style="line-height: 1.2;">
                        <span>Credit Scoring</span><br>
                        <span style="font-size: 10px; opacity: 0.6; font-weight: normal;">Skor & Prediksi</span>
                    </div>
                </a>
                <a href="<?= BASE_URL ?>/admin/classification" class="nav-item <?= strpos($currentUri, '/admin/classification') === 0 ? 'active' : '' ?>">
                    <i class="fa-solid fa-users-viewfinder"></i>
                    <div style="line-height: 1.2;">
                        <span>Customer Classification</span><br>
                        <span style="font-size: 10px; opacity: 0.6; font-weight: normal;">Good / Bad Customer</span>
                    </div>
                    <?php if(strpos($currentUri, '/admin/classification') === 0): ?>
                        <i class="fa-solid fa-check" style="margin-left: auto; font-size: 12px; color: var(--green);"></i>
                    <?php endif; ?>
                </a>
                <a href="<?= BASE_URL ?>/admin/risk-analysis" class="nav-item <?= strpos($currentUri, '/admin/risk-analysis') === 0 ? 'active' : '' ?>">
                    <i class="fa-solid fa-shield-halved"></i>
                    <div style="line-height: 1.2;">
                        <span>Risk Analysis</span><br>
                        <span style="font-size: 10px; opacity: 0.6; font-weight: normal;">Analisis Risiko</span>
                    </div>
                </a>
                <a href="<?= BASE_URL ?>/admin/simulasi" class="nav-item <?= strpos($currentUri, '/admin/simulasi') === 0 ? 'active' : '' ?>">
                    <i class="fa-solid fa-code-branch"></i>
                    <div style="line-height: 1.2;">
                        <span>What-If Analysis</span><br>
                        <span style="font-size: 10px; opacity: 0.6; font-weight: normal;">Simulasi Skenario</span>
                    </div>
                </a>
                <a href="<?= BASE_URL ?>/admin/recommendation" class="nav-item <?= strpos($currentUri, '/admin/recommendation') === 0 ? 'active' : '' ?>">
                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                    <div style="line-height: 1.2;">
                        <span>Recommendation Engine</span><br>
                        <span style="font-size: 10px; opacity: 0.6; font-weight: normal;">Rekomendasi Keputusan</span>
                    </div>
                </a>

                <span class="nav-section-label">DATA & REPORT</span>
                <a href="<?= BASE_URL ?>/admin/dataset" class="nav-item <?= strpos($currentUri, '/admin/dataset') === 0 ? 'active' : '' ?>">
                    <i class="fa-solid fa-database"></i>
                    <div style="line-height: 1.2;">
                        <span>Data Warehouse</span><br>
                        <span style="font-size: 10px; opacity: 0.6; font-weight: normal;">Data & ETL Status</span>
                    </div>
                </a>
                <a href="<?= BASE_URL ?>/admin/laporan" class="nav-item <?= strpos($currentUri, '/admin/laporan') === 0 ? 'active' : '' ?>">
                    <i class="fa-solid fa-file-lines"></i>
                    <div style="line-height: 1.2;">
                        <span>Reports & Insight</span><br>
                        <span style="font-size: 10px; opacity: 0.6; font-weight: normal;">Laporan & Visualisasi</span>
                    </div>
                </a>

                <span class="nav-section-label">MANAGEMENT</span>
                <a href="<?= BASE_URL ?>/admin/nasabah" class="nav-item <?= strpos($currentUri, '/admin/nasabah') === 0 ? 'active' : '' ?>">
                    <i class="fa-solid fa-users"></i>
                    <div style="line-height: 1.2;">
                        <span>Customer Data</span><br>
                        <span style="font-size: 10px; opacity: 0.6; font-weight: normal;">Data Nasabah</span>
                    </div>
                </a>
                <a href="<?= BASE_URL ?>/admin/data-management" class="nav-item <?= strpos($currentUri, '/admin/data-management') === 0 ? 'active' : '' ?>">
                    <i class="fa-solid fa-folder-open"></i>
                    <div style="line-height: 1.2;">
                        <span>Data Management</span><br>
                        <span style="font-size: 10px; opacity: 0.6; font-weight: normal;">Kelola Data Aplikasi</span>
                    </div>
                </a>
                <a href="<?= BASE_URL ?>/admin/pengguna" class="nav-item <?= strpos($currentUri, '/admin/pengguna') === 0 ? 'active' : '' ?>">
                    <i class="fa-regular fa-user"></i>
                    <div style="line-height: 1.2;">
                        <span>User & Access</span><br>
                        <span style="font-size: 10px; opacity: 0.6; font-weight: normal;">Manajemen Pengguna</span>
                    </div>
                </a>
            </nav>

            <div class="sidebar-bottom" style="border: none; padding: 20px;">
                <div class="sidebar-promo" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.1); text-align: center;">
                    <div class="sidebar-promo-title">DSS Engine Status</div>
                    <div style="margin: 15px 0;">
                        <i class="fa-solid fa-brain" style="font-size: 38px; color: #38bdf8;"></i>
                    </div>
                    <div style="display: inline-block; padding: 4px 12px; background: rgba(34, 197, 94, 0.2); color: #4ade80; border-radius: 20px; font-size: 10px; font-weight: bold; border: 1px solid rgba(34, 197, 94, 0.5); margin-bottom: 8px;">
                        ONLINE
                    </div>
                    <div class="sidebar-promo-sub" style="font-size: 10px; line-height: 1.4;">Sistem DSS aktif dan siap memberikan rekomendasi terbaik.</div>
                    <div style="font-size: 9px; opacity: 0.5; margin-top: 10px;">Last Update: 2 menit yang lalu</div>
                </div>

                <a href="<?= BASE_URL ?>/auth/logout" class="nav-item" style="margin-top: 10px; color: #f87171;">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Keluar Sistem</span>
                </a>
            </div>
        </aside>

        <div class="main-panel">
            
            <header class="topbar">
                <div class="topbar-left">
                    <button class="menu-btn" id="toggleSidebar"><i class="fa-solid fa-bars"></i></button>
                    <div>
                        <div style="font-size: 20px; font-weight: 800; color: var(--text-dark);">DSS Dashboard</div>
                        <div style="font-size: 12px; color: var(--text-muted);">Decision Support System for Credit Card Application</div>
                    </div>
                </div>

                <div class="topbar-right">
                    
                    <a href="<?= BASE_URL ?>/" id="btn-view-site" title="Lihat halaman user" style="
                        display: flex; align-items: center; gap: 7px;
                        padding: 8px 14px; border-radius: 10px;
                        background: linear-gradient(135deg, #0ea5e9, #0284c7);
                        color: #fff; font-size: 13px; font-weight: 700;
                        text-decoration: none; white-space: nowrap;
                        box-shadow: 0 3px 10px rgba(14,165,233,0.4);
                        border: 1px solid rgba(255,255,255,0.2);
                        transition: all 0.2s ease;
                        " onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 5px 16px rgba(14,165,233,0.55)'"
                           onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 3px 10px rgba(14,165,233,0.4)'">
                        <i class="fa-solid fa-arrow-up-right-from-square" style="font-size:12px;"></i>
                        <span>Lihat Situs</span>
                    </a>

                    <div class="search-bar" style="width: 220px; background: #f8fafc; border-radius: 20px;">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" placeholder="Search customer, id...">
                    </div>
                    <button class="topbar-icon-btn">
                        <i class="fa-regular fa-bell"></i>
                    </button>

                    <div class="topbar-user-wrapper" style="position: relative;">
                        <div class="topbar-user" id="userDropdownBtn" style="background: none; padding: 5px 10px; border-radius: 12px; cursor: pointer;">
                            <div class="user-avatar" style="width: 32px; height: 32px; border-radius: 50%;">
                                <img src="https://ui-avatars.com/api/?name=Admin+BlueBank&background=0D8ABC&color=fff" alt="Admin" style="border-radius: 50%;">
                            </div>
                            <div class="user-info-hide-mobile">
                                <div class="user-name" style="font-size: 13px;"><?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin BlueBank') ?></div>
                                <div class="user-role" style="font-size: 10px;">Administrator</div>
                            </div>
                            <i class="fa-solid fa-chevron-down" style="font-size: 10px; color: var(--text-muted); margin-left: 5px;"></i>
                        </div>
                        
                        <div class="user-dropdown" id="userDropdown" style="display: none; position: absolute; top: 100%; right: 0; width: 200px; background: white; border: 1px solid var(--border); border-radius: 12px; box-shadow: var(--shadow-lg); z-index: 500; margin-top: 10px; padding: 8px;">
                            <a href="<?= BASE_URL ?>/" class="dropdown-item" style="display: flex; align-items: center; gap: 10px; padding: 10px; border-radius: 8px; font-size: 13px; color: #0284c7; font-weight: 600;">
                                <i class="fa-solid fa-arrow-up-right-from-square"></i> Lihat Situs User
                            </a>
                            <div style="height: 1px; background: var(--border); margin: 5px 0;"></div>
                            <a href="<?= BASE_URL ?>/admin/pengguna" class="dropdown-item" style="display: flex; align-items: center; gap: 10px; padding: 10px; border-radius: 8px; font-size: 13px; color: var(--text-body);">
                                <i class="fa-regular fa-user"></i> Profil Saya
                            </a>
                            <a href="<?= BASE_URL ?>/admin/pengaturan" class="dropdown-item" style="display: flex; align-items: center; gap: 10px; padding: 10px; border-radius: 8px; font-size: 13px; color: var(--text-body);">
                                <i class="fa-solid fa-gear"></i> Pengaturan
                            </a>
                            <div style="height: 1px; background: var(--border); margin: 5px 0;"></div>
                            <a href="<?= BASE_URL ?>/auth/logout" class="dropdown-item" style="display: flex; align-items: center; gap: 10px; padding: 10px; border-radius: 8px; font-size: 13px; color: #ef4444;">
                                <i class="fa-solid fa-right-from-bracket"></i> Keluar
                            </a>
                        </div>
                    </div>
                </div>
            </header>

            <main class="admin-content">

                <?php if ($msg = flash('success')): ?>
                    <div class="flash-msg flash-success">
                        <i class="fa fa-check-circle"></i>
                        <?= $msg ?>
                    </div>
                <?php endif; ?>

                <?php if ($msg = flash('error')): ?>
                    <div class="flash-msg flash-error">
                        <i class="fa fa-times-circle"></i>
                        <?= $msg ?>
                    </div>
                <?php endif; ?>

                <?= $content ?>

            </main>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script src="<?= BASE_URL ?>/js/app.js"></script>
    <script src="<?= BASE_URL ?>/js/admin.js"></script>

    <script>
        
        (function() {
            function initAdminUI() {
                
                var toggleBtn = document.getElementById('toggleSidebar');
                var sidebar   = document.getElementById('sidebar');
                var mainPanel = document.querySelector('.main-panel');

                if (toggleBtn && sidebar && mainPanel) {
                    
                    toggleBtn.replaceWith(toggleBtn.cloneNode(true));
                    var freshBtn = document.getElementById('toggleSidebar');
                    freshBtn.addEventListener('click', function() {
                        sidebar.classList.toggle('collapsed');
                        mainPanel.classList.toggle('expanded');
                    });
                }

                
                var dropdownBtn = document.getElementById('userDropdownBtn');
                var dropdown    = document.getElementById('userDropdown');

                if (dropdownBtn && dropdown) {
                    dropdownBtn.replaceWith(dropdownBtn.cloneNode(true));
                    var freshDropBtn = document.getElementById('userDropdownBtn');
                    freshDropBtn.addEventListener('click', function(e) {
                        e.stopPropagation();
                        dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
                    });
                    document.addEventListener('click', function() {
                        dropdown.style.display = 'none';
                    });
                }

                
                setTimeout(function() {
                    document.querySelectorAll('.flash-msg').forEach(function(msg) {
                        msg.style.opacity = '0';
                        setTimeout(function() { msg.remove(); }, 500);
                    });
                }, 5000);
            }

            
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initAdminUI);
            } else {
                initAdminUI();
            }
        })();
    </script>
    
    <?php if(isset($_GET['print']) && $_GET['print'] == 'true'): ?>
    <script>
        window.addEventListener('load', function() {
            setTimeout(function() {
                window.print();
            }, 500);
        });
    </script>
    <?php endif; ?>
</body>
</html>