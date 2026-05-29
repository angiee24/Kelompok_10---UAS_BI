<?php
/**
 * @var int|float $good 
 * @var int|float $bad  
 */
?>

<div class="dashboard-header" style="margin-bottom: 24px;">
    <h1 style="color: #0f172a; margin-bottom: 8px;">Segmentasi Nasabah</h1>
    <p style="color: #64748b;">Visualisasi pengelompokan nasabah berdasarkan hasil ETL database.</p>
</div>

<div class="dashboard-grid">
    <div class="stat-card glass-card" style="background:#f0fdf4;">
        <div class="stat-icon" style="background: #dcfce7; color: #16a34a;">
            <i class="fa fa-user-check"></i>
        </div>
        <div class="stat-info">
            <div class="stat-val text-success"><?= number_format($good) ?></div>
            <div class="stat-name">Good Customers</div>
        </div>
    </div>
    <div class="stat-card glass-card" style="background:#fef2f2;">
        <div class="stat-icon" style="background: #fee2e2; color: #dc2626;">
            <i class="fa fa-user-xmark"></i>
        </div>
        <div class="stat-info">
            <div class="stat-val text-danger"><?= number_format($bad) ?></div>
            <div class="stat-name">Bad Customers</div>
        </div>
    </div>
</div>

<div class="dashboard-grid" style="grid-template-columns: 1fr;">
    <div class="chart-card glass-card">
        <div class="chart-header">
            <h3>Distribusi Segmentasi Nasabah</h3>
        </div>
        <div style="width:100%; height:300px; display:flex; align-items:center; justify-content:center; background:#f8fafc; border-radius:8px;">
            
            <canvas id="segChart"></canvas>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    new Chart(document.getElementById('segChart').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: ['Good Customer', 'Bad Customer'],
            datasets: [{
                data: [<?= $good ?>, <?= $bad ?>],
                backgroundColor: ['#22c55e', '#ef4444']
            }]
        },
        options: { maintainAspectRatio: false }
    });
});
</script>
