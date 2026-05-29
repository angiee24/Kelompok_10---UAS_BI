<div class="dashboard-header" style="margin-bottom: 24px;">
    <h1 style="color: #0f172a; margin-bottom: 8px;">Simulasi What-If (Admin)</h1>
    <p style="color: #64748b;">Simulasikan parameter aplikasi nasabah untuk melihat efek langsung pada sistem DSS.</p>
</div>

<div class="dashboard-grid" style="grid-template-columns: 1fr 1fr;">
    <div class="chart-card glass-card">
        <div class="chart-header">
            <h3>Input Parameter Simulasi</h3>
        </div>
        <form id="adminSimulasiForm" style="display:flex; flex-direction:column; gap:16px;">
            <div>
                <label style="font-size:13px; font-weight:600;">Pendapatan Bulanan (Rp)</label>
                <input type="number" name="income" class="form-input" value="10000000" style="width:100%; padding:10px; border:1px solid #e2e8f0; border-radius:6px;">
            </div>
            <div>
                <label style="font-size:13px; font-weight:600;">Pengeluaran Bulanan (Rp)</label>
                <input type="number" name="expense" class="form-input" value="4000000" style="width:100%; padding:10px; border:1px solid #e2e8f0; border-radius:6px;">
            </div>
            <div>
                <label style="font-size:13px; font-weight:600;">Riwayat Kredit</label>
                <select name="credit_history" style="width:100%; padding:10px; border:1px solid #e2e8f0; border-radius:6px;">
                    <option value="Baik">Baik</option>
                    <option value="Cukup">Cukup</option>
                    <option value="Buruk">Buruk</option>
                </select>
            </div>
            <div>
                <label style="font-size:13px; font-weight:600;">Dataset Status (ETL Map)</label>
                <select name="dataset_status" style="width:100%; padding:10px; border:1px solid #e2e8f0; border-radius:6px;">
                    <option value="">-- Tidak ada data histori --</option>
                    <option value="C">Status C (Lunas)</option>
                    <option value="0">Status 0 (Telat 1-29 Hari)</option>
                    <option value="4">Status 4 (Telat 120+ Hari)</option>
                </select>
            </div>
            <button type="button" class="btn-primary" onclick="adminHitungSimulasi()">Hitung Simulasi</button>
        </form>
    </div>
    
    <div class="chart-card glass-card" style="text-align:center;">
        <div class="chart-header">
            <h3>Hasil DSS</h3>
        </div>
        <div style="margin-top: 40px;">
            <h1 id="simResultScore" style="font-size: 64px; color: #2563eb; margin:0;">0</h1>
            <p id="simResultLabel" style="font-size: 18px; font-weight: 600; color: #64748b;">-</p>
        </div>
    </div>
</div>

<script>
function adminHitungSimulasi() {
    const formData = new FormData(document.getElementById('adminSimulasiForm'));
    fetch('<?= BASE_URL ?>/simulasi/hitung', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById('simResultScore').innerText = data.score;
        document.getElementById('simResultLabel').innerText = data.label;
    });
}
</script>
