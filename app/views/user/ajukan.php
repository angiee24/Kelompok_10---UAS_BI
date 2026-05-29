<?php

?>
<style>
 
body {
    background-color: #f1f5f9;
}

.onboarding-container {
    max-width: 1300px;
    margin: 40px auto;
    padding: 0 20px;
    display: grid;
    grid-template-columns: 1.6fr 1fr;
    gap: 40px;
    align-items: start;
}

@media (max-width: 991px) {
    .onboarding-container {
        grid-template-columns: 1fr;
    }
}

 
.stepper-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 40px;
    position: relative;
    padding: 0 20px;
}

.stepper-line {
    position: absolute;
    top: 20px;
    left: 60px;
    right: 60px;
    height: 3px;
    background: #e2e8f0;
    z-index: 1;
}

.stepper-line-active {
    position: absolute;
    top: 20px;
    left: 60px;
    height: 3px;
    background: #2563eb;
    z-index: 2;
    transition: width 0.4s ease;
    width: 0%;
}

.step-item {
    position: relative;
    z-index: 3;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
    width: 100px;
}

.step-circle {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: #ffffff;
    border: 3px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    color: #94a3b8;
    font-size: 16px;
    transition: all 0.3s ease;
}

.step-item.active .step-circle {
    background: #2563eb;
    border-color: #2563eb;
    color: #ffffff;
    box-shadow: 0 0 0 5px rgba(37, 99, 235, 0.15);
}

.step-item.done .step-circle {
    background: #10b981;
    border-color: #10b981;
    color: #ffffff;
}

.step-label {
    font-size: 13px;
    font-weight: 600;
    color: #64748b;
    text-align: center;
    transition: all 0.3s ease;
}

.step-item.active .step-label {
    color: #2563eb;
}

.step-item.done .step-label {
    color: #10b981;
}

 
.form-card {
    background: #ffffff;
    border-radius: 24px;
    padding: 40px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.03);
    border: 1px solid rgba(0,0,0,0.02);
}

.form-header {
    margin-bottom: 30px;
}

.form-header h1 {
    font-size: 26px;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 8px;
    letter-spacing: -0.5px;
}

.form-header p {
    color: #64748b;
    font-size: 15px;
}

.form-section {
    display: none;
    animation: fadeIn 0.4s ease;
}

.form-section.active {
    display: block;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
}

@media (max-width: 576px) {
    .grid-2 {
        grid-template-columns: 1fr;
    }
}

.form-group {
    margin-bottom: 24px;
}

.form-group label {
    display: block;
    font-size: 14px;
    font-weight: 600;
    color: #475569;
    margin-bottom: 8px;
}

.form-input, .form-select {
    width: 100%;
    padding: 14px 18px;
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    font-family: inherit;
    font-size: 15px;
    color: #0f172a;
    background: #f8fafc;
    transition: all 0.3s ease;
}

.form-input:focus, .form-select:focus {
    outline: none;
    border-color: #2563eb;
    background: #ffffff;
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
}

.form-select {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 16px center;
    background-size: 16px;
    padding-right: 40px;
}

 
.form-actions {
    display: flex;
    justify-content: space-between;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #f1f5f9;
}

.btn-primary, .btn-outline {
    padding: 14px 28px;
    border-radius: 12px;
    font-weight: 700;
    font-size: 15px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-primary {
    background: #2563eb;
    color: white;
    border: none;
    box-shadow: 0 6px 15px rgba(37, 99, 235, 0.2);
}

.btn-primary:hover {
    background: #1d4ed8;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
}

.btn-outline {
    background: white;
    color: #64748b;
    border: 1.5px solid #cbd5e1;
}

.btn-outline:hover {
    background: #f8fafc;
    color: #0f172a;
    border-color: #94a3b8;
}

 
.dss-panel {
    position: sticky;
    top: 100px;
    background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
    border-radius: 24px;
    padding: 35px;
    color: white;
    box-shadow: 0 20px 40px rgba(15, 23, 42, 0.3);
    overflow: hidden;
}

.dss-panel::before {
    content: '';
    position: absolute;
    top: -50px;
    right: -50px;
    width: 200px;
    height: 200px;
    background: radial-gradient(circle, rgba(99, 102, 241, 0.3) 0%, rgba(255,255,255,0) 70%);
    border-radius: 50%;
    pointer-events: none;
}

.dss-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 30px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
    padding-bottom: 15px;
}

.dss-header h3 {
    font-size: 18px;
    font-weight: 700;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.live-indicator {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 600;
    background: rgba(16, 185, 129, 0.2);
    color: #10b981;
    padding: 4px 10px;
    border-radius: 20px;
}

.pulse {
    width: 8px;
    height: 8px;
    background: #10b981;
    border-radius: 50%;
    animation: pulse-animation 2s infinite;
}

@keyframes pulse-animation {
    0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.4); }
    70% { box-shadow: 0 0 0 6px rgba(16, 185, 129, 0); }
    100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
}

 
.score-container {
    text-align: center;
    margin-bottom: 30px;
}

.score-circle {
    width: 160px;
    height: 160px;
    border-radius: 50%;
    background: conic-gradient(#4f46e5 var(--p), rgba(255,255,255,0.1) 0);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    position: relative;
    transition: --p 0.5s ease-out;
}

.score-circle::before {
    content: '';
    position: absolute;
    width: 140px;
    height: 140px;
    background: #0f172a; 
    border-radius: 50%;
}

.score-value {
    position: relative;
    z-index: 1;
}

.score-number {
    font-size: 42px;
    font-weight: 800;
    line-height: 1;
    margin-bottom: 4px;
    color: #ffffff;
}

.score-label {
    font-size: 14px;
    color: #94a3b8;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
}

 
.analytics-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
    margin-bottom: 30px;
}

.stat-box {
    background: rgba(255,255,255,0.05);
    padding: 16px;
    border-radius: 16px;
    border: 1px solid rgba(255,255,255,0.08);
}

.stat-title {
    font-size: 12px;
    color: #94a3b8;
    margin-bottom: 6px;
    font-weight: 500;
}

.stat-value {
    font-size: 20px;
    font-weight: 700;
}

.stat-value.high { color: #10b981; }
.stat-value.medium { color: #f59e0b; }
.stat-value.low { color: #ef4444; }

 
.progress-container {
    margin-bottom: 30px;
}

.progress-header {
    display: flex;
    justify-content: space-between;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 10px;
}

.progress-bar-bg {
    width: 100%;
    height: 8px;
    background: rgba(255,255,255,0.1);
    border-radius: 4px;
    overflow: hidden;
}

.progress-bar-fill {
    height: 100%;
    background: linear-gradient(90deg, #3b82f6, #10b981);
    border-radius: 4px;
    width: 0%;
    transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1);
}

 
.factors-list {
    margin-bottom: 20px;
}

.factors-list h4 {
    font-size: 14px;
    color: #94a3b8;
    margin-bottom: 15px;
    font-weight: 600;
}

.factor-item {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13px;
    margin-bottom: 12px;
    color: #e2e8f0;
}

.factor-icon {
    width: 24px;
    height: 24px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
}

.factor-icon.up { background: rgba(16, 185, 129, 0.2); color: #10b981; }
.factor-icon.down { background: rgba(239, 68, 68, 0.2); color: #ef4444; }

 
.recommendation-box {
    background: rgba(59, 130, 246, 0.1);
    border: 1px solid rgba(59, 130, 246, 0.2);
    padding: 16px;
    border-radius: 12px;
    font-size: 14px;
    line-height: 1.5;
    color: #bfdbfe;
}
.recommendation-box strong {
    color: #ffffff;
    display: block;
    margin-bottom: 4px;
}
</style>

<div class="onboarding-container">
    
    
    <div>
        
        <div class="stepper-container">
            <div class="stepper-line"></div>
            <div class="stepper-line-active" id="stepperLineActive"></div>
            
            <div class="step-item active" id="indicator1">
                <div class="step-circle">1</div>
                <div class="step-label">Data Pribadi</div>
            </div>
            <div class="step-item" id="indicator2">
                <div class="step-circle">2</div>
                <div class="step-label">Pekerjaan</div>
            </div>
            <div class="step-item" id="indicator3">
                <div class="step-circle">3</div>
                <div class="step-label">Aset</div>
            </div>
            <div class="step-item" id="indicator4">
                <div class="step-circle">4</div>
                <div class="step-label">Kredit</div>
            </div>
        </div>

        <div class="form-card">
            <form action="<?= BASE_URL ?>/ajukan/submit" method="POST" id="dssForm">
                
                
                <div class="form-section active" id="step1">
                    <div class="form-header">
                        <h1>Data Pribadi</h1>
                        <p>Lengkapi informasi diri Anda dengan benar sesuai KTP.</p>
                    </div>
                    
                    <div class="grid-2">
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="full_name" class="form-input" required placeholder="Sesuai KTP" minlength="3" pattern="[a-zA-Z\s]+" title="Hanya boleh menggunakan huruf dan spasi">
                        </div>
                        <div class="form-group">
                            <label>Nomor KTP (NIK)</label>
                            <input type="text" name="ktp_number" class="form-input" required placeholder="16 Digit NIK" minlength="16" maxlength="16" pattern="[0-9]+" title="Harus 16 digit angka">
                        </div>
                    </div>
                    
                    <div class="grid-2">
                        <div class="form-group">
                            <label>Jenis Kelamin</label>
                            <select name="gender" class="form-select">
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Tanggal Lahir</label>
                            <input type="date" name="birth_date" id="input_birth_date" class="form-input" required onchange="document.getElementById('input_age').value = new Date().getFullYear() - new Date(this.value).getFullYear()">
                            <input type="hidden" name="age" id="input_age" value="30">
                        </div>
                    </div>

                    <div class="grid-2">
                        <div class="form-group">
                            <label>Alamat Email</label>
                            <input type="email" name="email" class="form-input" required placeholder="email@contoh.com">
                        </div>
                        <div class="form-group">
                            <label>No. Handphone</label>
                            <input type="tel" name="phone" class="form-input" required placeholder="08xxxxxxxxxx" pattern="[0-9]+" minlength="10" maxlength="15">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Alamat Lengkap</label>
                        <textarea name="address" class="form-input" required placeholder="Sesuai domisili saat ini" rows="2" style="resize:none; font-family:inherit;"></textarea>
                    </div>

                    <div class="grid-2">
                        <div class="form-group">
                            <label>Status Pernikahan</label>
                            <select name="marital_status" class="form-select">
                                <option value="Menikah">Menikah</option>
                                <option value="Lajang">Lajang</option>
                                <option value="Cerai">Cerai</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Jumlah Anak</label>
                            <input type="number" name="cnt_children" class="form-input" value="0" min="0">
                        </div>
                    </div>

                    <div class="grid-2">
                        <div class="form-group">
                            <label>Jumlah Anggota Keluarga</label>
                            <input type="number" name="cnt_fam_members" class="form-input" value="1" min="1">
                        </div>
                        <div class="form-group">
                            <label>Pendidikan Terakhir</label>
                            <select name="education_type" class="form-select">
                                <option value="Higher education">Sarjana / S1 / S2</option>
                                <option value="Secondary / secondary special">SMA / SMK / D3</option>
                                <option value="Lower secondary">SMP</option>
                            </select>
                        </div>
                    </div>
                </div>

                
                <div class="form-section" id="step2">
                    <div class="form-header">
                        <h1>Data Pekerjaan</h1>
                        <p>Informasi terkait pekerjaan dan pendapatan Anda.</p>
                    </div>

                    <div class="grid-2">
                        <div class="form-group">
                            <label>Bidang Pekerjaan</label>
                            <select name="occupation_type" class="form-select">
                                <option value="Managers">Manajerial / Direksi</option>
                                <option value="Core staff">Staf Inti / Profesional</option>
                                <option value="Sales staff">Sales / Marketing</option>
                                <option value="Laborers">Pekerja Lapangan / Buruh</option>
                                <option value="Drivers">Driver / Kurir</option>
                                <option value="Unknown">Lainnya</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Tipe Pendapatan</label>
                            <select name="income_type" class="form-select">
                                <option value="Working">Karyawan Swasta</option>
                                <option value="State servant">Pegawai Negeri (PNS/BUMN)</option>
                                <option value="Commercial associate">Wiraswasta / Pengusaha</option>
                                <option value="Pensioner">Pensiunan</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid-2">
                        <div class="form-group">
                            <label>Lama Bekerja (Tahun)</label>
                            <input type="number" name="years_employed" id="input_years" class="form-input" value="3" min="0">
                        </div>
                        <div class="form-group">
                            <label>Pendapatan Bulanan (Rp)</label>
                            <input type="number" name="monthly_income" id="input_income" class="form-input" placeholder="Contoh: 5000000" value="5000000">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Pengeluaran Bulanan (Cicilan, Kebutuhan Pokok)</label>
                        <input type="number" name="monthly_expense" id="input_expense" class="form-input" placeholder="Contoh: 2000000" value="2000000">
                    </div>
                </div>

                
                <div class="form-section" id="step3">
                    <div class="form-header">
                        <h1>Aset & Tempat Tinggal</h1>
                        <p>Informasi kepemilikan aset dan tempat tinggal saat ini.</p>
                    </div>

                    <div class="grid-2">
                        <div class="form-group">
                            <label>Kepemilikan Mobil</label>
                            <select name="own_car" id="input_car" class="form-select">
                                <option value="0">Tidak Punya</option>
                                <option value="1">Punya Mobil</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Kepemilikan Rumah/Properti</label>
                            <select name="own_realty" id="input_realty" class="form-select">
                                <option value="0">Tidak Punya</option>
                                <option value="1">Punya Rumah</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Status Tempat Tinggal</label>
                        <select name="housing_type" class="form-select">
                            <option value="House / apartment">Rumah / Apartemen Sendiri</option>
                            <option value="Rented apartment">Sewa / Kontrakan</option>
                            <option value="With parents">Bersama Orang Tua</option>
                            <option value="Municipal apartment">Asrama / Mes</option>
                        </select>
                    </div>
                </div>

                
                <div class="form-section" id="step4">
                    <div class="form-header">
                        <h1>Informasi Kredit</h1>
                        <p>Status kredit saat ini dan pengajuan limit kartu baru.</p>
                    </div>

                    <div class="form-group">
                        <label>Riwayat Pembayaran Sebelumnya</label>
                        <select name="dss_status" id="input_status" class="form-select">
                            <option value="C">Kredit Lunas Tepat Waktu</option>
                            <option value="X">Belum Pernah Punya Pinjaman</option>
                            <option value="0">Pernah Telat 1–29 Hari</option>
                            <option value="1">Pernah Telat 30–59 Hari</option>
                            <option value="2">Pernah Telat 60–89 Hari</option>
                            <option value="3">Pernah Telat 90–119 Hari</option>
                            <option value="4">Pernah Telat 120–149 Hari</option>
                            <option value="5">Macet / Telat >150 Hari</option>
                        </select>
                    </div>

                    <div class="grid-2">
                        <div class="form-group">
                            <label>Status Kredit Saat Ini</label>
                            <select name="credit_history" id="input_history" class="form-select">
                                <option value="Baik">Lancar / Baik</option>
                                <option value="Cukup">Cukup / Dalam Pengawasan</option>
                                <option value="Buruk">Macet / Buruk</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Limit yang Diajukan (Rp)</label>
                            <input type="number" name="loan_amount" class="form-input" placeholder="Contoh: 15000000" value="15000000">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Jenis Kartu yang Diajukan</label>
                        <select name="card_type" class="form-select" required>
                            <option value="Blue Everyday Card">Blue Everyday Card</option>
                            <option value="Blue Premier Card">Blue Premier Card</option>
                            <option value="Blue Infinite Card">Blue Infinite Card</option>
                        </select>
                    </div>
                </div>

                
                <div class="form-actions">
                    <button type="button" class="btn-outline" id="btnPrev" style="visibility: hidden;">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </button>
                    <button type="button" class="btn-primary" id="btnNext">
                        Lanjutkan <i class="fas fa-arrow-right"></i>
                    </button>
                    <button type="submit" class="btn-primary" id="btnSubmit" style="display: none;">
                        Ajukan Sekarang <i class="fas fa-check"></i>
                    </button>
                </div>

            </form>
        </div>
    </div>

    
    <div class="dss-panel">
        <div class="dss-header">
            <h3><i class="fas fa-brain"></i> AI / DSS Analysis</h3>
            <div class="live-indicator">
                <div class="pulse"></div> Real-time
            </div>
        </div>

        <div class="score-container">
            <div class="score-circle" id="uiScoreCircle" style="--p: 0deg;">
                <div class="score-value">
                    <div class="score-number" id="uiScore">0</div>
                    <div class="score-label" id="uiLabel">Menghitung...</div>
                </div>
            </div>
        </div>

        <div class="analytics-grid">
            <div class="stat-box">
                <div class="stat-title">Risk Level</div>
                <div class="stat-value" id="uiRisk">-</div>
            </div>
            <div class="stat-box">
                <div class="stat-title">Debt Ratio</div>
                <div class="stat-value" id="uiDebtRatio">0%</div>
            </div>
        </div>

        <div class="progress-container">
            <div class="progress-header">
                <span>Approval Probability</span>
                <span id="uiChance">0%</span>
            </div>
            <div class="progress-bar-bg">
                <div class="progress-bar-fill" id="uiProgressBar"></div>
            </div>
        </div>

        <div class="factors-list">
            <h4><i class="fas fa-chart-line"></i> Faktor Penentu Skor</h4>
            <div id="uiFactors">
                
            </div>
        </div>

        <div class="recommendation-box">
            <strong>Rekomendasi Sistem:</strong>
            <span id="uiRecommendation">Mohon lengkapi formulir untuk melihat hasil analisis.</span>
        </div>
    </div>

</div>


<style>
@property --p {
  syntax: '<angle>';
  inherits: false;
  initial-value: 0deg;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    
    
    let currentStep = 1;
    const totalSteps = 4;
    
    const btnPrev = document.getElementById('btnPrev');
    const btnNext = document.getElementById('btnNext');
    const btnSubmit = document.getElementById('btnSubmit');
    const stepperLineActive = document.getElementById('stepperLineActive');
    
    
    document.querySelectorAll('#dssForm input, #dssForm select').forEach(el => {
        el.required = true;
    });

    btnNext.addEventListener('click', () => {
        
        const currentSection = document.getElementById('step' + currentStep);
        const inputs = currentSection.querySelectorAll('input, select');
        let isValid = true;
        for (let i = 0; i < inputs.length; i++) {
            if (!inputs[i].reportValidity()) {
                isValid = false;
                break; 
            }
        }

        if (isValid && currentStep < totalSteps) {
            updateStep(currentStep + 1);
        }
    });
    
    btnPrev.addEventListener('click', () => {
        if (currentStep > 1) {
            updateStep(currentStep - 1);
        }
    });

    function updateStep(newStep) {
        
        document.querySelectorAll('.form-section').forEach(sec => sec.classList.remove('active'));
        
        document.getElementById('step' + newStep).classList.add('active');
        
        
        for(let i=1; i<=totalSteps; i++) {
            const ind = document.getElementById('indicator' + i);
            if (i < newStep) {
                ind.classList.add('done');
                ind.classList.remove('active');
            } else if (i === newStep) {
                ind.classList.add('active');
                ind.classList.remove('done');
            } else {
                ind.classList.remove('active', 'done');
            }
        }
        
        
        stepperLineActive.style.width = 'calc(' + ((newStep - 1) / (totalSteps - 1) * 100) + '% - ' + ((newStep - 1) / (totalSteps - 1) * 120) + 'px)';
        
        
        btnPrev.style.visibility = newStep === 1 ? 'hidden' : 'visible';
        
        if (newStep === totalSteps) {
            btnNext.style.display = 'none';
            btnSubmit.style.display = 'inline-flex';
        } else {
            btnNext.style.display = 'inline-flex';
            btnSubmit.style.display = 'none';
        }
        
        currentStep = newStep;
    }


    
    const inputs = ['input_income', 'input_expense', 'input_years', 'input_car', 'input_realty', 'input_status', 'input_history'];
    
    inputs.forEach(id => {
        document.getElementById(id).addEventListener('input', calculateDSS);
        document.getElementById(id).addEventListener('change', calculateDSS);
    });

    
    calculateDSS();

    function calculateDSS() {
        
        let score = 50; 
        let factors = [];
        
        const income  = parseFloat(document.getElementById('input_income').value)  || 0;
        const expense = parseFloat(document.getElementById('input_expense').value)  || 0;
        const years   = parseInt(document.getElementById('input_years').value)   || 0;
        const status  = document.getElementById('input_status').value;
        const history = document.getElementById('input_history').value;

        
        if (income > 10000000) {
            score += 20;
            factors.push({text: 'Pendapatan di atas 10 juta', up: true});
        } else {
            factors.push({text: 'Pendapatan di bawah 10 juta', up: false});
        }

        
        
        
        
        const children = parseInt(document.querySelector('[name="cnt_children"]')?.value || '0') || 0;
        const famMembers = parseInt(document.querySelector('[name="cnt_fam_members"]')?.value || '1') || 1;
        if (famMembers <= 2 || children <= 1) {
            score += 10;
            factors.push({text: 'Tanggungan keluarga sedikit', up: true});
        } else {
            factors.push({text: 'Tanggungan keluarga banyak', up: false});
        }

        
        const isBadCustomer = (history === 'Buruk') || ['2','3','4','5'].includes(status);
        if (isBadCustomer) {
            score -= 40;
            factors.push({text: 'Riwayat kredit buruk / macet', up: false});
        } else if (history === 'Baik') {
            factors.push({text: 'Riwayat kredit baik', up: true});
        }

        if (status === 'C') {
            factors.push({text: 'Kredit sebelumnya lunas', up: true});
        }

        
        let ratio = 0;
        if (income > 0) ratio = Math.round((expense / income) * 100);
        document.getElementById('uiDebtRatio').textContent = ratio + '%';
        if (ratio <= 30) factors.push({text: 'Rasio utang aman', up: true});
        else if (ratio > 60) factors.push({text: 'Rasio utang terlalu tinggi', up: false});

        
        score = Math.max(20, Math.min(80, score));

        
        updateUI(score, ratio, factors);
    }

    function updateUI(score, ratio, factors) {
        
        const deg = ((score - 20) / 60) * 360;
        document.getElementById('uiScoreCircle').style.setProperty('--p', deg + 'deg');
        
        let targetScore = parseInt(document.getElementById('uiScore').innerText) || 20;
        animateValue("uiScore", targetScore, score, 500);

        
        let label = 'Buruk';
        let risk = 'High';
        let riskColor = 'low'; 
        let rec = 'Kemungkinan besar pengajuan ditolak. Perbaiki riwayat kredit.';
        
        if (score >= 70)      { label = 'Sangat Baik'; risk = 'Very Low'; riskColor = 'high'; rec = 'Peluang persetujuan sangat tinggi. Anda berhak mendapatkan limit besar.'; }
        else if (score >= 60) { label = 'Baik';        risk = 'Low';      riskColor = 'high'; rec = 'Profil Anda solid. Kemungkinan besar disetujui.'; }
        else if (score >= 50) { label = 'Cukup';       risk = 'Medium';   riskColor = 'medium'; rec = 'Peluang persetujuan standar. Pertimbangkan mengurangi tanggungan.'; }
        else if (score >= 30) { label = 'Beresiko';    risk = 'High';     riskColor = 'low'; rec = 'Terdapat risiko tinggi. Tingkatkan pendapatan atau perbaiki riwayat kredit.'; }

        document.getElementById('uiLabel').innerText = label;
        
        const riskEl = document.getElementById('uiRisk');
        riskEl.innerText = risk;
        riskEl.className = 'stat-value ' + riskColor;

        document.getElementById('uiRecommendation').innerText = rec;

        
        const chance = Math.max(0, Math.min(99, Math.round(((score - 20) / 60) * 100)));
        document.getElementById('uiChance').innerText = chance + '%';
        document.getElementById('uiProgressBar').style.width = chance + '%';

        
        let factorsHtml = '';
        factors.forEach(f => {
            const iconClass = f.up ? 'fa-arrow-up up' : 'fa-arrow-down down';
            factorsHtml += `
                <div class="factor-item">
                    <div class="factor-icon ${f.up ? 'up' : 'down'}"><i class="fas ${iconClass}"></i></div>
                    <span>${f.text}</span>
                </div>
            `;
        });
        
        if(factorsHtml === '') {
            factorsHtml = '<div class="factor-item" style="color:#64748b;">Belum ada data signifikan.</div>';
        }
        document.getElementById('uiFactors').innerHTML = factorsHtml;
    }

    function animateValue(id, start, end, duration) {
        if (start === end) return;
        const obj = document.getElementById(id);
        let startTimestamp = null;
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            obj.innerHTML = Math.floor(progress * (end - start) + start);
            if (progress < 1) {
                window.requestAnimationFrame(step);
            }
        };
        window.requestAnimationFrame(step);
    }
});
</script>

