<?php
 

if (!isset($content)) {
    $content = '';
}

if (!isset($title)) {
    $title = 'BlueBank - Sahabat Finansial Anda';
}

if (!isset($extraCss)) {
    $extraCss = '';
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
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>

    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
    
    
    <?= $extraCss ?>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }

        body {
            background: #f8fafc;
            color: #334155;
            line-height: 1.6;
        }
        a { text-decoration: none; }
        .container { width: 100%; max-width: 1200px; margin: auto; padding: 0 24px; }

         
        .navbar {
            background: rgba(6, 14, 31, 0.92);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255,255,255,0.06);
            padding: 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 68px;
            gap: 24px;
        }
        .nav-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            transition: opacity 0.2s;
        }
        .nav-brand:hover { opacity: 0.85; }
        .brand-logo {
            width: 38px; height: 38px; border-radius: 10px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 20px;
            box-shadow: 0 4px 12px rgba(37,99,235,0.4);
        }
        .brand-name { font-weight: 800; font-size: 18px; letter-spacing: 0.3px; }
        .brand-tag { font-size: 10px; opacity: 0.55; font-weight: 500; }
        .nav-menu { display: flex; align-items: center; gap: 2px; }
        .nav-link {
            color: rgba(255,255,255,0.72);
            font-weight: 500;
            padding: 9px 16px;
            border-radius: 10px;
            transition: all 0.2s;
            font-size: 14px;
        }
        .nav-link:hover { background: rgba(255,255,255,0.08); color: #fff; }
        .nav-link.active { background: rgba(59,130,246,0.15); color: #93c5fd; font-weight: 600; }
        .nav-actions { display: flex; align-items: center; gap: 10px; }
        .btn-login {
            border: 1px solid rgba(255,255,255,0.2);
            color: rgba(255,255,255,0.85);
            padding: 8px 20px; border-radius: 10px;
            font-weight: 600; font-size: 14px; transition: all 0.2s;
        }
        .btn-login:hover { background: rgba(255,255,255,0.08); color: #fff; border-color: rgba(255,255,255,0.35); }
        .btn-register {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #fff; padding: 9px 22px; border-radius: 10px;
            font-weight: 700; font-size: 14px; transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(37,99,235,0.35);
        }
        .btn-register:hover { transform: translateY(-1px); box-shadow: 0 6px 18px rgba(37,99,235,0.5); color: #fff; }

         
        .btn-admin-panel {
            display: flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            color: #fff;
            padding: 8px 16px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 13px;
            transition: all 0.25s ease;
            box-shadow: 0 4px 14px rgba(220,38,38,0.45);
            border: 1px solid rgba(255,255,255,0.15);
            position: relative;
            overflow: hidden;
        }
        .btn-admin-panel::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);
            transition: left 0.5s ease;
        }
        .btn-admin-panel:hover::before { left: 100%; }
        .btn-admin-panel:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(220,38,38,0.6);
            color: #fff;
        }
        .btn-admin-panel:active { transform: translateY(0); }
        .btn-admin-panel i { font-size: 14px; }
        .admin-badge {
            background: rgba(255,255,255,0.2);
            color: #fff;
            font-size: 9px;
            font-weight: 800;
            padding: 2px 6px;
            border-radius: 4px;
            letter-spacing: 0.8px;
            border: 1px solid rgba(255,255,255,0.3);
        }
        .user-dropdown { position: relative; cursor: pointer; }
        .user-toggle {
            display: flex; align-items: center; gap: 10px; color: white;
            padding: 7px 12px; border-radius: 10px;
            background: rgba(255,255,255,0.07); transition: 0.2s; border: 1px solid rgba(255,255,255,0.1);
        }
        .user-toggle:hover { background: rgba(255,255,255,0.12); }
        .user-toggle .avatar-placeholder {
            width: 32px; height: 32px; border-radius: 50%;
            background: linear-gradient(135deg,#2563eb,#7c3aed);
            color: #fff; display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 13px;
        }
        .dropdown-menu {
            position: absolute; top: calc(100% + 10px); right: 0;
            background: #fff; border-radius: 16px; width: 220px;
            box-shadow: 0 16px 40px rgba(0,0,0,0.15); border: 1px solid #e8edf5;
            opacity: 0; visibility: hidden; transform: translateY(8px);
            transition: all 0.25s ease; overflow: hidden;
        }
        .user-dropdown:hover .dropdown-menu { opacity: 1; visibility: visible; transform: translateY(0); }
        .dropdown-menu a {
            display: flex; align-items: center; gap: 12px;
            padding: 13px 18px; color: #334155; font-weight: 500; font-size: 14px;
            transition: 0.2s; border-bottom: 1px solid #f1f5f9;
        }
        .dropdown-menu a:last-child { border-bottom: none; }
        .dropdown-menu a:hover { background: #f8fafc; color: #2563eb; }
        .mobile-toggle { display: none; color: white; font-size: 20px; cursor: pointer; background: none; border: none; }

         
        .footer {
            background: #060e1f;
            color: #94a3b8;
            padding: 72px 0 32px;
            margin-top: 0;
            border-top: 1px solid rgba(255,255,255,0.05);
        }
        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1.5fr;
            gap: 48px;
            margin-bottom: 56px;
        }
        .footer-brand {
            display: flex; align-items: center; gap: 12px;
            color: white; font-size: 20px; font-weight: 800; margin-bottom: 16px;
        }
        .footer-brand .fb-logo {
            width: 34px; height: 34px; border-radius: 9px;
            background: linear-gradient(135deg,#2563eb,#1d4ed8);
            color: #fff; display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 17px;
        }
        .footer-desc { font-size: 13px; line-height: 1.8; color: #64748b; margin-bottom: 24px; }
        .social-links { display: flex; gap: 10px; }
        .social-links a {
            width: 36px; height: 36px; border-radius: 10px;
            background: rgba(255,255,255,0.06); color: #94a3b8;
            display: flex; align-items: center; justify-content: center;
            transition: 0.2s; border: 1px solid rgba(255,255,255,0.08);
            font-size: 14px;
        }
        .social-links a:hover { background: #2563eb; color: #fff; transform: translateY(-2px); border-color: #2563eb; }
        .footer-title { color: rgba(255,255,255,0.85); font-size: 14px; font-weight: 700; margin-bottom: 20px; letter-spacing: 0.3px; }
        .footer-links { list-style: none; }
        .footer-links li { margin-bottom: 10px; }
        .footer-links a { color: #64748b; font-size: 13px; transition: 0.2s; }
        .footer-links a:hover { color: #60a5fa; }
        .contact-list { list-style: none; }
        .contact-list li { display: flex; gap: 12px; margin-bottom: 14px; align-items: flex-start; }
        .contact-list i { color: #3b82f6; font-size: 14px; margin-top: 3px; flex-shrink: 0; }
        .contact-list span { font-size: 13px; color: #64748b; line-height: 1.6; }
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.06);
            padding-top: 28px;
            display: flex; justify-content: space-between; align-items: center;
            font-size: 13px; color: #475569;
        }

         
        .flash-msg {
            padding: 14px 18px; border-radius: 12px; margin-bottom: 20px;
            display: flex; align-items: center; gap: 10px;
            font-weight: 600; font-size: 14px;
        }
        .flash-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .flash-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        @media (max-width: 991px) {
            .nav-menu, .nav-actions { display: none; }
            .mobile-toggle { display: block; }
            .footer-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 576px) {
            .footer-grid { grid-template-columns: 1fr; }
            .footer-bottom { flex-direction: column; gap: 12px; text-align: center; }
        }
    </style>
</head>
<body>

    <?php
    $currentUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $currentUri = str_replace('/BlueBank/public', '', $currentUri);
    if (empty($currentUri)) $currentUri = '/';
    
    function isActive(string $path, string $current): bool {
        if ($path == '/') return $current == '/' || $current == '';
        return strpos($current, $path) === 0;
    }
    ?>

    
    <nav class="navbar">
        <div class="container">
            <div class="nav-inner">
                
                <a href="<?= BASE_URL ?>/" class="nav-brand">
                    <div class="brand-logo">B</div>
                    <div>
                        <div class="brand-name">BlueBank</div>
                        <div class="brand-tag">Sahabat Finansial Anda</div>
                    </div>
                </a>

                <button class="mobile-toggle"><i class="fa fa-bars"></i></button>

                <div class="nav-menu">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        
                        <a href="<?= BASE_URL ?>/" class="nav-link <?= isActive('/', $currentUri) ? 'active' : '' ?>">Beranda</a>
                        <a href="<?= BASE_URL ?>/ajukan" class="nav-link <?= isActive('/ajukan', $currentUri) ? 'active' : '' ?>">Ajukan</a>
                        <a href="<?= BASE_URL ?>/riwayat" class="nav-link <?= isActive('/riwayat', $currentUri) ? 'active' : '' ?>">Riwayat</a>
                        <a href="<?= BASE_URL ?>/insight-saya" class="nav-link <?= isActive('/insight-saya', $currentUri) ? 'active' : '' ?>">Insight Saya</a>
                    <?php else: ?>
                        
                        <a href="<?= BASE_URL ?>/" class="nav-link <?= isActive('/', $currentUri) ? 'active' : '' ?>">Beranda</a>
                        <a href="<?= BASE_URL ?>/simulasi" class="nav-link <?= isActive('/simulasi', $currentUri) ? 'active' : '' ?>">Simulasi</a>
                        <a href="<?= BASE_URL ?>/kredit" class="nav-link <?= isActive('/kredit', $currentUri) ? 'active' : '' ?>">Produk</a>
                        <a href="<?= BASE_URL ?>/ajukan" class="nav-link <?= isActive('/ajukan', $currentUri) ? 'active' : '' ?>">Ajukan Kartu</a>
                        <a href="<?= BASE_URL ?>/insight" class="nav-link <?= isActive('/insight', $currentUri) ? 'active' : '' ?>">Tips Finansial</a>
                    <?php endif; ?>
                </div>

                <div class="nav-actions">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                            
                            <a href="<?= BASE_URL ?>/admin" class="btn-admin-panel" id="btn-admin-panel">
                                <i class="fa fa-shield-halved"></i>
                                <span>Admin Panel</span>
                                <span class="admin-badge">ADMIN</span>
                            </a>
                        <?php else: ?>
                            <a href="<?= BASE_URL ?>/dashboard" class="btn-login" style="margin-right: 6px;">Dashboard</a>
                        <?php endif; ?>
                        
                        <div class="user-dropdown">
                            <div class="user-toggle">
                                <div class="avatar-placeholder" style="<?= ($_SESSION['role'] ?? '') === 'admin' ? 'background: linear-gradient(135deg,#dc2626,#b91c1c);' : '' ?>">
                                    <?= strtoupper(substr($_SESSION['user_name'], 0, 1)) ?>
                                </div>
                                <span style="font-weight:600;"><?= htmlspecialchars(explode(' ', trim($_SESSION['user_name']))[0]) ?></span>
                                <i class="fa fa-chevron-down" style="font-size:12px; opacity:0.8;"></i>
                            </div>
                            
                            <div class="dropdown-menu">
                                <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                                    <a href="<?= BASE_URL ?>/admin"><i class="fa fa-gauge-high"></i> Dashboard Admin</a>
                                    <a href="<?= BASE_URL ?>/admin/applications"><i class="fa fa-file-alt"></i> Kelola Pengajuan</a>
                                <?php else: ?>
                                    <a href="<?= BASE_URL ?>/profil"><i class="fa fa-user"></i> Profil</a>
                                    <a href="<?= BASE_URL ?>/riwayat"><i class="fa fa-history"></i> Riwayat Pengajuan</a>
                                <?php endif; ?>
                                <a href="<?= BASE_URL ?>/auth/logout" style="color:#ef4444;"><i class="fa fa-sign-out-alt"></i> Keluar</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="<?= BASE_URL ?>/auth/login" class="btn-login">Masuk</a>
                        <a href="<?= BASE_URL ?>/auth/register" class="btn-register">Daftar</a>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </nav>

    
    <div class="container" style="margin-top:20px;">
        <?php if ($msg = flash('success')): ?>
            <div class="flash-msg flash-success">
                <i class="fa fa-check-circle"></i> <?= $msg ?>
            </div>
        <?php endif; ?>

        <?php if ($msg = flash('error')): ?>
            <div class="flash-msg flash-error">
                <i class="fa fa-exclamation-circle"></i> <?= $msg ?>
            </div>
        <?php endif; ?>
    </div>

    
    <main style="min-height: 60vh;">
        <?= $content ?>
    </main>

    
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                
                <div>
                    <div class="footer-brand">
                        <div class="fb-logo">B</div>
                        BlueBank
                    </div>
                    <p class="footer-desc">
                        BlueBank adalah pionir bank digital yang memberikan layanan kartu kredit premium dengan proses persetujuan cepat didukung oleh teknologi Artificial Intelligence terkini.
                    </p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>

                <div>
                    <h4 class="footer-title">Produk Kartu</h4>
                    <ul class="footer-links">
                        <li><a href="#">Blue Everyday</a></li>
                        <li><a href="#">Blue Premier</a></li>
                        <li><a href="#">Blue Infinite</a></li>
                        <li><a href="#">Kartu Virtual</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="footer-title">Layanan</h4>
                    <ul class="footer-links">
                        <li><a href="<?= BASE_URL ?>/simulasi">Simulasi Skor</a></li>
                        <li><a href="<?= BASE_URL ?>/ajukan">Pengajuan Kredit</a></li>
                        <li><a href="#">Status Pengajuan</a></li>
                        <li><a href="#">Promo Terbaru</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="footer-title">Hubungi Kami</h4>
                    <ul class="contact-list">
                        <li>
                            <i class="fa fa-map-marker-alt"></i>
                            <span>Gedung BlueBank Tower, Lt. 15<br>Jl. Sudirman No. 123, Jakarta</span>
                        </li>
                        <li>
                            <i class="fa fa-phone"></i>
                            <span>1500-123 (Call Center 24/7)</span>
                        </li>
                        <li>
                            <i class="fa fa-envelope"></i>
                            <span>cs@bluebank.co.id</span>
                        </li>
                    </ul>
                </div>

            </div>

            <div class="footer-bottom">
                <div>
                    &copy; <?= date('Y') ?> BlueBank CreditDSS. Hak Cipta Dilindungi.
                </div>
                <div style="display:flex; gap:20px;">
                    <a href="#" style="color:#cbd5e1; text-decoration:none;">Syarat & Ketentuan</a>
                    <a href="#" style="color:#cbd5e1; text-decoration:none;">Kebijakan Privasi</a>
                </div>
            </div>
        </div>
    </footer>

    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="<?= BASE_URL ?>/js/app.js"></script>
</body>
</html>