<?php
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/functions.php';
requireRole('teacher');
$db=getDB();$pageTitle='Dashboard';$activePage='dashboard';
include __DIR__.'/../includes/header.php';
$termId=(int)($activeTerm['id']??1);
$teacherId=(int)($_SESSION['teacher_id']??0);

$mySubs=$db->prepare("SELECT * FROM subjects WHERE teacher_id=?");$mySubs->execute([$teacherId]);$mySubs=$mySubs->fetchAll();
$subIds=array_column($mySubs,'id');
$marksCount=0;$avgPct=0;
if($subIds){
    $in=implode(',',array_fill(0,count($subIds),'?'));
    $mc=$db->prepare("SELECT COUNT(*),ROUND(AVG((test_score+assignment+exam_score)/120*100),1) FROM marks WHERE subject_id IN($in) AND term_id=?");
    $mc->execute([...$subIds,$termId]);
    [$marksCount,$avgPct]=$mc->fetch(PDO::FETCH_NUM);
}
$remarkCount=$db->prepare("SELECT COUNT(*) FROM remarks WHERE teacher_id=? AND term_id=?");$remarkCount->execute([$teacherId,$termId]);$remarkCount=$remarkCount->fetchColumn();

// Subject averages for chart
$subjectChartData=[];
foreach($mySubs as $s){
    $v=$db->prepare("SELECT ROUND(AVG((test_score+assignment+exam_score)/120*100),1) FROM marks WHERE subject_id=? AND term_id=?");
    $v->execute([$s['id'],$termId]);
    $subjectChartData[]=['name'=>$s['name'],'avg'=>$v->fetchColumn()??0];
}
?>
<div class="alert alert-info">Welcome back, <strong><?=clean(currentUser()['full_name'])?></strong>! Managing <strong><?=count($mySubs)?></strong> subject(s) this term.</div>
<div class="stats-grid">
  <div class="stat-card"><div class="stat-label">My Subjects</div><div class="stat-value" style="color:var(--accent)"><?=count($mySubs)?></div><div class="stat-icon">📚</div></div>
  <div class="stat-card"><div class="stat-label">Marks Entered</div><div class="stat-value" style="color:var(--green)"><?=$marksCount?></div><div class="stat-sub">Term <?=$activeTerm['term_number']??''?></div><div class="stat-icon">📝</div></div>
  <div class="stat-card"><div class="stat-label">Class Average</div><div class="stat-value" style="color:<?=$avgPct>=70?'var(--green)':'var(--amber)'?>"><?=$avgPct??0?>%</div><div class="stat-icon">📊</div></div>
  <div class="stat-card"><div class="stat-label">Remarks Given</div><div class="stat-value" style="color:var(--accent2)"><?=$remarkCount?></div><div class="stat-icon">💬</div></div>
</div>
<div class="grid-2">
  <div class="card">
    <div class="card-header"><h3 class="card-title">My Subject Averages</h3></div>
    <?php if($subjectChartData): ?>
    <div class="chart-container" style="height:220px"><canvas id="subChart"></canvas></div>
    <?php else: ?><div class="empty-state"><span class="empty-icon">📚</span><h3>No subjects assigned</h3><p>Ask admin to assign subjects.</p></div><?php endif; ?>
  </div>
  <div class="card">
    <div class="card-header"><h3 class="card-title">Quick Actions</h3></div>
    <div style="display:flex;flex-direction:column;gap:10px">
      <a href="/teacher/enter_marks.php" class="btn btn-accent" style="justify-content:flex-start;padding:12px 16px">📝 Enter Student Marks</a>
      <a href="/teacher/attendance.php" class="btn btn-ghost" style="justify-content:flex-start;padding:12px 16px">📋 Update Attendance</a>
      <a href="/teacher/remarks.php" class="btn btn-ghost" style="justify-content:flex-start;padding:12px 16px">💬 Add Remarks</a>
      <a href="/teacher/my_students.php" class="btn btn-ghost" style="justify-content:flex-start;padding:12px 16px">🧑‍🎓 View My Students</a>
    </div>
  </div>
</div>
<?php if($subjectChartData): ?>
<script>
new Chart(document.getElementById('subChart'),{type:'bar',data:{
  labels:<?=json_encode(array_column($subjectChartData,'name'))?>,
  datasets:[{data:<?=json_encode(array_column($subjectChartData,'avg'))?>,
    backgroundColor:['#4f8ef7','#7c5cfc','#2dd4a0','#f5a623','#f25c5c'],borderRadius:6,borderSkipped:false}]
},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}},
  scales:{y:{beginAtZero:true,max:100,grid:{color:'rgba(255,255,255,.05)'}},x:{grid:{display:false}}}}});
</script>
<?php endif; ?>
<?php include __DIR__.'/../includes/footer.php'; ?>
