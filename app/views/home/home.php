<style>
 
.hero {
    background: linear-gradient(135deg, #060e1f 0%, #0c1f52 50%, #0f2878 100%);
    padding: 90px 0 110px;
    position: relative;
    overflow: hidden;
}
.hero::before {
    content: '';
    position: absolute;
    top: -150px; right: -150px;
    width: 600px; height: 600px;
    background: radial-gradient(circle, rgba(59,130,246,0.14) 0%, transparent 65%);
    border-radius: 50%;
    pointer-events: none;
}
.hero::after {
    content: '';
    position: absolute;
    bottom: -100px; left: 10%;
    width: 400px; height: 400px;
    background: radial-gradient(circle, rgba(99,102,241,0.12) 0%, transparent 65%);
    border-radius: 50%;
    pointer-events: none;
}
.hero-inner {
    display: grid;
    grid-template-columns: 1.1fr 0.9fr;
    align-items: center;
    gap: 60px;
    position: relative;
    z-index: 2;
}
.hero-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(59,130,246,0.15);
    border: 1px solid rgba(59,130,246,0.3);
    color: #93c5fd;
    padding: 8px 18px;
    border-radius: 100px;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 28px;
    backdrop-filter: blur(8px);
}
.hero-text h1 {
    font-size: 52px;
    font-weight: 800;
    color: #fff;
    line-height: 1.15;
    margin-bottom: 22px;
    letter-spacing: -0.5px;
}
.hero-text h1 .text-gradient {
    background: linear-gradient(135deg, #60a5fa, #a78bfa);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
.hero-text p {
    color: rgba(255,255,255,0.72);
    font-size: 17px;
    margin-bottom: 36px;
    line-height: 1.7;
    max-width: 480px;
}
.hero-actions {
    display: flex;
    gap: 14px;
    flex-wrap: wrap;
    margin-bottom: 48px;
}
.btn-hero-primary {
    display: inline-flex; align-items: center; gap: 10px;
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: #fff; padding: 16px 32px; border-radius: 14px;
    font-weight: 700; font-size: 15px; transition: all 0.3s;
    box-shadow: 0 8px 24px rgba(37,99,235,0.4); text-decoration: none;
}
.btn-hero-primary:hover { transform: translateY(-2px); box-shadow: 0 14px 32px rgba(37,99,235,0.55); color:#fff; }
.btn-hero-outline {
    display: inline-flex; align-items: center; gap: 10px;
    background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.22);
    color: rgba(255,255,255,0.9); padding: 16px 28px; border-radius: 14px;
    font-weight: 600; font-size: 15px; transition: all 0.3s;
    backdrop-filter: blur(8px); text-decoration: none;
}
.btn-hero-outline:hover { background: rgba(255,255,255,0.14); color:#fff; transform: translateY(-2px); }
.hero-trust {
    display: flex;
    align-items: center;
    gap: 16px;
    color: rgba(255,255,255,0.6);
    font-size: 13px;
}
.trust-avatars {
    display: flex;
    margin-right: 4px;
}
.trust-avatar {
    width: 32px; height: 32px; border-radius: 50%;
    border: 2px solid #0f2878;
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-size: 11px; font-weight: 700;
    margin-left: -10px;
}
.trust-avatar:first-child { margin-left: 0; }

 
.hero-card { display: flex; justify-content: center; align-items: center; }
.credit-card-3d {
    width: 320px; height: 200px;
    background: linear-gradient(135deg, #1e40af 0%, #1d4ed8 40%, #312e81 100%);
    border-radius: 20px; padding: 28px;
    position: relative;
    box-shadow: 0 32px 64px rgba(0,0,0,0.5), 0 0 0 1px rgba(255,255,255,0.1);
    transform: rotate(-4deg) translateY(-10px);
    transition: transform 0.4s ease;
}
.credit-card-3d:hover { transform: rotate(0deg) scale(1.03) translateY(-4px); }
.credit-card-3d::before {
    content: '';
    position: absolute; inset: 0;
    border-radius: 20px;
    background: linear-gradient(135deg, rgba(255,255,255,0.12) 0%, transparent 60%);
    pointer-events: none;
}
.card-chip { width: 42px; height: 32px; background: linear-gradient(135deg, #fbbf24, #f59e0b); border-radius: 6px; margin-bottom: 24px; }
.card-logo { color: rgba(255,255,255,0.95); font-weight: 800; font-size: 17px; letter-spacing: 1px; }
.card-number { color: #fff; font-size: 15px; letter-spacing: 3px; margin: 14px 0 10px; font-family: monospace; }
.card-info { display: flex; justify-content: space-between; color: rgba(255,255,255,0.65); font-size: 12px; margin-bottom: 4px; }
.card-holder { color: rgba(255,255,255,0.9); font-weight: 600; font-size: 12px; letter-spacing: 1px; }

 
.section-cards {
    padding: 90px 0;
    background: #fff;
}
.section-header-home {
    text-align: center;
    margin-bottom: 56px;
}
.section-eyebrow-sm {
    display: inline-flex; align-items: center; gap: 8px;
    background: #eff6ff; color: #2563eb;
    padding: 7px 16px; border-radius: 100px;
    font-size: 12px; font-weight: 700; margin-bottom: 16px;
    border: 1px solid #dbeafe;
}
.section-h2-home {
    font-size: 38px; font-weight: 800; color: #0f172a;
    margin-bottom: 12px; line-height: 1.2; letter-spacing: -0.3px;
}
.section-h2-home span {
    background: linear-gradient(135deg, #2563eb, #7c3aed);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
}
.section-sub-home { font-size: 16px; color: #64748b; }
.cards-grid {
    display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px;
}
.card-product {
    background: #fff; border-radius: 22px; padding: 32px;
    border: 1px solid #e8edf5; text-align: center;
    transition: all 0.35s cubic-bezier(0.4,0,0.2,1);
    display: flex; flex-direction: column; position: relative; overflow: hidden;
}
.card-product::after {
    content: '';
    position: absolute; top: 0; left: 0; right: 0; height: 3px;
    transform: scaleX(0); transform-origin: left; transition: transform 0.3s;
}
.blue-everyday::after { background: linear-gradient(90deg,#2563eb,#60a5fa); }
.blue-premier::after { background: linear-gradient(90deg,#7c3aed,#a78bfa); }
.blue-infinite::after { background: linear-gradient(90deg,#0f172a,#334155); }
.card-product:hover { transform: translateY(-8px); box-shadow: 0 24px 48px rgba(37,99,235,0.1); border-color: #c7d7f7; }
.card-product:hover::after { transform: scaleX(1); }
.product-card-visual { display: flex; justify-content: center; margin-bottom: 24px; }
.mini-card {
    width: 160px; height: 100px; border-radius: 14px; padding: 14px;
    position: relative; overflow: hidden; display: flex; flex-direction: column;
    box-shadow: 0 8px 24px rgba(0,0,0,0.2);
}
.everyday-card { background: linear-gradient(135deg, #1d4ed8, #1e40af); }
.premier-card { background: linear-gradient(135deg, #5b21b6, #4c1d95); }
.infinite-card { background: linear-gradient(135deg, #1e293b, #0f172a); }
.mc-logo { color: rgba(255,255,255,0.95); font-weight: 800; font-size: 11px; letter-spacing: 0.5px; }
.mc-num { color: #fff; font-size: 9px; letter-spacing: 1.5px; font-family: monospace; margin-top: auto; }
.mc-brand { color: rgba(255,255,255,0.65); font-size: 9px; margin-top: 2px; font-weight: 700; }
.card-product h3 { font-size: 18px; font-weight: 800; margin-bottom: 10px; color: #0f172a; }
.card-product p { font-size: 14px; color: #64748b; margin-bottom: 20px; flex-grow: 1; line-height: 1.6; }
.card-link {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: 14px; font-weight: 700; color: #2563eb;
    margin-top: auto; transition: gap 0.2s;
    text-decoration: none; justify-content: center;
}
.card-product:hover .card-link { gap: 10px; }

 
.section-features {
    padding: 80px 0;
    background: linear-gradient(135deg, #f8faff 0%, #f0f4ff 100%);
}
.features-grid {
    display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px;
}
.feature-item {
    background: #fff; border-radius: 20px; padding: 28px; text-align: center;
    border: 1px solid #e8edf5; transition: all 0.3s;
}
.feature-item:hover { transform: translateY(-4px); box-shadow: 0 16px 32px rgba(37,99,235,0.08); border-color: #c7d7f7; }
.feature-icon {
    display: inline-flex; align-items: center; justify-content: center;
    width: 60px; height: 60px;
    background: linear-gradient(135deg, #dbeafe, #eff6ff);
    color: #2563eb; border-radius: 18px; font-size: 22px; margin-bottom: 18px;
}
.feature-item h4 { font-size: 15px; font-weight: 800; margin-bottom: 8px; color: #0f172a; }
.feature-item p { font-size: 13px; color: #64748b; line-height: 1.6; }

 
.section-cta {
    padding: 90px 0;
    background: linear-gradient(135deg, #060e1f 0%, #1e3a8a 100%);
    position: relative; overflow: hidden;
}
.section-cta::before {
    content: '';
    position: absolute; top: -80px; left: 50%; transform: translateX(-50%);
    width: 700px; height: 300px;
    background: radial-gradient(ellipse, rgba(59,130,246,0.18) 0%, transparent 70%);
}
.cta-inner {
    display: flex; align-items: center; justify-content: space-between;
    gap: 32px; position: relative; z-index: 2;
}
.cta-inner h2 { font-size: 36px; font-weight: 800; color: #fff; margin-bottom: 10px; line-height: 1.2; }
.cta-inner p { color: rgba(255,255,255,0.7); font-size: 16px; }
.btn-cta-white {
    display: inline-flex; align-items: center; gap: 10px;
    background: #fff; color: #1d4ed8; padding: 16px 32px;
    border-radius: 14px; font-weight: 800; font-size: 15px;
    transition: all 0.3s; box-shadow: 0 8px 24px rgba(0,0,0,0.2);
    white-space: nowrap; text-decoration: none; flex-shrink: 0;
}
.btn-cta-white:hover { transform: translateY(-2px); box-shadow: 0 14px 32px rgba(0,0,0,0.3); color: #1d4ed8; }

@media (max-width: 992px) {
    .hero-inner { grid-template-columns: 1fr; }
    .hero-card { display: none; }
    .hero-text h1 { font-size: 38px; }
    .cards-grid { grid-template-columns: 1fr; }
    .features-grid { grid-template-columns: repeat(2,1fr); }
    .cta-inner { flex-direction: column; text-align: center; }
}
</style>


<section class="hero">
    <div class="container">
        <div class="hero-inner">
            <div class="hero-text">
                <div class="hero-eyebrow">
                    <i class="fa-solid fa-bolt"></i> Bank Digital Generasi Baru
                </div>
                <h1>Wujudkan Impianmu dengan <span class="text-gradient">Kartu Kredit BlueBank</span></h1>
                <p>Nikmati kemudahan transaksi, persetujuan instan berbasis AI, dan beragam keuntungan eksklusif yang membuat hidup lebih berarti.</p>
                <div class="hero-actions">
                    <a href="<?= BASE_URL ?>/ajukan" class="btn-hero-primary">
                        <i class="fa-solid fa-credit-card"></i> Ajukan Kartu Kredit
                    </a>
                    <a href="<?= BASE_URL ?>/simulasi" class="btn-hero-outline">
                        <i class="fa-solid fa-calculator"></i> Simulasi Skor →
                    </a>
                </div>
                <div class="hero-trust">
                    <div class="trust-avatars">
                        <div class="trust-avatar">A</div>
                        <div class="trust-avatar">B</div>
                        <div class="trust-avatar">C</div>
                        <div class="trust-avatar">D</div>
                    </div>
                    <span>Dipercaya <strong style="color:#93c5fd;">12.000+</strong> nasabah aktif</span>
                </div>
            </div>
            <div class="hero-card">
                <div class="credit-card-3d">
                    <div class="card-chip"></div>
                    <div class="card-logo">BlueBank</div>
                    <div class="card-number">4000 1234 5678 9010</div>
                    <div class="card-info">
                        <span>12/28</span>
                        <span>VISA</span>
                    </div>
                    <div class="card-holder">SAHABAT FINANSIAL ANDA</div>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="section-cards">
    <div class="container">
        <div class="section-header-home">
            <div class="section-eyebrow-sm"><i class="fa-solid fa-credit-card"></i> Produk Unggulan</div>
            <h2 class="section-h2-home">Pilih Kartu yang <span>Tepat untuk Anda</span></h2>
            <p class="section-sub-home">Temukan kartu kredit BlueBank yang paling cocok dengan kebutuhanmu.</p>
        </div>
        <div class="cards-grid">
            <div class="card-product blue-everyday">
                <div class="product-card-visual">
                    <div class="mini-card everyday-card">
                        <div class="mc-logo">BlueBank</div>
                        <div class="mc-num">1234 5678 3383 3378</div>
                        <div class="mc-brand">VISA</div>
                    </div>
                </div>
                <h3>Blue Everyday Card</h3>
                <p>Kartu untuk kebutuhan sehari-hari dengan berbagai promo cashback menarik.</p>
                <a href="<?= BASE_URL ?>/kredit" class="card-link">Lihat Selengkapnya <i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <div class="card-product blue-premier">
                <div class="product-card-visual">
                    <div class="mini-card premier-card">
                        <div class="mc-logo">BlueBank</div>
                        <div class="mc-num">1234 5678 4899 3490</div>
                        <div class="mc-brand">MASTERCARD</div>
                    </div>
                </div>
                <h3>Blue Premier Card</h3>
                <p>Nikmati gaya hidup premium dengan berbagai benefit eksklusif dan reward points.</p>
                <a href="<?= BASE_URL ?>/kredit" class="card-link">Lihat Selengkapnya <i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <div class="card-product blue-infinite">
                <div class="product-card-visual">
                    <div class="mini-card infinite-card">
                        <div class="mc-logo">BlueBank</div>
                        <div class="mc-num">1234 5678 3838 3375</div>
                        <div class="mc-brand">MASTERCARD</div>
                    </div>
                </div>
                <h3>Blue Infinite Card</h3>
                <p>Kenyamanan tanpa batas dengan limit tertinggi dan layanan concierge 24/7.</p>
                <a href="<?= BASE_URL ?>/kredit" class="card-link">Lihat Selengkapnya <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>


<section class="section-features">
    <div class="container">
        <div class="section-header-home" style="margin-bottom:40px;">
            <div class="section-eyebrow-sm"><i class="fa-solid fa-star"></i> Keunggulan Kami</div>
            <h2 class="section-h2-home">Mengapa Memilih <span>BlueBank?</span></h2>
        </div>
        <div class="features-grid">
            <div class="feature-item">
                <div class="feature-icon"><i class="fa fa-bolt"></i></div>
                <h4>Proses Cepat</h4>
                <p>Persetujuan instan dalam hitungan menit dengan teknologi AI terkini</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="fa fa-percent"></i></div>
                <h4>Suku Bunga Kompetitif</h4>
                <p>Bunga rendah dan transparan dengan berbagai promo eksklusif</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="fa fa-shield-alt"></i></div>
                <h4>Keamanan Terjamin</h4>
                <p>Enkripsi bank-grade dan sistem deteksi fraud 24 jam</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="fa fa-headset"></i></div>
                <h4>Layanan 24/7</h4>
                <p>Tim customer service siap membantu kapan pun Anda butuhkan</p>
            </div>
        </div>
    </div>
</section>


<section class="section-cta">
    <div class="container">
        <div class="cta-inner">
            <div>
                <h2>Siap Memulai Perjalanan<br>Finansialmu?</h2>
                <p>Cek kelayakan kredit Anda dalam 2 menit, gratis tanpa registrasi.</p>
            </div>
            <a href="<?= BASE_URL ?>/simulasi" class="btn-cta-white">
                <i class="fa-solid fa-calculator"></i> Simulasi Skor Gratis
            </a>
        </div>
    </div>
</section>