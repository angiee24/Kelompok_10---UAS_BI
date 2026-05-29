<?php
/**
 * @var array       $data       
 * @var array       $summary    
 * @var int         $totalPages 
 * @var int         $currentPage 
 */
?>

<div class="dashboard-header" style="margin-bottom: 24px; display:flex; justify-content:space-between; align-items:center;">
    <div>
        <h1 style="color: #0f172a; margin-bottom: 8px;">Master Dataset</h1>
        <p style="color: #64748b;">Kelola dataset training untuk model Credit Scoring.</p>
    </div>
    <div>
        <form action="<?= BASE_URL ?>/admin/dataset/import" method="POST" enctype="multipart/form-data" style="display:flex; gap:10px; align-items:center;">
            <input type="file" name="dataset_csv" accept=".csv" required style="font-size: 14px;">
            <button type="submit" class="btn-primary"><i class="fa fa-file-import"></i> Upload & Import CSV</button>
        </form>
    </div>
</div>

<div class="dashboard-grid">
    <div class="stat-card glass-card">
        <div class="stat-icon" style="background: #eff6ff; color: #3b82f6;">
            <i class="fa fa-database"></i>
        </div>
        <div class="stat-info">
            <div class="stat-val"><?= number_format($summary['total_rows'] ?? 0) ?></div>
            <div class="stat-name">Total Baris Data</div>
        </div>
    </div>

    <div class="stat-card glass-card">
        <div class="stat-icon" style="background: #f0fdf4; color: #22c55e;">
            <i class="fa fa-users"></i>
        </div>
        <div class="stat-info">
            <div class="stat-val"><?= number_format($summary['unique_clients'] ?? 0) ?></div>
            <div class="stat-name">Nasabah Unik</div>
        </div>
    </div>

    <div class="stat-card glass-card">
        <div class="stat-icon" style="background: #fffbeb; color: #f59e0b;">
            <i class="fa fa-money-bill"></i>
        </div>
        <div class="stat-info">
            <div class="stat-val">Rp <?= number_format(($summary['avg_income'] ?? 0)/1000000, 1) ?>Jt</div>
            <div class="stat-name">Rata-rata Pendapatan</div>
        </div>
    </div>
</div>

<div class="dashboard-grid" style="grid-template-columns: 1fr;">
    <div class="chart-card glass-card">
        <div class="chart-header">
            <h3>Sample Data (30 Baris Teratas)</h3>
        </div>
        <div class="data-table-wrapper" style="margin-top: 20px;">
            <table class="data-table" style="width: 100%; border-collapse: separate; border-spacing: 0 8px;">
                <thead>
                    <tr style="background: #f8fafc;">
                        <th style="padding: 12px; border-radius: 8px 0 0 8px;">ID</th>
                        <th style="padding: 12px;">Pendapatan</th>
                        <th style="padding: 12px;">Tipe Pendapatan</th>
                        <th style="padding: 12px;">Kategori Nasabah</th>
                        <th style="padding: 12px; border-radius: 0 8px 8px 0;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data)): ?>
                    <tr>
                        <td colspan="5" style="text-align:center; padding: 40px; color: #64748b;">Dataset kosong. Silakan import dari CSV.</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($data as $row): ?>
                        <tr class="table-row-hover" style="background: white; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
                            <td style="padding: 16px; border-radius: 8px 0 0 8px;"><strong>#<?= $row['ID'] ?></strong></td>
                            <td style="padding: 16px;">Rp <?= number_format($row['AMT_INCOME_TOTAL'] ?? 0, 0, ',', '.') ?></td>
                            <td style="padding: 16px; color: #475569;"><?= $row['NAME_INCOME_TYPE'] ?></td>
                            <?php 
                                $cat = $row['customer_category'] ?? 'Belum Dilabeli';
                                $badge = $cat === 'Bad Customer' ? 'danger' : ($cat === 'Good Customer' ? 'success' : 'secondary');
                            ?>
                            <td style="padding: 16px;"><span class="badge badge-<?= $badge ?>" style="padding: 6px 12px; border-radius: 6px;"><?= $cat ?></span></td>
                            <td style="padding: 16px; border-radius: 0 8px 8px 0;"><span style="color: #64748b; font-size: 12px;"><?= $row['STATUS'] ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if ($totalPages > 1): ?>
        <div class="pagination-wrapper" style="margin-top: 30px; display: flex; justify-content: center; gap: 8px;">
            <?php 
                $start = max(1, $currentPage - 2);
                $end = min($totalPages, $currentPage + 2);
            ?>
            
            <?php if ($currentPage > 1): ?>
                <a href="?page=1" class="page-link" style="padding: 8px 12px; background: white; border: 1px solid #e2e8f0; border-radius: 6px; color: #64748b;"><i class="fa fa-angles-left"></i></a>
                <a href="?page=<?= $currentPage - 1 ?>" class="page-link" style="padding: 8px 12px; background: white; border: 1px solid #e2e8f0; border-radius: 6px; color: #64748b;"><i class="fa fa-angle-left"></i></a>
            <?php endif; ?>

            <?php for ($i = $start; $i <= $end; $i++): ?>
                <a href="?page=<?= $i ?>" class="page-link <?= $i == $currentPage ? 'active' : '' ?>" 
                   style="padding: 8px 16px; border-radius: 6px; transition: all 0.2s; 
                   <?= $i == $currentPage ? 'background: #3b82f6; color: white; border: 1px solid #3b82f6;' : 'background: white; border: 1px solid #e2e8f0; color: #64748b;' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>

            <?php if ($currentPage < $totalPages): ?>
                <a href="?page=<?= $currentPage + 1 ?>" class="page-link" style="padding: 8px 12px; background: white; border: 1px solid #e2e8f0; border-radius: 6px; color: #64748b;"><i class="fa fa-angle-right"></i></a>
                <a href="?page=<?= $totalPages ?>" class="page-link" style="padding: 8px 12px; background: white; border: 1px solid #e2e8f0; border-radius: 6px; color: #64748b;"><i class="fa fa-angles-right"></i></a>
            <?php endif; ?>
        </div>
        <div style="text-align: center; margin-top: 12px; color: #94a3b8; font-size: 12px;">
            Menampilkan halaman <?= $currentPage ?> dari <?= number_format($totalPages) ?>
        </div>
        <?php endif; ?>
    </div>
</div>
