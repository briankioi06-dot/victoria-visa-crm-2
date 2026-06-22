<?php
// Shared form fields for add/edit client modals
$visaTypes = ['visit_visa','tourist_visa','study_visa','work_visa','family_reunion','business_conference_visa','transit_visa'];
$destinations = ['Australia','Canada','USA','UK','Schengen','Europe','UAE','New Zealand','Other'];
$pipelineStages = ['New Lead','Contacted','Consultation Booked','Documents Submitted','Application Submitted','Approved','Rejected'];
$callStatuses = ['','Answered','Unanswered','Mteja','Busy','Not Called'];
$qualities = ['','Warm Lead','Cold Lead','Hot Lead'];
$employees_ff = $pdo->query("SELECT id,full_name FROM employees ORDER BY full_name")->fetchAll();
$v = $client ?? [];
function fv($v,$k,$default=''){return htmlspecialchars($v[$k]??$default);}
?>
<div class="form-grid">
    <div class="form-group"><label>Full Name *</label><input name="full_name" value="<?=fv($v,'full_name')?>" required></div>
    <div class="form-group"><label>Email</label><input type="email" name="email" value="<?=fv($v,'email')?>"></div>
    <div class="form-group"><label>Phone</label><input name="phone" value="<?=fv($v,'phone')?>"></div>
    <div class="form-group"><label>Nationality</label><input name="nationality" value="<?=fv($v,'nationality','Kenyan')?>"></div>
    <div class="form-group"><label>Passport Number</label><input name="passport_number" value="<?=fv($v,'passport_number')?>"></div>
    <div class="form-group"><label>Education</label><input name="education" value="<?=fv($v,'education')?>"></div>
    <div class="form-group"><label>Visa Type</label>
        <select name="visa_type"><?php foreach($visaTypes as $t): ?><option value="<?=$t?>" <?=($v['visa_type']??'')===$t?'selected':''?>><?=formatVisaType($t)?></option><?php endforeach;?></select>
    </div>
    <div class="form-group"><label>Destination</label>
        <select name="destination"><?php foreach($destinations as $d): ?><option <?=($v['destination']??'')===$d?'selected':''?>><?=$d?></option><?php endforeach;?></select>
    </div>
    <div class="form-group"><label>Pipeline Stage</label>
        <select name="pipeline"><?php foreach($pipelineStages as $s): ?><option <?=($v['pipeline']??'')===$s?'selected':''?>><?=$s?></option><?php endforeach;?></select>
    </div>
    <div class="form-group"><label>Lead Quality</label>
        <select name="lead_quality"><?php foreach($qualities as $q): ?><option value="<?=$q?>" <?=($v['lead_quality']??'')===$q?'selected':''?>><?=$q?:'-'?></option><?php endforeach;?></select>
    </div>
    <div class="form-group"><label>Call Status</label>
        <select name="call_status"><?php foreach($callStatuses as $s): ?><option value="<?=$s?>" <?=($v['call_status']??'')===$s?'selected':''?>><?=$s?:'-'?></option><?php endforeach;?></select>
    </div>
    <div class="form-group"><label>Status</label><input name="status" value="<?=fv($v,'status')?>"></div>
    <div class="form-group"><label>Previous Visa</label>
        <select name="previous_visa"><option value="no" <?=($v['previous_visa']??'no')==='no'?'selected':''?>>No</option><option value="yes" <?=($v['previous_visa']??'')==='yes'?'selected':''?>>Yes</option></select>
    </div>
    <div class="form-group"><label>Platform</label>
        <select name="platform"><option value="">—</option><?php foreach(['fb','ig','organic','referral','other'] as $p): ?><option value="<?=$p?>" <?=($v['platform']??'')===$p?'selected':''?>><?=strtoupper($p)?></option><?php endforeach;?></select>
    </div>
    <div class="form-group"><label>Assigned To</label>
        <select name="assigned_to"><option value="">Unassigned</option><?php foreach($employees_ff as $e): ?><option value="<?=$e['id']?>" <?=($v['assigned_to']??'')==$e['id']?'selected':''?>><?=htmlspecialchars($e['full_name'])?></option><?php endforeach;?></select>
    </div>
    <div class="form-group"><label>Follow Up Date</label><input type="date" name="follow_up_date" value="<?=fv($v,'follow_up_date')?>"></div>
    <div class="form-group" style="grid-column:span 2"><label>Comments</label><textarea name="comments" rows="3"><?=fv($v,'comments')?></textarea></div>
</div>
