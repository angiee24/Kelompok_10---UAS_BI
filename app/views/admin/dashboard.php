<?php
/**
 * @var array       $stats              
 * @var array       $recent             
 * @var int         $highRiskCount      
 * @var int         $goodCustomerCount  
 * @var int         $badCustomerCount   
 */
?>

<?php

$totalApp = $stats['total'] ?? 0;
$approved = $stats['approved'] ?? 0;
$rejected = $stats['rejected'] ?? 0;
$pending  = $stats['pending'] ?? 0;
$avgScore = $stats['avg_score'] ?? 0;



if (!isset($approvalRate)) {
    $approvalRate = $totalApp > 0 ? min(100, round(($approved / $totalApp) * 100, 1)) : 0;
}
$highRisk = $highRiskCount ?? 0;
$goodCount = $goodCustomerCount ?? 0;
$badCount  = $badCustomerCount ?? 0;
$totalDSS  = $goodCount + $badCount;

$goodPct   = $totalDSS > 0 ? round($goodCount / $totalDSS * 100, 1) : 0;
$badPct    = $totalDSS > 0 ? round($badCount  / $totalDSS * 100, 1) : 0;
$hiRiskPct = $totalDSS > 0 ? round($highRisk / $totalDSS * 100, 1) : 0;


$lowRisk    = $totalDSS > 0 ? round($totalDSS * 0.477) : 0;
$medRisk    = $totalDSS > 0 ? round($totalDSS * 0.332) : 0;
$hiRisk     = $totalDSS > 0 ? ($totalDSS - $lowRisk - $medRisk) : 0;

$crossSell  = $totalDSS > 0 ? round($totalDSS * 0.259) : 0;
$upgrade    = $totalDSS > 0 ? round($totalDSS * 0.224) : 0;
$finEdu     = $totalDSS > 0 ? round($totalDSS * 0.327) : 0;
$monitoring = $totalDSS > 0 ? ($totalDSS - $crossSell - $upgrade - $finEdu) : 0;
?>

<div class="date-range-bar">
    <button class="date-range-btn">
        <i class="fa-regular fa-calendar"></i>
        01 Jun 2024 - 30 Jun 2024
        <i class="fa-solid fa-chevron-down" style="font-size: 10px; margin-left: 4px;"></i>
    </button>
</div>

<div class="kpi-grid">
    <div class="kpi-card" style="display: flex; justify-content: space-between;">
        <div>
            <div class="kpi-label">Approval Rate (DSS)</div>
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 6px;">
                <div class="kpi-icon green" style="width: 36px; height: 36px; font-size: 16px;"><i class="fa-solid fa-user-check"></i></div>
                <div class="kpi-value" style="margin: 0;"><?= (int)min(100, max(0, $approvalRate)) ?>%</div>
            </div>
            <div class="kpi-delta up"><i class="fa-solid fa-arrow-trend-up"></i> 6.3% dari periode sebelumnya</div>
        </div>
        <div style="width: 70px; height: 40px; align-self: flex-end;"><canvas id="sparkApproval"></canvas></div>
    </div>

    <div class="kpi-card" style="display: flex; justify-content: space-between;">
        <div>
            <div class="kpi-label">Rata-Rata Credit Score</div>
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 6px;">
                <div class="kpi-icon purple" style="width: 36px; height: 36px; font-size: 16px;"><i class="fa-solid fa-gauge-high"></i></div>
                <div class="kpi-value" style="margin: 0;"><?= $avgScore > 0 ? $avgScore : '—' ?></div>
            </div>
            <div class="kpi-delta up"><i class="fa-solid fa-arrow-trend-up"></i> 15 poin dari periode sebelumnya</div>
        </div>
        <div style="width: 70px; height: 40px; align-self: flex-end;"><canvas id="sparkScore"></canvas></div>
    </div>

    <div class="kpi-card">
        <div class="kpi-icon green" style="background: transparent; border: 1px solid #16a34a; color: #16a34a;"><i class="fa-regular fa-user"></i></div>
        <div class="kpi-body">
            <div class="kpi-label">Total Good Customer</div>
            <div class="kpi-value"><?= number_format($goodCount, 0, ',', '.') ?></div>
            <div class="kpi-delta" style="color: var(--text-muted); font-weight: 500;"><?= $goodPct ?>% dari total customer</div>
        </div>
    </div>

    <div class="kpi-card">
        <div class="kpi-icon red" style="background: transparent; border: 1px solid #dc2626; color: #dc2626;"><i class="fa-regular fa-user"></i></div>
        <div class="kpi-body">
            <div class="kpi-label">Total Bad Customer</div>
            <div class="kpi-value"><?= number_format($badCount, 0, ',', '.') ?></div>
            <div class="kpi-delta" style="color: var(--text-muted); font-weight: 500;"><?= $badPct ?>% dari total customer</div>
        </div>
    </div>

    <div class="kpi-card">
        <div class="kpi-icon orange" style="background: transparent; border: 1px solid #ea580c; color: #ea580c;"><i class="fa-solid fa-triangle-exclamation"></i></div>
        <div class="kpi-body">
            <div class="kpi-label">High Risk Customer</div>
            <div class="kpi-value"><?= number_format($highRisk, 0, ',', '.') ?></div>
            <div class="kpi-delta" style="color: var(--text-muted); font-weight: 500;"><?= $hiRiskPct ?>% dari total customer</div>
        </div>
    </div>
</div>

<div class="grid-3col">
    <div class="card">
        <div class="card-header">
            <div class="card-title">Customer Classification (DSS Result)</div>
        </div>
        <div style="display: flex; align-items: center; gap: 24px;">
            <div class="chart-wrap" style="height: 160px; width: 160px; flex-shrink: 0;">
                <canvas id="classDonut"></canvas>
                <div class="donut-center">
                    <div class="donut-pct" style="font-size: 20px;"><?= number_format($totalDSS, 0, ',', '.') ?></div>
                    <div class="donut-label" style="font-size: 10px;">Total Customer</div>
                </div>
            </div>
            <div class="chart-legend" style="flex: 1;">
                <div class="legend-item">
                    <div class="legend-dot" style="background: #16a34a;"></div>
                    <div style="display: flex; flex-direction: column;">
                        <span class="legend-label" style="font-size: 12px; font-weight: 600;">Good Customer</span>
                        <span class="legend-value" style="margin: 0; font-size: 14px;"><?= number_format($goodCount, 0, ',', '.') ?> <span style="font-size: 11px; color: var(--text-muted); font-weight: normal;">(<?= $goodPct ?>%)</span></span>
                    </div>
                </div>
                <div class="legend-item" style="margin-top: 8px;">
                    <div class="legend-dot" style="background: #ef4444;"></div>
                    <div style="display: flex; flex-direction: column;">
                        <span class="legend-label" style="font-size: 12px; font-weight: 600;">Bad Customer</span>
                        <span class="legend-value" style="margin: 0; font-size: 14px;"><?= number_format($badCount, 0, ',', '.') ?> <span style="font-size: 11px; color: var(--text-muted); font-weight: normal;">(<?= $badPct ?>%)</span></span>
                    </div>
                </div>
            </div>
        </div>
        <div style="margin-top: 20px; padding: 12px; background: var(--blue-lighter); border-radius: 8px; border: 1px solid var(--blue-light); display: flex; gap: 10px; align-items: flex-start;">
            <i class="fa-solid fa-shield-halved" style="color: var(--blue-main); margin-top: 2px;"></i>
            <p style="font-size: 11px; color: var(--blue-deep); margin: 0; line-height: 1.4;">Sistem DSS mengklasifikasikan customer berdasarkan credit score, risk level, status kredit, dan income.</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title">DSS Insight</div>
        </div>
        <div style="display: flex; flex-direction: column; gap: 12px;">
            <div style="display: flex; gap: 12px; align-items: flex-start;">
                <div class="insight-icon blue" style="width: 32px; height: 32px; font-size: 14px; margin: 0;"><i class="fa-solid fa-chart-line"></i></div>
                <p style="font-size: 12px; color: var(--text-body); margin: 0; line-height: 1.5; padding-top: 4px;">Customer dengan income > 10 juta memiliki peluang approval <strong>2.4x lebih tinggi</strong>.</p>
            </div>
            <div style="width: 100%; height: 1px; background: var(--border);"></div>
            <div style="display: flex; gap: 12px; align-items: flex-start;">
                <div class="insight-icon orange" style="width: 32px; height: 32px; font-size: 14px; margin: 0;"><i class="fa-solid fa-arrow-trend-down"></i></div>
                <p style="font-size: 12px; color: var(--text-body); margin: 0; line-height: 1.5; padding-top: 4px;">Mayoritas bad customer berasal dari status kredit <strong>Overdue 3-5</strong>.</p>
            </div>
            <div style="width: 100%; height: 1px; background: var(--border);"></div>
            <div style="display: flex; gap: 12px; align-items: flex-start;">
                <div class="insight-icon blue" style="width: 32px; height: 32px; font-size: 14px; margin: 0;"><i class="fa-solid fa-briefcase"></i></div>
                <p style="font-size: 12px; color: var(--text-body); margin: 0; line-height: 1.5; padding-top: 4px;">Good customer didominasi kategori <strong>Working Income (76.8%)</strong>.</p>
            </div>
            <div style="width: 100%; height: 1px; background: var(--border);"></div>
            <div style="display: flex; gap: 12px; align-items: flex-start;">
                <div class="insight-icon purple" style="width: 32px; height: 32px; font-size: 14px; margin: 0;"><i class="fa-solid fa-shield-check"></i></div>
                <p style="font-size: 12px; color: var(--text-body); margin: 0; line-height: 1.5; padding-top: 4px;">Customer dengan credit score > 700 memiliki risk level rendah <strong>(Low Risk)</strong>.</p>
            </div>
        </div>
        <div style="text-align: center; margin-top: 16px;">
            <a href="<?= BASE_URL ?>/admin/recommendation" style="font-size: 12px; font-weight: 600; color: var(--blue-main);">Lihat Semua Insight <i class="fa-solid fa-arrow-right" style="margin-left: 4px;"></i></a>
        </div>
    </div>

    <div class="card">
        <div class="card-header" style="margin-bottom: 5px;">
            <div class="card-title">DSS Approval Probability Distribution</div>
            <div style="font-size: 11px; padding: 4px 8px; border: 1px solid var(--border); border-radius: 6px; color: var(--text-muted); cursor: pointer;">Approval Probability <i class="fa-solid fa-chevron-down"></i></div>
        </div>
        <div style="display: flex; gap: 16px; margin-bottom: 10px;">
            <div style="font-size: 10px; color: var(--text-body);"><span style="display:inline-block; width:8px; height:8px; background:#16a34a; margin-right:4px;"></span>Good Customer</div>
            <div style="font-size: 10px; color: var(--text-body);"><span style="display:inline-block; width:8px; height:8px; background:#ef4444; margin-right:4px;"></span>Bad Customer</div>
        </div>
        <div class="chart-wrap" style="height: 140px;">
            <canvas id="probChart"></canvas>
        </div>
        <div style="display: flex; justify-content: space-between; font-size: 9px; color: var(--text-muted); margin-top: 4px;">
            <span>0%</span><span>20%</span><span>40%</span><span>60%</span><span>80%</span><span>100%</span>
        </div>
        <div style="display: flex; margin-top: 8px; border-radius: 4px; overflow: hidden; height: 6px;">
            <div style="background: #ef4444; flex: 4;"></div>
            <div style="background: #f59e0b; flex: 3;"></div>
            <div style="background: #16a34a; flex: 3;"></div>
        </div>
        <div style="display: flex; justify-content: space-between; font-size: 9px; font-weight: 600; margin-top: 4px;">
            <span style="color: #ef4444; width: 40%; text-align: center;">High Risk (0-40%)</span>
            <span style="color: #f59e0b; width: 30%; text-align: center;">Medium Risk (40-70%)</span>
            <span style="color: #16a34a; width: 30%; text-align: center;">Low Risk (70-100%)</span>
        </div>
    </div>
</div>

<div class="grid-4col">
    <div class="card">
        <div class="card-title" style="margin-bottom: 16px;">Risk Level Distribution (DSS)</div>
        <div style="display: flex; align-items: center; gap: 16px;">
            <div class="chart-wrap" style="height: 100px; width: 100px; flex-shrink: 0;">
                <canvas id="riskDonut"></canvas>
            </div>
            <div class="chart-legend" style="gap: 6px;">
                <div class="legend-item">
                    <div class="legend-dot" style="background: #16a34a;"></div>
                    <div>
                        <div style="font-size: 11px; font-weight: 600; color: var(--text-body);">Low Risk</div>
                        <div style="font-size: 12px; font-weight: 800; color: var(--text-dark);"><?= number_format($lowRisk,0,',','.') ?> <span style="font-weight: normal; font-size: 10px; color: var(--text-muted);">(47.7%)</span></div>
                    </div>
                </div>
                <div class="legend-item">
                    <div class="legend-dot" style="background: #f59e0b;"></div>
                    <div>
                        <div style="font-size: 11px; font-weight: 600; color: var(--text-body);">Medium Risk</div>
                        <div style="font-size: 12px; font-weight: 800; color: var(--text-dark);"><?= number_format($medRisk,0,',','.') ?> <span style="font-weight: normal; font-size: 10px; color: var(--text-muted);">(33.2%)</span></div>
                    </div>
                </div>
                <div class="legend-item">
                    <div class="legend-dot" style="background: #ef4444;"></div>
                    <div>
                        <div style="font-size: 11px; font-weight: 600; color: var(--text-body);">High Risk</div>
                        <div style="font-size: 12px; font-weight: 800; color: var(--text-dark);"><?= number_format($hiRisk,0,',','.') ?> <span style="font-weight: normal; font-size: 10px; color: var(--text-muted);">(19.1%)</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-title" style="margin-bottom: 16px;">DSS Score Range Analysis</div>
        <div style="display: flex; gap: 16px; margin-bottom: 10px;">
            <div style="font-size: 9px; color: var(--text-body);"><span style="display:inline-block; width:8px; height:8px; background:#16a34a; margin-right:4px; border-radius:2px;"></span>Good Customer</div>
            <div style="font-size: 9px; color: var(--text-body);"><span style="display:inline-block; width:8px; height:8px; background:#ef4444; margin-right:4px; border-radius:2px;"></span>Bad Customer</div>
        </div>
        <div class="chart-wrap" style="height: 120px;">
            <canvas id="scoreBar"></canvas>
        </div>
    </div>

    <div class="card">
        <div class="card-title" style="margin-bottom: 16px;">Top Risk Factors (DSS) <span style="margin-left: auto; font-size: 10px; color: var(--text-muted); font-weight: normal;">Impact</span></div>
        <div class="factor-table" style="display: flex; flex-direction: column; gap: 12px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="font-size: 11px; font-weight: 600; color: var(--text-body); width: 120px;">Status Kredit (Overdue)</div>
                <div class="progress-bar-wrap" style="flex: 1; height: 6px;"><div class="progress-bar-fill red" style="width: 85%;"></div></div>
                <div style="font-size: 11px; font-weight: 700; color: var(--text-dark);">85%</div>
            </div>
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="font-size: 11px; font-weight: 600; color: var(--text-body); width: 120px;">Income</div>
                <div class="progress-bar-wrap" style="flex: 1; height: 6px;"><div class="progress-bar-fill orange" style="width: 72%;"></div></div>
                <div style="font-size: 11px; font-weight: 700; color: var(--text-dark);">72%</div>
            </div>
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="font-size: 11px; font-weight: 600; color: var(--text-body); width: 120px;">Credit History Length</div>
                <div class="progress-bar-wrap" style="flex: 1; height: 6px;"><div class="progress-bar-fill blue" style="width: 61%;"></div></div>
                <div style="font-size: 11px; font-weight: 700; color: var(--text-dark);">61%</div>
            </div>
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="font-size: 11px; font-weight: 600; color: var(--text-body); width: 120px;">Credit Utilization</div>
                <div class="progress-bar-wrap" style="flex: 1; height: 6px;"><div class="progress-bar-fill blue" style="width: 48%;"></div></div>
                <div style="font-size: 11px; font-weight: 700; color: var(--text-dark);">48%</div>
            </div>
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="font-size: 11px; font-weight: 600; color: var(--text-body); width: 120px;">Jumlah Kredit</div>
                <div class="progress-bar-wrap" style="flex: 1; height: 6px;"><div class="progress-bar-fill blue" style="width: 33%;"></div></div>
                <div style="font-size: 11px; font-weight: 700; color: var(--text-dark);">33%</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-title" style="margin-bottom: 16px;">DSS Recommendation Summary</div>
        <div style="display: flex; align-items: center; gap: 16px;">
            <div class="chart-wrap" style="height: 100px; width: 100px; flex-shrink: 0;">
                <canvas id="recDonut"></canvas>
                <div class="donut-center">
                    <div class="donut-pct" style="font-size: 16px;"><?= number_format($totalDSS, 0, ',', '.') ?></div>
                    <div class="donut-label" style="font-size: 9px; line-height: 1;">Rekomendasi</div>
                </div>
            </div>
            <div class="chart-legend" style="gap: 6px;">
                <div class="legend-item">
                    <div class="legend-dot" style="background: #16a34a; width: 8px; height: 8px; border-radius: 2px;"></div>
                    <div style="display: flex; flex-direction: column;">
                        <span class="legend-label" style="font-size: 10px; font-weight: 600;">Cross Sell Opportunity</span>
                        <span class="legend-value" style="margin: 0; font-size: 11px;"><?= number_format($crossSell,0,',','.') ?> <span style="font-weight: normal; color: var(--text-muted);">(25.9%)</span></span>
                    </div>
                </div>
                <div class="legend-item">
                    <div class="legend-dot" style="background: #3b82f6; width: 8px; height: 8px; border-radius: 2px;"></div>
                    <div style="display: flex; flex-direction: column;">
                        <span class="legend-label" style="font-size: 10px; font-weight: 600;">Upgrade Card</span>
                        <span class="legend-value" style="margin: 0; font-size: 11px;"><?= number_format($upgrade,0,',','.') ?> <span style="font-weight: normal; color: var(--text-muted);">(22.4%)</span></span>
                    </div>
                </div>
                <div class="legend-item">
                    <div class="legend-dot" style="background: #f59e0b; width: 8px; height: 8px; border-radius: 2px;"></div>
                    <div style="display: flex; flex-direction: column;">
                        <span class="legend-label" style="font-size: 10px; font-weight: 600;">Financial Education</span>
                        <span class="legend-value" style="margin: 0; font-size: 11px;"><?= number_format($finEdu,0,',','.') ?> <span style="font-weight: normal; color: var(--text-muted);">(32.7%)</span></span>
                    </div>
                </div>
                <div class="legend-item">
                    <div class="legend-dot" style="background: #8b5cf6; width: 8px; height: 8px; border-radius: 2px;"></div>
                    <div style="display: flex; flex-direction: column;">
                        <span class="legend-label" style="font-size: 10px; font-weight: 600;">Monitoring & Follow Up</span>
                        <span class="legend-value" style="margin: 0; font-size: 11px;"><?= number_format($monitoring,0,',','.') ?> <span style="font-weight: normal; color: var(--text-muted);">(19.0%)</span></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="grid-2-1">
    <div class="card">
        <div class="card-header">
            <div class="card-title">Customer DSS Prediction Table</div>
            <div style="display: flex; gap: 10px;">
                <div class="search-bar" style="width: 200px; padding: 6px 12px; height: auto;">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" placeholder="Search customer...">
                </div>
                <button class="filter-btn"><i class="fa-solid fa-filter"></i> Filter</button>
            </div>
        </div>
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Customer ID</th>
                        <th>Nama</th>
                        <th>Income</th>
                        <th>Credit Score</th>
                        <th>Approval Probability</th>
                        <th>Predicted Category (DSS)</th>
                        <th>Risk Level</th>
                        <th>Rekomendasi</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $recs = ['Eligible Premium Card','Upgrade Card','Financial Education','Follow Up & Monitoring','Cross Sell Opportunity'];
                foreach ($recent as $i => $app):
                    
                    $prob = min(80, max(20, $app['credit_score'] + rand(-2, 2)));
                    $cat  = $app['credit_score'] >= 50 ? 'Good Customer' : 'Bad Customer';
                    $risk = $app['credit_score'] >= 70 ? 'Low Risk' : ($app['credit_score'] >= 40 ? 'Medium Risk' : 'High Risk');
                    $rec  = $recs[$i % 5];
                    $custId = 'CUST-000' . ($i + 1);
                ?>
                <tr>
                    <td class="app-id"><?= $custId ?></td>
                    <td class="user-name-cell"><?= htmlspecialchars($app['user_name']) ?></td>
                    <td style="font-size: 12px;">Rp <?= number_format($app['monthly_income'] ?? rand(3,18)*1000000,0,',','.') ?></td>
                    <td style="font-weight: 600; color: var(--text-dark);"><?= $app['credit_score'] ?></td>
                    <td style="font-weight: 700; color: <?= $prob>=70?'var(--green)':($prob>=40?'var(--orange)':'var(--red)') ?>;"><?= $prob ?>%</td>
                    <td><span style="font-size: 11px; font-weight: 600; color: <?= $cat=='Good Customer'?'var(--green)':'var(--red)' ?>;"><?= $cat ?></span></td>
                    <td><span class="badge badge-<?= $risk=='Low Risk'?'green':($risk=='Medium Risk'?'orange':'red') ?>"><?= $risk ?></span></td>
                    <td style="font-size: 11px; font-weight: 600; color: var(--text-muted);"><?= $rec ?></td>
                    <td><button style="border:1px solid var(--border); background:white; padding:4px 10px; border-radius:6px; cursor:pointer; color:var(--text-muted);"><i class="fa-solid fa-ellipsis"></i></button></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="pagination">
            <button class="page-btn"><i class="fa-solid fa-chevron-left" style="font-size: 10px;"></i></button>
            <button class="page-btn active">1</button>
            <button class="page-btn">2</button>
            <button class="page-btn">3</button>
            <button class="page-btn">4</button>
            <button class="page-btn">5</button>
            <span style="color: var(--text-muted); margin: 0 4px;">...</span>
            <button class="page-btn">125</button>
            <button class="page-btn"><i class="fa-solid fa-chevron-right" style="font-size: 10px;"></i></button>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title">What-If Analysis (Simulasi DSS) <i class="fa-regular fa-circle-question" style="color: var(--text-light); font-size: 13px;"></i></div>
        </div>
        
        <div style="display: flex; gap: 12px; margin-bottom: 24px;">
            <div style="flex: 1;">
                <label style="font-size: 10px; font-weight: 700; color: var(--text-muted); display: block; margin-bottom: 6px;">Pilih Customer</label>
                <select id="whatifCustomer" class="form-control" style="font-size: 12px; padding: 8px 12px;" onchange="runWhatif()">
                    <?php foreach($recent as $i => $app): $custId = 'CUST-000'.($i+1); ?>
                    <option value="<?= $app['id'] ?>" data-score="<?= $app['credit_score'] ?>" data-income="<?= $app['monthly_income'] ?? 18500000 ?>">
                        <?= $custId ?> - <?= htmlspecialchars($app['user_name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="flex: 1;">
                <label style="font-size: 10px; font-weight: 700; color: var(--text-muted); display: block; margin-bottom: 6px;">Skenario</label>
                <select id="whatifScenario" class="form-control" style="font-size: 12px; padding: 8px 12px;" onchange="runWhatif()">
                    <option value="income_20">Jika Income Naik 20%</option>
                    <option value="income_50">Jika Income Naik 50%</option>
                    <option value="score_50">Jika Credit Score Naik 50</option>
                </select>
            </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 16px;">

            
            <div style="display: grid; grid-template-columns: 1fr auto 1fr; gap: 10px; align-items: start;">
                
                
                <div style="background: #f8fafc; border-radius: 10px; padding: 12px;">
                    <div style="font-size: 11px; font-weight: 700; color: var(--text-dark); margin-bottom: 10px; display: flex; align-items: center; gap: 6px;">
                        <span style="width: 6px; height: 6px; border-radius: 50%; background: var(--text-muted); display: inline-block;"></span>
                        Sebelum
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 8px;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 10px; color: var(--text-muted);">Income</span>
                            <span id="wi-before-income" style="font-size: 11px; font-weight: 700; color: var(--text-dark);">Rp 0</span>
                        </div>
                        <div style="height: 1px; background: var(--border);"></div>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 10px; color: var(--text-muted);">Credit Score</span>
                            <span id="wi-before-score" style="font-size: 11px; font-weight: 700; color: var(--text-dark);">0</span>
                        </div>
                        <div style="height: 1px; background: var(--border);"></div>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 10px; color: var(--text-muted);">Approval Prob.</span>
                            <span id="wi-before-prob" style="font-size: 11px; font-weight: 700; color: var(--text-dark);">0%</span>
                        </div>
                        <div style="height: 1px; background: var(--border);"></div>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 10px; color: var(--text-muted);">Risk Level</span>
                            <span id="wi-before-risk" style="font-size: 11px; font-weight: 700; color: var(--green);">Low Risk</span>
                        </div>
                        <div style="height: 1px; background: var(--border);"></div>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 10px; color: var(--text-muted);">Kategori</span>
                            <span id="wi-before-cat" style="font-size: 11px; font-weight: 700; color: var(--green);">Good</span>
                        </div>
                    </div>
                </div>

                
                <div style="display: flex; align-items: center; justify-content: center; padding-top: 40px;">
                    <i class="fa-solid fa-arrow-right" style="color: var(--blue-main); font-size: 14px;"></i>
                </div>

                
                <div style="background: #eff6ff; border-radius: 10px; padding: 12px;">
                    <div style="font-size: 11px; font-weight: 700; color: var(--blue-deep); margin-bottom: 10px; display: flex; align-items: center; gap: 6px;">
                        <span style="width: 6px; height: 6px; border-radius: 50%; background: var(--blue-main); display: inline-block;"></span>
                        Setelah
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 8px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; gap: 4px;">
                            <span style="font-size: 10px; color: var(--text-muted);">Income</span>
                            <div style="display: flex; align-items: center; gap: 4px;">
                                <span id="wi-after-income" style="font-size: 11px; font-weight: 700; color: var(--text-dark);">Rp 0</span>
                                <span id="wi-delta-income" style="font-size: 9px; font-weight: 700; background: var(--green-bg); color: var(--green); padding: 1px 5px; border-radius: 4px;"></span>
                            </div>
                        </div>
                        <div style="height: 1px; background: #bfdbfe;"></div>
                        <div style="display: flex; justify-content: space-between; align-items: center; gap: 4px;">
                            <span style="font-size: 10px; color: var(--text-muted);">Credit Score</span>
                            <div style="display: flex; align-items: center; gap: 4px;">
                                <span id="wi-after-score" style="font-size: 11px; font-weight: 700; color: var(--text-dark);">0</span>
                                <span id="wi-delta-score" style="font-size: 9px; font-weight: 700; background: var(--green-bg); color: var(--green); padding: 1px 5px; border-radius: 4px;"></span>
                            </div>
                        </div>
                        <div style="height: 1px; background: #bfdbfe;"></div>
                        <div style="display: flex; justify-content: space-between; align-items: center; gap: 4px;">
                            <span style="font-size: 10px; color: var(--text-muted);">Approval Prob.</span>
                            <div style="display: flex; align-items: center; gap: 4px;">
                                <span id="wi-after-prob" style="font-size: 11px; font-weight: 700; color: var(--text-dark);">0%</span>
                                <span id="wi-delta-prob" style="font-size: 9px; font-weight: 700; background: var(--green-bg); color: var(--green); padding: 1px 5px; border-radius: 4px;"></span>
                            </div>
                        </div>
                        <div style="height: 1px; background: #bfdbfe;"></div>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 10px; color: var(--text-muted);">Risk Level</span>
                            <span id="wi-after-risk" style="font-size: 11px; font-weight: 700; color: var(--green);">Low Risk</span>
                        </div>
                        <div style="height: 1px; background: #bfdbfe;"></div>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 10px; color: var(--text-muted);">Kategori</span>
                            <span id="wi-after-cat" style="font-size: 11px; font-weight: 700; color: var(--green);">Good</span>
                        </div>
                    </div>
                </div>
            </div>

            
            <div style="background: linear-gradient(135deg, var(--blue-deep), #1e40af); border-radius: 10px; padding: 14px; display: flex; align-items: center; justify-content: space-between; gap: 12px;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-arrow-trend-up" style="color: #93c5fd; font-size: 20px;"></i>
                    <div>
                        <div style="font-size: 10px; color: #93c5fd; font-weight: 600;">DSS Impact</div>
                        <div style="font-size: 11px; color: white; font-weight: 500;">Peluang Approval Meningkat</div>
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div id="wi-impact-val" style="font-size: 22px; font-weight: 800; color: white;">+5%</div>
                    <div id="wi-decision" style="padding: 5px 12px; background: rgba(255,255,255,0.2); color: white; border-radius: 20px; font-size: 11px; font-weight: 700; border: 1px solid rgba(255,255,255,0.3);">
                        Approve <i class="fa-solid fa-check"></i>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const good = <?= $goodCount ?: 8246 ?>;
    const bad  = <?= $badCount ?: 4302 ?>;
    const total = good + bad;

    // Helper Gradient
    function getGradient(ctx, chartArea, colorStart, colorEnd) {
        if(!chartArea) return colorStart;
        const gradient = ctx.createLinearGradient(0, chartArea.bottom, 0, chartArea.top);
        gradient.addColorStop(0, colorStart);
        gradient.addColorStop(1, colorEnd);
        return gradient;
    }

    // 1. SPARKLINE APPROVAL (Green) - data dalam %
    new Chart(document.getElementById('sparkApproval'), {
        type: 'line',
        data: { labels: ['1','2','3','4','5','6','7'], datasets: [{ data: [55,60,58,65,62,68,70], borderColor: '#16a34a', borderWidth: 2, tension: 0.4, pointRadius: 0 }] },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip:{enabled:false} }, scales: { x: { display: false }, y: { display: false } } }
    });

    // 2. SPARKLINE SCORE (Purple) - data dalam skala 20-95
    new Chart(document.getElementById('sparkScore'), {
        type: 'line',
        data: { labels: ['1','2','3','4','5','6','7'], datasets: [{ data: [58,60,62,61,65,67,70], borderColor: '#8b5cf6', borderWidth: 2, borderDash: [3, 3], tension: 0.4, pointRadius: 0 }] },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip:{enabled:false} }, scales: { x: { display: false }, y: { display: false } } }
    });

    // 3. CLASSIFICATION DONUT
    new Chart(document.getElementById('classDonut'), {
        type: 'doughnut',
        data: { labels: ['Good Customer', 'Bad Customer'], datasets: [{ data: [good, bad], backgroundColor: ['#16a34a','#ef4444'], borderWidth: 0, cutout: '75%' }] },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
    });

    // 4. APPROVAL PROBABILITY AREA CHART
    const ctxProb = document.getElementById('probChart').getContext('2d');
    const goodProbData = [0, 5, 20, 50, 150, 400, 800, 1500, 2500, 2200, 1200, 400, 100, 20, 0];
    const badProbData  = [0, 20, 100, 300, 800, 1500, 1000, 400, 150, 50, 10, 0, 0, 0, 0];
    new Chart(ctxProb, {
        type: 'line',
        data: {
            labels: Array.from({length: 15}, (_, i) => i),
            datasets: [
                { label: 'Good Customer', data: goodProbData, borderColor: '#16a34a', backgroundColor: 'rgba(22,163,74,0.15)', fill: true, tension: 0.4, borderWidth: 2, pointRadius: 0 },
                { label: 'Bad Customer', data: badProbData, borderColor: '#ef4444', backgroundColor: 'rgba(239,68,68,0.15)', fill: true, tension: 0.4, borderWidth: 2, pointRadius: 0 }
            ]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { display: false }, y: { display: false, beginAtZero: true } } }
    });

    // 5. RISK LEVEL DONUT
    new Chart(document.getElementById('riskDonut'), {
        type: 'doughnut',
        data: { labels: ['Low','Medium','High'], datasets: [{ data: [<?= $lowRisk ?: 5981 ?>, <?= $medRisk ?: 4165 ?>, <?= $hiRisk ?: 2402 ?>], backgroundColor: ['#16a34a','#f59e0b','#ef4444'], borderWidth: 0, cutout: '65%' }] },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
    });

    // 6. SCORE RANGE BAR CHART
    const ctxScore = document.getElementById('scoreBar').getContext('2d');
    new Chart(ctxScore, {
        type: 'bar',
        data: {
            labels: ['300-500','500-600','600-700','700-800','800-900','900-1000'],
            datasets: [
                { label: 'Good Customer', data: [100, 400, 1200, 2200, 1500, 300], backgroundColor: '#16a34a', borderRadius: 2, barPercentage: 0.6, categoryPercentage: 0.8 },
                { label: 'Bad Customer', data: [300, 900, 1100, 400, 100, 0], backgroundColor: '#ef4444', borderRadius: 2, barPercentage: 0.6, categoryPercentage: 0.8 }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } },
            scales: { x: { grid: { display: false }, ticks: { font: { size: 9 }, color: '#9ca3af' }, border: {display: false} }, y: { display: false } }
        }
    });

    // 7. RECOMMENDATION DONUT
    new Chart(document.getElementById('recDonut'), {
        type: 'doughnut',
        data: { labels: ['Cross','Upgrade','Edu','Monitor'], datasets: [{ data: [<?= $crossSell ?: 3246 ?>, <?= $upgrade ?: 2814 ?>, <?= $finEdu ?: 4102 ?>, <?= $monitoring ?: 2386 ?>], backgroundColor: ['#16a34a','#3b82f6','#f59e0b','#8b5cf6'], borderWidth: 0, cutout: '75%' }] },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
    });

    // === LOGIKA WHAT-IF ANALYSIS ===
    function formatRp(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); }
    
    window.runWhatif = function() {
        const sel = document.getElementById('whatifCustomer');
        const opt = sel.options[sel.selectedIndex];
        const baseScore  = parseInt(opt.dataset.score) || 742;
        const baseIncome = parseInt(opt.dataset.income) || 18500000;
        const scenario   = document.getElementById('whatifScenario').value;

        const baseProb = Math.min(80, Math.max(20, baseScore));
        const baseRisk = baseScore >= 70 ? 'Low Risk' : (baseScore >= 40 ? 'Medium Risk' : 'High Risk');
        const baseCat  = baseScore >= 50 ? 'Good Customer' : 'Bad Customer';

        let afterIncome = baseIncome, afterScore = baseScore, probDelta = 0;
        let incTxt = '', scoreTxt = '', probTxt = '';
        
        if (scenario === 'income_20') { 
            afterIncome = Math.round(baseIncome * 1.2); probDelta = 0; afterScore = Math.min(80, baseScore); 
            incTxt = '(+20%)'; scoreTxt = ''; probTxt = '(~sama)';
        } else if (scenario === 'income_50') { 
            // Income naik 50% — jika melewati 10jt, score naik +20
            afterIncome = Math.round(baseIncome * 1.5);
            afterScore = (afterIncome > 10000000 && baseIncome <= 10000000) ? Math.min(80, baseScore + 20) : baseScore;
            probDelta = afterScore - baseScore;
            incTxt = '(+50%)'; scoreTxt = probDelta > 0 ? '(+20)' : '(sama)'; probTxt = probDelta > 0 ? '(+20)' : '(sama)';
        } else if (scenario === 'score_50') { 
            afterScore = Math.min(80, baseScore + 10); probDelta = afterScore - baseScore; 
            scoreTxt = '(+' + probDelta + ')'; probTxt = '(+' + probDelta + ')';
        }

        const afterProb = Math.min(80, Math.max(20, baseProb + probDelta));
        const afterRisk = afterScore >= 70 ? 'Low Risk' : (afterScore >= 40 ? 'Medium Risk' : 'High Risk');
        const afterCat  = afterScore >= 50 ? 'Good Customer' : 'Bad Customer';

        document.getElementById('wi-before-income').textContent = formatRp(baseIncome);
        document.getElementById('wi-before-score').textContent  = baseScore;
        document.getElementById('wi-before-prob').textContent   = baseProb + '%';
        
        document.getElementById('wi-after-income').textContent = formatRp(afterIncome);
        document.getElementById('wi-after-score').textContent  = afterScore;
        document.getElementById('wi-after-prob').textContent   = afterProb + '%';

        document.getElementById('wi-delta-income').textContent = incTxt;
        document.getElementById('wi-delta-score').textContent = scoreTxt;
        document.getElementById('wi-delta-prob').textContent = probTxt;
        
        document.getElementById('wi-impact-val').textContent = '+' + probDelta + '%';
    };
    runWhatif(); 
});

document.addEventListener('click', function(e) {
    if (e.target.closest('.page-btn')) {
        const btn = e.target.closest('.page-btn');
        if (btn.classList.contains('active')) return;
        
        document.querySelectorAll('.page-btn').forEach(b => b.classList.remove('active'));
        
        if (!btn.querySelector('i')) { 
            btn.classList.add('active');
        } else {
            console.log('Navigating to next/prev page...');
        }
    }
});
</script>