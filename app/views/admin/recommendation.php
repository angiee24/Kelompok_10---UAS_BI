<?php
/**
 * @var array $stats   
 * @var array $summary
 */
?>
<div class="dashboard-header" style="margin-bottom: 24px;">
    <h1 style="color: #0f172a; margin-bottom: 8px;">Insight AI</h1>
    <p style="color: #64748b;">Analisis tren dan pola persetujuan kartu kredit menggunakan kecerdasan buatan.</p>
</div>

<div class="dashboard-grid">
    <div class="stat-card glass-card">
        <div class="stat-icon" style="background: #eff6ff; color: #3b82f6;">
            <i class="fa fa-robot"></i>
        </div>
        <div class="stat-info">
            <div class="stat-val"><?= $stats['total'] ?> Data</div>
            <div class="stat-name">Dianalisis AI</div>
        </div>
    </div>
    <div class="stat-card glass-card">
        <div class="stat-icon" style="background: #f0fdf4; color: #22c55e;">
            <i class="fa fa-lightbulb"></i>
        </div>
        <div class="stat-info">
            <div class="stat-val">Rasio Debt</div>
            <div class="stat-name">Faktor Utama Penolakan</div>
        </div>
    </div>
</div>

<div class="dashboard-grid" style="grid-template-columns: 1fr;">
    <div class="chart-card glass-card">
        <div class="chart-header">
            <h3>Rekomendasi Strategis AI</h3>
        </div>
        <div style="padding: 20px; background: #f8fafc; border-radius: 8px; border-left: 4px solid #3b82f6;">
            <h4 style="margin-top: 0;">1. Optimasi Ambang Batas Skor</h4>
            <p style="color: #475569; font-size: 14px;">Berdasarkan dataset (<?= $summary['total_rows'] ?> baris), mayoritas nasabah dengan skor di atas 650 memiliki tingkat gagal bayar yang sangat rendah. AI merekomendasikan untuk menaikkan sedikit batas auto-approval ke skor 650.</p>
        </div>
        <div style="padding: 20px; background: #f8fafc; border-radius: 8px; border-left: 4px solid #f59e0b; margin-top: 16px;">
            <h4 style="margin-top: 0;">2. Risiko Pekerjaan Wiraswasta</h4>
            <p style="color: #475569; font-size: 14px;">Terdapat lonjakan penolakan (<?= $stats['rejected'] ?> total) pada kelompok wiraswasta bulan ini. Disarankan untuk menambahkan dokumen jaminan opsional khusus kategori ini.</p>
        </div>
    </div>
</div>
