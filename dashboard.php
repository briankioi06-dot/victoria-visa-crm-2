<?php
// ============================================================
// Clients / Leads — Victoria Visa Consultants CRM
// ============================================================
require_once 'includes/db.php';
require_once 'includes/header.php';

$employees_list = $pdo->query("SELECT id, full_name FROM employees ORDER BY full_name")->fetchAll();

// ---- ACTIONS ----
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'save') {
        $fields = ['full_name','email','phone','nationality','passport_number','education',
                   'visa_type','destination','pipeline','lead_quality','call_status',
                   'status','previous_visa','platform','comments','follow_up_date'];
        $data = [];
        foreach ($fields as $f) $data[$f] = trim($_POST[$f] ?? '');
        $data['assigned_to'] = $_POST['assigned_to'] ?: null;
        $data['follow_up_date'] = $data['follow_up_date'] ?: null;

        $id = intval($_POST['id'] ?? 0);
        if ($id) {
            $sets = implode(',', array_map(fn($k) => "$k=:$k", $fields));
            $sets .= ",assigned_to=:assigned_to";
            $stmt = $pdo->prepare("UPDATE clients SET $sets WHERE id=:id");
            $data['id'] = $id;
            $stmt->execute($data);
            $msg = 'Lead updated successfully.';
        } else {
            $cols = implode(',', array_keys($data));
            $placeholders = ':' . implode(',:', array_keys($data));
            $stmt = $pdo->prepare("INSERT INTO clients ($cols) VALUES ($placeholders)");
            $stmt->execute($data);
            $newId = $pdo->lastInsertId();
            // insert default documents
            foreach (['Passport Copy','Bank Statements','Employment Letter','Travel Insurance','Invitation Letter','Passport Photos'] as $doc) {
                $pdo->prepare("INSERT INTO documents (client_id,doc_name) VALUES (?,?)")->execute([$newId,$doc]);
            }
            $msg = 'Lead added successfully.';
        }
    }

    if ($action === 'delete') {
        $id = intval($_POST['id']);
        $pdo->prepare("DELETE FROM clients WHERE id=?")->execute([$id]);
        $msg = 'Lead deleted.';
    }

    if ($action === 'add_note') {
        $pdo->prepare("INSERT INTO notes (client_id,author_id,note) VALUES (?,?,?)")
            ->execute([intval($_POST['client_id']), $_SESSION['user_id'], trim($_POST['note'])]);
        $msg = 'Note added.';
    }

    if ($action === 'update_doc') {
        $pdo->prepare("UPDATE documents SET status=? WHERE id=? AND client_id=?")
            ->execute([$_POST['status'], intval($_POST['doc_id']), intval($_POST['client_id'])]);
        $msg = 'Document updated.';
    }

    if ($action === 'update_pipeline') {
        $pdo->prepare("UPDATE clients SET pipeline=? WHERE id=?")->execute([$_POST['pipeline'], intval($_POST['client_id'])]);
        $msg = 'Stage updated.';
    }
}

// ---- SINGLE CLIENT VIEW ----
$viewId = intval($_GET['view'] ?? 0);
if ($viewId) {
    $client = $pdo->prepare("SELECT c.*,e.full_name as agent_name FROM clients c LEFT JOIN employees e ON c.assigned_to=e.id WHERE c.id=?");
    $client->execute([$viewId]);
    $client = $client->fetch();

    $notes = $pdo->prepare("SELECT n.*,e.full_name as author_name FROM notes n LEFT JOIN employees e ON n.author_id=e.id WHERE n.client_id=? ORDER BY n.created_at DESC");
    $notes->execute([$viewId]);
    $notes = $notes->fetchAll();

    $docs = $pdo->prepare("SELECT * FROM documents WHERE client_id=? ORDER BY id");
    $docs->execute([$viewId]);
    $docs = $docs->fetchAll();
    if (empty($docs)) {
        foreach (['Passport Copy','Bank Statements','Employment Letter','Travel Insurance','Invitation Letter','Passport Photos'] as $doc) {
            $pdo->prepare("INSERT INTO documents (client_id,doc_name) VALUES (?,?)")->execute([$viewId,$doc]);
        }
        $docs = $pdo->prepare("SELECT * FROM documents WHERE client_id=?")->execute([$viewId]) ? $pdo->query("SELECT * FROM documents WHERE client_id=$viewId")->fetchAll() : [];
    }

    $pipeline_stages = ['New Lead','Contacted','Consultation Booked','Documents Submitted','Application Submitted','Approved','Rejected'];
    $docStatuses = ['Pending','Received','N/A'];
    $docColors = ['Pending'=>'#f59e0b','Received'=>'#10b981','N/A'=>'#94a3b8'];
    $docIcons  = ['Pending'=>'clock','Received'=>'check-circle','N/A'=>'minus-circle'];
?>
<!-- Back -->
<a href="clients.php" class="back-link"><i data-feather="arrow-left"></i> Back to Leads</a>

<?php if ($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>

<div class="profile-grid">
    <!-- LEFT PANEL -->
    <div class="profile-left">
        <div class="card profile-card">
            <div class="profile-header">
                <div class="profile-avatar"><?= strtoupper(substr($client['full_name'],0,1)) ?></div>
                <h2><?= htmlspecialchars($client['full_name']) ?></h2>
                <span class="badge" style="background:<?= getPipelineColor($client['pipeline']) ?>20;color:<?= getPipelineColor($client['pipeline']) ?>"><?= $client['pipeline'] ?></span>
            </div>
            <div class="profile-actions">
                <button class="btn btn-gold btn-sm" onclick="document.getElementById('editModal').style.display='flex'">
                    <i data-feather="edit-2"></i> Edit
                </button>
                <form method="POST" style="display:inline" onsubmit="return confirm('Delete this lead?')">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= $viewId ?>">
                    <button class="btn btn-danger btn-sm"><i data-feather="trash-2"></i> Delete</button>
                </form>
            </div>
            <div class="profile-details">
                <?php
                $fields = [
                    ['mail','Email',$client['email']],
                    ['phone','Phone',$client['phone']],
                    ['globe','Nationality',$client['nationality']],
                    ['credit-card','Passport',$client['passport_number']],
                    ['send','Visa Type',formatVisaType($client['visa_type'])],
                    ['map-pin','Destination',$client['destination']],
                    ['book-open','Education',$client['education']],
                    ['user','Assigned To',$client['agent_name'] ?? '—'],
                    ['calendar','Follow Up',$client['follow_up_date'] ? date('d M Y', strtotime($client['follow_up_date'])) : '—'],
                    ['monitor','Platform',strtoupper($client['platform'] ?? '—')],
                    ['phone-call','Call Status',$client['call_status'] ?? '—'],
                    ['clock','Created',date('d M Y', strtotime($client['created_at']))],
                ];
                foreach ($fields as [$icon,$label,$val]):
                ?>
                <div class="detail-row">
                    <span class="detail-label"><i data-feather="<?= $icon ?>"></i><?= $label ?></span>
                    <span class="detail-val"><?= htmlspecialchars($val ?: '—') ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Pipeline Stage Mover -->
        <div class="card">
            <div class="card-header"><h3>Move Pipeline Stage</h3></div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="action" value="update_pipeline">
                    <input type="hidden" name="client_id" value="<?= $viewId ?>">
                    <?php foreach ($pipeline_stages as $stage): ?>
                    <button type="submit" name="pipeline" value="<?= $stage ?>"
                        class="pipeline-btn <?= $client['pipeline'] === $stage ? 'active' : '' ?>"
                        style="<?= $client['pipeline'] === $stage ? 'background:'.getPipelineColor($stage).';color:#fff;border-color:'.getPipelineColor($stage) : '' ?>">
                        <?= $client['pipeline'] === $stage ? '●' : '○' ?> <?= $stage ?>
                    </button>
                    <?php endforeach; ?>
                </form>
            </div>
        </div>
    </div>

    <!-- RIGHT PANEL -->
    <div class="profile-right">
        <!-- Documents -->
        <div class="card">
            <div class="card-header"><h3><i data-feather="folder"></i> Document Tracking</h3></div>
            <div class="card-body">
                <div class="doc-grid">
                    <?php foreach ($docs as $doc): ?>
                    <form method="POST" class="doc-item" style="border-color:<?= $docColors[$doc['status']] ?>">
                        <input type="hidden" name="action" value="update_doc">
                        <input type="hidden" name="client_id" value="<?= $viewId ?>">
                        <input type="hidden" name="doc_id" value="<?= $doc['id'] ?>">
                        <div class="doc-icon" style="color:<?= $docColors[$doc['status']] ?>">
                            <i data-feather="<?= $docIcons[$doc['status']] ?>"></i>
                        </div>
                        <div class="doc-name"><?= htmlspecialchars($doc['doc_name']) ?></div>
                        <select name="status" onchange="this.form.submit()" class="doc-select" style="color:<?= $docColors[$doc['status']] ?>">
                            <?php foreach ($docStatuses as $s): ?>
                            <option <?= $doc['status']===$s?'selected':'' ?>><?= $s ?></option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Notes -->
        <div class="card">
            <div class="card-header"><h3><i data-feather="message-square"></i> Activity & Notes</h3></div>
            <div class="card-body">
                <form method="POST" class="note-form">
                    <input type="hidden" name="action" value="add_note">
                    <input type="hidden" name="client_id" value="<?= $viewId ?>">
                    <textarea name="note" placeholder="Add a note or activity log..." required></textarea>
                    <button type="submit" class="btn btn-primary btn-sm">Add Note</button>
                </form>
                <div class="notes-list">
                    <?php if (empty($notes)): ?>
                    <p class="text-muted">No notes yet.</p>
                    <?php else: foreach ($notes as $note): ?>
                    <div class="note-item">
                        <div class="note-text"><?= nl2br(htmlspecialchars($note['note'])) ?></div>
                        <div class="note-meta"><?= htmlspecialchars($note['author_name'] ?? 'System') ?> · <?= date('d M Y H:i', strtotime($note['created_at'])) ?></div>
                    </div>
                    <?php endforeach; endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- EDIT MODAL -->
<div class="modal-overlay" id="editModal" style="display:none" onclick="if(event.target===this)this.style.display='none'">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Edit Lead</h3>
            <button onclick="document.getElementById('editModal').style.display='none'" class="modal-close">✕</button>
        </div>
        <form method="POST" class="modal-form">
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="<?= $viewId ?>">
            <?php include '_client_form_fields.php'; ?>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <button type="button" class="btn btn-outline" onclick="document.getElementById('editModal').style.display='none'">Cancel</button>
            </div>
        </form>
    </div>
</div>

<?php
    require_once 'includes/footer.php';
    exit;
}

// ---- LIST VIEW ----
$search   = trim($_GET['search'] ?? '');
$pipeline = $_GET['pipeline'] ?? '';
$visa     = $_GET['visa'] ?? '';
$dest     = $_GET['dest'] ?? '';
$assigned = $_GET['assigned'] ?? '';

$where = ['1=1'];
$params = [];
if ($search) {
    $where[] = "(c.full_name LIKE ? OR c.email LIKE ? OR c.phone LIKE ? OR c.passport_number LIKE ?)";
    $params = array_merge($params, ["%$search%","%$search%","%$search%","%$search%"]);
}
if ($pipeline) { $where[] = "c.pipeline=?"; $params[] = $pipeline; }
if ($visa)     { $where[] = "c.visa_type=?"; $params[] = $visa; }
if ($dest)     { $where[] = "c.destination=?"; $params[] = $dest; }
if ($assigned) { $where[] = "c.assigned_to=?"; $params[] = $assigned; }

$whereSQL = implode(' AND ', $where);
$stmt = $pdo->prepare("SELECT c.*,e.full_name as agent_name FROM clients c LEFT JOIN employees e ON c.assigned_to=e.id WHERE $whereSQL ORDER BY c.created_at DESC");
$stmt->execute($params);
$clients = $stmt->fetchAll();

$visaTypes = ['visit_visa','tourist_visa','study_visa','work_visa','family_reunion','business_conference_visa','transit_visa'];
$destinations = ['Australia','Canada','USA','UK','Schengen','Europe','UAE','New Zealand','Other'];
$pipelineStages = ['New Lead','Contacted','Consultation Booked','Documents Submitted','Application Submitted','Approved','Rejected'];
?>

<!-- Page header -->
<div class="page-header">
    <div>
        <h2>Leads & Clients</h2>
        <p class="text-muted"><?= count($clients) ?> leads found</p>
    </div>
    <button class="btn btn-gold" onclick="document.getElementById('addModal').style.display='flex'">
        <i data-feather="user-plus"></i> Add Lead
    </button>
</div>

<?php if ($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>

<!-- Filters -->
<div class="card filter-bar">
    <form method="GET" class="filter-form">
        <div class="input-icon flex1">
            <i data-feather="search"></i>
            <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search name, email, phone, passport…">
        </div>
        <select name="pipeline">
            <option value="">All Stages</option>
            <?php foreach ($pipelineStages as $s): ?>
            <option <?= $pipeline===$s?'selected':'' ?>><?= $s ?></option>
            <?php endforeach; ?>
        </select>
        <select name="visa">
            <option value="">All Visa Types</option>
            <?php foreach ($visaTypes as $v): ?>
            <option value="<?= $v ?>" <?= $visa===$v?'selected':'' ?>><?= formatVisaType($v) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="dest">
            <option value="">All Destinations</option>
            <?php foreach ($destinations as $d): ?>
            <option <?= $dest===$d?'selected':'' ?>><?= $d ?></option>
            <?php endforeach; ?>
        </select>
        <select name="assigned">
            <option value="">All Agents</option>
            <?php foreach ($employees_list as $e): ?>
            <option value="<?= $e['id'] ?>" <?= $assigned==$e['id']?'selected':'' ?>><?= htmlspecialchars($e['full_name']) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary"><i data-feather="filter"></i> Filter</button>
        <a href="clients.php" class="btn btn-outline">Clear</a>
    </form>
</div>

<!-- Table -->
<div class="card">
    <div class="card-body p0">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Name</th><th>Email</th><th>Phone</th><th>Visa Type</th>
                    <th>Destination</th><th>Quality</th><th>Pipeline</th>
                    <th>Agent</th><th>Follow Up</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($clients)): ?>
            <tr><td colspan="10" class="text-center text-muted" style="padding:40px">No leads found.</td></tr>
            <?php else: foreach ($clients as $c): ?>
            <tr>
                <td>
                    <div class="name-cell">
                        <div class="avatar-sm"><?= strtoupper(substr($c['full_name'],0,1)) ?></div>
                        <a href="clients.php?view=<?= $c['id'] ?>"><?= htmlspecialchars($c['full_name']) ?></a>
                    </div>
                </td>
                <td class="text-muted small"><?= htmlspecialchars($c['email'] ?: '—') ?></td>
                <td class="text-muted small"><?= htmlspecialchars($c['phone'] ?: '—') ?></td>
                <td><?= formatVisaType($c['visa_type']) ?></td>
                <td><?= htmlspecialchars($c['destination'] ?: '—') ?></td>
                <td>
                    <?php if ($c['lead_quality']): ?>
                    <span class="badge" style="background:<?= getQualityColor($c['lead_quality']) ?>20;color:<?= getQualityColor($c['lead_quality']) ?>"><?= $c['lead_quality'] ?></span>
                    <?php else: ?>—<?php endif; ?>
                </td>
                <td><span class="badge" style="background:<?= getPipelineColor($c['pipeline']) ?>20;color:<?= getPipelineColor($c['pipeline']) ?>"><?= $c['pipeline'] ?></span></td>
                <td><?= htmlspecialchars($c['agent_name'] ?? '—') ?></td>
                <td class="small"><?= $c['follow_up_date'] ? date('d M Y', strtotime($c['follow_up_date'])) : '—' ?></td>
                <td>
                    <div class="action-btns">
                        <a href="clients.php?view=<?= $c['id'] ?>" class="btn btn-xs btn-outline">View</a>
                        <form method="POST" style="display:inline" onsubmit="return confirm('Delete this lead?')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $c['id'] ?>">
                            <button class="btn btn-xs btn-danger">Del</button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ADD MODAL -->
<div class="modal-overlay" id="addModal" style="display:none" onclick="if(event.target===this)this.style.display='none'">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Add New Lead</h3>
            <button onclick="document.getElementById('addModal').style.display='none'" class="modal-close">✕</button>
        </div>
        <form method="POST" class="modal-form">
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="0">
            <?php
            $client = null;
            include '_client_form_fields.php';
            ?>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Save Lead</button>
                <button type="button" class="btn btn-outline" onclick="document.getElementById('addModal').style.display='none'">Cancel</button>
            </div>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
