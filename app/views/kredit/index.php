<style>
 
.kredit-hero {
    background: linear-gradient(135deg, #f0f4ff 0%, #e8eeff 60%, #f5f0ff 100%);
    padding: 90px 0 110px;
    position: relative;
    overflow: hidden;
}
.kredit-hero::before {
    content: '';
    position: absolute;
    top: -100px; right: -100px;
    width: 500px; height: 500px;
    background: radial-gradient(circle, rgba(99,102,241,0.12) 0%, transparent 65%);
    border-radius: 50%;
}
.kredit-hero-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 60px;
    position: relative;
    z-index: 2;
    flex-wrap: wrap;
}
.kredit-hero-text { flex: 1; min-width: 300px; max-width: 520px; }
.kredit-eyebrow {
    display: inline-flex; align-items: center; gap: 8px;
    background: #ede9fe; color: #6d28d9;
    padding: 8px 18px; border-radius: 100px;
    font-size: 12px; font-weight: 700; margin-bottom: 28px;
    border: 1px solid #ddd6fe; letter-spacing: 0.5px;
}
.kredit-hero-text h1 {
    font-size: 50px; font-weight: 800; color: #0f172a;
    line-height: 1.15; margin-bottom: 20px; letter-spacing: -0.5px;
}
.kredit-hero-text h1 span {
    background: linear-gradient(135deg, #2563eb, #7c3aed);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
}
.kredit-hero-text p {
    color: #475569; font-size: 17px; line-height: 1.7; margin-bottom: 36px;
}
.kredit-hero-btns { display: flex; gap: 14px; flex-wrap: wrap; }
.btn-kredit-primary {
    display: inline-flex; align-items: center; gap: 10px;
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: #fff; padding: 15px 30px; border-radius: 14px;
    font-weight: 700; font-size: 15px; transition: all 0.3s;
    box-shadow: 0 8px 24px rgba(37,99,235,0.35); text-decoration: none;
}
.btn-kredit-primary:hover { transform: translateY(-2px); box-shadow: 0 14px 32px rgba(37,99,235,0.5); color: #fff; }
.btn-kredit-secondary {
    display: inline-flex; align-items: center; gap: 10px;
    background: #fff; border: 1.5px solid #e2e8f0; color: #0f172a;
    padding: 15px 28px; border-radius: 14px;
    font-weight: 600; font-size: 15px; transition: all 0.3s;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06); text-decoration: none;
}
.btn-kredit-secondary:hover { border-color: #2563eb; color: #2563eb; transform: translateY(-2px); }

 
.kredit-hero-visual {
    flex: 1; position: relative; height: 380px;
    min-width: 380px; display: flex; align-items: center; justify-content: center;
}
.card-stack-glow {
    position: absolute; width: 300px; height: 300px;
    background: radial-gradient(circle, rgba(99,102,241,0.25) 0%, transparent 70%);
    border-radius: 50%; z-index: 0;
}
.kcard {
    position: absolute; width: 290px; height: 178px;
    border-radius: 18px; padding: 22px;
    color: white; box-shadow: 0 20px 50px rgba(0,0,0,0.25);
    display: flex; flex-direction: column; justify-content: space-between;
}
.kcard-num { font-family: monospace; font-size: 16px; letter-spacing: 2.5px; }
.kcard-brand { font-weight: 800; font-size: 13px; }
.kcard-footer { display: flex; justify-content: space-between; align-items: center; }
.kcard-label { font-size: 9px; letter-spacing: 1px; opacity: 0.7; }
.kcard-network { font-size: 12px; font-weight: 700; opacity: 0.9; }
.kcard-back {
    background: linear-gradient(135deg, #1e293b, #0f172a);
    right: 0; top: 50%; transform: translateY(-25%) rotate(12deg); z-index: 1;
}
.kcard-mid {
    background: linear-gradient(135deg, #5b21b6, #4c1d95);
    right: 80px; top: 50%; transform: translateY(-40%) rotate(5deg); z-index: 2;
}
.kcard-front {
    background: linear-gradient(135deg, #1d4ed8, #1e40af);
    right: 160px; top: 50%; transform: translateY(-50%) rotate(0deg); z-index: 3;
    box-shadow: 0 24px 60px rgba(37,99,235,0.3);
}
.kcard-front::before {
    content: '';
    position: absolute; inset: 0; border-radius: 18px;
    background: linear-gradient(135deg, rgba(255,255,255,0.12) 0%, transparent 60%);
    pointer-events: none;
}

 
.kredit-cards-section {
    background: #fff;
    padding: 80px 0 100px;
}
.kredit-cards-section .container { text-align: center; }
.kredit-grid {
    display: grid; grid-template-columns: repeat(3, 1fr);
    gap: 28px; margin-top: 56px;
}
.kredit-card {
    background: #fff; border: 1px solid #e8edf5;
    border-radius: 24px; padding: 36px; text-align: left;
    transition: all 0.35s cubic-bezier(0.4,0,0.2,1);
    display: flex; flex-direction: column;
    position: relative; overflow: hidden;
}
.kredit-card::before {
    content: ''; position: absolute;
    top: 0; left: 0; right: 0; height: 3px;
    transform: scaleX(0); transform-origin: left;
    transition: transform 0.3s ease;
}
.kredit-card.blue::before { background: linear-gradient(90deg,#2563eb,#60a5fa); }
.kredit-card.purple::before { background: linear-gradient(90deg,#7c3aed,#a78bfa); }
.kredit-card.dark::before { background: linear-gradient(90deg,#0f172a,#475569); }
.kredit-card:hover { transform: translateY(-8px); box-shadow: 0 24px 56px rgba(0,0,0,0.1); border-color: #c7d7f7; }
.kredit-card:hover::before { transform: scaleX(1); }

.kredit-card-visual {
    border-radius: 16px; height: 150px; width: 100%;
    margin-bottom: 28px; padding: 18px 22px;
    color: white; display: flex; flex-direction: column;
    justify-content: space-between; position: relative; overflow: hidden;
}
.kredit-card-visual::before {
    content: '';
    position: absolute; inset: 0; border-radius: 16px;
    background: linear-gradient(135deg, rgba(255,255,255,0.14) 0%, transparent 60%);
}
.kcv-blue { background: linear-gradient(135deg, #1d4ed8, #1e40af); box-shadow: 0 10px 24px rgba(37,99,235,0.3); }
.kcv-purple { background: linear-gradient(135deg, #5b21b6, #4c1d95); box-shadow: 0 10px 24px rgba(91,33,182,0.3); }
.kcv-dark { background: linear-gradient(135deg, #1e293b, #0f172a); box-shadow: 0 10px 24px rgba(15,23,42,0.3); }
.kcv-brand { font-weight: 800; font-size: 13px; }
.kcv-num { font-family: monospace; font-size: 15px; letter-spacing: 2px; }
.kcv-network { font-size: 12px; font-weight: 700; opacity: 0.85; text-align: right; }

.kredit-card h3 { font-size: 20px; font-weight: 800; color: #0f172a; margin-bottom: 10px; }
.kredit-card p { font-size: 14px; color: #64748b; line-height: 1.7; margin-bottom: 24px; flex-grow: 1; }
.kredit-card-link {
    display: inline-flex; align-items: center; gap: 8px;
    font-size: 14px; font-weight: 700; color: #2563eb;
    text-decoration: none; transition: gap 0.2s;
    margin-top: auto;
}
.kredit-card:hover .kredit-card-link { gap: 12px; }

@media (max-width: 900px) {
    .kredit-hero-inner { flex-direction: column; }
    .kredit-hero-visual { display: none; }
    .kredit-hero-text h1 { font-size: 36px; }
    .kredit-grid { grid-template-columns: 1fr; }
}
</style>


<section class="kredit-hero">
    <div class="container">
        <div class="kredit-hero-inner">
            <div class="kredit-hero-text">
                <div class="kredit-eyebrow">
                    <i class="fa-solid fa-credit-card"></i> Produk Kartu Kredit
                </div>
                <h1>Kartu Kredit untuk<br>Setiap <span>Gaya Hidup</span></h1>
                <p>Pilih kartu yang paling sesuai dengan kebutuhan dan dapatkan berbagai keuntungan terbaik dari BlueBank.</p>
                <div class="kredit-hero-btns">
                    <a href="<?= BASE_URL ?>/simulasi" class="btn-kredit-primary">
                        <i class="fa-solid fa-calculator"></i> Simulasi Sekarang
                    </a>
                    <a href="<?= BASE_URL ?>/ajukan" class="btn-kredit-secondary">
                        <i class="fa-solid fa-paper-plane"></i> Ajukan Kartu
                    </a>
                </div>
            </div>
            <div class="kredit-hero-visual">
                <div class="card-stack-glow"></div>
                <div class="kcard kcard-back">
                    <div class="kcard-brand">BlueBank</div>
                    <div class="kcard-num">**** **** **** 9012</div>
                    <div class="kcard-footer">
                        <span class="kcard-label">SAHABAT FINANSIAL ANDA</span>
                        <span class="kcard-network">MASTERCARD</span>
                    </div>
                </div>
                <div class="kcard kcard-mid">
                    <div class="kcard-brand">BlueBank</div>
                    <div class="kcard-num">**** **** **** 5678</div>
                    <div class="kcard-footer">
                        <span class="kcard-label">SAHABAT FINANSIAL ANDA</span>
                        <span class="kcard-network">MASTERCARD</span>
                    </div>
                </div>
                <div class="kcard kcard-front">
                    <div class="kcard-brand">BlueBank</div>
                    <div class="kcard-num">**** **** **** 1234</div>
                    <div class="kcard-footer">
                        <span class="kcard-label">SAHABAT FINANSIAL ANDA</span>
                        <span class="kcard-network">VISA</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="kredit-cards-section">
    <div class="container">
        <div class="section-eyebrow-sm" style="display:inline-flex;align-items:center;gap:8px;background:#eff6ff;color:#2563eb;padding:7px 16px;border-radius:100px;font-size:12px;font-weight:700;margin-bottom:16px;border:1px solid #dbeafe;">
            <i class="fa-solid fa-star"></i> Pilih Kartu Terbaik
        </div>
        <h2 style="font-size:38px;font-weight:800;color:#0f172a;margin-bottom:12px;letter-spacing:-0.3px;">Pilih Kartu yang <span style="background:linear-gradient(135deg,#2563eb,#7c3aed);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">Sesuai Untukmu</span></h2>
        <p style="color:#64748b;font-size:16px;">Temukan kartu kredit BlueBank yang paling cocok dengan kebutuhanmu.</p>

        <div class="kredit-grid">
            
            <div class="kredit-card blue">
                <div class="kredit-card-visual kcv-blue">
                    <div class="kcv-brand">BlueBank</div>
                    <div class="kcv-num">1234 5678 3383 3378</div>
                    <div class="kcv-network">VISA</div>
                </div>
                <h3>Blue Everyday Card</h3>
                <p>Kartu untuk kebutuhan sehari-hari dengan berbagai cashback dan promo menarik di merchant favorit Anda.</p>
                <a href="<?= BASE_URL ?>/ajukan" class="kredit-card-link">Ajukan Sekarang <i class="fa-solid fa-arrow-right"></i></a>
            </div>

            
            <div class="kredit-card purple">
                <div class="kredit-card-visual kcv-purple">
                    <div class="kcv-brand">BlueBank</div>
                    <div class="kcv-num">1234 5678 4899 5498</div>
                    <div class="kcv-network">MASTERCARD</div>
                </div>
                <h3>Blue Premier Card</h3>
                <p>Nikmati gaya hidup premium dengan berbagai benefit eksklusif, reward points, dan akses lounge bandara.</p>
                <a href="<?= BASE_URL ?>/ajukan" class="kredit-card-link">Ajukan Sekarang <i class="fa-solid fa-arrow-right"></i></a>
            </div>

            
            <div class="kredit-card dark">
                <div class="kredit-card-visual kcv-dark">
                    <div class="kcv-brand">BlueBank</div>
                    <div class="kcv-num">1234 5678 3818 1125</div>
                    <div class="kcv-network">MASTERCARD</div>
                </div>
                <h3>Blue Infinite Card</h3>
                <p>Kenyamanan tanpa batas dengan limit tertinggi, concierge 24/7, dan proteksi perjalanan komprehensif.</p>
                <a href="<?= BASE_URL ?>/ajukan" class="kredit-card-link">Ajukan Sekarang <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>
