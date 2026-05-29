<?php
/**
 * @var int $highRiskCount  
 * @var int $rejectedCount  
 */
?>
<div class="dashboard-header" style="margin-bottom: 24px;">
    <h1 style="color: #0f172a; margin-bottom: 8px;">Risk Alert</h1>
    <p style="color: #64748b;">Notifikasi sistem tentang anomali risiko tinggi dari database.</p>
</div>

<div class="dashboard-grid">
    <div class="stat-card glass-card" style="border-left:4px solid #ef4444;">
        <div class="stat-icon" style="background: #fee2e2; color: #ef4444;">
            <i class="fa fa-triangle-exclamation"></i>
        </div>
        <div class="stat-info">
            <div class="stat-val"><?= number_format($highRiskCount) ?></div>
            <div class="stat-name">Data Dataset Berisiko</div>
        </div>
    </div>
    
    <div class="stat-card glass-card" style="border-left:4px solid #f59e0b;">
        <div class="stat-icon" style="background: #fef3c7; color: #f59e0b;">
            <i class="fa fa-ban"></i>
        </div>
        <div class="stat-info">
            <div class="stat-val"><?= number_format($rejectedCount) ?></div>
            <div class="stat-name">Total Penolakan</div>
        </div>
    </div>
</div>

<div class="dashboard-grid" style="grid-template-columns: 1fr;">
    <div class="chart-card glass-card">
        <h3 style="margin-top:0; color:#0f172a;">Aktivitas Anomali</h3>
        <ul style="list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:12px;">
            <?php if ($highRiskCount > 100): ?>
            <li style="padding:16px; background:#fee2e2; border-radius:8px; display:flex; gap:12px; align-items:center;">
                <i class="fa fa-bell text-danger" style="color:#ef4444; font-size:20px;"></i>
                <div>
                    <h4 style="margin:0; color:#7f1d1d; font-size:14px;">Lonjakan Risiko Dataset</h4>
                    <p style="margin:0; font-size:12px; color:#991b1b;">Sistem mendeteksi lebih dari 100 nasabah dengan status telat bayar parah (4 dan 5).</p>
                </div>
            </li>
            <?php else: ?>
            <li style="padding:16px; background:#dcfce7; border-radius:8px; display:flex; gap:12px; align-items:center;">
                <i class="fa fa-check-circle text-success" style="color:#10b981; font-size:20px;"></i>
                <div>
                    <h4 style="margin:0; color:#14532d; font-size:14px;">Risiko Terkendali</h4>
                    <p style="margin:0; font-size:12px; color:#166534;">Tidak ada anomali risiko signifikan pada database saat ini.</p>
                </div>
            </li>
            <?php endif; ?>
        </ul>
    </div>
</div>
