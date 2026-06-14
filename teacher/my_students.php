<?php
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/functions.php';
requireRole('teacher');
$db=getDB();$pageTitle='My Students';$activePage='my-students';
$teacherId=(int)($_SESSION['teacher_id']??0);
include __DIR__.'/../includes/header.php';
$termId=(int)($activeTerm['id']??1);

// Students who have marks in this teacher's subjects
$subQ=$db->prepare("SELECT id FROM subjects WHERE teacher_id=?");$subQ->execute([$teacherId]);
$subIds=array_column($subQ->fetchAll(),'id');

$students=$db->query("SELECT s.id,u.full_name,c.name AS class_name,s.reg_number,s.combination FROM students s JOIN users u ON u.id=s.user_id JOIN classes c ON c.id=s.class_id ORDER BY u.full_name")->fetchAll();
?>
<div class="card">
  <div class="card-header"><h3 class="card-title">My Students – Term <?=$activeTerm['term_number']??''?></h3></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Reg No.</th><th>Name</th><th>Class</th><th class="center">Marks Entered</th><th class="center">Avg Score</th><th class="center">Grade</th><th>Attendance</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach($students as $s):
          $marksCount=0;$avg=null;
          if($subIds){
              $in=implode(',',array_fill(0,count($subIds),'?'));
              $mc=$db->prepare("SELECT COUNT(*),ROUND(AVG((test_score+assignment+exam_score)/120*100),1) FROM marks WHERE student_id=? AND subject_id IN($in) AND term_id=?");
              $mc->execute([$s['id'],...$subIds,$termId]);
              [$marksCount,$avg]=$mc->fetch(PDO::FETCH_NUM);
          }
          $att=getStudentAttendance($db,$s['id'],$termId);
          $attPct=$att?round($att['days_present']/$att['total_days']*100,1):null;
          $grade=$avg!==null?computeGrade((float)$avg):null;
        ?>
        <tr>
          <td class="text-muted" style="font-size:.8rem"><?=clean($s['reg_number'])?></td>
          <td><strong><?=clean($s['full_name'])?></strong></td>
          <td><span class="badge badge-blue"><?=clean($s['class_name'])?></span></td>
          <td class="center"><?=$marksCount?></td>
          <td class="center fw-bold"><?=$avg!==null?$avg.'%':'–'?></td>
          <td class="center"><?=$grade?gradeBadge($grade):'–'?></td>
          <td><?=$attPct!==null?attendanceBadge($attPct):'<span class="text-muted">–</span>'?></td>
          <td><a href="/admin/student_report.php?id=<?=$s['id']?>&term_id=<?=$termId?>" class="btn btn-ghost btn-sm">Report</a></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>
