<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

$employees_list = $pdo->query("SELECT id,full_name FROM employees ORDER BY full_name")->fetchAll();
$clients_list   = $pdo->query("SELECT id,full_name FROM clients ORDER BY full_name")->fetchAll();
$msg = '';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $action = $_POST['action'] ?? '';
    if ($action==='save') {
        $clientId = $_POST['client_id'] ?: null;
        $clientName = '';
        if ($clientId) {
            $row = $pdo->prepare("SELECT full_name FROM clients WHERE id=?");
            $row->execute([$clientId]);
            $clientName = $row->fetchColumn();
        } else {
            $clientName = trim($_POST['client_name'] ?? '');
        }
        $pdo->prepare("INSERT INTO appointments (client_id,client_name,agent_id,appt_date,appt_time,type,status,notes) VALUES (?,?,?,?,?,?,?,?)")
            ->execute([$clientId,$clientName,$_POST['agent_id']??null,$_POST['appt_date'],$_POST['appt_time'],$_POST['type'],'Upcoming',trim($_POST['notes']??'')]);
        $msg = 'Appointment scheduled.';
    }
    if ($action==='complete') {
        $pdo->prepare("UPDATE appointments SET status='Completed' WHERE id=?")->execute([intval($_POST['id'])]);
        $msg = 'Appointment marked complete.';
    }
    if ($action==='cancel') {
        $pdo->prepare("UPDATE appointments SET status='Cancelled' WHERE id=?")->execute([intval($_POST['id'])]);
        $msg = 'Appointment cancelled.';
    }
    if ($action==='delete') {
        $pdo->prepare("DELETE FROM appointments WHERE id=?")->execute([intval($_POST['id'])]);
        $msg = 'Appointment deleted.';
    }
}

$upcoming  = $pdo->query("SELECT a.*,e.full_name as agent_name FROM appointments a LEFT JOIN employees e ON a.agent_id=e.id WHERE a.status='Upcoming' ORDER BY a.appt_date,a.appt_time")->fetchAll();
$completed = $pdo->query("SELECT a.*,e.full_name as agent_name FROM appointments a LEFT JOIN employees e ON a.agent_id=e.id WHERE a.status='Completed' ORDER BY a.appt_date DESC LIMIT 20")->fetchAll();
?>

<div class="page-header">
    <h2>Appointments</h2>
    <button class="btn btn-gold" onclick="document.getElementById('apptModal').style.display='flex'">
        <i data-feather="calendar"></i> Schedule Appointment
    </button>
</div>

<?php if($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>

<div class="two-col">
    <!-- Upcoming -->
    <div class="card">
        <div class="card-header"><h3>🗓 Upcoming (<?= count($upcoming) ?>)</h3></div>
        <div class="card-body">
            <?php if(empty($upcoming)): ?><p class="text-muted">No upcoming appointments.</p>
            <?php else: foreach($upcoming as $a): ?>
            <div class="appt-item">
                <div class="appt-date-box" style="background:#3b82f620;border:2px solid #3b82f6">
                    <span class="appt-day" style="color:#3b82f6"><?= date('d',strtotime($a['appt_date'])) ?></span>
                    <span class="appt-mon" style="color:#3b82f6"><?= strtoupper(date('M',strtotime($a['appt_date']))) ?></span>
                </div>
                <div class="appt-info">
                    <div class="appt-name"><?= htmlspecialchars($a['client_name']) ?></div>
                    <div class="appt-meta"><?= htmlspecialchars($a['type']) ?> · <?= date('g:i A',strtotime($a['appt_time'])) ?></div>
                    <div class="appt-agent">Agent: <?= htmlspecialchars($a['agent_name']??'—') ?></div>
                    <?php if($a['notes']): ?><div class="appt-notes"><?= htmlspecialchars($a['notes']) ?></div><?php endif; ?>
                </div>
                <div class="appt-actions">
                    <form method="POST" style="display:inline">
                        <input type="hidden" name="action" value="complete">
                        <input type="hidden" name="id" value="<?= $a['id'] ?>">
                        <button class="btn btn-xs btn-success">✓ Done</button>
                    </form>
                    <form method="POST" style="display:inline" onsubmit="return confirm('Cancel?')">
                        <input type="hidden" name="action" value="cancel">
                        <input type="hidden" name="id" value="<?= $a['id'] ?>">
                        <button class="btn btn-xs btn-danger">✕</button>
                    </form>
                </div>
            </div>
            <?php endforeach; endif; ?>
        </div>
    </div>

    <!-- Completed -->
    <div class="card">
        <div class="card-header"><h3>✅ Completed (<?= count($completed) ?>)</h3></div>
        <div class="card-body">
            <?php if(empty($completed)): ?><p class="text-muted">No completed appointments.</p>
            <?php else: foreach($completed as $a): ?>
            <div class="appt-item">
                <div class="appt-date-box" style="background:#10b98120;border:2px solid #10b981">
                    <span class="appt-day" style="color:#10b981"><?= date('d',strtotime($a['appt_date'])) ?></span>
                    <span class="appt-mon" style="color:#10b981"><?= strtoupper(date('M',strtotime($a['appt_date']))) ?></span>
                </div>
                <div class="appt-info">
                    <div class="appt-name"><?= htmlspecialchars($a['client_name']) ?></div>
                    <div class="appt-meta"><?= htmlspecialchars($a['type']) ?> · <?= date('g:i A',strtotime($a['appt_time'])) ?></div>
                    <div class="appt-agent">Agent: <?= htmlspecialchars($a['agent_name']??'—') ?></div>
                </div>
                <form method="POST" style="display:inline">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= $a['id'] ?>">
                    <button class="btn btn-xs btn-danger" onclick="return confirm('Delete?')">Del</button>
                </form>
            </div>
            <?php endforeach; endif; ?>
        </div>
    </div>
</div>

<!-- Schedule Modal -->
<div class="modal-overlay" id="apptModal" style="display:none" onclick="if(event.target===this)this.style.display='none'">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Schedule Appointment</h3>
            <button onclick="document.getElementById('apptModal').style.display='none'" class="modal-close">✕</button>
        </div>
        <form method="POST" class="modal-form">
            <input type="hidden" name="action" value="save">
            <div class="form-grid">
                <div class="form-group"><label>Select Client</label>
                    <select name="client_id">
                        <option value="">— Type name below if not in list —</option>
                        <?php foreach($clients_list as $cl): ?>
                        <option value="<?= $cl['id'] ?>"><?= htmlspecialchars($cl['full_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group"><label>Or Client Name</label><input name="client_name" placeholder="Manual name"></div>
                <div class="form-group"><label>Date *</label><input type="date" name="appt_date" required></div>
                <div class="form-group"><label>Time *</label><input type="time" name="appt_time" value="10:00" required></div>
                <div class="form-group"><label>Type</label>
                    <select name="type">
                        <?php foreach(['Consultation','Document Review','Application Review','Follow Up Call','Office Visit'] as $t): ?>
                        <option><?= $t ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group"><label>Agent</label>
                    <select name="agent_id">
                        <?php foreach($employees_list as $e): ?>
                        <option value="<?= $e['id'] ?>"><?= htmlspecialchars($e['full_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group" style="grid-column:span 2"><label>Notes</label><textarea name="notes" rows="2"></textarea></div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Schedule</button>
                <button type="button" class="btn btn-outline" onclick="document.getElementById('apptModal').style.display='none'">Cancel</button>
            </div>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
