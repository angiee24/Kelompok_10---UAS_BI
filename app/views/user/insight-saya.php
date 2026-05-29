<?php
/**
 * @var int|float   $score            Skor kredit pengguna (300–850)
 * @var string      $label            Label kategori skor (mis. "Sangat Baik")
 * @var int         $percentile       Persentil skor dibanding pengguna lain
 * @var int|float   $approvalChance   Peluang persetujuan dalam persen (0–100)
 * @var array       $bestFactor       Faktor terbaik kredit (color, icon, title, desc)
 * @var array       $worstFactor      Faktor terburuk kredit (color, icon, title, desc)
 * @var int         $scoreDiff        Selisih skor vs pengajuan sebelumnya
 * @var int|float   $barPayment       Persentase skor faktor riwayat pembayaran (0–100)
 * @var int|float   $barDebt          Persentase skor faktor rasio utang (0–100)
 * @var int|float   $barIncome        Persentase skor faktor pendapatan (0–100)
 * @var array       $historicalScores Riwayat skor per bulan [label => nilai]
 * @var array       $sparklineData    Data sparkline peluang persetujuan (7 titik)
 * @var array       $apps             Riwayat pengajuan kartu kredit pengguna
 * @var array|null  $latestApp        Pengajuan terakhir (debt_ratio, dll.)
 */

$extraCss = "
<style>
/* Insight Layout */
.insight-layout {
    display: flex;
    background: #f8fafc;
    min-height: 100vh;
}
.insight-sidebar {
    width: 260px;
    background: white;
    border-right: 1px solid #e2e8f0;
    padding: 24px;
    flex-shrink: 0;
    position: sticky;
    top: 0;
    height: 100vh;
    overflow-y: auto;
}
.insight-main {
    flex: 1;
    padding: 32px 40px;
    overflow-x: hidden;
}

/* Sidebar Nav */
.iside-nav {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-bottom: 30px;
}
.iside-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    border-radius: 8px;
    color: #64748b;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s;
}
.iside-item:hover {
    background: #f1f5f9;
    color: #0f172a;
}
.iside-item.active {
    background: #e0e7ff;
    color: #3730a3;
}
.iside-item i {
    font-size: 18px;
    width: 24px;
    text-align: center;
}
.badge-nav {
    margin-left: auto;
    background: #2563eb;
    color: white;
    font-size: 11px;
    padding: 2px 8px;
    border-radius: 12px;
}
.cs-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 20px;
    text-align: center;
    margin-top: 40px;
}
.cs-box h4 { font-size: 14px; color: #0f172a; margin-bottom: 8px; }
.cs-box p { font-size: 12px; color: #64748b; margin-bottom: 16px; line-height: 1.5; }
.btn-cs { display: inline-block; width: 100%; border: 1px solid #cbd5e1; background: white; color: #3b82f6; padding: 8px; border-radius: 6px; font-weight: 600; font-size: 13px; text-decoration: none; }

/* Dashboard Header */
.insight-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 32px;
}
.insight-header h1 { font-size: 28px; font-weight: 800; color: #0f172a; margin-bottom: 8px; }
.insight-header p { color: #64748b; font-size: 14px; }
.last-updated { font-size: 13px; color: #94a3b8; }

/* Grid Layouts */
.grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 24px; }
.grid-2 { display: grid; grid-template-columns: 3fr 2fr; gap: 20px; margin-bottom: 24px; }

/* Cards */
.icard {
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
}
.icard-title { font-size: 15px; font-weight: 700; color: #0f172a; margin-bottom: 16px; display: flex; align-items: center; justify-content: space-between; }
.icard-title i { color: #94a3b8; font-size: 14px; cursor: pointer; }

/* Score Card */
.score-card {
    background: linear-gradient(135deg, #1e40af, #2563eb);
    color: white;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.score-card .icard-title { color: white; }
.score-card .icard-title i { color: rgba(255,255,255,0.7); }
.gauge-wrap { position: relative; width: 160px; height: 160px; margin: 0 auto 10px; }
.gauge-score { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; width: 100%; }
.gauge-score h2 { font-size: 42px; font-weight: 800; line-height: 1; }
.gauge-score span { font-size: 12px; opacity: 0.8; }
.score-badge { background: rgba(255,255,255,0.2); padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; display: inline-block; margin-bottom: 16px; }
.score-desc { font-size: 11px; opacity: 0.9; line-height: 1.5; }

/* Approval Card */
.approval-card { text-align: center; }
.approval-val { font-size: 36px; font-weight: 800; color: #2563eb; line-height: 1; margin-bottom: 8px; }
.approval-badge { background: #dcfce7; color: #166534; padding: 2px 10px; border-radius: 12px; font-size: 12px; font-weight: 600; display: inline-block; margin-bottom: 16px; }
.approval-desc { font-size: 12px; color: #64748b; }
.sparkline { width: 100%; height: 40px; margin-top: auto; }

/* Factor Cards */
.factor-card { text-align: center; }
.f-icon { width: 56px; height: 56px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; margin: 0 auto 16px; }
.f-icon.good { background: #dcfce7; color: #16a34a; }
.f-icon.bad { background: #ffedd5; color: #ea580c; }
.f-title { font-size: 15px; font-weight: 700; color: #0f172a; margin-bottom: 8px; }
.f-desc { font-size: 12px; color: #64748b; line-height: 1.5; }

/* Progress Bars */
.pbar-item { margin-bottom: 16px; }
.pbar-head { display: flex; justify-content: space-between; margin-bottom: 8px; align-items: center; }
.pbar-label { display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 600; color: #475569; }
.pbar-icon { width: 28px; height: 28px; border-radius: 6px; background: #f1f5f9; color: #3b82f6; display: flex; align-items: center; justify-content: center; font-size: 12px; }
.pbar-val { font-size: 13px; font-weight: 700; color: #0f172a; }
.pbar-track { width: 100%; height: 6px; background: #e2e8f0; border-radius: 10px; overflow: hidden; }
.pbar-fill { height: 100%; border-radius: 10px; }
.pbar-fill.green { background: #10b981; }
.pbar-fill.orange { background: #f59e0b; }
.pbar-fill.blue { background: #3b82f6; }

/* Simulasi List */
.sim-list { display: flex; flex-direction: column; gap: 12px; }
.sim-item { display: flex; align-items: center; gap: 16px; padding: 16px; border: 1px solid #e2e8f0; border-radius: 12px; transition: border 0.2s; cursor: pointer; }
.sim-item:hover { border-color: #cbd5e1; background: #f8fafc; }
.sim-icon { width: 40px; height: 40px; border-radius: 10px; background: #e0e7ff; color: #4f46e5; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; }
.sim-icon.green { background: #dcfce7; color: #16a34a; }
.sim-icon.purple { background: #f3e8ff; color: #9333ea; }
.sim-icon.blue { background: #e0f2fe; color: #0284c7; }
.sim-content { flex: 1; }
.sim-content h4 { font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 4px; }
.sim-content p { font-size: 12px; color: #64748b; }
.sim-action { width: 80px; text-align: right; }
.sim-action span { display: block; font-size: 11px; color: #64748b; }
.sim-action strong { display: block; font-size: 18px; font-weight: 800; color: #0f172a; }
.sim-action .diff { font-size: 12px; color: #16a34a; font-weight: 700; }
.sim-control { margin-top: 10px; width: 100%; }
.sim-btn-full { display: block; width: 100%; padding: 12px; background: #f8fafc; border: 1px solid #e2e8f0; text-align: center; border-radius: 8px; font-weight: 600; color: #2563eb; text-decoration: none; margin-top: 16px; }

/* Rekomendasi */
.rec-list { display: flex; flex-direction: column; gap: 16px; }
.rec-item { display: flex; gap: 12px; }
.rec-icon { width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.rec-icon.p1 { background: #ede9fe; color: #7c3aed; }
.rec-icon.p2 { background: #dcfce7; color: #16a34a; }
.rec-icon.p3 { background: #e0f2fe; color: #0284c7; }
.rec-icon.p4 { background: #f3e8ff; color: #9333ea; }
.rec-content h4 { font-size: 13px; font-weight: 700; color: #0f172a; margin-bottom: 4px; }
.rec-content p { font-size: 12px; color: #64748b; line-height: 1.4; }
.rec-link { display: block; text-align: right; margin-top: 16px; font-size: 13px; font-weight: 600; color: #2563eb; text-decoration: none; }

/* Table */
.itable { width: 100%; border-collapse: collapse; }
.itable th { text-align: left; padding: 12px 16px; font-size: 12px; font-weight: 600; color: #64748b; border-bottom: 1px solid #e2e8f0; }
.itable td { padding: 14px 16px; font-size: 13px; color: #0f172a; border-bottom: 1px solid #f1f5f9; }
.itable tr:last-child td { border-bottom: none; }
.ibadge { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
.ibadge.disetujui { background: #dcfce7; color: #166534; }
.ibadge.ditolak { background: #fee2e2; color: #991b1b; }
.ibadge.ditinjau { background: #ffedd5; color: #9a3412; }

/* Tips */
.tips-box { position: relative; }
.tips-quote { font-size: 32px; color: #2563eb; opacity: 0.2; position: absolute; top: -10px; left: 0; }
.tips-text { font-size: 14px; font-weight: 500; color: #0f172a; line-height: 1.6; margin-bottom: 12px; padding-left: 24px; position: relative; z-index: 1; }
.tips-author { font-size: 12px; color: #64748b; padding-left: 24px; }
.dots { display: flex; justify-content: center; gap: 6px; margin-top: 24px; }
.dot { width: 6px; height: 6px; border-radius: 50%; background: #cbd5e1; }
.dot.active { background: #2563eb; }

/* Banner */
.ibanner { background: #2563eb; border-radius: 16px; padding: 24px 32px; display: flex; align-items: center; justify-content: space-between; color: white; margin-top: 24px; overflow: hidden; position: relative; }
.ibanner-content h3 { font-size: 18px; font-weight: 800; margin-bottom: 4px; }
.ibanner-content p { font-size: 13px; opacity: 0.9; }
.ibanner-img { position: absolute; left: -20px; bottom: -20px; height: 120px; opacity: 0.8; }
.btn-white { background: white; color: #2563eb; padding: 10px 20px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; }

</style>";
?>




<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="insight-layout">
    
    <aside class="insight-sidebar">
        <div class="iside-nav">
            <a href="#ringkasan" class="iside-item active"><i class="fa fa-th-large"></i> Ringkasan Insight</a>
            <a href="#skor-kredit" class="iside-item"><i class="fa fa-tachometer-alt"></i> Skor Kredit Saya</a>
            <a href="#analisis-faktor" class="iside-item"><i class="fa fa-chart-pie"></i> Analisis Faktor</a>
            <a href="#simulasi" class="iside-item"><i class="fa fa-magic"></i> Simulasi Peningkatan</a>
            <a href="<?= BASE_URL ?>/riwayat" class="iside-item"><i class="fa fa-history"></i> Riwayat Pengajuan</a>
            <a href="#rekomendasi" class="iside-item"><i class="fa fa-star"></i> Rekomendasi</a>
            <a href="<?= BASE_URL ?>/profil" class="iside-item"><i class="fa fa-cog"></i> Pengaturan</a>
    </aside>

    
    <main class="insight-main">
        <div class="insight-header">
            <div>
                <h1>Insight Saya</h1>
                <p>Pahami profil kredit dan peluang persetujuan Anda secara lebih mendalam.</p>
            </div>
            <div class="last-updated">
                Terakhir diperbarui: <?= date('j M Y, H:i') ?>
            </div>
        </div>

        
        <div class="grid-4" id="ringkasan">
            
            <div class="icard score-card">
                <div class="icard-title">Skor Kredit Anda <i class="fa fa-info-circle"></i></div>
                <div class="gauge-wrap">
                    
                    <svg viewBox="0 0 100 50" style="width: 100%; height: 100%;">
                        <path d="M 10 50 A 40 40 0 0 1 90 50" fill="none" stroke="rgba(255,255,255,0.2)" stroke-width="10" stroke-linecap="round" />
                        <?php 
                        
                        $pct = max(0, min(100, (($score - 20) / 60) * 100)); 
                        $dashLength = 125.6; 
                        $dashOffset = $dashLength - ($dashLength * ($pct / 100));
                        ?>
                        <path d="M 10 50 A 40 40 0 0 1 90 50" fill="none" stroke="white" stroke-width="10" stroke-linecap="round" stroke-dasharray="<?= $dashLength ?>" stroke-dashoffset="<?= $dashOffset ?>" />
                    </svg>
                    <div class="gauge-score" id="main-score-display">
                        <h2><?= $score ?></h2>
                        <span>/ 80</span>
                    </div>
                </div>
                <div class="score-badge"><?= $label ?></div>
                <div class="score-desc">Skor Anda lebih baik dari <?= $percentile ?>% pengguna lain di <b>BlueBank</b></div>
            </div>

            
            <div class="icard approval-card" style="display: flex; flex-direction: column;">
                <div class="icard-title">Peluang Persetujuan <i class="fa fa-info-circle"></i></div>
                <div class="approval-val"><?= $approvalChance ?>%</div>
                <?php
                if ($approvalChance >= 70) {
                    $badgeClass = 'Tinggi';
                    $badgeStyle = 'background: #dcfce7; color: #16a34a;';
                    $desc = 'Peluang Anda untuk disetujui sangat tinggi.';
                } elseif ($approvalChance >= 40) {
                    $badgeClass = 'Sedang';
                    $badgeStyle = 'background: #fef08a; color: #ca8a04;';
                    $desc = 'Peluang Anda cukup, tapi masih bisa ditingkatkan.';
                } else {
                    $badgeClass = 'Rendah';
                    $badgeStyle = 'background: #fee2e2; color: #dc2626;';
                    $desc = 'Peluang Anda untuk disetujui saat ini tergolong rendah.';
                }
                ?>
                <div><span class="approval-badge" style="<?= $badgeStyle ?>"><?= $badgeClass ?></span></div>
                <div class="approval-desc"><?= $desc ?></div>
                <div class="sparkline">
                    <canvas id="sparklineChart"></canvas>
                </div>
            </div>

            
            <div class="icard factor-card">
                <div class="icard-title">Faktor Terbaik <i class="fa fa-info-circle"></i></div>
                <div class="f-icon <?= $bestFactor['color'] ?>"><i class="fa <?= $bestFactor['icon'] ?>"></i></div>
                <div class="f-title"><?= htmlspecialchars($bestFactor['title']) ?></div>
                <div class="f-desc"><?= htmlspecialchars($bestFactor['desc']) ?></div>
            </div>

            
            <div class="icard factor-card">
                <div class="icard-title">Fokus Perbaikan <i class="fa fa-info-circle"></i></div>
                <div class="f-icon <?= $worstFactor['color'] ?>"><i class="fa <?= $worstFactor['icon'] ?>"></i></div>
                <div class="f-title"><?= htmlspecialchars($worstFactor['title']) ?></div>
                <div class="f-desc"><?= htmlspecialchars($worstFactor['desc']) ?></div>
            </div>
        </div>

        
        <div class="grid-2" id="skor-kredit">
            
            <div class="icard">
                <div class="icard-title">
                    Perkembangan Skor Kredit <i class="fa fa-info-circle"></i>
                    <select style="border: 1px solid #e2e8f0; border-radius: 6px; padding: 4px 8px; font-size: 12px; color: #64748b;">
                        <option>6 Bulan Terakhir</option>
                    </select>
                </div>
                <div style="height: 250px; width: 100%; margin-bottom: 16px;">
                    <canvas id="historyChart"></canvas>
                </div>
                <div style="background: #f8fafc; padding: 12px; border-radius: 8px; text-align: center; font-size: 13px; color: #475569;">
                    <?php if ($scoreDiff >= 0): ?>
                        <i class="fa fa-check text-green" style="color: #16a34a;"></i> Skor Anda <b>naik <?= $scoreDiff ?> poin</b> dari pengajuan sebelumnya. Pertahankan!
                    <?php else: ?>
                        <i class="fa fa-arrow-down" style="color: #ea580c;"></i> Skor Anda <b>turun <?= abs($scoreDiff) ?> poin</b> dari pengajuan sebelumnya.
                    <?php endif; ?>
                </div>
            </div>

            
            <div class="icard" id="analisis-faktor">
                <div class="icard-title">Faktor yang Mempengaruhi Skor <i class="fa fa-info-circle"></i></div>
                
                <div class="pbar-item">
                    <div class="pbar-head">
                        <div class="pbar-label"><div class="pbar-icon"><i class="fa fa-calendar-check"></i></div> Riwayat Pembayaran</div>
                        <div class="pbar-val"><?= $barPayment ?>%</div>
                    </div>
                    <div class="pbar-track"><div class="pbar-fill <?= $barPayment > 50 ? 'green' : 'orange' ?>" style="width: <?= $barPayment ?>%;"></div></div>
                </div>

                <div class="pbar-item">
                    <div class="pbar-head">
                        <div class="pbar-label"><div class="pbar-icon"><i class="fa fa-percent"></i></div> Rasio Utang</div>
                        <div class="pbar-val"><?= $barDebt ?>%</div>
                    </div>
                    <div class="pbar-track"><div class="pbar-fill <?= $barDebt > 50 ? 'green' : 'orange' ?>" style="width: <?= $barDebt ?>%;"></div></div>
                </div>

                <div class="pbar-item">
                    <div class="pbar-head">
                        <div class="pbar-label"><div class="pbar-icon"><i class="fa fa-wallet"></i></div> Pendapatan & Stabilitas</div>
                        <div class="pbar-val"><?= $barIncome ?>%</div>
                    </div>
                    <div class="pbar-track"><div class="pbar-fill <?= $barIncome > 50 ? 'green' : 'orange' ?>" style="width: <?= $barIncome ?>%;"></div></div>
                </div>

                <a href="#simulasi" class="sim-btn-full" style="margin-top: 24px;">Lihat Simulasi</a>
            </div>
        </div>

        
        <div class="grid-2">
            
            <div class="icard" id="simulasi">
                <div class="icard-title">Simulasi Peningkatan Skor <i class="fa fa-info-circle"></i></div>
                <p style="font-size: 13px; color: #64748b; margin-bottom: 20px;">Lihat bagaimana perubahan kebiasaan finansial dapat mempengaruhi skor Anda.</p>
                
                <div class="sim-list">
                    
                    <div class="sim-item" onclick="runSimulasi('lower_debt', this)">
                        <div class="sim-icon green"><i class="fa fa-chart-line"></i></div>
                        <div class="sim-content">
                            <h4>Turunkan rasio utang menjadi 30%</h4>
                            <p>Dari kondisi saat ini <?= $latestApp['debt_ratio'] ?? 45 ?>%</p>
                            <input type="range" min="10" max="100" value="30" class="sim-control" onclick="event.stopPropagation();" onchange="runSimulasi('lower_debt', this.parentElement.parentElement)">
                        </div>
                        <div class="sim-action">
                            <span>Skor baru</span>
                            <strong class="sim-new-score">---</strong>
                            <div class="diff sim-diff">-- poin</div>
                        </div>
                    </div>

                    
                    <div class="sim-item" onclick="runSimulasi('increase_income', this)">
                        <div class="sim-icon purple"><i class="fa fa-wallet"></i></div>
                        <div class="sim-content">
                            <h4>Tingkatkan pendapatan bulanan 15%</h4>
                            <p>Dari kondisi saat ini.</p>
                            <input type="range" min="0" max="50" value="15" class="sim-control" onclick="event.stopPropagation();" onchange="runSimulasi('increase_income', this.parentElement.parentElement)">
                        </div>
                        <div class="sim-action">
                            <span>Skor baru</span>
                            <strong class="sim-new-score">---</strong>
                            <div class="diff sim-diff">-- poin</div>
                        </div>
                    </div>

                    
                    <div class="sim-item" onclick="runSimulasi('reduce_credit_usage', this)">
                        <div class="sim-icon blue"><i class="fa fa-credit-card"></i></div>
                        <div class="sim-content">
                            <h4>Kurangi penggunaan kartu kredit 20%</h4>
                            <p>Dari kondisi saat ini.</p>
                            <input type="range" min="0" max="100" value="20" class="sim-control" onclick="event.stopPropagation();" onchange="runSimulasi('reduce_credit_usage', this.parentElement.parentElement)">
                        </div>
                        <div class="sim-action">
                            <span>Skor baru</span>
                            <strong class="sim-new-score">---</strong>
                            <div class="diff sim-diff">-- poin</div>
                        </div>
                    </div>
                </div>
                
                <a href="#" class="sim-btn-full">Lihat Simulasi Lainnya</a>
            </div>

            
            <div class="icard" id="rekomendasi">
                <div class="icard-title">Rekomendasi untuk Anda <i class="fa fa-info-circle"></i></div>
                
                <div class="rec-list">
                    <div class="rec-item">
                        <div class="rec-icon p1"><i class="fa fa-bolt"></i></div>
                        <div class="rec-content">
                            <h4>Bayar tagihan tepat waktu</h4>
                            <p>Pertahankan kebiasaan baik Anda dalam membayar tagihan.</p>
                        </div>
                    </div>
                    <div class="rec-item">
                        <div class="rec-icon p2"><i class="fa fa-arrow-down"></i></div>
                        <div class="rec-content">
                            <h4>Turunkan rasio utang</h4>
                            <p>Usahakan rasio utang di bawah 30% untuk meningkatkan skor.</p>
                        </div>
                    </div>
                    <div class="rec-item">
                        <div class="rec-icon p3"><i class="fa fa-wallet"></i></div>
                        <div class="rec-content">
                            <h4>Gunakan kredit secara bijak</h4>
                            <p>Hindari penggunaan mendekati limit kartu kredit Anda.</p>
                        </div>
                    </div>
                    <div class="rec-item">
                        <div class="rec-icon p4"><i class="fa fa-history"></i></div>
                        <div class="rec-content">
                            <h4>Perpanjang riwayat kredit</h4>
                            <p>Riwayat kredit yang lebih panjang dapat meningkatkan skor Anda.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="grid-2">
            <div class="icard">
                <div class="icard-title">Ringkasan Pengajuan Anda <i class="fa fa-info-circle"></i> <a href="<?= BASE_URL ?>/riwayat" style="font-size: 13px; font-weight: 600; color: #2563eb; text-decoration: none;">Lihat Semua</a></div>
                <table class="itable">
                    <thead>
                        <tr>
                            <th>No. Aplikasi</th>
                            <th>Jenis Kartu</th>
                            <th>Tanggal</th>
                            <th>Skor Saat Pengajuan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($apps)): ?>
                            <tr><td colspan="5" style="text-align: center; color: #94a3b8;">Belum ada riwayat pengajuan.</td></tr>
                        <?php else: ?>
                            <?php foreach (array_slice($apps, 0, 4) as $app): ?>
                            <tr>
                                <td><?= htmlspecialchars($app['app_number']) ?></td>
                                <td><?= htmlspecialchars($app['card_type'] ?? 'Blue Everyday Card') ?></td>
                                <td><?= date('j M Y', strtotime($app['submitted_at'] ?? 'now')) ?></td>
                                <td><?= htmlspecialchars($app['credit_score']) ?></td>
                                <td>
                                    <?php
                                    $status = strtolower($app['status'] ?? 'pending');
                                    $bClass = 'ditinjau';
                                    $bText = 'Ditinjau';
                                    if ($status === 'approved' || $status === 'disetujui') { $bClass = 'disetujui'; $bText = 'Disetujui'; }
                                    if ($status === 'rejected' || $status === 'ditolak') { $bClass = 'ditolak'; $bText = 'Ditolak'; }
                                    ?>
                                    <span class="ibadge <?= $bClass ?>"><?= $bText ?></span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="icard">
                <div class="icard-title">Tips Kredit <i class="fa fa-info-circle"></i></div>
                <div class="tips-box">
                    <i class="fa fa-quote-left tips-quote"></i>
                    <div class="tips-text">
                        Menjaga rasio utang di bawah 30% adalah salah satu cara paling efektif untuk meningkatkan skor kredit Anda.
                    </div>
                    <div class="tips-author">- Tim Analisis Kredit BlueBank</div>
                </div>
                <div class="dots">
                    <div class="dot active"></div>
                    <div class="dot"></div>
                    <div class="dot"></div>
                    <div class="dot"></div>
                </div>
            </div>
        </div>

        
        <div class="ibanner">
            
            <div style="width: 100px;"></div>
            
            <div class="ibanner-content" style="flex: 1; text-align: left; padding-left: 20px;">
                <h3>Pantau skor kredit Anda secara rutin</h3>
                <p>Kebiasaan kecil hari ini, peluang besar untuk masa depan finansial Anda.</p>
            </div>
            <div>
                <a href="<?= BASE_URL ?>/simulasi" class="btn-white">Simulasi Sekarang &rarr;</a>
            </div>
        </div>

    </main>
</div>


<script>
    // Init Charts
    document.addEventListener('DOMContentLoaded', function() {
        // 1. Line Chart (Perkembangan Skor)
        const ctxHist = document.getElementById('historyChart').getContext('2d');
        const labels = <?= json_encode(array_keys($historicalScores)) ?>;
        const data = <?= json_encode(array_values($historicalScores)) ?>;
        
        new Chart(ctxHist, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Skor Kredit',
                    data: data,
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.1)',
                    borderWidth: 3,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#2563eb',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { min: 20, max: 80, grid: { borderDash: [4, 4] } },
                    x: { grid: { display: false } }
                }
            }
        });

        // 2. Sparkline (Peluang)
        const ctxSpark = document.getElementById('sparklineChart').getContext('2d');
        new Chart(ctxSpark, {
            type: 'line',
            data: {
                labels: ['1','2','3','4','5','6','7'],
                datasets: [{
                    data: <?= json_encode($sparklineData) ?>,
                    borderColor: '#2563eb',
                    borderWidth: 2,
                    pointRadius: 0,
                    fill: true,
                    backgroundColor: 'rgba(37, 99, 235, 0.1)',
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { enabled: false } },
                scales: { x: { display: false }, y: { display: false, min: 20, max: 80 } },
                layout: { padding: 0 }
            }
        });
        
        // Sidebar active state logic
        const sections = document.querySelectorAll('.grid-4, .grid-2');
        const navItems = document.querySelectorAll('.iside-item');
        
        window.addEventListener('scroll', () => {
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                if (window.scrollY >= sectionTop - 150) {
                    current = section.getAttribute('id');
                }
            });

            navItems.forEach(a => {
                a.classList.remove('active');
                if (a.getAttribute('href') === '#' + current) {
                    a.classList.add('active');
                }
            });
        });

        // Sidebar smooth scrolling
        navItems.forEach(anchor => {
            if (anchor.getAttribute('href').startsWith('#')) {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    const targetEl = document.querySelector(targetId);
                    if (targetEl) {
                        window.scrollTo({
                            top: targetEl.offsetTop - 50,
                            behavior: 'smooth'
                        });
                    }
                });
            }
        });

        // Initial simulation load
        document.querySelectorAll('.sim-item').forEach(item => {
            const action = item.getAttribute('onclick').match(/'([^']+)'/)[1];
            runSimulasi(action, item, false);
        });
    });

    // Simulasi Peningkatan AJAX
    function runSimulasi(action, element, animate = true) {
        if(animate) {
            const scoreEl = element.querySelector('.sim-new-score');
            scoreEl.innerHTML = '<i class="fa fa-spinner fa-spin" style="font-size:14px;color:#94a3b8;"></i>';
        }
        
        fetch('<?= BASE_URL ?>/api/simulasi-skor', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ action: action })
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                const scoreEl = element.querySelector('.sim-new-score');
                const diffEl = element.querySelector('.sim-diff');
                
                scoreEl.innerText = data.new_score;
                diffEl.innerText = '+' + data.point_increase + ' poin';
            }
        })
        .catch(err => console.error(err));
    }
</script>
