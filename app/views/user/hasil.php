<?php
 

$score = $app['credit_score'] ?? 0;
$appNumber = $app['app_number'] ?? '#BLB000';
$status = $app['status'] ?? 'Pending';


$income = $app['monthly_income'] ?? 0;
$debtRatio = $app['debt_ratio'] ?? 0;
$years = $app['years_employed'] ?? 0;
$history = $app['credit_history'] ?? 'Cukup';

$factorIncome = min(100, round(($income / 15000000) * 100));
$factorDebt = max(0, 100 - round($debtRatio));
$factorYears = min(100, $years * 15);
$factorHistory = $history === 'Baik' ? 85 : ($history === 'Cukup' ? 55 : 25);







$gaugeColor = $score >= 70 ? '#16a34a' : ($score >= 50 ? '#eab308' : '#dc2626');
$scoreText  = $score >= 70 ? 'Sangat Baik' : ($score >= 60 ? 'Baik' : ($score >= 50 ? 'Cukup' : ($score >= 30 ? 'Beresiko' : 'Buruk')));

$currentUri = '/insight-saya';
?>

<style>
    .user-dashboard-wrapper {
        display: flex;
        gap: 32px;
        padding: 40px 0;
    }
    
     
    .user-sidebar {
        width: 250px;
        flex-shrink: 0;
    }
    
    .user-nav-box {
        background: white;
        border-radius: var(--radius-lg, 16px);
        padding: 16px 0;
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
    }
    
    .user-nav-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px 24px;
        color: #64748b;
        font-weight: 600;
        font-size: 14px;
        text-decoration: none;
        transition: 0.2s;
        border-left: 4px solid transparent;
    }
    
    .user-nav-item i {
        font-size: 16px;
        width: 20px;
        text-align: center;
    }
    
    .user-nav-item:hover {
        background: #f8fafc;
        color: #1565c0;
    }
    
    .user-nav-item.active {
        background: #eff6ff;
        color: #1565c0;
        border-left-color: #1565c0;
    }
    
    .user-nav-divider {
        height: 1px;
        background: #f1f5f9;
        margin: 12px 24px;
    }

     
    .user-main-content {
        flex: 1;
        min-width: 0;
    }
    
    .page-title {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 4px;
    }
    
    .page-subtitle {
        font-size: 14px;
        color: #64748b;
        margin-bottom: 24px;
    }
    
    .result-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        margin-bottom: 24px;
    }
    
    .white-card {
        background: white;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        border: 1px solid #f1f5f9;
    }
    
    .card-heading {
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 20px;
        text-align: center;
    }
    
     
    .status-badge-lg {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 16px;
    }
    
    .status-icon-circle {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 40px;
        color: white;
    }
    
    .status-icon-circle.approved { background: #16a34a; }
    .status-icon-circle.rejected { background: #dc2626; }
    .status-icon-circle.pending { background: #eab308; }
    
    .status-title {
        font-size: 22px;
        font-weight: 800;
        color: #16a34a;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .status-desc {
        font-size: 14px;
        color: #64748b;
        line-height: 1.6;
        max-width: 250px;
    }
    
     
    .gauge-container {
        position: relative;
        width: 200px;
        height: 100px;
        margin: 0 auto 20px;
        overflow: hidden;
    }
    
    .gauge-bg {
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: conic-gradient(from -90deg at 50% 50%, #dc2626 0 120deg, #eab308 120deg 240deg, #16a34a 240deg 360deg);
        position: absolute;
        top: 0;
        left: 0;
        clip-path: polygon(0 0, 100% 0, 100% 50%, 0 50%);
    }
    
    .gauge-inner {
        width: 170px;
        height: 170px;
        border-radius: 50%;
        background: white;
        position: absolute;
        top: 15px;
        left: 15px;
        clip-path: polygon(0 0, 100% 0, 100% 50%, 0 50%);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .gauge-score {
        font-size: 42px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1;
        margin-bottom: 40px;  
    }
    
    .gauge-labels {
        display: flex;
        justify-content: space-between;
        width: 200px;
        margin: 0 auto;
        font-size: 13px;
        font-weight: 600;
        color: #1565c0;
    }
    
     
    .factor-row {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 16px;
    }
    
    .factor-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: #f0fdf4;
        color: #16a34a;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }
    
    .factor-name {
        width: 120px;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
    }
    
    .factor-bar-bg {
        flex: 1;
        height: 6px;
        background: #f1f5f9;
        border-radius: 3px;
        overflow: hidden;
    }
    
    .factor-bar-fill {
        height: 100%;
        background: #16a34a;
        border-radius: 3px;
    }
    
    .factor-pct {
        width: 30px;
        font-size: 13px;
        font-weight: 700;
        color: #94a3b8;
        text-align: right;
    }
    
     
    .rec-item {
        display: flex;
        gap: 12px;
        margin-bottom: 16px;
        font-size: 13px;
        color: #334155;
        line-height: 1.5;
        font-weight: 500;
    }
    
    .rec-icon {
        color: #16a34a;
        font-size: 16px;
        margin-top: 2px;
    }
    
     
    .btn-light {
        background: #eff6ff;
        color: #1565c0;
        border: none;
        padding: 10px 24px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
        transition: 0.2s;
    }
    
    .btn-light:hover {
        background: #dbeafe;
    }
    
    .bottom-actions {
        display: flex;
        gap: 16px;
    }
    
    .btn-outline-primary {
        flex: 1;
        border: 1.5px solid #1565c0;
        color: #1565c0;
        background: white;
        padding: 14px 24px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 15px;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        transition: 0.2s;
    }
    
    .btn-outline-primary:hover {
        background: #eff6ff;
    }
    
    .btn-solid-primary {
        flex: 2;
        background: #1565c0;
        color: white;
        border: none;
        padding: 14px 24px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 15px;
        display: flex;
        justify-content: center;
        align-items: center;
        transition: 0.2s;
    }
    
    .btn-solid-primary:hover {
        background: #0d47a1;
        transform: translateY(-2px);
    }

</style>

<div class="container">
    <div class="user-dashboard-wrapper">
        
        
        <aside class="user-sidebar">
            <div class="user-nav-box">
                <a href="<?= BASE_URL ?>/dashboard" class="user-nav-item <?= $currentUri == '/dashboard' ? 'active' : '' ?>">
                    <i class="fa-solid fa-house"></i>
                    <span>Dashboard</span>
                </a>
                <a href="<?= BASE_URL ?>/insight-saya" class="user-nav-item <?= $currentUri == '/insight-saya' ? 'active' : '' ?>">
                    <i class="fa-solid fa-chart-pie"></i>
                    <span>Hasil & Insight</span>
                </a>
                <a href="<?= BASE_URL ?>/riwayat" class="user-nav-item <?= $currentUri == '/riwayat' ? 'active' : '' ?>">
                    <i class="fa-regular fa-rectangle-list"></i>
                    <span>Riwayat Pengajuan</span>
                </a>
                
                <div class="user-nav-divider"></div>
                
                <a href="<?= BASE_URL ?>/profil" class="user-nav-item <?= $currentUri == '/profil' ? 'active' : '' ?>">
                    <i class="fa-regular fa-user"></i>
                    <span>Profil Saya</span>
                </a>
                <a href="#" class="user-nav-item">
                    <i class="fa-solid fa-gear"></i>
                    <span>Pengaturan</span>
                </a>
                
                <div class="user-nav-divider"></div>
                
                <a href="<?= BASE_URL ?>/auth/logout" class="user-nav-item" style="color: #64748b;">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    <span>Keluar</span>
                </a>
            </div>
        </aside>

        
        <main class="user-main-content">
            
            <h1 class="page-title">Hasil Pengajuan Anda</h1>
            <p class="page-subtitle">Pengajuan <?= $appNumber ?></p>
            
            <div class="result-grid">
                
                
                <div class="white-card">
                    <h3 class="card-heading" style="text-align: left; color: #1565c0;">Status Pengajuan</h3>
                    <div class="status-badge-lg">
                        <?php if($status === 'Disetujui'): ?>
                            <div class="status-icon-circle approved">
                                <i class="fa-solid fa-check"></i>
                            </div>
                            <div class="status-title" style="color: #16a34a;">DISETUJUI! 🎉</div>
                            <div class="status-desc">Selamat! Pengajuan kartu kredit Anda telah disetujui.</div>
                        <?php elseif($status === 'Ditolak'): ?>
                            <div class="status-icon-circle rejected">
                                <i class="fa-solid fa-xmark"></i>
                            </div>
                            <div class="status-title" style="color: #dc2626;">DITOLAK</div>
                            <div class="status-desc">Mohon maaf, pengajuan Anda belum dapat disetujui saat ini.</div>
                        <?php else: ?>
                            <div class="status-icon-circle pending">
                                <i class="fa-solid fa-clock"></i>
                            </div>
                            <div class="status-title" style="color: #eab308;">DIPROSES</div>
                            <div class="status-desc">Pengajuan Anda sedang dalam tahap peninjauan.</div>
                        <?php endif; ?>
                        
                        <button class="btn-light" style="margin-top: 10px;">Lihat Detail Pengajuan</button>
                    </div>
                </div>

                
                <div class="white-card">
                    <h3 class="card-heading">Skor Kelayakan Anda</h3>
                    
                    <div class="gauge-container">
                        <div class="gauge-bg"></div>
                        <div class="gauge-inner">
                            <div class="gauge-score" style="color: #1565c0;"><?= $score ?></div>
                        </div>
                    </div>
                    
                    <div class="gauge-labels">
                        <span>20</span>
                        <span style="color: #0f172a; font-weight: 800; font-size: 15px;"><?= $scoreText ?></span>
                        <span>80</span>
                    </div>
                </div>

                
                <div class="white-card">
                    <h3 class="card-heading" style="text-align: left; color: #1565c0;">Faktor yang Mempengaruhi Skor</h3>
                    
                    <div class="factor-row">
                        <div class="factor-icon"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                        <div class="factor-name">Riwayat Kredit</div>
                        <div class="factor-bar-bg"><div class="factor-bar-fill" style="width: <?= $factorHistory ?>%;"></div></div>
                        <div class="factor-pct"><?= $factorHistory ?>%</div>
                    </div>
                    
                    <div class="factor-row">
                        <div class="factor-icon"><i class="fa-solid fa-wallet"></i></div>
                        <div class="factor-name">Pendapatan</div>
                        <div class="factor-bar-bg"><div class="factor-bar-fill" style="width: <?= $factorIncome ?>%;"></div></div>
                        <div class="factor-pct"><?= $factorIncome ?>%</div>
                    </div>
                    
                    <div class="factor-row">
                        <div class="factor-icon"><i class="fa-solid fa-user-tie"></i></div>
                        <div class="factor-name">Lama Bekerja</div>
                        <div class="factor-bar-bg"><div class="factor-bar-fill" style="width: <?= $factorYears ?>%;"></div></div>
                        <div class="factor-pct"><?= $factorYears ?>%</div>
                    </div>
                    
                    <div class="factor-row">
                        <div class="factor-icon"><i class="fa-solid fa-scale-balanced"></i></div>
                        <div class="factor-name">Rasio Utang</div>
                        <div class="factor-bar-bg"><div class="factor-bar-fill" style="width: <?= $factorDebt ?>%;"></div></div>
                        <div class="factor-pct"><?= $factorDebt ?>%</div>
                    </div>
                </div>

                
                <div class="white-card">
                    <h3 class="card-heading" style="text-align: left; color: #1565c0;">Rekomendasi untuk Anda</h3>
                    
                    <div class="rec-item">
                        <i class="fa-solid fa-circle-check rec-icon"></i>
                        <span>Pertahankan riwayat pembayaran yang baik</span>
                    </div>
                    <div class="rec-item">
                        <i class="fa-solid fa-circle-check rec-icon"></i>
                        <span>Jaga rasio utang di bawah 30%</span>
                    </div>
                    <div class="rec-item">
                        <i class="fa-solid fa-circle-check rec-icon"></i>
                        <span>Tingkatkan pendapatan untuk limit lebih tinggi</span>
                    </div>
                    
                    <button class="btn-light" style="width: 100%; margin-top: 15px;">Lihat Tips Lengkap</button>
                </div>
                
            </div>
            
            <div class="bottom-actions">
                <button class="btn-outline-primary">
                    <i class="fa-solid fa-download"></i> Unduh Hasil (PDF)
                </button>
                <a href="<?= BASE_URL ?>/ajukan" style="text-decoration: none;" class="btn-solid-primary">
                    Ajukan Sekarang Lagi
                </a>
            </div>

        </main>
        
    </div>
</div>
