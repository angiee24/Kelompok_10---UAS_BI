<?php
/**
 * @var array $user Data pengguna yang sedang login (id, name, email, phone, role, created_at)
 */
?>
<div class="container">
    <div class="page-header" style="margin-bottom:30px;">
        <h1 style="color:#0d47a1; margin-bottom:8px;">Profil Saya</h1>
        <p style="color:#666;">Kelola informasi akun Anda.</p>
    </div>

    <div class="card glass-card" style="max-width:600px; margin:0 auto;">
        <div class="profile-header" style="text-align:center; margin-bottom:30px;">
            <div class="user-avatar" style="width:100px; height:100px; font-size:40px; margin:0 auto 15px;">
                <?= strtoupper(substr($user['name'], 0, 1)) ?>
            </div>
            <h2><?= htmlspecialchars($user['name']) ?></h2>
            <p style="color:#666;"><?= htmlspecialchars($user['email']) ?></p>
            <span class="badge badge-success" style="margin-top:10px; display:inline-block;">Member Sejak <?= date('Y', strtotime($user['created_at'])) ?></span>
        </div>

        <div class="profile-details">
            <div class="detail-row" style="display:flex; justify-content:space-between; padding:15px 0; border-bottom:1px solid #eee;">
                <span style="color:#666; font-weight:bold;">Nama Lengkap</span>
                <span><?= htmlspecialchars($user['name']) ?></span>
            </div>
            <div class="detail-row" style="display:flex; justify-content:space-between; padding:15px 0; border-bottom:1px solid #eee;">
                <span style="color:#666; font-weight:bold;">Email</span>
                <span><?= htmlspecialchars($user['email']) ?></span>
            </div>
            <div class="detail-row" style="display:flex; justify-content:space-between; padding:15px 0; border-bottom:1px solid #eee;">
                <span style="color:#666; font-weight:bold;">No. HP</span>
                <span><?= htmlspecialchars($user['phone'] ?? '-') ?></span>
            </div>
            <div class="detail-row" style="display:flex; justify-content:space-between; padding:15px 0;">
                <span style="color:#666; font-weight:bold;">Role</span>
                <span style="text-transform:capitalize;"><?= htmlspecialchars($user['role']) ?></span>
            </div>
        </div>

        <div style="margin-top:30px; text-align:center;">
            <a href="<?= BASE_URL ?>/auth/logout" class="btn-primary" style="background:#ef4444;">Keluar dari Akun</a>
        </div>
    </div>
</div>
