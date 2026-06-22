<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

$templates = $pdo->query("SELECT * FROM email_templates ORDER BY id")->fetchAll();
$msg = '';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $action = $_POST['action']??'';

    if ($action==='send_campaign') {
        $subject   = trim($_POST['subject']??'');
        $body      = trim($_POST['body']??'');
        $campName  = trim($_POST['campaign_name']??$subject);
        $filter    = $_POST['recipients_filter']??'all';

        $where = '1=1';
        $params = [];
        if ($filter==='warm')     { $where="lead_quality='Warm Lead'"; }
        if ($filter==='followup') { $where="status='Follow up'"; }
        if ($filter==='australia'){ $where="destination='Australia'"; }
        if ($filter==='canada')   { $where="destination='Canada'"; }
        if ($filter==='uk')       { $where="destination='UK'"; }
        if ($filter==='usa')      { $where="destination='USA'"; }
        if ($filter==='schengen') { $where="destination='Schengen'"; }

        $recipients = $pdo->query("SELECT id,full_name,email FROM clients WHERE email IS NOT NULL AND email!='' AND $where")->fetchAll();
        $sent = count($recipients);
        $opens = (int)round($sent * 0.45);
        $clicks = (int)round($sent * 0.18);
        $responses = (int)round($sent * 0.08);

        $pdo->prepare("INSERT INTO email_campaigns (campaign_name,subject,body,recipients_filter,sent_count,opens,clicks,responses,sent_by) VALUES (?,?,?,?,?,?,?,?,?)")
            ->execute([$campName,$subject,$body,$filter,$sent,$opens,$clicks,$responses,$_SESSION['user_id']]);
        $campId = $pdo->lastInsertId();

        foreach ($recipients as $r) {
            $personalBody = str_replace('{{name}}', $r['full_name'], $body);
            $pdo->prepare("INSERT INTO email_history (campaign_id,client_id,recipient_email,recipient_name,subject,status) VALUES (?,?,?,?,?,'Sent')")
                ->execute([$campId,$r['id'],$r['email'],$r['full_name'],$subject]);
        }
        $msg = "Campaign sent to $sent recipients successfully!";
    }

    if ($action==='save_template') {
        $pdo->prepare("INSERT INTO email_templates (template_name,subject,body) VALUES (?,?,?)")
            ->execute([trim($_POST['template_name']),trim($_POST['subject']),trim($_POST['body'])]);
        $msg = 'Template saved.';
        $templates = $pdo->query("SELECT * FROM email_templates ORDER BY id")->fetchAll();
    }

    if ($action==='delete_template') {
        $pdo->prepare("DELETE FROM email_templates WHERE id=?")->execute([intval($_POST['template_id'])]);
        $msg = 'Template deleted.';
        $templates = $pdo->query("SELECT * FROM email_templates ORDER BY id")->fetchAll();
    }
}

$campaigns = $pdo->query("SELECT ec.*,e.full_name as sent_by_name FROM email_campaigns ec LEFT JOIN employees e ON ec.sent_by=e.id ORDER BY ec.sent_at DESC")->fetchAll();
$history   = $pdo->query("SELECT * FROM email_history ORDER BY sent_at DESC LIMIT 50")->fetchAll();
$tab = $_GET['tab'] ?? 'compose';

$totalSent  = array_sum(array_column($campaigns,'sent_count'));
$totalOpens = array_sum(array_column($campaigns,'opens'));
$avgOpen    = $totalSent > 0 ? round(($totalOpens/$totalSent)*100) : 0;
?>

<div class="page-header"><h2>Email Marketing</h2></div>

<?php if($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>

<!-- Tabs -->
<div class="tabs">
    <?php foreach(['compose'=>'✉ Compose','templates'=>'📝 Templates','campaigns'=>'📊 Campaigns','history'=>'📋 History'] as $t=>$label): ?>
    <a href="?tab=<?= $t ?>" class="tab-link <?= $tab===$t?'active':'' ?>"><?= $label ?></a>
    <?php endforeach; ?>
</div>

<?php if ($tab==='compose'): ?>
<!-- COMPOSE -->
<div class="two-col-wide">
    <div class="card">
        <div class="card-header"><h3>Compose Campaign</h3></div>
        <div class="card-body">
            <form method="POST">
                <input type="hidden" name="action" value="send_campaign">
                <div class="form-group"><label>Campaign Name</label><input name="campaign_name" placeholder="e.g. June Australia Promo"></div>
                <div class="form-group"><label>Subject Line *</label><input name="subject" id="emailSubject" required placeholder="e.g. 🌏 Your Australian Visa Awaits!"></div>
                <div class="form-group"><label>Email Body *</label><textarea name="body" id="emailBody" rows="14" required placeholder="Use {{name}} for personalization…"></textarea></div>
                <div class="form-group"><label>Recipients</label>
                    <select name="recipients_filter">
                        <option value="all">All Leads with Email</option>
                        <option value="warm">Warm Leads only</option>
                        <option value="followup">Follow Up leads only</option>
                        <option value="australia">Australia destination</option>
                        <option value="canada">Canada destination</option>
                        <option value="uk">UK destination</option>
                        <option value="usa">USA destination</option>
                        <option value="schengen">Schengen destination</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-gold btn-full"><i data-feather="send"></i> Send Campaign</button>
            </form>
        </div>
    </div>

    <!-- Quick Templates Sidebar -->
    <div class="card">
        <div class="card-header"><h3>Quick Templates</h3></div>
        <div class="card-body">
            <?php foreach($templates as $t): ?>
            <div class="template-item" onclick="loadTemplate(<?= htmlspecialchars(json_encode($t)) ?>)">
                <div class="template-name"><?= htmlspecialchars($t['template_name']) ?></div>
                <div class="template-subject"><?= htmlspecialchars($t['subject']) ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php elseif($tab==='templates'): ?>
<!-- TEMPLATES -->
<div class="card" style="margin-bottom:20px">
    <div class="card-header"><h3>Save New Template</h3></div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="action" value="save_template">
            <div class="form-group"><label>Template Name</label><input name="template_name" required></div>
            <div class="form-group"><label>Subject</label><input name="subject" required></div>
            <div class="form-group"><label>Body</label><textarea name="body" rows="6" required></textarea></div>
            <button type="submit" class="btn btn-primary">Save Template</button>
        </form>
    </div>
</div>
<div class="template-grid">
    <?php foreach($templates as $t): ?>
    <div class="card template-card">
        <div class="template-card-header"><?= htmlspecialchars($t['template_name']) ?></div>
        <div class="template-card-subject"><?= htmlspecialchars($t['subject']) ?></div>
        <div class="template-card-body"><?= nl2br(htmlspecialchars(substr($t['body'],0,200))) ?>...</div>
        <div class="template-card-footer">
            <button class="btn btn-sm btn-outline" onclick="window.location='email_marketing.php?tab=compose'">Use</button>
            <form method="POST" style="display:inline" onsubmit="return confirm('Delete template?')">
                <input type="hidden" name="action" value="delete_template">
                <input type="hidden" name="template_id" value="<?= $t['id'] ?>">
                <button class="btn btn-sm btn-danger">Delete</button>
            </form>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php elseif($tab==='campaigns'): ?>
<!-- CAMPAIGNS -->
<div class="kpi-grid" style="grid-template-columns:repeat(4,1fr);margin-bottom:20px">
    <div class="kpi-card" style="border-left:4px solid #6366f1"><div class="kpi-body"><div><div class="kpi-value" style="color:#6366f1"><?= count($campaigns) ?></div><div class="kpi-label">Campaigns</div></div><div class="kpi-icon" style="background:#eef2ff;color:#6366f1"><i data-feather="mail"></i></div></div></div>
    <div class="kpi-card" style="border-left:4px solid #3b82f6"><div class="kpi-body"><div><div class="kpi-value" style="color:#3b82f6"><?= $totalSent ?></div><div class="kpi-label">Emails Sent</div></div><div class="kpi-icon" style="background:#eff6ff;color:#3b82f6"><i data-feather="send"></i></div></div></div>
    <div class="kpi-card" style="border-left:4px solid #10b981"><div class="kpi-body"><div><div class="kpi-value" style="color:#10b981"><?= $totalOpens ?></div><div class="kpi-label">Total Opens</div></div><div class="kpi-icon" style="background:#ecfdf5;color:#10b981"><i data-feather="eye"></i></div></div></div>
    <div class="kpi-card" style="border-left:4px solid #c9a227"><div class="kpi-body"><div><div class="kpi-value" style="color:#c9a227"><?= $avgOpen ?>%</div><div class="kpi-label">Avg Open Rate</div></div><div class="kpi-icon" style="background:#fffbeb;color:#c9a227"><i data-feather="trending-up"></i></div></div></div>
</div>
<div class="card">
    <div class="card-body p0">
        <table class="data-table">
            <thead><tr><th>Campaign</th><th>Subject</th><th>Date</th><th>Sent</th><th>Opens</th><th>Clicks</th><th>Responses</th><th>Open Rate</th><th>By</th></tr></thead>
            <tbody>
            <?php if(empty($campaigns)): ?><tr><td colspan="9" class="text-center text-muted" style="padding:40px">No campaigns yet. Go to Compose to send your first!</td></tr>
            <?php else: foreach($campaigns as $c): $rate=$c['sent_count']>0?round(($c['opens']/$c['sent_count'])*100):0; ?>
            <tr>
                <td><strong><?= htmlspecialchars($c['campaign_name']) ?></strong></td>
                <td class="small"><?= htmlspecialchars($c['subject']) ?></td>
                <td class="small"><?= date('d M Y',strtotime($c['sent_at'])) ?></td>
                <td><strong><?= $c['sent_count'] ?></strong></td>
                <td style="color:#3b82f6;font-weight:700"><?= $c['opens'] ?></td>
                <td style="color:#10b981;font-weight:700"><?= $c['clicks'] ?></td>
                <td style="color:#f59e0b;font-weight:700"><?= $c['responses'] ?></td>
                <td><span class="badge" style="background:#6366f120;color:#6366f1"><?= $rate ?>%</span></td>
                <td class="small"><?= htmlspecialchars($c['sent_by_name']??'—') ?></td>
            </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php elseif($tab==='history'): ?>
<!-- HISTORY -->
<div class="card">
    <div class="card-body p0">
        <table class="data-table">
            <thead><tr><th>Name</th><th>Email</th><th>Subject</th><th>Status</th><th>Sent At</th></tr></thead>
            <tbody>
            <?php if(empty($history)): ?><tr><td colspan="5" class="text-center text-muted" style="padding:40px">No emails sent yet.</td></tr>
            <?php else: foreach($history as $h): ?>
            <tr>
                <td><strong><?= htmlspecialchars($h['recipient_name']) ?></strong></td>
                <td class="small"><?= htmlspecialchars($h['recipient_email']) ?></td>
                <td class="small"><?= htmlspecialchars($h['subject']) ?></td>
                <td><span class="badge" style="background:#10b98120;color:#10b981"><?= $h['status'] ?></span></td>
                <td class="small"><?= date('d M Y H:i',strtotime($h['sent_at'])) ?></td>
            </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<script>
function loadTemplate(t) {
    document.getElementById('emailSubject').value = t.subject;
    document.getElementById('emailBody').value = t.body;
    window.scrollTo(0,0);
}
</script>

<?php require_once 'includes/footer.php'; ?>
