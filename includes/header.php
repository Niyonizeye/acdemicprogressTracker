<?php
// includes/header.php – shared HTML head + sidebar
// Expects: $pageTitle (string), $activePage (string)
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= clean($pageTitle ?? 'AcadIQ') ?> – AcadIQ</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<link rel="stylesheet" href="/assets/css/main.css">
</head>
<body>
<div class="app-layout">

  <!-- ── SIDEBAR ── -->
  <nav class="sidebar" id="sidebar">
    <div class="sidebar-header">
      <a href="/<?= currentRole() ?>/dashboard.php" class="sidebar-logo">
        <div class="sidebar-logo-icon">🎓</div>
        Acad<span style="color:var(--accent)">IQ</span>
      </a>
      <div class="sidebar-role">
        <span class="role-badge"><?= ucfirst(currentRole()) ?></span>
      </div>
    </div>

    <div class="sidebar-nav">
<?php
$role = currentRole();

$menus = [
  'admin' => [
    'Overview'   => [
      ['dashboard',         '📊', 'Dashboard',         '/admin/dashboard.php'],
      ['reports',           '📈', 'Reports',            '/admin/reports.php'],
    ],
    'Management' => [
      ['students',          '🧑‍🎓', 'Students',          '/admin/students.php'],
      ['teachers',          '👨‍🏫', 'Teachers',          '/admin/teachers.php'],
      ['subjects',          '📚', 'Subjects',           '/admin/subjects.php'],
      ['classes',           '🏫', 'Classes',            '/admin/classes.php'],
    ],
    'Academic'   => [
      ['marks',             '📝', 'All Marks',          '/admin/marks.php'],
      ['attendance',        '📋', 'Attendance',         '/admin/attendance.php'],
      ['terms',             '📅', 'Terms',              '/admin/terms.php'],
    ],
  ],
  'teacher' => [
    'Overview' => [
      ['dashboard',         '📊', 'Dashboard',          '/teacher/dashboard.php'],
    ],
    'Manage' => [
      ['enter-marks',       '📝', 'Enter Marks',        '/teacher/enter_marks.php'],
      ['attendance',        '📋', 'Attendance',         '/teacher/attendance.php'],
      ['remarks',           '💬', 'Remarks',            '/teacher/remarks.php'],
    ],
    'View' => [
      ['my-students',       '🧑‍🎓', 'My Students',       '/teacher/my_students.php'],
    ],
  ],
  'student' => [
    'My Progress' => [
      ['dashboard',         '📊', 'Dashboard',          '/student/dashboard.php'],
      ['marks',             '📝', 'My Marks',           '/student/marks.php'],
      ['attendance',        '📋', 'Attendance',         '/student/attendance.php'],
      ['remarks',           '💬', 'Remarks',            '/student/remarks.php'],
      ['progress',          '📈', 'Progress Chart',     '/student/progress.php'],
    ],
  ],
];

foreach ($menus[$role] ?? [] as $section => $items): ?>
      <div class="nav-section-label"><?= $section ?></div>
  <?php foreach ($items as [$id, $icon, $label, $href]): ?>
      <a href="<?= $href ?>" class="nav-item <?= ($activePage ?? '') === $id ? 'active' : '' ?>">
        <span class="nav-icon"><?= $icon ?></span><?= $label ?>
      </a>
  <?php endforeach; ?>
<?php endforeach; ?>
    </div>

    <div class="sidebar-footer">
      <div class="user-info">
        <div class="user-avatar"><?= mb_substr(currentUser()['full_name'], 0, 1) ?></div>
        <div>
          <div class="user-name"><?= clean(currentUser()['full_name']) ?></div>
          <div class="user-email"><?= clean(currentUser()['email'] ?? '') ?></div>
        </div>
      </div>
      <a href="/logout.php" class="btn-logout">← Sign Out</a>
    </div>
  </nav>

  <div class="overlay-bg" id="overlay-bg" onclick="closeSidebar()"></div>

  <!-- ── MAIN ── -->
  <div class="main-content">
    <div class="topbar">
      <div style="display:flex;align-items:center;gap:14px">
        <button class="hamburger" onclick="openSidebar()">☰</button>
        <h1 class="page-title"><?= clean($pageTitle ?? 'Dashboard') ?></h1>
      </div>
      <div class="topbar-right">
        <?php
        $db    = getDB();
        $terms = getAllTerms($db);
        $selTerm = $_GET['term_id'] ?? ($_SESSION['active_term_id'] ?? ($terms[1]['id'] ?? 2));
        ?>
        <form method="GET" style="display:flex;align-items:center;gap:7px;background:var(--surface2);padding:5px 10px;border-radius:8px">
          <span style="font-size:.82rem;color:var(--text2)">📅</span>
          <select name="term_id" class="select-inline" onchange="this.form.submit()">
            <?php foreach ($terms as $t): ?>
              <option value="<?= $t['id'] ?>" <?= $t['id'] == $selTerm ? 'selected' : '' ?>>
                Term <?= $t['term_number'] ?> – <?= $t['academic_year'] ?>
              </option>
            <?php endforeach; ?>
          </select>
        </form>
      </div>
    </div>
    <div class="content-area">
<?php
// Store selected term in session
if (isset($_GET['term_id'])) {
    $_SESSION['active_term_id'] = (int)$_GET['term_id'];
}
$activeTerm = getTermById($db, (int)$selTerm) ?? ($terms[0] ?? null);
