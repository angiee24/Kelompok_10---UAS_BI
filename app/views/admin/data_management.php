<?php
/**
 * @var int|float $score
 * @var string $label
 * @var int|float $percentile
 * @var int|float $approvalChance
 * @var array $bestFactor
 * @var array $worstFactor
 * @var int|float $scoreDiff
 * @var int|float $barPayment
 * @var int|float $barDebt
 * @var int|float $barIncome
 * @var array $historicalScores
 * @var array $sparklineData
 * @var object[] $apps 
 */
?>

<div class="dashboard-header" style="margin-bottom: 24px;">
    <h1 style="color: #0f172a; margin-bottom: 8px;">Data Aplikasi Kredit</h1>
    <p style="color: #64748b;">Kelola semua pengajuan kartu kredit yang masuk ke sistem.</p>
</div>

<div class="dashboard-grid" style="grid-template-columns: 1fr;">
    <div class="chart-card glass-card">
        <div class="data-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID Aplikasi</th>
                        <th>Nasabah</th>
                        <th>Tgl Pengajuan</th>
                        <th>Kartu</th>
                        <th>Skor</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($apps as $app): ?>
                    <tr>
                        <td><strong><?= $app['app_number'] ?></strong></td>
                        <td><?= htmlspecialchars($app['full_name']) ?></td>
                        <td><?= date('d M Y', strtotime($app['submitted_at'])) ?></td>
                        <td><?= $app['card_type'] ?></td>
                        <td><strong><?= $app['credit_score'] ?></strong></td>
                        <td>
                            <form action="<?= BASE_URL ?>/admin/aplikasi/update" method="POST" style="display:inline-flex; gap:8px;">
                                <input type="hidden" name="id" value="<?= $app['id'] ?>">
                                <select name="status" class="form-select" style="padding:4px 8px; font-size:13px; border-radius:6px; margin:0;" onchange="this.form.submit()">
                                    <option value="Pending" <?= $app['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                                    <option value="Disetujui" <?= $app['status'] == 'Disetujui' ? 'selected' : '' ?>>Disetujui</option>
                                    <option value="Ditolak" <?= $app['status'] == 'Ditolak' ? 'selected' : '' ?>>Ditolak</option>
                                </select>
                            </form>
                        </td>
                        <td>
                            <div class="action-btns">
                                <a href="<?= BASE_URL ?>/hasil/<?= $app['id'] ?>" class="btn-icon view" title="Lihat Detail"><i class="fa fa-eye"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
