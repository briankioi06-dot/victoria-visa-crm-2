<?php
// ============================================================
// Dashboard — Victoria Visa Consultants CRM
// ============================================================
require_once 'includes/db.php';
require_once 'includes/header.php';

// --- KPI Stats ---
$total       = $pdo->query("SELECT COUNT(*) FROM clients")->fetchColumn();
$newLeads    = $pdo->query("SELECT COUNT(*) FROM clients WHERE pipeline='New Lead'")->fetchColumn();
$approved    = $pdo->query("SELECT COUNT(*) FROM clients WHERE pipeline='Approved'")->fetchColumn();
$rejected    = $pdo->query("SELECT COUNT(*) FROM clients WHERE pipeline='Rejected'")->fetchColumn();
$followUp    = $pdo->query("SELECT COUNT(*) FROM clients WHERE status='Follow up'")->fetchColumn();
$submitted   = $pdo->query("SELECT COUNT(*) FROM clients WHERE pipeline='Application Submitted'")->fetchColumn();
$warm        = $pdo->query("SELECT COUNT(*) FROM clients WHERE lead_quality='Warm Lead'")->fetchColumn();
$pendingTasks= $pdo->query("SELECT COUNT(*) FROM tasks WHERE status='Pending'")->fetchColumn();

// --- Pipeline breakdown ---
$pipelineData = $pdo->query(
    "SELECT pipeline, COUNT(*) as cnt FROM clients GROUP BY pipeline ORDER BY FIELD(pipeline,'New Lead','Contacted','Consultation Booked','Documents Submitted','Application Submitted','Approved','Rejected')"
)->fetchAll();

// --- Destination breakdown ---
$destData = $pdo->query(
    "SELECT destination, COUNT(*) as cnt FROM clients WHERE destination IS NOT NULL AND destination != '' GROUP BY destination ORDER BY cnt DESC LIMIT 6"
)->fetchAll();

// --- Visa type breakdown ---
$visaData = $pdo->query(
    "SELECT visa_type, COUNT(*) as cnt FROM clients GROUP BY visa_type ORDER BY cnt DESC"
)->fetchAll();

// --- Recent leads ---
$recentLeads = $pdo->query(
    "SELECT c.*, e.full_name as agent_name FROM clients c LEFT JOIN employees e ON c.assigned_to=e.id ORDER BY c.created_at DESC LIMIT 6"
)->fetchAll();

// --- Upcoming appointments ---
$appointments = $pdo->query(
    "SELECT a.*, e.full_name as agent_name FROM appointments a LEFT JOIN employees e ON a.agent_id=e.id WHERE a.status='Upcoming' AND a.appt_date >= CURDATE() ORDER BY a.appt_date, a.appt_time LIMIT 5"
)->fetchAll();
?>

<!-- KPI Cards -->
<div class="kpi-grid">
    <?php
    $kpis = [
        ['label'=>'Total Leads',    'value'=>$total,       'icon'=>'users',       'color'=>'#6366f1','bg'=>'#eef2ff'],
        ['label'=>'New Leads',      'value'=>$newLeads,    'icon'=>'user-plus',   'color'=>'#3b82f6','bg'=>'#eff6ff'],
        ['label'=>'Follow Ups',     'value'=>$followUp,    'icon'=>'phone',       'color'=>'#f59e0b','bg'=>'#fffbeb'],
        ['label'=>'Submitted',      'value'=>$submitted,   'icon'=>'file-text',   'color'=>'#06b6d4','bg'=>'#ecfeff'],
        ['label'=>'Approved',       'value'=>$approved,    'icon'=>'check-circle','color'=>'#10b981','bg'=>'#ecfdf5'],
        ['label'=>'Rejected',       'value'=>$rejected,    'icon'=>'x-circle',   'color'=>'#ef4444','bg'=>'#fef2f2'],
        ['label'=>'Warm Leads',     'value'=>$warm,        'icon'=>'trending-up', 'color'=>'#f97316','bg'=>'#fff7ed'],
        ['label'=>'Pending Tasks',  'value'=>$pendingTasks,'icon'=>'check-square','color'=>'#8b5cf6','bg'=>'#f5f3ff'],
    ];
    foreach ($kpis as $k):
    ?>
    <div class="kpi-card" style="border-left:4px solid <?= $k['color'] ?>">
        <div class="kpi-body">
            <div>
                <div class="kpi-value" style="color:<?= $k['color'] ?>"><?= $k['value'] ?></div>
                <div class="kpi-label"><?= $k['label'] ?></div>
            </div>
            <div class="kpi-icon" style="background:<?= $k['bg'] ?>;color:<?= $k['color'] ?>">
                <i data-feather="<?= $k['icon'] ?>"></i>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Charts Row -->
<div class="charts-row">
    <!-- Pipeline Chart -->
    <div class="card chart-card">
        <div class="card-header"><h3>Pipeline Overview</h3></div>
        <div class="card-body">
            <canvas id="pipelineChart" height="220"></canvas>
        </div>
    </div>
    <!-- Destinations Chart -->
    <div class="card chart-card">
        <div class="card-header"><h3>Top Destinations</h3></div>
        <div class="card-body">
            <canvas id="destChart" height="220"></canvas>
        </div>
    </div>
    <!-- Visa Types Chart -->
    <div class="card chart-card">
        <div class="card-header"><h3>Visa Types</h3></div>
        <div class="card-body">
            <canvas id="visaChart" height="220"></canvas>
        </div>
    </div>
</div>

<!-- Bottom Row -->
<div class="bottom-row">
    <!-- Recent Leads -->
    <div class="card">
        <div class="card-header">
            <h3>Recent Leads</h3>
            <a href="clients.php" class="btn btn-sm btn-outline">View All →</a>
        </div>
        <div class="card-body p0">
            <table class="data-table">
                <thead>
                    <tr><th>Name</th><th>Visa</th><th>Destination</th><th>Pipeline</th><th>Agent</th></tr>
                </thead>
                <tbody>
                <?php foreach ($recentLeads as $lead): ?>
                <tr>
                    <td>
                        <div class="name-cell">
                            <div class="avatar-sm"><?= strtoupper(substr($lead['full_name'],0,1)) ?></div>
                            <a href="clients.php?view=<?= $lead['id'] ?>"><?= htmlspecialchars($lead['full_name']) ?></a>
                        </div>
                    </td>
                    <td><?= formatVisaType($lead['visa_type']) ?></td>
                    <td><?= htmlspecialchars($lead['destination']) ?></td>
                    <td><span class="badge" style="background:<?= getPipelineColor($lead['pipeline']) ?>20;color:<?= getPipelineColor($lead['pipeline']) ?>"><?= $lead['pipeline'] ?></span></td>
                    <td><?= htmlspecialchars($lead['agent_name'] ?? '—') ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Upcoming Appointments -->
    <div class="card">
        <div class="card-header">
            <h3>Upcoming Appointments</h3>
            <a href="appointments.php" class="btn btn-sm btn-outline">View All →</a>
        </div>
        <div class="card-body">
            <?php if (empty($appointments)): ?>
            <p class="text-muted text-center">No upcoming appointments.</p>
            <?php else: foreach ($appointments as $appt): ?>
            <div class="appt-item">
                <div class="appt-date-box">
                    <span class="appt-day"><?= date('d', strtotime($appt['appt_date'])) ?></span>
                    <span class="appt-mon"><?= strtoupper(date('M', strtotime($appt['appt_date']))) ?></span>
                </div>
                <div class="appt-info">
                    <div class="appt-name"><?= htmlspecialchars($appt['client_name']) ?></div>
                    <div class="appt-meta"><?= $appt['type'] ?> · <?= date('g:i A', strtotime($appt['appt_time'])) ?></div>
                    <div class="appt-agent">Agent: <?= htmlspecialchars($appt['agent_name'] ?? '—') ?></div>
                </div>
            </div>
            <?php endforeach; endif; ?>
        </div>
    </div>
</div>

<script>
// Pipeline Chart
const pipelineCtx = document.getElementById('pipelineChart').getContext('2d');
new Chart(pipelineCtx, {
    type: 'bar',
    data: {
        labels: [<?= implode(',', array_map(fn($r) => "'" . addslashes($r['pipeline']) . "'", $pipelineData)) ?>],
        datasets: [{
            label: 'Leads',
            data: [<?= implode(',', array_column($pipelineData, 'cnt')) ?>],
            backgroundColor: ['#6366f1','#f59e0b','#3b82f6','#8b5cf6','#06b6d4','#10b981','#ef4444'],
            borderRadius: 6
        }]
    },
    options: { responsive:true, plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true,ticks:{stepSize:1}}} }
});

// Destination Chart
const destCtx = document.getElementById('destChart').getContext('2d');
new Chart(destCtx, {
    type: 'doughnut',
    data: {
        labels: [<?= implode(',', array_map(fn($r) => "'" . addslashes($r['destination']) . "'", $destData)) ?>],
        datasets: [{
            data: [<?= implode(',', array_column($destData, 'cnt')) ?>],
            backgroundColor: ['#6366f1','#3b82f6','#10b981','#f59e0b','#ef4444','#8b5cf6'],
            borderWidth: 2
        }]
    },
    options: { responsive:true, plugins:{legend:{position:'bottom',labels:{boxWidth:12,font:{size:11}}}} }
});

// Visa Chart
const visaCtx = document.getElementById('visaChart').getContext('2d');
new Chart(visaCtx, {
    type: 'bar',
    data: {
        labels: [<?= implode(',', array_map(fn($r) => "'" . ucwords(str_replace('_',' ',$r['visa_type'])) . "'", $visaData)) ?>],
        datasets: [{
            label: 'Count',
            data: [<?= implode(',', array_column($visaData, 'cnt')) ?>],
            backgroundColor: '#c9a227',
            borderRadius: 6
        }]
    },
    options: {
        indexAxis: 'y',
        responsive:true,
        plugins:{legend:{display:false}},
        scales:{x:{beginAtZero:true,ticks:{stepSize:1}}}
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>
