<?php
// ============================================================
//  includes/functions.php  –  Shared business logic
// ============================================================

// ── Grade computation ────────────────────────────────────────
function computeGrade(float $pct): string {
    if ($pct >= 80) return 'A';
    if ($pct >= 70) return 'B';
    if ($pct >= 60) return 'C';
    if ($pct >= 50) return 'D';
    return 'F';
}

function gradeColor(string $grade): string {
    return match($grade) {
        'A'     => '#2dd4a0',
        'B'     => '#4f8ef7',
        'C'     => '#f5a623',
        'D'     => '#f5a623',
        default => '#f25c5c',
    };
}

function gradeBadge(string $grade): string {
    $cls = match($grade) {
        'A' => 'badge-a', 'B' => 'badge-b',
        'C' => 'badge-c', 'D' => 'badge-d',
        default => 'badge-f',
    };
    return "<span class=\"badge $cls\">$grade</span>";
}

function attendanceBadge(float $pct): string {
    $cls = $pct >= 80 ? 'badge-green' : ($pct >= 60 ? 'badge-amber' : 'badge-red');
    $label = $pct >= 80 ? 'Good' : ($pct >= 60 ? 'Fair' : 'Poor');
    return "<span class=\"badge $cls\">$label ($pct%)</span>";
}

// ── Student marks helpers ────────────────────────────────────
function getStudentTermMarks(PDO $db, int $studentId, int $termId): array {
    $stmt = $db->prepare("
        SELECT vm.*, s.name AS subject_name, s.code AS subject_code
        FROM v_marks vm
        JOIN subjects s ON s.id = vm.subject_id
        WHERE vm.student_id = ? AND vm.term_id = ?
        ORDER BY s.name
    ");
    $stmt->execute([$studentId, $termId]);
    return $stmt->fetchAll();
}

function getStudentAttendance(PDO $db, int $studentId, int $termId): ?array {
    $stmt = $db->prepare("
        SELECT *, ROUND(days_present / total_days * 100, 1) AS percentage
        FROM attendance
        WHERE student_id = ? AND term_id = ?
    ");
    $stmt->execute([$studentId, $termId]);
    return $stmt->fetch() ?: null;
}

function getStudentRemarks(PDO $db, int $studentId, int $termId): array {
    $stmt = $db->prepare("
        SELECT r.*, s.name AS subject_name, u.full_name AS teacher_name
        FROM remarks r
        JOIN subjects s ON s.id = r.subject_id
        JOIN teachers t ON t.id = r.teacher_id
        JOIN users u ON u.id = t.user_id
        WHERE r.student_id = ? AND r.term_id = ?
        ORDER BY r.created_at DESC
    ");
    $stmt->execute([$studentId, $termId]);
    return $stmt->fetchAll();
}

// ── Active term ──────────────────────────────────────────────
function getActiveTerm(PDO $db): ?array {
    $stmt = $db->query("SELECT * FROM terms WHERE is_active = 1 LIMIT 1");
    return $stmt->fetch() ?: null;
}

function getAllTerms(PDO $db): array {
    $stmt = $db->query("SELECT * FROM terms ORDER BY academic_year, term_number");
    return $stmt->fetchAll();
}

function getTermById(PDO $db, int $id): ?array {
    $stmt = $db->prepare("SELECT * FROM terms WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

// ── Class helpers ────────────────────────────────────────────
function getAllClasses(PDO $db): array {
    return $db->query("SELECT * FROM classes ORDER BY name")->fetchAll();
}

function getAllSubjects(PDO $db): array {
    $stmt = $db->query("
        SELECT s.*, u.full_name AS teacher_name
        FROM subjects s
        LEFT JOIN teachers t ON t.id = s.teacher_id
        LEFT JOIN users u ON u.id = t.user_id
        ORDER BY s.name
    ");
    return $stmt->fetchAll();
}

// ── Alert HTML ───────────────────────────────────────────────
function alertHtml(string $type, string $msg): string {
    // type: success | error | info | warning
    $cls = match($type) {
        'success' => 'alert-success',
        'error'   => 'alert-error',
        'warning' => 'alert-warning',
        default   => 'alert-info',
    };
    $icon = match($type) {
        'success' => '✓',
        'error'   => '✕',
        'warning' => '⚠',
        default   => 'ℹ',
    };
    return "<div class=\"alert $cls\">$icon $msg</div>";
}

// ── Pagination helper ─────────────────────────────────────────
function paginate(int $total, int $perPage, int $page): array {
    $totalPages = (int)ceil($total / $perPage);
    $page       = max(1, min($page, $totalPages ?: 1));
    $offset     = ($page - 1) * $perPage;
    return ['total' => $total, 'perPage' => $perPage, 'page' => $page,
            'totalPages' => $totalPages, 'offset' => $offset];
}
