<div class="dashboard-header" style="margin-bottom: 24px;">
    <h1 style="color: #0f172a; margin-bottom: 8px;">Model & Evaluasi</h1>
    <p style="color: #64748b;">Performa model Decision Support System (DSS).</p>
</div>

<div class="dashboard-grid">
    <div class="stat-card glass-card">
        <div class="stat-info" style="width:100%; text-align:center;">
            <div class="stat-name">Accuracy</div>
            <div class="stat-val" style="color:#22c55e;">86.7%</div>
        </div>
    </div>
    <div class="stat-card glass-card">
        <div class="stat-info" style="width:100%; text-align:center;">
            <div class="stat-name">Precision</div>
            <div class="stat-val" style="color:#3b82f6;">84.2%</div>
        </div>
    </div>
    <div class="stat-card glass-card">
        <div class="stat-info" style="width:100%; text-align:center;">
            <div class="stat-name">Recall</div>
            <div class="stat-val" style="color:#8b5cf6;">88.1%</div>
        </div>
    </div>
    <div class="stat-card glass-card">
        <div class="stat-info" style="width:100%; text-align:center;">
            <div class="stat-name">F1-Score</div>
            <div class="stat-val" style="color:#f59e0b;">86.1%</div>
        </div>
    </div>
</div>

<div class="dashboard-grid" style="grid-template-columns: 1fr 1fr;">
    <div class="chart-card glass-card">
        <div class="chart-header">
            <h3>Aturan Keputusan (Rules)</h3>
        </div>
        <div style="background:#1e293b; color:#f8fafc; padding:20px; border-radius:12px; font-family:monospace; line-height:1.6; font-size:13px; overflow-x:auto;">
            <p>1. <strong>Base Score</strong> = 50 (semua applicant)</p>
            <p>2. <strong>IF</strong> AMT_INCOME_TOTAL &gt; 10.000.000 <strong>THEN</strong> Score += 20</p>
            <p>3. <strong>IF</strong> CNT_FAM_MEMBERS &lt;= 2 <strong>THEN</strong> Score += 10</p>
            <p>4. <strong>IF</strong> Customer == Bad Customer (macet) <strong>THEN</strong> Score -= 40</p>
            <p>5. <strong>Clamp:</strong> Score = max(20, min(80, Score))</p>
            <br>
            <p style="color:#34d399;"># Status Penentuan (Skala 20–80)</p>
            <p><strong>IF</strong> Score &gt;= 50 <strong>THEN</strong> Status = 'Disetujui'</p>
            <p style="color:#f87171;"><strong>ELSE</strong> Status = 'Ditolak'</p>
        </div>
    </div>

    <div class="chart-card glass-card">
        <div class="chart-header">
            <h3>Evaluasi Rata-rata Income per Tipe (Dataset)</h3>
        </div>
        <div class="data-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Tipe Pekerjaan</th>
                        <th>Rata-rata Pendapatan</th>
                        <th>Total Data</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($incomeStats)): ?>
                        <?php foreach($incomeStats as $stat): ?>
                        <tr>
                            <td><?= $stat['name_income_type'] ?></td>
                            <td>Rp <?= number_format($stat['avg_income'] ?? 0) ?></td>
                            <td><?= number_format($stat['count'] ?? 0) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" style="text-align:center;">Dataset kosong</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
