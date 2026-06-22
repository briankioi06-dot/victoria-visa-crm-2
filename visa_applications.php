<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

$employees_list = $pdo->query("SELECT id,full_name FROM employees ORDER BY full_name")->fetchAll();
$clients_list   = $pdo->query("SELECT id,full_name FROM clients ORDER BY full_name")->fetchAll();
$msg = '';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $action = $_POST['action']??'';
    if ($action==='save') {
        $pdo->prepare("INSERT INTO tasks (title,client_id,assigned_to,due_date,priority) VALUES (?,?,?,?,?)")
            ->execute([trim($_POST['title']), $_POST['client_id']??null, $_POST['assigned_to']??null, $_POST['due_date']??null, $_POST['priority']??'Medium']);
        $msg = 'Task added.';
    }
    if ($action==='toggle') {
        $cur = $pdo->prepare("SELECT status FROM tasks WHERE id=?"); $cur->execute([intval($_POST['id'])]); $cur = $cur->fetchColumn();
        $new = $cur==='Pending'?'Completed':'Pending';
        $pdo->prepare("UPDATE tasks SET status=? WHERE id=?")->execute([$new, intval($_POST['id'])]);
    }
    if ($action==='delete') {
        $pdo->prepare("DELETE FROM tasks WHERE id=?")->execute([intval($_POST['id'])]);
        $msg = 'Task deleted.';
    }
}

$pending   = $pdo->query("SELECT t.*,e.full_name as agent_name,c.full_name as client_name FROM tasks t LEFT JOIN employees e ON t.assigned_to=e.id LEFT JOIN clients c ON t.client_id=c.id WHERE t.status='Pending' ORDER BY FIELD(t.priority,'High','Medium','Low'), t.due_date")->fetchAll();
$completed = $pdo->query("SELECT t.*,e.full_name as agent_name,c.full_name as client_name FROM tasks t LEFT JOIN employees e ON t.assigned_to=e.id LEFT JOIN clients c ON t.client_id=c.id WHERE t.status='Completed' ORDER BY t.created_at DESC LIMIT 20")->fetchAll();
$pColors   = ['High'=>'#ef4444','Medium'=>'#f59e0b','Low'=>'#10b981'];
?>

<div class="page-header">
    <h2>Tasks & Follow-Ups</h2>
    <button class="btn btn-gold" onclick="document.getElementById('taskModal').style.display='flex'">
        <i data-feather="plus"></i> New Task
    </button>
</div>

<?php if($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>

<div class="two-col">
    <!-- Pending -->
    <div class="card">
        <div class="card-header"><h3>⏳ Pending (<?= count($pending) ?>)</h3></div>
        <div class="card-body">
            <?php if(empty($pending)): ?><p class="text-muted">No pending tasks. 🎉</p>
            <?php else: foreach($pending as $t): ?>
            <div class="task-item">
                <form method="POST" style="display:inline">
                    <input type="hidden" name="action" value="toggle">
                    <input type="hidden" name="id" value="<?= $t['id'] ?>">
                    <button type="submit" class="task-check"><i data-feather="circle"></i></button>
                </form>
                <div class="task-body">
                    <div class="task-title"><?= htmlspecialchars($t['title']) ?></div>
                    <div class="task-meta">
                        <?php if($t['client_name']): ?><span>👤 <?= htmlspecialchars($t['client_name']) ?></span><?php endif; ?>
                        <?php if($t['due_date']): ?><span>📅 <?= date('d M Y',strtotime($t['due_date'])) ?></span><?php endif; ?>
                        <span class="badge sm" style="background:<?= $pColors[$t['priority']] ?>20;color:<?= $pColors[$t['priority']] ?>"><?= $t['priority'] ?></span>
                        <?php if($t['agent_name']): ?><span>→ <?= htmlspecialchars($t['agent_name']) ?></span><?php endif; ?>
                    </div>
                </div>
                <form method="POST" style="display:inline">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= $t['id'] ?>">
                    <button class="btn btn-xs btn-danger" onclick="return confirm('Delete task?')">✕</button>
                </form>
            </div>
            <?php endforeach; endif; ?>
        </div>
    </div>

    <!-- Completed -->
    <div class="card">
        <div class="card-header"><h3>✅ Completed (<?= count($completed) ?>)</h3></div>
        <div class="card-body">
            <?php if(empty($completed)): ?><p class="text-muted">No completed tasks yet.</p>
            <?php else: foreach($completed as $t): ?>
            <div class="task-item completed">
                <form method="POST" style="display:inline">
                    <input type="hidden" name="action" value="toggle">
                    <input type="hidden" name="id" value="<?= $t['id'] ?>">
                    <button type="submit" class="task-check done"><i data-feather="check-circle"></i></button>
                </form>
                <div class="task-body">
                    <div class="task-title done-text"><?= htmlspecialchars($t['title']) ?></div>
                    <div class="task-meta">
                        <?php if($t['agent_name']): ?><span>→ <?= htmlspecialchars($t['agent_name']) ?></span><?php endif; ?>
                    </div>
                </div>
                <form method="POST" style="display:inline">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= $t['id'] ?>">
                    <button class="btn btn-xs btn-danger" onclick="return confirm('Delete?')">✕</button>
                </form>
            </div>
            <?php endforeach; endif; ?>
        </div>
    </div>
</div>

<!-- Add Task Modal -->
<div class="modal-overlay" id="taskModal" style="display:none" onclick="if(event.target===this)this.style.display='none'">
    <div class="modal-box">
        <div class="modal-header">
            <h3>New Task</h3>
            <button onclick="document.getElementById('taskModal').style.display='none'" class="modal-close">✕</button>
        </div>
        <form method="POST" class="modal-form">
            <input type="hidden" name="action" value="save">
            <div class="form-grid">
                <div class="form-group" style="grid-column:span 2"><label>Task Description *</label><input name="title" required placeholder="e.g. Call client about document status"></div>
                <div class="form-group"><label>Related Client</label>
                    <select name="client_id"><option value="">None</option><?php foreach($clients_list as $cl): ?><option value="<?= $cl['id'] ?>"><?= htmlspecialchars($cl['full_name']) ?></option><?php endforeach; ?></select>
                </div>
                <div class="form-group"><label>Assign To</label>
                    <select name="assigned_to"><option value="">Unassigned</option><?php foreach($employees_list as $e): ?><option value="<?= $e['id'] ?>"><?= htmlspecialchars($e['full_name']) ?></option><?php endforeach; ?></select>
                </div>
                <div class="form-group"><label>Due Date</label><input type="date" name="due_date"></div>
                <div class="form-group"><label>Priority</label>
                    <select name="priority"><option>High</option><option selected>Medium</option><option>Low</option></select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Save Task</button>
                <button type="button" class="btn btn-outline" onclick="document.getElementById('taskModal').style.display='none'">Cancel</button>
            </div>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
