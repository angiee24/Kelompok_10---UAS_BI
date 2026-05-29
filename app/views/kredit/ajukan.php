<div class="ajukan-page">
    <div class="container">
        
        <div class="step-indicator">
            <div class="step active" data-step="1">
                <div class="step-num">1</div>
                <div class="step-label">Data Pribadi</div>
            </div>
            <div class="step-line"></div>
            <div class="step" data-step="2">
                <div class="step-num">2</div>
                <div class="step-label">Data Pekerjaan</div>
            </div>
            <div class="step-line"></div>
            <div class="step" data-step="3">
                <div class="step-num">3</div>
                <div class="step-label">Data Keuangan</div>
            </div>
            <div class="step-line"></div>
            <div class="step" data-step="4">
                <div class="step-num">4</div>
                <div class="step-label">Review & Kirim</div>
            </div>
        </div>

        <div class="ajukan-grid">
            
            <div class="ajukan-nav card">
                <h4>Langkah Pengajuan</h4>
                <div class="step-nav-list">
                    <div class="step-nav-item active" onclick="goStep(1)">
                        <div class="snav-num">1</div>
                        <div>
                            <div class="snav-title">Data Pribadi</div>
                            <div class="snav-sub">Informasi tentang diri Anda</div>
                        </div>
                    </div>
                    <div class="step-nav-item" onclick="goStep(2)">
                        <div class="snav-num">2</div>
                        <div>
                            <div class="snav-title">Data Pekerjaan</div>
                            <div class="snav-sub">Informasi pekerjaan Anda</div>
                        </div>
                    </div>
                    <div class="step-nav-item" onclick="goStep(3)">
                        <div class="snav-num">3</div>
                        <div>
                            <div class="snav-title">Data Keuangan</div>
                            <div class="snav-sub">Informasi keuangan Anda</div>
                        </div>
                    </div>
                    <div class="step-nav-item" onclick="goStep(4)">
                        <div class="snav-num">4</div>
                        <div>
                            <div class="snav-title">Review & Kirim</div>
                            <div class="snav-sub">Periksa dan kirim data</div>
                        </div>
                    </div>
                </div>

                <div class="card-select-preview">
                    <h4>Kartu yang Dipilih</h4>
                    <div class="mini-card everyday-card" id="previewCard">
                        <div class="mc-logo">BlueBank</div>
                        <div class="mc-num">**** **** **** ****</div>
                        <div class="mc-brand">VISA</div>
                    </div>
                    <button class="btn-outline btn-sm" onclick="goStep(4)">Ubah Kartu</button>
                </div>
            </div>

            
            <div class="card">
                <form method="POST" action="<?= BASE_URL ?>/ajukan/submit" id="ajukanForm">
                    
                    <div class="form-step" id="step1">
                        <h3><i class="fa fa-user"></i> Data Pribadi</h3>
                        <p>Lengkapi informasi diri Anda dengan benar.</p>
                        <div class="form-row-2">
                            <div class="form-group">
                                <label>Nama Lengkap *</label>
                                <input type="text" name="full_name" class="form-input" placeholder="Sesuai KTP" required>
                            </div>
                            <div class="form-group">
                                <label>No. KTP *</label>
                                <input type="text" name="ktp_number" class="form-input" placeholder="16 digit NIK" required>
                            </div>
                        </div>
                        <div class="form-row-2">
                            <div class="form-group">
                                <label>Tanggal Lahir</label>
                                <input type="date" name="birth_date" class="form-input">
                            </div>
                            <div class="form-group">
                                <label>No. Handphone</label>
                                <input type="text" name="phone" class="form-input" placeholder="08xxxxxxxxxx">
                            </div>
                        </div>
                        <div class="form-row-2">
                            <div class="form-group">
                                <label>Jenis Kelamin</label>
                                <div class="radio-group">
                                    <label class="radio-item"><input type="radio" name="gender" value="L" checked> Laki-laki</label>
                                    <label class="radio-item"><input type="radio" name="gender" value="P"> Perempuan</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" class="form-input" value="<?= $_SESSION['user_email'] ?? '' ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Status Pernikahan</label>
                            <select name="marital_status" class="form-select">
                                <option value="Menikah">Menikah</option>
                                <option value="Lajang">Lajang</option>
                                <option value="Cerai">Cerai</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Alamat Lengkap</label>
                            <textarea name="address" class="form-input form-textarea" placeholder="Jl. ..."></textarea>
                        </div>
                    </div>

                    
                    <div class="form-step" id="step2" style="display:none">
                        <h3><i class="fa fa-briefcase"></i> Data Pekerjaan</h3>
                        <div class="form-group">
                            <label>Jenis Pekerjaan</label>
                            <select name="occupation_type" class="form-select">
                                <option>Karyawan Swasta</option>
                                <option>PNS / BUMN</option>
                                <option>Wiraswasta</option>
                                <option>Profesional (Dokter/Pengacara)</option>
                                <option>Freelancer</option>
                                <option>Lainnya</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Status Pekerjaan</label>
                            <select name="income_type" class="form-select">
                                <option value="Working">Karyawan Swasta</option>
                                <option value="State servant">PNS / BUMN</option>
                                <option value="Commercial associate">Wiraswasta</option>
                                <option value="Pensioner">Pensiunan</option>
                            </select>
                        </div>
                        <div class="form-row-2">
                            <div class="form-group">
                                <label>Lama Bekerja (Tahun)</label>
                                <input type="number" name="years_employed" class="form-input" min="0" max="50" value="3">
                            </div>
                            <div class="form-group">
                                <label>Jumlah Tanggungan</label>
                                <input type="number" name="cnt_children" class="form-input" min="0" max="10" value="0">
                            </div>
                        </div>
                        <div class="form-row-2">
                            <div class="form-group">
                                <label>Punya Kendaraan?</label>
                                <select name="own_car" class="form-select">
                                    <option value="1">Ya</option>
                                    <option value="0">Tidak</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Punya Properti?</label>
                                <select name="own_realty" class="form-select">
                                    <option value="1">Ya</option>
                                    <option value="0">Tidak</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    
                    <div class="form-step" id="step3" style="display:none">
                        <h3><i class="fa fa-coins"></i> Data Keuangan</h3>
                        <div class="form-row-2">
                            <div class="form-group">
                                <label>Pendapatan Bulanan (Rp)</label>
                                <input type="number" name="monthly_income" class="form-input" placeholder="7000000" oninput="calcDebt()">
                            </div>
                            <div class="form-group">
                                <label>Pengeluaran Bulanan (Rp)</label>
                                <input type="number" name="monthly_expense" class="form-input" placeholder="3000000" oninput="calcDebt()">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Rasio Utang (%) <span id="debtRatioDisplay" class="badge-info">0%</span></label>
                            <input type="number" name="debt_ratio" id="debt_ratio" class="form-input" placeholder="35" readonly>
                        </div>
                        <div class="form-group">
                            <label>Riwayat Kredit</label>
                            <select name="credit_history" class="form-select">
                                <option value="Baik">Baik</option>
                                <option value="Cukup">Cukup</option>
                                <option value="Buruk">Buruk</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Jumlah Pinjaman yang Diminta (Rp)</label>
                            <input type="number" name="loan_amount" class="form-input" placeholder="15000000">
                        </div>
                    </div>

                    
                    <div class="form-step" id="step4" style="display:none">
                        <h3><i class="fa fa-check-circle"></i> Review & Kirim</h3>
                        <p>Pilih kartu kredit dan tinjau data Anda sebelum mengirim.</p>
                        
                        <div class="card-options">
                            <label class="card-option-item">
                                <input type="radio" name="card_type" value="Blue Everyday Card" checked onchange="updateCardPreview(this.value)">
                                <div class="card-opt-content">
                                    <div class="mini-card everyday-card" style="width:120px;height:70px">
                                        <div class="mc-logo" style="font-size:8px">BlueBank</div>
                                        <div class="mc-brand" style="font-size:8px">VISA</div>
                                    </div>
                                    <h5>Blue Everyday Card</h5>
                                    <p>Limit: Rp 10 Juta</p>
                                </div>
                            </label>
                            <label class="card-option-item">
                                <input type="radio" name="card_type" value="Blue Premier Card" onchange="updateCardPreview(this.value)">
                                <div class="card-opt-content">
                                    <div class="mini-card premier-card" style="width:120px;height:70px">
                                        <div class="mc-logo" style="font-size:8px">BlueBank</div>
                                        <div class="mc-brand" style="font-size:8px">MC</div>
                                    </div>
                                    <h5>Blue Premier Card</h5>
                                    <p>Limit: Rp 50 Juta</p>
                                </div>
                            </label>
                            <label class="card-option-item">
                                <input type="radio" name="card_type" value="Blue Infinite Card" onchange="updateCardPreview(this.value)">
                                <div class="card-opt-content">
                                    <div class="mini-card infinite-card" style="width:120px;height:70px">
                                        <div class="mc-logo" style="font-size:8px">BlueBank</div>
                                        <div class="mc-brand" style="font-size:8px">MC</div>
                                    </div>
                                    <h5>Blue Infinite Card</h5>
                                    <p>Limit: Rp 200 Juta</p>
                                </div>
                            </label>
                        </div>

                        <div class="review-summary">
                            <h4>Ringkasan Data</h4>
                            <div class="review-grid">
                                <div><span>Nama:</span> <strong id="rev-name">-</strong></div>
                                <div><span>No. KTP:</span> <strong id="rev-ktp">-</strong></div>
                                <div><span>Pekerjaan:</span> <strong id="rev-job">-</strong></div>
                                <div><span>Pendapatan:</span> <strong id="rev-income">-</strong></div>
                                <div><span>Riwayat Kredit:</span> <strong id="rev-credit">-</strong></div>
                                <div><span>Rasio Utang:</span> <strong id="rev-debt">-</strong></div>
                            </div>
                        </div>
                    </div>

                    
                    <div class="form-nav-btns">
                        <button type="button" id="btnBack" onclick="prevStep()" style="display:none" class="btn-outline">← Kembali</button>
                        <button type="button" id="btnNext" onclick="nextStep()" class="btn-primary">Lanjutkan →</button>
                        <button type="submit" id="btnSubmit" style="display:none" class="btn-primary">Kirim Pengajuan →</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
let currentStep = 1;
const totalSteps = 4;

function goStep(n) {
    document.querySelectorAll('.form-step').forEach(s => s.style.display = 'none');
    document.getElementById('step' + n).style.display = 'block';
    document.querySelectorAll('.step').forEach((s, i) => {
        s.classList.toggle('active', i + 1 === n);
        s.classList.toggle('done', i + 1 < n);
    });
    document.querySelectorAll('.step-nav-item').forEach((s, i) => {
        s.classList.toggle('active', i + 1 === n);
    });
    currentStep = n;
    document.getElementById('btnBack').style.display = n > 1 ? 'inline-flex' : 'none';
    document.getElementById('btnNext').style.display = n < totalSteps ? 'inline-flex' : 'none';
    document.getElementById('btnSubmit').style.display = n === totalSteps ? 'inline-flex' : 'none';
    if (n === 4) updateReview();
}

function nextStep() { if (currentStep < totalSteps) goStep(currentStep + 1); }
function prevStep() { if (currentStep > 1) goStep(currentStep - 1); }

function calcDebt() {
    const inc = parseFloat(document.querySelector('[name=monthly_income]').value) || 0;
    const exp = parseFloat(document.querySelector('[name=monthly_expense]').value) || 0;
    const ratio = inc > 0 ? Math.round((exp / inc) * 100) : 0;
    document.getElementById('debt_ratio').value = ratio;
    document.getElementById('debtRatioDisplay').textContent = ratio + '%';
    document.getElementById('debtRatioDisplay').className = 'badge-info ' + (ratio > 60 ? 'badge-danger' : ratio > 40 ? 'badge-warn' : 'badge-ok');
}

function updateReview() {
    const g = (n) => document.querySelector('[name=' + n + ']')?.value || '-';
    document.getElementById('rev-name').textContent = g('full_name');
    document.getElementById('rev-ktp').textContent = g('ktp_number');
    document.getElementById('rev-job').textContent = g('occupation_type');
    const inc = parseFloat(g('monthly_income'));
    document.getElementById('rev-income').textContent = inc ? 'Rp ' + inc.toLocaleString('id-ID') : '-';
    document.getElementById('rev-credit').textContent = g('credit_history');
    document.getElementById('rev-debt').textContent = g('debt_ratio') + '%';
}

function updateCardPreview(val) {
    const card = document.getElementById('previewCard');
    card.className = 'mini-card ' + (val.includes('Premier') ? 'premier-card' : val.includes('Infinite') ? 'infinite-card' : 'everyday-card');
}
</script>
