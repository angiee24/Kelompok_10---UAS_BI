<?php
 
/** @var array $stats */
/** @var array $applications */

if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($stats)) { $stats = ['total' => 0, 'approved' => 0, 'pending' => 0]; }
if (!isset($applications)) { $applications = []; }
?>
<style>
.user-dashboard { padding: 40px 0 80px; }
.dash-welcome {
    background: linear-gradient(135deg, #060e1f 0%, #0d2461 55%, #1a3a8f 100%);
    border-radius: 24px; padding: 40px 48px;
    margin-bottom: 32px; position: relative; overflow: hidden;
    display: flex; align-items: center; justify-content: space-between; gap: 24px;
}
.dash-welcome::before {
    content: '';
    position: absolute; top: -80px; right: -80px;
    width: 350px; height: 350px;
    background: radial-gradient(circle, rgba(59,130,246,0.18) 0%, transparent 65%);
    border-radius: 50%;
}
.dash-welcome-text { position: relative; z-index: 2; }
.dash-welcome-text h1 { font-size: 30px; font-weight: 800; color: #fff; margin-bottom: 6px; line-height: 1.2; }
.dash-welcome-text p { color: rgba(255,255,255,0.65); font-size: 15px; }
.dash-welcome-actions { position: relative; z-index: 2; display: flex; gap: 12px; flex-wrap: wrap; }
.btn-dash-white {
    display: inline-flex; align-items: center; gap: 8px;
    background: #fff; color: #1d4ed8; padding: 12px 24px;
    border-radius: 12px; font-weight: 700; font-size: 14px;
    transition: all 0.2s; box-shadow: 0 4px 14px rgba(0,0,0,0.2);
    text-decoration: none;
}
.btn-dash-white:hover { transform: translateY(-2px); color: #1d4ed8; }
.btn-dash-ghost {
    display: inline-flex; align-items: center; gap: 8px;
    background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2);
    color: rgba(255,255,255,0.9); padding: 12px 24px;
    border-radius: 12px; font-weight: 600; font-size: 14px;
    transition: all 0.2s; text-decoration: none;
}
.btn-dash-ghost:hover { background: rgba(255,255,255,0.18); color: #fff; }

 
.dash-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 28px; }
.dash-stat-card {
    background: #fff; border: 1px solid #e8edf5; border-radius: 20px;
    padding: 28px 24px; display: flex; align-items: center; gap: 18px;
    transition: all 0.25s;
}
.dash-stat-card:hover { transform: translateY(-3px); box-shadow: 0 12px 28px rgba(0,0,0,0.07); border-color: #c7d7f7; }
.dash-stat-icon {
    width: 52px; height: 52px; border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 20px; flex-shrink: 0;
}
.dash-stat-icon.blue { background: #dbeafe; color: #2563eb; }
.dash-stat-icon.green { background: #dcfce7; color: #16a34a; }
.dash-stat-icon.orange { background: #ffedd5; color: #ea580c; }
.dash-stat-val { font-size: 32px; font-weight: 800; color: #0f172a; line-height: 1; margin-bottom: 4px; }
.dash-stat-name { font-size: 13px; color: #64748b; font-weight: 500; }

 
.dash-quick-actions { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 28px; }
.qa-card {
    background: #fff; border: 1px solid #e8edf5; border-radius: 18px;
    padding: 24px 20px; text-align: center; text-decoration: none;
    transition: all 0.25s; display: flex; flex-direction: column;
    align-items: center; gap: 12px;
}
.qa-card:hover { transform: translateY(-4px); box-shadow: 0 16px 32px rgba(37,99,235,0.1); border-color: #c7d7f7; }
.qa-card i { font-size: 22px; color: #2563eb; width: 48px; height: 48px; border-radius: 12px; background: #eff6ff; display: flex; align-items: center; justify-content: center; }
.qa-card span { font-size: 13px; font-weight: 600; color: #0f172a; }

 
.dash-table-card {
    background: #fff; border: 1px solid #e8edf5; border-radius: 20px;
    overflow: hidden;
}
.dash-table-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 22px 28px; border-bottom: 1px solid #f1f5f9;
}
.dash-table-header h3 { font-size: 16px; font-weight: 800; color: #0f172a; }
.btn-sm-blue {
    display: inline-flex; align-items: center; gap: 6px;
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: #fff; padding: 8px 18px; border-radius: 9px;
    font-weight: 700; font-size: 13px; text-decoration: none;
    transition: all 0.2s; box-shadow: 0 3px 10px rgba(37,99,235,0.3);
}
.btn-sm-blue:hover { transform: translateY(-1px); color: #fff; }
.data-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.data-table thead th { background: #f8fafc; padding: 12px 20px; text-align: left; font-weight: 700; color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 1px solid #f1f5f9; }
.data-table tbody td { padding: 14px 20px; border-bottom: 1px solid #f8fafc; vertical-align: middle; color: #334155; }
.data-table tbody tr:last-child td { border-bottom: none; }
.data-table tbody tr:hover td { background: #f8faff; }
.badge { display: inline-flex; align-items: center; padding: 4px 12px; border-radius: 100px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
.badge-disetujui { background: #dcfce7; color: #166534; }
.badge-ditolak { background: #fee2e2; color: #991b1b; }
.badge-pending { background: #ffedd5; color: #c2410c; }
.btn-view {
    display: inline-flex; align-items: center; gap: 6px;
    color: #2563eb; font-weight: 600; font-size: 13px;
    text-decoration: none; transition: gap 0.2s;
}
.btn-view:hover { gap: 9px; }
.empty-state { padding: 60px 24px; text-align: center; }
.empty-state i { font-size: 48px; color: #cbd5e1; margin-bottom: 16px; }
.empty-state h3 { font-size: 18px; font-weight: 700; color: #374151; margin-bottom: 8px; }
.empty-state p { color: #94a3b8; font-size: 14px; margin-bottom: 24px; }
.btn-apply {
    display: inline-flex; align-items: center; gap: 8px;
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: #fff; padding: 12px 28px; border-radius: 12px;
    font-weight: 700; font-size: 14px; text-decoration: none;
    box-shadow: 0 6px 18px rgba(37,99,235,0.35); transition: all 0.2s;
}
.btn-apply:hover { transform: translateY(-2px); color: #fff; }

@media (max-width: 900px) {
    .dash-welcome { flex-direction: column; }
    .dash-stats { grid-template-columns: 1fr; }
    .dash-quick-actions { grid-template-columns: repeat(2,1fr); }
}
</style>

<div class="user-dashboard">
    <div class="container">

        
        <div class="dash-welcome">
            <div class="dash-welcome-text">
                <h1>Halo, <?= htmlspecialchars($_SESSION['user_name']) ?>! 👋</h1>
                <p>Pantau status pengajuan kartu kredit dan kelola keuangan Anda di sini.</p>
            </div>
            <div class="dash-welcome-actions">
                <a href="<?= BASE_URL ?>/ajukan" class="btn-dash-white">
                    <i class="fa-solid fa-plus"></i> Ajukan Kartu
                </a>
                <a href="<?= BASE_URL ?>/simulasi" class="btn-dash-ghost">
                    <i class="fa-solid fa-calculator"></i> Simulasi Skor
                </a>
            </div>
        </div>

        
        <div class="dash-stats">
            <div class="dash-stat-card">
                <div class="dash-stat-icon blue"><i class="fa fa-file-alt"></i></div>
                <div>
                    <div class="dash-stat-val"><?= $stats['total'] ?></div>
                    <div class="dash-stat-name">Total Pengajuan</div>
                </div>
            </div>
            <div class="dash-stat-card">
                <div class="dash-stat-icon green"><i class="fa fa-check-circle"></i></div>
                <div>
                    <div class="dash-stat-val"><?= $stats['approved'] ?></div>
                    <div class="dash-stat-name">Disetujui</div>
                </div>
            </div>
            <div class="dash-stat-card">
                <div class="dash-stat-icon orange"><i class="fa fa-clock"></i></div>
                <div>
                    <div class="dash-stat-val"><?= $stats['pending'] ?></div>
                    <div class="dash-stat-name">Menunggu Review</div>
                </div>
            </div>
        </div>

        
        <div class="dash-quick-actions">
            <a href="<?= BASE_URL ?>/ajukan" class="qa-card">
                <i class="fa fa-plus-circle"></i>
                <span>Ajukan Kartu</span>
            </a>
            <a href="<?= BASE_URL ?>/simulasi" class="qa-card">
                <i class="fa fa-chart-line"></i>
                <span>Simulasi Skor</span>
            </a>
            <a href="<?= BASE_URL ?>/riwayat" class="qa-card">
                <i class="fa fa-history"></i>
                <span>Riwayat</span>
            </a>
            <a href="<?= BASE_URL ?>/profil" class="qa-card">
                <i class="fa fa-user"></i>
                <span>Profil Saya</span>
            </a>
        </div>

        
        <div class="dash-table-card">
            <div class="dash-table-header">
                <h3>Pengajuan Terbaru</h3>
                <a href="<?= BASE_URL ?>/ajukan" class="btn-sm-blue">
                    <i class="fa fa-plus"></i> Ajukan Baru
                </a>
            </div>

            <?php if (empty($applications)): ?>
                <div class="empty-state">
                    <i class="fa fa-credit-card"></i>
                    <h3>Belum ada pengajuan</h3>
                    <p>Mulai ajukan kartu kredit pertama Anda sekarang!</p>
                    <a href="<?= BASE_URL ?>/ajukan" class="btn-apply">
                        <i class="fa-solid fa-paper-plane"></i> Ajukan Sekarang
                    </a>
                </div>
            <?php else: ?>
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No. Aplikasi</th>
                                <th>Jenis Kartu</th>
                                <th>Tanggal</th>
                                <th>Skor</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($applications, 0, 5) as $app): ?>
                            <tr>
                                <td><strong style="color:#0f172a;"><?= $app['app_number'] ?></strong></td>
                                <td><?= $app['card_type'] ?></td>
                                <td><?= date('d M Y', strtotime($app['submitted_at'])) ?></td>
                                <td><strong><?= $app['credit_score'] ?></strong></td>
                                <td>
                                    <span class="badge badge-<?= strtolower($app['status']) ?>">
                                        <?= $app['status'] ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="<?= BASE_URL ?>/hasil/<?= $app['id'] ?>" class="btn-view">
                                        Lihat Detail <i class="fa fa-arrow-right"></i>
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
</div>