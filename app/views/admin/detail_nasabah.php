<?php
/**
 * @var array $user  
 * @var array $apps  
 */
?>

<div class="dashboard-header" style="margin-bottom: 24px; display:flex; justify-content:space-between; align-items:center;">
    <div>
        <h1 style="color: #0f172a; margin-bottom: 8px;">Detail Nasabah</h1>
        <p style="color: #64748b;">Informasi lengkap nasabah dan riwayat aplikasinya.</p>
    </div>
    <div>
        <a href="<?= BASE_URL ?>/admin/nasabah" class="btn-primary" style="background:#64748b;">&larr; Kembali</a>
    </div>
</div>

<div class="dashboard-grid" style="grid-template-columns: 1fr 2fr;">
    <div class="chart-card glass-card">
        <div style="text-align:center; padding-bottom:20px; border-bottom:1px solid #e2e8f0; margin-bottom:20px;">
            <div style="width:80px; height:80px; background:#1565c0; color:white; border-radius:50%; font-size:32px; display:flex; align-items:center; justify-content:center; margin:0 auto 16px;">
                <?= strtoupper(substr($user['name'], 0, 1)) ?>
            </div>
            <h3 style="margin:0 0 8px; color:#0f172a;"><?= htmlspecialchars($user['name']) ?></h3>
            <span class="badge badge-<?= $user['role'] == 'admin' ? 'info' : 'success' ?>"><?= $user['role'] ?></span>
        </div>
        
        <div>
            <div style="margin-bottom:12px;">
                <span style="font-size:12px; color:#64748b; display:block;">Email</span>
                <strong style="color:#0f172a;"><?= htmlspecialchars($user['email']) ?></strong>
            </div>
            <div style="margin-bottom:12px;">
                <span style="font-size:12px; color:#64748b; display:block;">No HP</span>
                <strong style="color:#0f172a;"><?= htmlspecialchars($user['phone'] ?? '-') ?></strong>
            </div>
            <div style="margin-bottom:12px;">
                <span style="font-size:12px; color:#64748b; display:block;">Bergabung Sejak</span>
                <strong style="color:#0f172a;"><?= date('d F Y', strtotime($user['created_at'])) ?></strong>
            </div>
        </div>
    </div>

    <div class="chart-card glass-card">
        <div class="chart-header">
            <h3>Riwayat Aplikasi</h3>
        </div>
        <div class="data-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No Aplikasi</th>
                        <th>Tanggal</th>
                        <th>Kartu</th>
                        <th>Skor</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($apps)): ?>
                    <tr>
                        <td colspan="6" style="text-align:center;">Nasabah belum pernah mengajukan aplikasi.</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach($apps as $app): ?>
                        <tr>
                            <td><strong><?= $app['app_number'] ?></strong></td>
                            <td><?= date('d M Y', strtotime($app['submitted_at'])) ?></td>
                            <td><?= $app['card_type'] ?></td>
                            <td><?= $app['credit_score'] ?></td>
                            <td>
                                <span class="badge badge-<?= $app['status'] == 'Disetujui' ? 'success' : ($app['status'] == 'Ditolak' ? 'danger' : 'warning') ?>">
                                    <?= $app['status'] ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= BASE_URL ?>/hasil/<?= $app['id'] ?>" class="btn-icon view"><i class="fa fa-eye"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
