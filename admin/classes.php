<?php
// admin/classes.php
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/functions.php';
requireRole('admin');
$db=getDB();$pageTitle='Classes';$activePage='classes';$msg='';

if($_SERVER['REQUEST_METHOD']==='POST'){
    csrfVerify();
    if(($_POST['action']??'')==='add'){
        $name=trim($_POST['name']??'');$year=(int)($_POST['year']??2025);
        if($name){$db->prepare("INSERT INTO classes(name,academic_year)VALUES(?,?)")->execute([$name,$year]);$msg=alertHtml('success',"Class <strong>$name</strong> added.");}
    }
    if(($_POST['action']??'')==='delete'){$db->prepare("DELETE FROM classes WHERE id=?")->execute([(int)$_POST['class_id']]);$msg=alertHtml('success','Class deleted.');}
}
include __DIR__.'/../includes/header.php';
$termId=(int)($activeTerm['id']??1);
$classes=$db->query("SELECT c.*,COUNT(s.id) AS student_count FROM classes c LEFT JOIN students s ON s.class_id=c.id GROUP BY c.id ORDER BY c.name")->fetchAll();
?>
<?=$msg?>
<div style="display:flex;justify-content:flex-end;margin-bottom:20px">
  <button class="btn btn-accent btn-sm" onclick="document.getElementById('add-modal').style.display='flex'">+ Add Class</button>
</div>
<div class="grid-3">
  <?php foreach($classes as $c):
    $studs=$db->prepare("SELECT s.id,u.full_name FROM students s JOIN users u ON u.id=s.user_id WHERE s.class_id=? ORDER BY u.full_name");
    $studs->execute([$c['id']]);$studs=$studs->fetchAll();
    $avgStmt=$db->prepare("SELECT ROUND(AVG((test_score+assignment+exam_score)/120*100),1) FROM marks m JOIN students s ON s.id=m.student_id WHERE s.class_id=? AND m.term_id=?");
    $avgStmt->execute([$c['id'],$termId]);$avg=$avgStmt->fetchColumn();
  ?>
  <div class="card">
    <div style="font-size:1.8rem;margin-bottom:8px">🏫</div>
    <h3 style="margin-bottom:4px"><?=clean($c['name'])?></h3>
    <div class="text-muted" style="font-size:.82rem;margin-bottom:14px">Academic Year <?=$c['academic_year']?></div>
    <div style="display:flex;gap:20px;margin-bottom:14px">
      <div><div style="font-size:1.4rem;font-weight:800;color:var(--accent)"><?=$c['student_count']?></div><div class="text-muted" style="font-size:.75rem">Students</div></div>
      <div><div style="font-size:1.4rem;font-weight:800;color:<?=$avg>=70?'var(--green)':'var(--amber)'?>"><?=$avg??0?>%</div><div class="text-muted" style="font-size:.75rem">Class Avg</div></div>
    </div>
    <div class="text-muted" style="font-size:.75rem;margin-bottom:6px">STUDENTS</div>
    <?php foreach($studs as $s): ?><div style="font-size:.85rem;padding:3px 0;border-bottom:1px solid var(--border)"><?=clean($s['full_name'])?></div><?php endforeach; ?>
    <?php if(empty($studs)): ?><div class="text-muted" style="font-size:.8rem">No students assigned</div><?php endif; ?>
    <hr class="divider">
    <form method="POST" style="display:inline" onsubmit="return confirmDelete()">
      <input type="hidden" name="csrf_token" value="<?=csrfToken()?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="class_id" value="<?=$c['id']?>">
      <button class="btn btn-danger btn-sm">Delete Class</button>
    </form>
  </div>
  <?php endforeach; ?>
  <?php if(empty($classes)): ?><div class="empty-state" style="grid-column:1/-1"><span class="empty-icon">🏫</span><h3>No classes yet</h3></div><?php endif; ?>
</div>

<div id="add-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.6);backdrop-filter:blur(4px);z-index:1000;align-items:center;justify-content:center">
  <div style="background:var(--surface);border:1px solid var(--border);border-radius:18px;padding:28px;width:380px;max-width:95vw">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
      <h3>Add Class</h3><button onclick="document.getElementById('add-modal').style.display='none'" style="background:none;border:none;color:var(--text2);cursor:pointer;font-size:1.2rem">✕</button>
    </div>
    <form method="POST">
      <input type="hidden" name="csrf_token" value="<?=csrfToken()?>"><input type="hidden" name="action" value="add">
      <div class="form-group"><label class="field-label">Class Name *</label><input class="input-field" name="name" required placeholder="e.g. S6 PCB"></div>
      <div class="form-group"><label class="field-label">Academic Year</label><input class="input-field" name="year" type="number" value="2025" min="2020" max="2030"></div>
      <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:10px">
        <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('add-modal').style.display='none'">Cancel</button>
        <button type="submit" class="btn btn-accent btn-sm">Add Class</button>
      </div>
    </form>
  </div>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>
