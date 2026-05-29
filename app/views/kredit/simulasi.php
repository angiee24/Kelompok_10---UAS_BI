<section class="simulasi-page">
    <div class="container">
        <div class="simulasi-header">
            <h1>Simulasi Skor Kelayakan</h1>
            <p>Isi beberapa informasi di bawah ini untuk melihat perkiraan skor kreditmu.</p>
        </div>

        <div class="simulasi-grid">
            
            <div class="simulasi-form card">
                <h3><i class="fa fa-coins"></i> Informasi Keuangan</h3>
                
                <div class="form-group">
                    <label>Pendapatan per Bulan</label>
                    <select id="sim_income" class="form-select">
                        <option value="4000000">Rp 1.000.000 – Rp 5.000.000</option>
                        <option value="7000000">Rp 5.000.000 – Rp 10.000.000</option>
                        <option value="12000000" selected>Rp 10.000.000 – Rp 15.000.000</option>
                        <option value="18000000">Rp 15.000.000+</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Pengeluaran per Bulan</label>
                    <select id="sim_expense" class="form-select">
                        <option value="2000000">< Rp 2.000.000</option>
                        <option value="5000000">Rp 2.000.000 – Rp 5.000.000</option>
                        <option value="8000000" selected>Rp 6.000.000 – Rp 10.000.000</option>
                        <option value="12000000">Rp 10.000.000+</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Status Pekerjaan</label>
                    <select id="sim_income_type" class="form-select">
                        <option value="Working" selected>Karyawan Swasta</option>
                        <option value="State servant">PNS / BUMN</option>
                        <option value="Commercial associate">Wiraswasta</option>
                        <option value="Pensioner">Pensiunan</option>
                        <option value="Student">Mahasiswa</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Lama Bekerja</label>
                    <select id="sim_years" class="form-select">
                        <option value="0">< 1 Tahun</option>
                        <option value="2" selected>2 – 5 Tahun</option>
                        <option value="5">5 – 10 Tahun</option>
                        <option value="10">> 10 Tahun</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Riwayat Kredit</label>
                    <select id="sim_credit" class="form-select">
                        <option value="Baik" selected>Baik</option>
                        <option value="Cukup">Cukup</option>
                        <option value="Buruk">Buruk</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Jumlah Pinjaman Diminta</label>
                    <select id="sim_loan" class="form-select">
                        <option value="5000000">< Rp 5.000.000</option>
                        <option value="12000000">Rp 5.000.000 – Rp 15.000.000</option>
                        <option value="20000000" selected>Rp 10.000.000 – Rp 25.000.000</option>
                        <option value="50000000">> Rp 25.000.000</option>
                    </select>
                </div>

                <button class="btn-primary btn-full" id="btnHitung" onclick="hitungSkor()">
                    <i class="fa fa-calculator"></i> Hitung Skor
                </button>

                <p class="simulasi-disclaimer">
                    <i class="fa fa-info-circle"></i> Simulasi ini tidak mempengaruhi skor kredit penetapan Anda.
                    <a href="#">Pelajari tips meningkatkan skor kredit →</a>
                </p>
            </div>

            
            <div class="simulasi-result card" id="hasilSimulasi" style="display:none">
                <h3>Hasil Simulasi</h3>
                
                <div class="gauge-container" style="width: 100%; max-width: 300px; height: 180px; margin: 0 auto; position: relative;">
                    <canvas id="gaugeChart"></canvas>
                    <div class="gauge-score" id="gaugeScore" style="position: absolute; bottom: 30px; left: 50%; transform: translateX(-50%); font-size: 48px; font-weight: 800; color: #1e293b;">782</div>
                    <div class="gauge-label" id="gaugeLabel" style="position: absolute; bottom: 5px; left: 50%; transform: translateX(-50%); font-size: 18px; font-weight: 700; color: #64748b;">Baik</div>
                    <div class="gauge-range">
                        <span>20</span>
                        <span>80</span>
                    </div>
                </div>

                <div class="peluang-box" id="peluangBox">
                    <div class="peluang-title">🎉 Peluang persetujuan yang tinggi!</div>
                    <p id="peluangText">Skor Anda menunjukkan profil kredit yang baik. Peluang untuk mendapatkan persetujuan kartu kredit sangat tinggi!</p>
                </div>

                <div class="faktor-skor">
                    <h4>Faktor yang Mempengaruhi Skor</h4>
                    <div id="faktorList"></div>
                </div>

                <div class="simulasi-cta">
                    <?php if (!isLoggedIn()): ?>
                    <p>Untuk mengajukan kartu kredit, silakan <a href="<?= BASE_URL ?>/auth/login">login</a> atau <a href="<?= BASE_URL ?>/auth/register">daftar akun</a>.</p>
                    <?php else: ?>
                    <a href="<?= BASE_URL ?>/ajukan" class="btn-primary btn-full">Ajukan Sekarang!</a>
                    <?php endif; ?>
                </div>
            </div>

            
            <div class="simulasi-placeholder card" id="hasilPlaceholder">
                <div class="placeholder-icon">
                    <i class="fa fa-lock" style="font-size:48px;color:#1565c0"></i>
                </div>
                <h3>Untuk melanjutkan pengajuan</h3>
                <p>Silakan login atau buat akun terlebih dahulu untuk mengamankan data Anda.</p>
                <a href="<?= BASE_URL ?>/auth/login" class="btn-primary">Login</a>
                <a href="<?= BASE_URL ?>/auth/register" class="btn-outline" style="margin-top:8px">Daftar Akun</a>
                <p class="mt-2"><i class="fa fa-lock"></i> Data Anda aman bersama kami</p>
            </div>
        </div>
    </div>
</section>
<style>
.gauge-container {
    position: relative;
    background: #fff;
    border-radius: 12px;
    padding: 20px 10px;
}
.faktor-skor {
    margin-top: 30px;
    text-align: left;
}
.faktor-skor h4 {
    font-size: 14px;
    font-weight: 700;
    margin-bottom: 16px;
    color: #1e293b;
}
.faktor-item {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 12px;
}
.faktor-name {
    flex: 1;
    font-size: 13px;
    color: #64748b;
}
.faktor-bar-wrap {
    flex: 2;
    height: 8px;
    background: #f1f5f9;
    border-radius: 4px;
    overflow: hidden;
}
.faktor-bar {
    height: 100%;
    border-radius: 4px;
    transition: width 0.6s ease;
}
.faktor-pct {
    width: 40px;
    text-align: right;
    font-size: 12px;
    font-weight: 700;
    color: #1e293b;
}
.page-btn {
    cursor: pointer;
    transition: all 0.2s;
}
.page-btn.active {
    background: var(--blue-main) !important;
    color: #fff !important;
    border-color: var(--blue-main) !important;
}
</style>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const BASE_URL = '<?= BASE_URL ?>';
let gaugeChart = null;

function hitungSkor() {
    const btn = document.getElementById('btnHitung');
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Menghitung...';
    btn.disabled = true;

    const data = new FormData();
    data.append('income', document.getElementById('sim_income').value);
    data.append('expense', document.getElementById('sim_expense').value);
    data.append('income_type', document.getElementById('sim_income_type').value);
    data.append('years_employed', document.getElementById('sim_years').value);
    data.append('credit_history', document.getElementById('sim_credit').value);
    data.append('loan_amount', document.getElementById('sim_loan').value);

    fetch(BASE_URL + '/simulasi/hitung', { method: 'POST', body: data })
        .then(r => r.json())
        .then(res => {
            document.getElementById('hasilPlaceholder').style.display = 'none';
            document.getElementById('hasilSimulasi').style.display = 'block';
            
            // Update score
            document.getElementById('gaugeScore').textContent = res.score;
            document.getElementById('gaugeLabel').textContent = res.label;
            
            // Update peluang
            // Threshold sesuai credit_dataset: >= 50 = Good Customer (peluang tinggi)
            const approved = res.score >= 50;
            document.getElementById('peluangBox').className = 'peluang-box ' + (approved ? 'peluang-tinggi' : 'peluang-rendah');
            document.getElementById('peluangBox').querySelector('.peluang-title').textContent = approved ? '🎉 Peluang persetujuan yang tinggi!' : '⚠️ Peluang persetujuan masih perlu ditingkatkan';
            document.getElementById('peluangText').textContent = approved 
                ? 'Skor Anda menunjukkan profil kredit yang baik. Peluang untuk mendapatkan persetujuan kartu kredit sangat tinggi!'
                : 'Skor Anda masih perlu ditingkatkan. Riwayat kredit atau jumlah tanggungan perlu diperbaiki.';
            
            // Gauge
            renderGauge(res.score);
            
            // Factors
            const fl = document.getElementById('faktorList');
            fl.innerHTML = '';
            for (const [name, val] of Object.entries(res.factors)) {
                const color = val >= 70 ? '#4caf50' : val >= 40 ? '#ff9800' : '#f44336';
                fl.innerHTML += `
                    <div class="faktor-item">
                        <div class="faktor-name">${name}</div>
                        <div class="faktor-bar-wrap">
                            <div class="faktor-bar" style="width:${val}%;background:${color}"></div>
                        </div>
                        <div class="faktor-pct">${val}%</div>
                    </div>`;
            }
            
            btn.innerHTML = '<i class="fa fa-calculator"></i> Hitung Skor';
            btn.disabled = false;
        })
        .catch(() => {
            btn.innerHTML = '<i class="fa fa-calculator"></i> Hitung Skor';
            btn.disabled = false;
        });
}

function renderGauge(score) {
    const ctx = document.getElementById('gaugeChart').getContext('2d');
    if (gaugeChart) gaugeChart.destroy();
    
    // Skala 20-80: pct = (score - 20) / 60
    const pct = Math.min(1, Math.max(0, (score - 20) / 60));
    const colors = ['#f44336','#ff9800','#ffeb3b','#8bc34a','#4caf50'];
    
    gaugeChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            datasets: [{
                data: [20,20,20,20,20],
                backgroundColor: colors,
                borderWidth: 2,
                borderColor: '#ffffff',
                circumference: 180,
                rotation: 270,
                cutout: '75%'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            layout: {
                padding: {
                    top: 10,
                    bottom: 10,
                    left: 10,
                    right: 10
                }
            },
            plugins: { 
                legend: { display: false }, 
                tooltip: { enabled: false } 
            }
        }
    });
}

</script>
