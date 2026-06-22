<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

if ($_SESSION['user_role'] !== 'admin') { echo '<p class="alert alert-danger">Access denied.</p>'; require_once 'includes/footer.php'; exit; }

$msg = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $action = $_POST['action']??'';
    if ($action==='save') {
        $id = intval($_POST['id']??0);
        $name = trim($_POST['full_name']); $email = trim($_POST['email']); $role = $_POST['role']??'agent';
        $avatar = strtoupper(implode('', array_map(fn($w)=>$w[0], explode(' ',$name))));
        $avatar = substr($avatar,0,2);
        if ($id) {
            $sets = "full_name=?,email=?,role=?,avatar=?,status=?";
            $params = [$name,$email,$role,$avatar,$_POST['status']??'active',$id];
            if (!empty($_POST['password'])) { $sets .= ",password=?"; $params = [$name,$email,$role,$avatar,$_POST['status']??'active',password_hash($_POST['password'],PASSWORD_DEFAULT),$id]; $pdo->prepare("UPDATE employees SET $sets,password=? WHERE id=?")->execute($params); }
            else { $pdo->prepare("UPDATE employees SET $sets WHERE id=?")->execute($params); }
            $msg = 'Employee updated.';
        } else {
            if (empty($_POST['password'])) { $msg = 'Password required for new employee.'; }
            else {
                $pdo->prepare("INSERT INTO employees (full_name,email,password,role,avatar) VALUES (?,?,?,?,?)")
                    ->execute([$name,$email,password_hash($_POST['password'],PASSWORD_DEFAULT),$role,$avatar]);
                $msg = 'Employee added.';
            }
        }
    }
    if ($action==='delete') {
        $pdo->prepare("DELETE FROM employees WHERE id=? AND role!='admin'")->execute([intval($_POST['id'])]);
        $msg = 'Employee removed.';
    }
}

$employees = $pdo->query("SELECT * FROM employees ORDER BY role, full_name")->fetchAll();
?>

<div class="page-header">
    <h2>Employee Management</h2>
    <button class="btn btn-gold" onclick="openEmpModal()"><i data-feather="user-plus"></i> Add Employee</button>
</div>

<?php if($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>

<div class="emp-grid">
<?php foreach($employees as $emp):
    $leadCount = $pdo->prepare("SELECT COUNT(*) FROM clients WHERE assigned_to=?"); $leadCount->execute([$emp['id']]); $leadCount=$leadCount->fetchColumn();
    $approvedCount = $pdo->prepare("SELECT COUNT(*) FROM clients WHERE assigned_to=? AND pipeline='Approved'"); $approvedCount->execute([$emp['id']]); $approvedCount=$approvedCount->fetchColumn();
    $rate = $leadCount > 0 ? round(($approvedCount/$leadCount)*100) : 0;
?>
<div class="card emp-card">
    <div class="emp-card-top">
        <div class="emp-avatar"><?= htmlspecialchars($emp['avatar']) ?></div>
        <div class="emp-name"><?= htmlspecialchars($emp['full_name']) ?></div>
        <div class="emp-email"><?= htmlspecialchars($emp['email']) ?></div>
        <span class="badge" style="background:<?= $emp['role']==='admin'?'#fef3c7':($emp['role']==='manager'?'#eff6ff':'#f5f3ff') ?>;color:<?= $emp['role']==='admin'?'#d97706':($emp['role']==='manager'?'#3b82f6':'#8b5cf6') ?>"><?= ucfirst($emp['role']) ?></span>
        <span class="badge <?= $emp['status']==='active'?'badge-success':'badge-danger' ?>" style="margin-left:4px"><?= ucfirst($emp['status']) ?></span>
    </div>
    <div class="emp-stats">
        <div class="emp-stat"><div class="emp-stat-val"><?= $leadCount ?></div><div class="emp-stat-label">Leads</div></div>
        <div class="emp-stat"><div class="emp-stat-val" style="color:#10b981"><?= $approvedCount ?></div><div class="emp-stat-label">Approved</div></div>
        <div class="emp-stat"><div class="emp-stat-val" style="color:#c9a227"><?= $rate ?>%</div><div class="emp-stat-label">Conv. Rate</div></div>
    </div>
    <div class="emp-actions">
        <button class="btn btn-sm btn-outline" onclick='openEmpModal(<?= htmlspecialchars(json_encode($emp)) ?>)'>Edit</button>
        <?php if($emp['role']!=='admin'): ?>
        <form method="POST" style="display:inline" onsubmit="return confirm('Remove employee?')">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= $emp['id'] ?>">
            <button class="btn btn-sm btn-danger">Remove</button>
        </form>
        <?php endif; ?>
    </div>
</div>
<?php endforeach; ?>
</div>

<!-- Employee Modal -->
<div class="modal-overlay" id="empModal" style="display:none" onclick="if(event.target===this)this.style.display='none'">
    <div class="modal-box">
        <div class="modal-header"><h3 id="empModalTitle">Add Employee</h3><button onclick="document.getElementById('empModal').style.display='none'" class="modal-close">✕</button></div>
        <form method="POST" class="modal-form">
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" id="empId" value="0">
            <div class="form-grid">
                <div class="form-group"><label>Full Name *</label><input name="full_name" id="empName" required></div>
                <div class="form-group"><label>Email *</label><input type="email" name="email" id="empEmail" required></div>
                <div class="form-group"><label>Password <span id="pwHint">(required)</span></label><input type="password" name="password" id="empPw"></div>
                <div class="form-group"><label>Role</label>
                    <select name="role" id="empRole"><option value="agent">Agent</option><option value="manager">Manager</option><option value="admin">Admin</option></select>
                </div>
                <div class="form-group"><label>Status</label>
                    <select name="status" id="empStatus"><option value="active">Active</option><option value="inactive">Inactive</option></select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-outline" onclick="document.getElementById('empModal').style.display='none'">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEmpModal(emp) {
    document.getElementById('empModal').style.display='flex';
    if (emp) {
        document.getElementById('empModalTitle').textContent = 'Edit Employee';
        document.getElementById('empId').value    = emp.id;
        document.getElementById('empName').value  = emp.full_name;
        document.getElementById('empEmail').value = emp.email;
        document.getElementById('empRole').value  = emp.role;
        document.getElementById('empStatus').value= emp.status;
        document.getElementById('empPw').required = false;
        document.getElementById('pwHint').textContent = '(leave blank to keep)';
    } else {
        document.getElementById('empModalTitle').textContent = 'Add Employee';
        document.getElementById('empId').value = '0';
        document.getElementById('empName').value = document.getElementById('empEmail').value = document.getElementById('empPw').value = '';
        document.getElementById('empRole').value = 'agent';
        document.getElementById('empStatus').value = 'active';
        document.getElementById('empPw').required = true;
        document.getElementById('pwHint').textContent = '(required)';
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>
