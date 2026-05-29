<?php
 

/** @var array $app */
/** @var string $label */

if (!isset($app)) {
    die('Data aplikasi tidak ditemukan');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pengajuan Kredit</title>

    
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
        }

        body{
            background:#f5f7fb;
            color:#222;
        }

        .container{
            width:100%;
            max-width:1200px;
            margin:auto;
            padding:20px;
        }

        .hasil-layout{
            display:flex;
            gap:20px;
        }

        .hasil-sidebar{
            width:240px;
            background:#0d47a1;
            min-height:100vh;
            border-radius:20px;
            padding:20px;
            display:flex;
            flex-direction:column;
        }

        .hasil-nav{
            display:flex;
            flex-direction:column;
            gap:10px;
        }

        .hasil-nav-item{
            text-decoration:none;
            color:white;
            padding:14px;
            border-radius:12px;
            transition:0.3s;
        }

        .hasil-nav-item:hover{
            background:rgba(255,255,255,0.1);
        }

        .hasil-nav-item.active{
            background:#1565c0;
        }

        .hasil-content{
            flex:1;
        }

        .hasil-content h2{
            margin-bottom:10px;
            color:#0d47a1;
        }

        .hasil-appnum{
            margin-bottom:20px;
            color:#666;
        }

        .hasil-grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:20px;
            margin-bottom:20px;
        }

        .card,
        .status-card,
        .score-card{
            background:white;
            border-radius:20px;
            padding:25px;
            box-shadow:0 2px 10px rgba(0,0,0,0.05);
        }

        .status-approved{
            border-left:8px solid #4caf50;
        }

        .status-rejected{
            border-left:8px solid #f44336;
        }

        .status-icon{
            width:70px;
            height:70px;
            border-radius:50%;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:28px;
            margin-bottom:15px;
        }

        .approved{
            background:#e8f5e9;
            color:#4caf50;
        }

        .rejected{
            background:#ffebee;
            color:#f44336;
        }

        .status-text{
            margin-bottom:10px;
        }

        .btn-outline,
        .btn-primary{
            display:inline-block;
            text-decoration:none;
            border:none;
            cursor:pointer;
            padding:12px 20px;
            border-radius:10px;
            margin-top:15px;
            font-size:14px;
        }

        .btn-outline{
            border:1px solid #1565c0;
            color:#1565c0;
            background:white;
        }

        .btn-primary{
            background:#1565c0;
            color:white;
        }

        .btn-sm{
            padding:10px 16px;
            font-size:13px;
        }

        .score-card{
            text-align:center;
        }

        .gauge-mini-container{
            position:relative;
            width:200px;
            margin:auto;
        }

        .gauge-score-mini{
            position:absolute;
            top:50%;
            left:50%;
            transform:translate(-50%, -20%);
            font-size:34px;
            font-weight:bold;
            color:#1565c0;
        }

        .gauge-label-mini{
            margin-top:10px;
            font-weight:bold;
            color:#4caf50;
        }

        .gauge-range-mini{
            display:flex;
            justify-content:space-between;
            margin-top:10px;
            color:#777;
        }

        .hasil-bottom-grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:20px;
            margin-bottom:20px;
        }

        .faktor-item{
            display:flex;
            align-items:center;
            gap:10px;
            margin-bottom:15px;
        }

        .faktor-name{
            width:140px;
            font-size:14px;
        }

        .faktor-bar-wrap{
            flex:1;
            background:#eee;
            height:10px;
            border-radius:20px;
            overflow:hidden;
        }

        .faktor-bar{
            height:100%;
            border-radius:20px;
        }

        .faktor-pct{
            width:50px;
            text-align:right;
            font-size:13px;
        }

        .rekomendasi-list{
            list-style:none;
            display:flex;
            flex-direction:column;
            gap:12px;
        }

        .hasil-actions{
            display:flex;
            gap:15px;
        }

        @media(max-width:900px){
            .hasil-layout{
                flex-direction:column;
            }

            .hasil-sidebar{
                width:100%;
                min-height:auto;
            }

            .hasil-grid,
            .hasil-bottom-grid{
                grid-template-columns:1fr;
            }
        }
    </style>
</head>
<body>

<div class="hasil-page">
    <div class="container">

        <div class="hasil-layout">

            
            <div class="hasil-sidebar">

                <nav class="hasil-nav">

                    <a href="#" class="hasil-nav-item">
                        <i class="fa fa-home"></i>
                        Dashboard
                    </a>

                    <a href="#" class="hasil-nav-item active">
                        <i class="fa fa-chart-bar"></i>
                        Hasil & Insight
                    </a>

                    <a href="#" class="hasil-nav-item">
                        <i class="fa fa-history"></i>
                        Riwayat Pengajuan
                    </a>

                    <a href="#" class="hasil-nav-item">
                        <i class="fa fa-user"></i>
                        Profil Saya
                    </a>

                    <a href="#" class="hasil-nav-item">
                        <i class="fa fa-cog"></i>
                        Pengaturan
                    </a>

                    <a href="#" class="hasil-nav-item">
                        <i class="fa fa-question-circle"></i>
                        Bantuan
                    </a>

                </nav>

                <a href="#"
                   class="hasil-nav-item"
                   style="margin-top:auto;color:#ddd">
                    <i class="fa fa-sign-out-alt"></i>
                    Keluar
                </a>

            </div>

            
            <div class="hasil-content">

                <h2>Hasil Pengajuan Anda</h2>

                <p class="hasil-appnum">
                    Pengajuan #<?= $app['app_number'] ?>
                </p>

                
                <div class="hasil-grid">

                    
                    <div class="status-card <?= $app['status'] === 'Disetujui'
                        ? 'status-approved'
                        : 'status-rejected' ?>">

                        <?php if ($app['status'] === 'Disetujui'): ?>

                            <div class="status-icon approved">
                                <i class="fa fa-check"></i>
                            </div>

                            <h3 class="status-text">
                                DISETUJUI! 🎉
                            </h3>

                            <p>
                                Selamat! Pengajuan kartu kredit Anda telah disetujui.
                            </p>

                        <?php else: ?>

                            <div class="status-icon rejected">
                                <i class="fa fa-times"></i>
                            </div>

                            <h3 class="status-text">
                                DITOLAK
                            </h3>

                            <p>
                                Maaf, pengajuan belum bisa disetujui saat ini.
                            </p>

                        <?php endif; ?>

                        <a href="#" class="btn-outline btn-sm">
                            Lihat Detail Pengajuan
                        </a>

                    </div>

                    
                    <div class="score-card">

                        <h4>Skor Kelayakan Anda</h4>

                        <div class="gauge-mini-container">

                            <canvas id="gaugeChart"
                                    width="200"
                                    height="120"></canvas>

                            <div class="gauge-score-mini">
                                <?= $app['credit_score'] ?>
                            </div>

                            <div class="gauge-label-mini">
                                <?= $label ?>
                            </div>

                        </div>

                        <div class="gauge-range-mini">
                            <span>300</span>
                            <span>900</span>
                        </div>

                    </div>

                </div>

                
                <div class="hasil-bottom-grid">

                    
                    <div class="card">

                        <h4 style="margin-bottom:20px">
                            Faktor yang Mempengaruhi Skor
                        </h4>

                        <?php

                        $income = $app['monthly_income'];

                        $factors = [
                            'Riwayat Kredit' =>
                                $app['credit_history'] === 'Baik'
                                    ? 80
                                    : (
                                        $app['credit_history'] === 'Cukup'
                                            ? 55
                                            : 20
                                    ),

                            'Pendapatan' =>
                                min(100, round(($income / 15000000) * 100)),

                            'Lama Bekerja' =>
                                min(100, $app['years_employed'] * 15),

                            'Rasio Utang' =>
                                max(0, 100 - $app['debt_ratio']),
                        ];

                        foreach ($factors as $name => $val):

                            $color =
                                $val >= 70
                                    ? '#4caf50'
                                    : (
                                        $val >= 40
                                            ? '#ff9800'
                                            : '#f44336'
                                    );
                        ?>

                            <div class="faktor-item">

                                <div class="faktor-name">
                                    <?= $name ?>
                                </div>

                                <div class="faktor-bar-wrap">
                                    <div class="faktor-bar"
                                         style="width:<?= $val ?>%;
                                                background:<?= $color ?>">
                                    </div>
                                </div>

                                <div class="faktor-pct">
                                    <?= $val ?>%
                                </div>

                            </div>

                        <?php endforeach; ?>

                    </div>

                    
                    <div class="card">

                        <h4 style="margin-bottom:20px">
                            Rekomendasi untuk Anda
                        </h4>

                        <ul class="rekomendasi-list">

                            <li>
                                <i class="fa fa-check-circle"
                                   style="color:#4caf50"></i>

                                Pertahankan riwayat pembayaran yang baik
                            </li>

                            <li>
                                <i class="fa fa-check-circle"
                                   style="color:#4caf50"></i>

                                Jaga rasio utang di bawah 30%
                            </li>

                            <li>
                                <i class="fa fa-arrow-up"
                                   style="color:#1565c0"></i>

                                Tingkatkan pendapatan untuk limit lebih tinggi
                            </li>

                        </ul>

                        <a href="#" class="btn-outline btn-sm">
                            Lihat Tips Lengkap
                        </a>

                    </div>

                </div>

                
                <div class="hasil-actions">

                    <button onclick="window.print()"
                            class="btn-outline">

                        <i class="fa fa-download"></i>
                        Unduh Hasil (PDF)

                    </button>

                    <a href="#" class="btn-primary">
                        Ajukan Sekarang Lagi!
                    </a>

                </div>

            </div>
        </div>
    </div>
</div>

<script>

window.addEventListener('load', function() {

    const ctx =
        document.getElementById('gaugeChart')
        .getContext('2d');

    new Chart(ctx, {

        type: 'doughnut',

        data: {
            datasets: [{
                data:[20,20,20,20,20],
                backgroundColor:[
                    '#f44336',
                    '#ff9800',
                    '#ffeb3b',
                    '#8bc34a',
                    '#4caf50'
                ],
                borderWidth:0,
                circumference:180,
                rotation:270
            }]
        },

        options:{
            responsive:false,
            cutout:'70%',
            plugins:{
                legend:{display:false},
                tooltip:{enabled:false}
            }
        }

    });

});

</script>

</body>
</html>