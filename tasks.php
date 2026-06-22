<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

$total     = $pdo->query("SELECT COUNT(*) FROM clients")->fetchColumn();
$approved  = $pdo->query("SELECT COUNT(*) FROM clients WHERE pipeline='Approved'")->fetchColumn();
$rejected  = $pdo->query("SELECT COUNT(*) FROM clients WHERE pipeline='Rejected'")->fetchColumn();
$campaigns = $pdo->query("SELECT COUNT(*) FROM email_campaigns")->fetchColumn();
$emailsSent= $pdo->query("SELECT COALESCE(SUM(sent_count),0) FROM email_campaigns")->fetchColumn();
$convRate  = $total > 0 ? round(($approved/$total)*100) : 0;

$pipelineData = $pdo->query("SELECT pipeline,COUNT(*) as cnt FROM clients GROUP BY pipeline ORDER BY FIELD(pipeline,'New Lead','Contacted','Consultation Booked','Documents Submitted','Application Submitted','Approved','Rejected')")->fetchAll();
$destData     = $pdo->query("SELECT destination,COUNT(*) as cnt FROM clients WHERE destination IS NOT NULL AND destination!='' GROUP BY destination ORDER BY cnt DESC")->fetchAll();
$visaData     = $pdo->query("SELECT visa_type,COUNT(*) as cnt FROM clients GROUP BY visa_type ORDER BY cnt DESC")->fetchAll();
$callData     = $pdo->query("SELECT call_status,COUNT(*) as cnt FROM clients WHERE call_status IS NOT NULL AND call_status!='' GROUP BY call_status ORDER BY cnt DESC")->fetchAll();
$platformData = $pdo->query("SELECT platform,COUNT(*) as cnt FROM clients WHERE platform IS NOT NULL AND platform!='' GROUP BY platform ORDER BY cnt DESC")->fetchAll();
$monthlyData  = $pdo->query("SELECT DATE_FORMAT(created_at,'%b %Y') as month, COUNT(*) as cnt FROM clients GROUP BY month ORDER BY MIN(created_at) DESC LIMIT 6")->fetchAll();
$monthlyData  = array_reverse($monthlyData);

$agentData = $pdo->query("SELECT e.full_name,COUNT(c.id) as total,
    SUM(CASE WHEN c.pipeline='Approved' THEN 1 ELSE 0 END) as approved,
    SUM(CASE WHEN c.pipeline='Rejected' THEN 1 ELSE 0 END) as rejected
    FROM employees e LEFT JOIN clients c ON c.assigned_to=e.id
    WHERE e.role!='admin' GROUP BY e.id,e.full_name")->fetchAll();
?>

<div class="page-header"><h2>Reports & Analytics</h2></div>

<!-- Summary KPIs -->
<div class="kpi-grid">
    <?php $kpis=[['Total Leads',$total,'users','#6366f1'],['Approved',$approved,'check-circle','#10b981'],['Rejected',$rejected,'x-circle','#ef4444'],['Conv. Rate',$convRate.'%','trending-up','#c9a227'],['Campaigns',$campaigns,'mail','#3b82f6'],['Emails Sent',$emailsSent,'send','#8b5cf6']];
    foreach($kpis as [$l,$v,$i,$c]): ?>
    <div class="kpi-card" style="border-left:4px solid <?=$c?>"><div class="kpi-body"><div><div class="kpi-value" style="color:<?=$c?>"><?=$v?></div><div class="kpi-label"><?=$l?></div></div><div class="kpi-icon" style="background:<?=$c?>20;color:<?=$c?>"><i data-feather="<?=$i?>"></i></div></div></div>
    <?php endforeach; ?>
</div>

<!-- Charts Row 1 -->
<div class="charts-row">
    <div class="card chart-card"><div class="card-header"><h3>Monthly Leads</h3></div><div class="card-body"><canvas id="monthChart" height="220"></canvas></div></div>
    <div class="card chart-card"><div class="card-header"><h3>Pipeline Breakdown</h3></div><div class="card-body"><canvas id="pipeChart" height="220"></canvas></div></div>
    <div class="card chart-card"><div class="card-header"><h3>Top Destinations</h3></div><div class="card-body"><canvas id="destChart" height="220"></canvas></div></div>
</div>

<!-- Charts Row 2 -->
<div class="charts-row">
    <div class="card chart-card"><div class="card-header"><h3>Visa Types</h3></div><div class="card-body"><canvas id="visaChart" height="220"></canvas></div></div>
    <div class="card chart-card"><div class="card-header"><h3>Call Status</h3></div><div class="card-body"><canvas id="callChart" height="220"></canvas></div></div>
    <div class="card chart-card"><div class="card-header"><h3>Lead Platform</h3></div><div class="card-body"><canvas id="platformChart" height="220"></canvas></div></div>
</div>

<!-- Agent Performance -->
<div class="card">
    <div class="card-header"><h3>Agent Performance</h3></div>
    <div class="card-body p0">
        <table class="data-table">
            <thead><tr><th>Agent</th><th>Total Leads</th><th>Approved</th><th>Rejected</th><th>Pending</th><th>Conv. Rate</th><th>Performance</th></tr></thead>
            <tbody>
            <?php foreach($agentData as $a):
                $rate = $a['total']>0 ? round(($a['approved']/$a['total'])*100):0;
                $pending = $a['total'] - $a['approved'] - $a['rejected'];
            ?>
            <tr>
                <td><strong><?= htmlspecialchars($a['full_name']) ?></strong></td>
                <td><?= $a['total'] ?></td>
                <td style="color:#10b981;font-weight:700"><?= $a['approved'] ?></td>
                <td style="color:#ef4444;font-weight:700"><?= $a['rejected'] ?></td>
                <td style="color:#f59e0b;font-weight:700"><?= max(0,$pending) ?></td>
                <td><span class="badge" style="background:<?= $rate>=15?'#10b98120':'#f59e0b20' ?>;color:<?= $rate>=15?'#10b981':'#f59e0b' ?>"><?= $rate ?>%</span></td>
                <td><div style="height:8px;background:#f1f5f9;border-radius:99px;width:120px"><div style="height:100%;width:<?= min($rate,100) ?>%;background:<?= $rate>=15?'#10b981':'#c9a227' ?>;border-radius:99px"></div></div></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
const COLORS = ['#6366f1','#3b82f6','#10b981','#f59e0b','#ef4444','#8b5cf6','#06b6d4','#f97316','#ec4899'];

new Chart(document.getElementById('monthChart'),{type:'line',data:{labels:[<?= implode(',',array_map(fn($r)=>"'".addslashes($r['month'])."'",$monthlyData)) ?>],datasets:[{label:'Leads',data:[<?= implode(',',array_column($monthlyData,'cnt')) ?>],borderColor:'#c9a227',backgroundColor:'#c9a22720',fill:true,tension:0.4,pointBackgroundColor:'#c9a227'}]},options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,ticks:{stepSize:1}}}}});

new Chart(document.getElementById('pipeChart'),{type:'doughnut',data:{labels:[<?= implode(',',array_map(fn($r)=>"'".addslashes($r['pipeline'])."'",$pipelineData)) ?>],datasets:[{data:[<?= implode(',',array_column($pipelineData,'cnt')) ?>],backgroundColor:['#6366f1','#f59e0b','#3b82f6','#8b5cf6','#06b6d4','#10b981','#ef4444'],borderWidth:2}]},options:{responsive:true,plugins:{legend:{position:'bottom',labels:{boxWidth:10,font:{size:10}}}}}});

new Chart(document.getElementById('destChart'),{type:'bar',data:{labels:[<?= implode(',',array_map(fn($r)=>"'".addslashes($r['destination'])."'",$destData)) ?>],datasets:[{label:'Leads',data:[<?= implode(',',array_column($destData,'cnt')) ?>],backgroundColor:COLORS,borderRadius:4}]},options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,ticks:{stepSize:1}}}}});

new Chart(document.getElementById('visaChart'),{type:'bar',data:{labels:[<?= implode(',',array_map(fn($r)=>"'".ucwords(str_replace('_',' ',$r['visa_type']))."'",$visaData)) ?>],datasets:[{label:'Count',data:[<?= implode(',',array_column($visaData,'cnt')) ?>],backgroundColor:'#0d2144',borderRadius:4}]},options:{indexAxis:'y',responsive:true,plugins:{legend:{display:false}},scales:{x:{beginAtZero:true,ticks:{stepSize:1}}}}});

new Chart(document.getElementById('callChart'),{type:'pie',data:{labels:[<?= implode(',',array_map(fn($r)=>"'".addslashes($r['call_status'])."'",$callData)) ?>],datasets:[{data:[<?= implode(',',array_column($callData,'cnt')) ?>],backgroundColor:COLORS,borderWidth:2}]},options:{responsive:true,plugins:{legend:{position:'bottom',labels:{boxWidth:10,font:{size:10}}}}}});

new Chart(document.getElementById('platformChart'),{type:'doughnut',data:{labels:[<?= implode(',',array_map(fn($r)=>"'".strtoupper(addslashes($r['platform']))."'",$platformData)) ?>],datasets:[{data:[<?= implode(',',array_column($platformData,'cnt')) ?>],backgroundColor:COLORS,borderWidth:2}]},options:{responsive:true,plugins:{legend:{position:'bottom',labels:{boxWidth:10,font:{size:10}}}}}});
</script>

<?php require_once 'includes/footer.php'; ?>
