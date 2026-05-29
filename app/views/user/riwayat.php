<div class="container">
    <div class="page-header" style="margin-bottom:30px;">
        <h1 style="color:#0d47a1; margin-bottom:8px;">Riwayat Pengajuan</h1>
        <p style="color:#666;">Daftar semua aplikasi kartu kredit Anda.</p>
    </div>

    <div class="card glass-card">
        <?php if (empty($applications)): ?>
            <div class="empty-state">
                <i class="fa fa-history" style="font-size:48px;color:#ccc"></i>
                <h3>Belum ada riwayat</h3>
                <p>Anda belum pernah mengajukan kartu kredit.</p>
                <a href="<?= BASE_URL ?>/ajukan" class="btn-primary">Ajukan Sekarang</a>
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No. Aplikasi</th>
                            <th>Tanggal</th>
                            <th>Jenis Kartu</th>
                            <th>Skor DSS</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($applications as $app): ?>
                        <tr>
                            <td><strong><?= $app['app_number'] ?></strong></td>
                            <td><?= date('d M Y H:i', strtotime($app['submitted_at'])) ?></td>
                            <td><?= $app['card_type'] ?></td>
                            <td><?= $app['credit_score'] ?></td>
                            <td>
                                <span class="badge badge-<?= strtolower($app['status']) ?>">
                                    <?= $app['status'] ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= BASE_URL ?>/hasil/<?= $app['id'] ?>" class="btn-icon">
                                    <i class="fa fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
