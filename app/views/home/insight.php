<style>
 
.insight-hero {
    background: linear-gradient(135deg, #0a1628 0%, #0d2461 45%, #1a3a8f 100%);
    padding: 100px 0 120px;
    position: relative;
    overflow: hidden;
}
.insight-hero::before {
    content: '';
    position: absolute;
    top: -120px; left: -120px;
    width: 500px; height: 500px;
    background: radial-gradient(circle, rgba(59,130,246,0.18) 0%, transparent 70%);
    border-radius: 50%;
}
.insight-hero::after {
    content: '';
    position: absolute;
    bottom: -80px; right: -80px;
    width: 400px; height: 400px;
    background: radial-gradient(circle, rgba(99,102,241,0.15) 0%, transparent 70%);
    border-radius: 50%;
}
.insight-hero-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    gap: 60px;
    position: relative;
    z-index: 2;
}
.insight-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(59,130,246,0.15);
    border: 1px solid rgba(59,130,246,0.35);
    color: #93c5fd;
    padding: 8px 18px;
    border-radius: 100px;
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 0.5px;
    margin-bottom: 28px;
    backdrop-filter: blur(10px);
}
.insight-hero-title {
    font-size: 52px;
    font-weight: 800;
    color: #ffffff;
    line-height: 1.15;
    margin-bottom: 20px;
    letter-spacing: -0.5px;
}
.insight-hero-title span {
    background: linear-gradient(135deg, #60a5fa, #a78bfa);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
.insight-hero-sub {
    font-size: 17px;
    color: rgba(255,255,255,0.72);
    line-height: 1.7;
    margin-bottom: 36px;
    max-width: 480px;
}
.insight-hero-cta {
    display: flex;
    gap: 14px;
    flex-wrap: wrap;
}
.btn-hero-primary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: #fff;
    padding: 15px 32px;
    border-radius: 14px;
    font-weight: 700;
    font-size: 15px;
    transition: all 0.3s;
    box-shadow: 0 8px 24px rgba(37,99,235,0.4);
    text-decoration: none;
}
.btn-hero-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 14px 32px rgba(37,99,235,0.5);
    color: #fff;
}
.btn-hero-ghost {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.2);
    color: rgba(255,255,255,0.9);
    padding: 15px 28px;
    border-radius: 14px;
    font-weight: 600;
    font-size: 15px;
    transition: all 0.3s;
    backdrop-filter: blur(8px);
    text-decoration: none;
}
.btn-hero-ghost:hover {
    background: rgba(255,255,255,0.14);
    color: #fff;
    transform: translateY(-2px);
}

 
.insight-hero-visual {
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
}
.insight-dashboard-card {
    background: rgba(255,255,255,0.07);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 24px;
    padding: 28px;
    width: 340px;
    box-shadow: 0 32px 64px rgba(0,0,0,0.4);
}
.idc-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 22px;
}
.idc-title { color: rgba(255,255,255,0.9); font-weight: 700; font-size: 14px; }
.idc-badge {
    background: rgba(34,197,94,0.2);
    color: #4ade80;
    font-size: 11px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 100px;
}
.idc-chart {
    display: flex;
    align-items: flex-end;
    gap: 8px;
    height: 80px;
    margin-bottom: 20px;
}
.idc-bar {
    flex: 1;
    border-radius: 6px 6px 0 0;
    background: linear-gradient(180deg, #3b82f6, #1d4ed8);
    opacity: 0.85;
    transition: opacity 0.2s;
}
.idc-bar:nth-child(2) { background: linear-gradient(180deg, #60a5fa, #3b82f6); opacity: 0.65; }
.idc-bar:nth-child(3) { background: linear-gradient(180deg, #93c5fd, #60a5fa); opacity: 0.5; }
.idc-bar:nth-child(4) { background: linear-gradient(180deg, #3b82f6, #1d4ed8); opacity: 0.9; }
.idc-bar:nth-child(5) { background: linear-gradient(180deg, #60a5fa, #3b82f6); opacity: 0.75; }
.idc-bar:nth-child(6) { background: linear-gradient(180deg, #a78bfa, #7c3aed); opacity: 0.85; }
.idc-stat {
    background: rgba(255,255,255,0.06);
    border-radius: 12px;
    padding: 14px 16px;
    margin-bottom: 10px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.idc-stat-label { color: rgba(255,255,255,0.6); font-size: 12px; }
.idc-stat-value { color: #fff; font-weight: 700; font-size: 15px; }
.idc-stat-change { color: #4ade80; font-size: 11px; font-weight: 600; }
.floating-chip {
    position: absolute;
    background: rgba(255,255,255,0.95);
    border-radius: 14px;
    padding: 12px 16px;
    box-shadow: 0 12px 32px rgba(0,0,0,0.25);
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13px;
    font-weight: 600;
    color: #0f172a;
    animation: float 4s ease-in-out infinite;
}
.floating-chip.chip-1 { top: -20px; right: -30px; animation-delay: 0s; }
.floating-chip.chip-2 { bottom: 10px; left: -40px; animation-delay: 2s; }
.chip-icon {
    width: 32px; height: 32px;
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 16px;
}
.chip-icon.green { background: #dcfce7; color: #16a34a; }
.chip-icon.blue { background: #dbeafe; color: #2563eb; }
@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-8px); }
}

 
.insight-stats-bar {
    background: #fff;
    border-radius: 24px;
    margin-top: -50px;
    margin-bottom: 80px;
    position: relative;
    z-index: 20;
    box-shadow: 0 4px 40px rgba(0,0,0,0.08);
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    overflow: hidden;
    border: 1px solid #e2e8f0;
}
.stat-item {
    padding: 32px;
    text-align: center;
    position: relative;
}
.stat-item:not(:last-child)::after {
    content: '';
    position: absolute;
    right: 0; top: 20%; height: 60%;
    width: 1px;
    background: #e2e8f0;
}
.stat-number {
    font-size: 36px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1;
    margin-bottom: 8px;
    background: linear-gradient(135deg, #1d4ed8, #7c3aed);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
.stat-label { font-size: 14px; color: #64748b; font-weight: 500; }

 
.section-header-premium {
    text-align: center;
    margin-bottom: 56px;
}
.section-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #eff6ff;
    color: #2563eb;
    padding: 8px 18px;
    border-radius: 100px;
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 20px;
    border: 1px solid #dbeafe;
}
.section-h2 {
    font-size: 40px;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 16px;
    line-height: 1.2;
    letter-spacing: -0.3px;
}
.section-h2 span {
    background: linear-gradient(135deg, #2563eb, #7c3aed);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
.section-desc {
    font-size: 17px;
    color: #64748b;
    max-width: 560px;
    margin: 0 auto;
    line-height: 1.7;
}

 
.tips-section {
    padding: 80px 0 100px;
    background: #f8faff;
}
.tips-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 28px;
}
.tip-card {
    background: #fff;
    border-radius: 24px;
    padding: 36px;
    border: 1px solid #e8edf5;
    transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
    cursor: pointer;
}
.tip-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, #2563eb, #7c3aed);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.3s ease;
}
.tip-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 24px 48px rgba(37,99,235,0.1);
    border-color: #c7d7f7;
}
.tip-card:hover::before { transform: scaleX(1); }

.tip-card-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 24px;
}
.tip-icon-wrap {
    width: 58px; height: 58px;
    border-radius: 16px;
    display: flex; align-items: center; justify-content: center;
    font-size: 24px;
    flex-shrink: 0;
}
.tip-icon-wrap.blue { background: linear-gradient(135deg, #dbeafe, #eff6ff); color: #2563eb; }
.tip-icon-wrap.green { background: linear-gradient(135deg, #dcfce7, #f0fdf4); color: #16a34a; }
.tip-icon-wrap.orange { background: linear-gradient(135deg, #ffedd5, #fff7ed); color: #ea580c; }
.tip-icon-wrap.purple { background: linear-gradient(135deg, #ede9fe, #faf5ff); color: #7c3aed; }
.tip-pill {
    font-size: 11px;
    font-weight: 700;
    padding: 5px 12px;
    border-radius: 100px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.tip-pill.blue { background: #dbeafe; color: #1d4ed8; }
.tip-pill.green { background: #dcfce7; color: #15803d; }
.tip-pill.orange { background: #ffedd5; color: #c2410c; }
.tip-pill.purple { background: #ede9fe; color: #6d28d9; }

.tip-card h3 {
    font-size: 20px;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 12px;
    line-height: 1.3;
}
.tip-card p {
    font-size: 15px;
    color: #64748b;
    line-height: 1.7;
    margin-bottom: 28px;
}
.tip-card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-top: 20px;
    border-top: 1px solid #f1f5f9;
}
.tip-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #2563eb;
    font-weight: 700;
    font-size: 14px;
    text-decoration: none;
    transition: gap 0.2s;
}
.tip-card:hover .tip-link { gap: 12px; }
.tip-read-time {
    font-size: 12px;
    color: #94a3b8;
    display: flex;
    align-items: center;
    gap: 5px;
}

 
.insight-cta {
    padding: 80px 0;
    background: linear-gradient(135deg, #0a1628 0%, #1e3a8a 100%);
    position: relative;
    overflow: hidden;
}
.insight-cta::before {
    content: '';
    position: absolute;
    top: -100px; left: 50%;
    transform: translateX(-50%);
    width: 600px; height: 300px;
    background: radial-gradient(ellipse, rgba(59,130,246,0.2) 0%, transparent 70%);
}
.insight-cta-inner {
    text-align: center;
    position: relative;
    z-index: 2;
}
.insight-cta h2 {
    font-size: 42px;
    font-weight: 800;
    color: #fff;
    margin-bottom: 16px;
    line-height: 1.2;
}
.insight-cta p {
    font-size: 17px;
    color: rgba(255,255,255,0.7);
    margin-bottom: 36px;
    max-width: 500px;
    margin-left: auto;
    margin-right: auto;
}
.insight-cta .cta-btn-group {
    display: flex;
    gap: 16px;
    justify-content: center;
    flex-wrap: wrap;
}

@media (max-width: 900px) {
    .insight-hero-grid { grid-template-columns: 1fr; }
    .insight-hero-visual { display: none; }
    .insight-hero-title { font-size: 38px; }
    .insight-stats-bar { grid-template-columns: 1fr; }
    .stat-item:not(:last-child)::after { display: none; }
    .tips-grid { grid-template-columns: 1fr; }
    .section-h2 { font-size: 30px; }
}
</style>


<section class="insight-hero">
    <div class="container">
        <div class="insight-hero-grid">
            <div class="insight-hero-text">
                <div class="insight-badge">
                    <i class="fa-solid fa-star"></i>
                    Wawasan untuk Masa Depan
                </div>
                <h1 class="insight-hero-title">
                    Tips <span>Finansial</span><br>Cerdas & Modern
                </h1>
                <p class="insight-hero-sub">
                    Dapatkan tips finansial cerdas dan analisis pasar terkini yang dirancang khusus untuk mewujudkan tujuan finansial Anda lebih cepat.
                </p>
                <div class="insight-hero-cta">
                    <a href="#tips-section" class="btn-hero-primary">
                        <i class="fa-solid fa-book-open"></i> Mulai Belajar
                    </a>
                    <a href="<?= BASE_URL ?>/simulasi" class="btn-hero-ghost">
                        <i class="fa-solid fa-calculator"></i> Simulasi Skor
                    </a>
                </div>
            </div>

            <div class="insight-hero-visual">
                <div style="position:relative;">
                    <div class="insight-dashboard-card">
                        <div class="idc-header">
                            <span class="idc-title">📈 Portofolio Saya</span>
                            <span class="idc-badge">▲ +12.4%</span>
                        </div>
                        <div class="idc-chart">
                            <div class="idc-bar" style="height:45%"></div>
                            <div class="idc-bar" style="height:62%"></div>
                            <div class="idc-bar" style="height:38%"></div>
                            <div class="idc-bar" style="height:75%"></div>
                            <div class="idc-bar" style="height:55%"></div>
                            <div class="idc-bar" style="height:90%"></div>
                        </div>
                        <div class="idc-stat">
                            <div>
                                <div class="idc-stat-label">Total Investasi</div>
                                <div class="idc-stat-value">Rp 45.200.000</div>
                            </div>
                            <div class="idc-stat-change">▲ +8.3%</div>
                        </div>
                        <div class="idc-stat">
                            <div>
                                <div class="idc-stat-label">Dana Darurat</div>
                                <div class="idc-stat-value">Rp 18.500.000</div>
                            </div>
                            <div class="idc-stat-change">✓ Aman</div>
                        </div>
                    </div>
                    <div class="floating-chip chip-1">
                        <div class="chip-icon green"><i class="fa-solid fa-arrow-trend-up"></i></div>
                        <div>
                            <div style="font-size:11px;color:#64748b;font-weight:500;">Skor Kredit</div>
                            <div style="font-size:14px;font-weight:800;color:#0f172a;">750 — Sangat Baik</div>
                        </div>
                    </div>
                    <div class="floating-chip chip-2">
                        <div class="chip-icon blue"><i class="fa-solid fa-shield-halved"></i></div>
                        <div>
                            <div style="font-size:11px;color:#64748b;font-weight:500;">Dana Aman</div>
                            <div style="font-size:14px;font-weight:800;color:#0f172a;">6 Bulan Pengeluaran</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<div class="container">
    <div class="insight-stats-bar">
        <div class="stat-item">
            <div class="stat-number">50+</div>
            <div class="stat-label">Tips Finansial Tersedia</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">12K+</div>
            <div class="stat-label">Pengguna Aktif Belajar</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">98%</div>
            <div class="stat-label">Tingkat Kepuasan Pengguna</div>
        </div>
    </div>
</div>


<section class="tips-section" id="tips-section">
    <div class="container">
        <div class="section-header-premium">
            <div class="section-eyebrow">
                <i class="fa-solid fa-lightbulb"></i>
                Tips Finansial Pilihan
            </div>
            <h2 class="section-h2">Wujudkan <span>Kebebasan Finansial</span><br>Mulai Hari Ini</h2>
            <p class="section-desc">Strategi yang telah terbukti membantu ribuan orang meraih tujuan finansial mereka.</p>
        </div>

        <div class="tips-grid">
            
            <div class="tip-card">
                <div class="tip-card-top">
                    <div class="tip-icon-wrap blue">
                        <i class="fa-solid fa-chart-pie"></i>
                    </div>
                    <span class="tip-pill blue">Budgeting</span>
                </div>
                <h3>Aturan 50/30/20</h3>
                <p>Bagilah pendapatan bulanan Anda dengan cerdas: <strong>50%</strong> untuk kebutuhan pokok, <strong>30%</strong> untuk keinginan gaya hidup, dan <strong>20%</strong> untuk tabungan atau portofolio investasi.</p>
                <div class="tip-card-footer">
                    <a href="#" class="tip-link">Pelajari strategi ini <i class="fa-solid fa-arrow-right"></i></a>
                    <span class="tip-read-time"><i class="fa-regular fa-clock"></i> 5 menit baca</span>
                </div>
            </div>

            
            <div class="tip-card">
                <div class="tip-card-top">
                    <div class="tip-icon-wrap green">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <span class="tip-pill green">Proteksi</span>
                </div>
                <h3>Pentingnya Dana Darurat</h3>
                <p>Amankan masa depan Anda dengan menyiapkan dana darurat sebesar <strong>3–6 bulan</strong> pengeluaran rutin. Ini adalah jaring pengaman utama saat menghadapi situasi tidak terduga.</p>
                <div class="tip-card-footer">
                    <a href="#" class="tip-link">Cara mulai menabung <i class="fa-solid fa-arrow-right"></i></a>
                    <span class="tip-read-time"><i class="fa-regular fa-clock"></i> 4 menit baca</span>
                </div>
            </div>

            
            <div class="tip-card">
                <div class="tip-card-top">
                    <div class="tip-icon-wrap orange">
                        <i class="fa-solid fa-arrow-trend-up"></i>
                    </div>
                    <span class="tip-pill orange">Kredit</span>
                </div>
                <h3>Membangun Skor Kredit</h3>
                <p>Skor kredit yang prima membuka banyak pintu kesempatan. Bayar tagihan tepat waktu dan jaga rasio utang tetap rendah agar Anda selalu <strong>dipercaya bank</strong>.</p>
                <div class="tip-card-footer">
                    <a href="#" class="tip-link">Rahasia skor kredit <i class="fa-solid fa-arrow-right"></i></a>
                    <span class="tip-read-time"><i class="fa-regular fa-clock"></i> 6 menit baca</span>
                </div>
            </div>

            
            <div class="tip-card">
                <div class="tip-card-top">
                    <div class="tip-icon-wrap purple">
                        <i class="fa-solid fa-money-bill-wave"></i>
                    </div>
                    <span class="tip-pill purple">Investasi</span>
                </div>
                <h3>Investasi untuk Pemula</h3>
                <p>Jangan biarkan uang Anda tergerus inflasi. Pelajari berbagai instrumen investasi yang aman, mulai dari <strong>reksadana pasar uang</strong> hingga obligasi pemerintah.</p>
                <div class="tip-card-footer">
                    <a href="#" class="tip-link">Mulai berinvestasi <i class="fa-solid fa-arrow-right"></i></a>
                    <span class="tip-read-time"><i class="fa-regular fa-clock"></i> 7 menit baca</span>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="insight-cta">
    <div class="container">
        <div class="insight-cta-inner">
            <h2>Siap Meningkatkan<br>Kesehatan Finansialmu?</h2>
            <p>Cek skor kredit Anda sekarang dan temukan peluang finansial terbaik bersama BlueBank.</p>
            <div class="cta-btn-group">
                <a href="<?= BASE_URL ?>/simulasi" class="btn-hero-primary">
                    <i class="fa-solid fa-calculator"></i> Simulasi Skor Kredit
                </a>
                <a href="<?= BASE_URL ?>/ajukan" class="btn-hero-ghost">
                    <i class="fa-solid fa-credit-card"></i> Ajukan Kartu Kredit
                </a>
            </div>
        </div>
    </div>
</section>
