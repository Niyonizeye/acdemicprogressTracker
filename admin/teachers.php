<?php
// admin/teachers.php
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/functions.php';
requireRole('admin');
$db=getDB();$pageTitle='Teachers';$activePage='teachers';$msg='';

if($_SERVER['REQUEST_METHOD']==='POST'){
    csrfVerify();
    if(($_POST['action']??'')==='add'){
        $fn=trim($_POST['full_name']??'');$un=trim($_POST['username']??'');
        $pw=$_POST['password']??'';$em=trim($_POST['email']??'');$ph=trim($_POST['phone']??'');
        if($fn&&$un&&$pw){
            try{
                $db->beginTransaction();
                $s=$db->prepare("INSERT INTO users(username,password_hash,role_id,full_name,email)VALUES(?,?,2,?,?)");
                $s->execute([$un,password_hash($pw,PASSWORD_BCRYPT),$fn,$em]);
                $uid=$db->lastInsertId();
                $db->prepare("INSERT INTO teachers(user_id,phone)VALUES(?,?)")->execute([$uid,$ph]);
                $db->commit();
                $msg=alertHtml('success',"Teacher <strong>$fn</strong> added.");
            }catch(PDOException $e){$db->rollBack();$msg=alertHtml('error',$e->getMessage());}
        }else{$msg=alertHtml('error','Fill required fields.');}
    }
    if(($_POST['action']??'')==='delete'){
        $db->prepare("DELETE FROM teachers WHERE id=?")->execute([(int)$_POST['teacher_id']]);
        $msg=alertHtml('success','Teacher deleted.');
    }
}
include __DIR__.'/../includes/header.php';
$teachers=$db->query("SELECT t.*,u.full_name,u.email,u.username FROM teachers t JOIN users u ON u.id=t.user_id ORDER BY u.full_name")->fetchAll();
$subjects=getAllSubjects($db);
?>
<?=$msg?>
<div style="display:flex;justify-content:flex-end;margin-bottom:20px">
  <button class="btn btn-accent btn-sm" onclick="document.getElementById('add-modal').style.display='flex'">+ Add Teacher</button>
</div>
<div class="grid-3">
<?php foreach($teachers as $t):
  $mySubs=$db->prepare("SELECT name,code FROM subjects WHERE teacher_id=?");
  $mySubs->execute([$t['id']]);$mySubs=$mySubs->fetchAll();
  $markCount=$db->prepare("SELECT COUNT(*) FROM marks m JOIN subjects s ON s.id=m.subject_id WHERE s.teacher_id=?");
  $markCount->execute([$t['id']]);$mc=$markCount->fetchColumn();
?>
<div class="card" style="padding:20px">
  <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px">
    <div style="width:44px;height:44px;border-radius:50%;background:linear-gradient(135deg,var(--accent2),var(--accent));display:flex;align-items:center;justify-content:center;font-weight:800;font-size:1.1rem;flex-shrink:0"><?=mb_substr($t['full_name'],0,1)?></div>
    <div>
      <div style="font-weight:700"><?=clean($t['full_name'])?></div>
      <div style="color:var(--text2);font-size:.78rem"><?=clean($t['email'])?></div>
    </div>
  </div>
  <div style="font-size:.75rem;color:var(--text2);margin-bottom:5px">SUBJECTS (<?=count($mySubs)?>)</div>
  <div style="display:flex;gap:4px;flex-wrap:wrap;margin-bottom:10px">
    <?php foreach($mySubs as $s): ?><span class="badge badge-blue"><?=clean($s['code'])?></span><?php endforeach; ?>
    <?php if(empty($mySubs)): ?><span class="text-muted" style="font-size:.8rem">None assigned</span><?php endif; ?>
  </div>
  <div style="font-size:.8rem;color:var(--text2)"><?=$mc?> marks entered</div>
  <hr class="divider">
  <form method="POST" style="display:inline" onsubmit="return confirmDelete()">
    <input type="hidden" name="csrf_token" value="<?=csrfToken()?>">
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="teacher_id" value="<?=$t['id']?>">
    <button class="btn btn-danger btn-sm">Delete</button>
  </form>
</div>
<?php endforeach; ?>
<?php if(empty($teachers)): ?><div class="empty-state" style="grid-column:1/-1"><span class="empty-icon">👨‍🏫</span><h3>No teachers yet</h3></div><?php endif; ?>
</div>

<!-- ADD MODAL -->
<div id="add-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.6);backdrop-filter:blur(4px);z-index:1000;align-items:center;justify-content:center">
  <div style="background:var(--surface);border:1px solid var(--border);border-radius:18px;padding:28px;width:500px;max-width:95vw">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
      <h3>Add Teacher</h3><button onclick="document.getElementById('add-modal').style.display='none'" style="background:none;border:none;color:var(--text2);cursor:pointer;font-size:1.2rem">✕</button>
    </div>
    <form method="POST">
      <input type="hidden" name="csrf_token" value="<?=csrfToken()?>">
      <input type="hidden" name="action" value="add">
      <div class="form-row">
        <div class="form-group"><label class="field-label">Full Name *</label><input class="input-field" name="full_name" required></div>
        <div class="form-group"><label class="field-label">Email</label><input class="input-field" name="email" type="email"></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="field-label">Username *</label><input class="input-field" name="username" required></div>
        <div class="form-group"><label class="field-label">Password *</label><input class="input-field" type="password" name="password" required></div>
      </div>
      <div class="form-group"><label class="field-label">Phone</label><input class="input-field" name="phone" placeholder="+250..."></div>
      <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:10px">
        <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('add-modal').style.display='none'">Cancel</button>
        <button type="submit" class="btn btn-accent btn-sm">Add Teacher</button>
      </div>
    </form>
  </div>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>
