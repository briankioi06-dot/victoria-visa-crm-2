<?php
// Included by clients.php when ?view=ID
$pipeline_colors = [
  'New Lead'=>'#6366f1','Contacted'=>'#f59e0b','Consultation Booked'=>'#3b82f6',
  'Documents Submitted'=>'#8b5cf6','Application Submitted'=>'#06b6d4',
  'Approved'=>'#10b981','Rejected'=>'#ef4444'
];
$pipeline_stages = ['New Lead','Contacted','Consultation Booked','Documents Submitted','Application Submitted','Approved','Rejected'];
$doc_status_opts = ['Pending','Received','N/A'];
?>
<div class="profile-back"><a href="clients.php">← Back to Leads</a></div>
<div class="profile-grid">

  <!-- LEFT PANEL -->
  <div class="profile-left">
    <div class="card">
      <div class="profile-hero">
        <div class="avatar-lg"><?= strtoupper(substr($client['full_name'],0,1)) ?></div>
        <h2><?= htmlspecialchars($client['full_name']) ?></h2>
        <span class="badge" style="background:<?= $pipeline_colors[$client['pipeline']] ?>22;color:<?= $pipeline_colors[$client['pipeline']] ?>"><?= $client['pipeline'] ?></span>
      </div>
      <div class="profile-actions">
        <button class="btn btn-gold btn-sm" onclick="editClient(<?= htmlspecialchars(json_encode($client)) ?>)">Edit</button>
        <form method="POST" action="clients.php" style="display:inline" onsubmit="return confirm('Delete?')">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= $client['id'] ?>">
          <button type="submit" class="btn btn-red btn-sm">Delete</button>
        </form>
      </div>
      <div class="profile-details">
        <?php
        $details = [
          ['📧','Email',$client['email']],
          ['📞','Phone',$client['phone']],
          ['🌍','Nationality',$client['nationality']],
          ['📋','Passport',$client['passport_number']],
          ['✈','Visa Type',ucwords(str_replace('_',' ',$client['visa_type']))],
          ['🗺','Destination',$client['destination']],
          ['🎓','Education',$client['education']],
          ['👤','Assigned',$client['agent_name']??'Unassigned'],
          ['📱','Platform',strtoupper($client['platform']??'—')],
          ['📞','Call Status',$client['call_status']??'—'],
          ['📅','Follow Up', $client['follow_up_date']?date('d M Y',strtotime($client['follow_up_date'])):'—'],
          ['🎯','Lead Quality',$client['lead_quality']??'—'],
        ];
        foreach ($details as [$icon,$label,$val]): ?>
        <div class="detail-row">
          <span class="detail-label"><?= $icon ?> <?= $label ?></span>
          <span class="detail-value"><?= htmlspecialchars($val??'—') ?></span>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Pipeline Mover -->
    <div class="card" style="margin-top:16px">
      <div class="card-header"><h3>Move Stage</h3></div>
      <div class="card-body">
        <?php foreach ($pipeline_stages as $stage):
          $active = $client['pipeline'] === $stage;
          $col    = $pipeline_colors[$stage];
        ?>
        <button class="pipeline-btn <?= $active?'active':'' ?>"
          style="<?= $active?"background:$col;color:#fff;border-color:$col":"" ?>"
          onclick="updatePipeline(<?= $client['id'] ?>,'<?= $stage ?>', this)">
          <?= $active?'●':'○' ?> <?= $stage ?>
        </button>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- RIGHT PANEL -->
  <div class="profile-right">

    <!-- Documents -->
    <div class="card">
      <div class="card-header"><h3>📁 Document Tracking</h3></div>
      <div class="card-body">
        <div class="doc-grid">
          <?php foreach ($docs as $doc):
            $cls = $doc['doc_status']==='Received'?'doc-ok':($doc['doc_status']==='N/A'?'doc-na':'doc-pending');
            $emoji = $doc['doc_status']==='Received'?'✅':($doc['doc_status']==='N/A'?'➖':'⏳');
          ?>
          <div class="doc-card <?= $cls ?>">
            <div class="doc-emoji"><?= $emoji ?></div>
            <div class="doc-name"><?= htmlspecialchars($doc['doc_name']) ?></div>
            <select class="doc-select" onchange="updateDoc(<?= $doc['id'] ?>,this.value)">
              <?php foreach ($doc_status_opts as $opt): ?>
              <option <?= $doc['doc_status']===$opt?'selected':'' ?>><?= $opt ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- Notes / Activity -->
    <div class="card" style="margin-top:16px">
      <div class="card-header"><h3>📝 Activity &amp; Notes</h3></div>
      <div class="card-body">
        <div class="note-form">
          <textarea id="new-note" placeholder="Add a note or activity log..." rows="3"></textarea>
          <button class="btn btn-primary btn-sm" onclick="addNote(<?= $client['id'] ?>)">Add Note</button>
        </div>
        <div class="notes-list" id="notes-list">
          <?php if (empty($notes)): ?>
          <p class="text-muted text-center">No notes yet.</p>
          <?php endif; ?>
          <?php foreach ($notes as $note): ?>
          <div class="note-item">
            <div class="note-text"><?= nl2br(htmlspecialchars($note['note'])) ?></div>
            <div class="note-meta"><?= htmlspecialchars($note['author_name']??'System') ?> · <?= date('d M Y H:i',strtotime($note['created_at'])) ?></div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- Pass client ID to JS for AJAX -->
<script>window._clientId = <?= $client['id'] ?>;</script>
