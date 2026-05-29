<div class="dashboard-header" style="margin-bottom: 24px; display:flex; justify-content:space-between; align-items:center;">
    <div>
        <h1 style="color: #0f172a; margin-bottom: 8px;">Laporan & Export</h1>
        <p style="color: #64748b;">Unduh rekapitulasi data aplikasi dan nasabah.</p>
    </div>
    <div>
        <button type="button" class="btn-primary" onclick="window.print()"><i class="fa fa-print"></i> Cetak PDF</button>
    </div>
</div>

<div class="dashboard-grid" style="grid-template-columns: 1fr 1fr;">
    <div class="chart-card glass-card" style="text-align:center; padding:40px;">
        <div style="width:80px; height:80px; background:#eff6ff; color:#3b82f6; border-radius:50%; font-size:32px; display:flex; align-items:center; justify-content:center; margin:0 auto 20px;">
            <i class="fa fa-file-excel"></i>
        </div>
        <h3 style="margin-bottom:10px;">Laporan Aplikasi Bulanan</h3>
        <p style="color:#64748b; margin-bottom:20px; font-size:14px;">Unduh semua data aplikasi bulan ini dalam format Excel.</p>
        <form action="<?= BASE_URL ?>/admin/export/download" method="POST" style="display:inline-block;">
            <input type="hidden" name="export_type" value="applications">
            <input type="hidden" name="export_format" value="xls">
            <button type="submit" class="btn-primary" style="background:#16a34a;">Unduh Excel</button>
        </form>
    </div>

    <div class="chart-card glass-card" style="text-align:center; padding:40px;">
        <div style="width:80px; height:80px; background:#eff6ff; color:#3b82f6; border-radius:50%; font-size:32px; display:flex; align-items:center; justify-content:center; margin:0 auto 20px;">
            <i class="fa fa-file-csv"></i>
        </div>
        <h3 style="margin-bottom:10px;">Laporan Aplikasi Bulanan</h3>
        <p style="color:#64748b; margin-bottom:20px; font-size:14px;">Unduh semua data aplikasi bulan ini dalam format CSV.</p>
        <form action="<?= BASE_URL ?>/admin/export/download" method="POST" style="display:inline-block;">
            <input type="hidden" name="export_type" value="applications">
            <input type="hidden" name="export_format" value="csv">
            <button type="submit" class="btn-primary" style="background:#16a34a;">Unduh CSV</button>
        </form>
    </div>
</div>
