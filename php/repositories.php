<?php
require_once __DIR__ . '/helpers.php';

function fetch_counts(mysqli $conn): array {
    $stats = [
        'students' => 0,
        'groups' => 0,
        'sessions' => 0,
        'attendance' => 0
    ];

    $queries = [
        'students' => 'SELECT COUNT(*) as c FROM students',
        'groups' => 'SELECT COUNT(*) as c FROM groups',
        'sessions' => 'SELECT COUNT(*) as c FROM sessions',
        'attendance' => "SELECT COUNT(*) as c FROM attendance WHERE status = 'present'"
    ];

    foreach ($queries as $key => $sql) {
        $result = $conn->query($sql);
        if ($result) {
            $stats[$key] = (int)($result->fetch_assoc()['c'] ?? 0);
        }
    }

    return $stats;
}

function get_groups(mysqli $conn): array {
    $result = $conn->query('SELECT * FROM groups ORDER BY label');
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function create_group(mysqli $conn, string $label, ?string $description): bool {
    $stmt = $conn->prepare('INSERT INTO groups (label, description) VALUES (?, ?)');
    $stmt->bind_param('ss', $label, $description);
    return $stmt->execute();
}

function update_group(mysqli $conn, int $id, string $label, ?string $description): bool {
    $stmt = $conn->prepare('UPDATE groups SET label = ?, description = ? WHERE id = ?');
    $stmt->bind_param('ssi', $label, $description, $id);
    return $stmt->execute();
}

function delete_group(mysqli $conn, int $id): bool {
    $stmt = $conn->prepare('DELETE FROM groups WHERE id = ?');
    $stmt->bind_param('i', $id);
    return $stmt->execute();
}

function get_students(mysqli $conn): array {
    $sql = 'SELECT students.*, groups.label as group_label FROM students LEFT JOIN groups ON students.group_id = groups.id ORDER BY students.created_at DESC';
    $result = $conn->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function get_student(mysqli $conn, int $id): ?array {
    $stmt = $conn->prepare('SELECT * FROM students WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc() ?: null;
}

function create_student(mysqli $conn, string $first_name, string $last_name, ?string $email, ?int $group_id): bool {
    $qr_token = generate_token(32);
    $stmt = $conn->prepare('INSERT INTO students (first_name, last_name, email, group_id, qr_token) VALUES (?, ?, ?, ?, ?)');
    $stmt->bind_param('sssis', $first_name, $last_name, $email, $group_id, $qr_token);
    return $stmt->execute();
}

function update_student(mysqli $conn, int $id, string $first_name, string $last_name, ?string $email, ?int $group_id): bool {
    $stmt = $conn->prepare('UPDATE students SET first_name = ?, last_name = ?, email = ?, group_id = ? WHERE id = ?');
    $stmt->bind_param('sssii', $first_name, $last_name, $email, $group_id, $id);
    return $stmt->execute();
}

function delete_student(mysqli $conn, int $id): bool {
    $stmt = $conn->prepare('DELETE FROM students WHERE id = ?');
    $stmt->bind_param('i', $id);
    return $stmt->execute();
}

function get_student_by_token(mysqli $conn, string $token): ?array {
    $stmt = $conn->prepare('SELECT * FROM students WHERE qr_token = ?');
    $stmt->bind_param('s', $token);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc() ?: null;
}

function ensure_student_token(mysqli $conn, int $id): string {
    $student = get_student($conn, $id);
    if (!$student) {
        throw new RuntimeException('Étudiant introuvable');
    }
    if (!empty($student['qr_token'])) {
        return $student['qr_token'];
    }
    $token = generate_token(32);
    $stmt = $conn->prepare('UPDATE students SET qr_token = ? WHERE id = ?');
    $stmt->bind_param('si', $token, $id);
    $stmt->execute();
    return $token;
}

function get_sessions(mysqli $conn): array {
    $sql = 'SELECT sessions.*, groups.label as group_label FROM sessions JOIN groups ON sessions.group_id = groups.id ORDER BY session_date DESC, start_time DESC';
    $result = $conn->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function get_session(mysqli $conn, int $id): ?array {
    $stmt = $conn->prepare('SELECT sessions.*, groups.label as group_label FROM sessions JOIN groups ON sessions.group_id = groups.id WHERE sessions.id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc() ?: null;
}

function get_session_by_token(mysqli $conn, string $token): ?array {
    $stmt = $conn->prepare('SELECT sessions.*, groups.label as group_label FROM sessions JOIN groups ON sessions.group_id = groups.id WHERE sessions.qr_token = ?');
    $stmt->bind_param('s', $token);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc() ?: null;
}

function create_session(mysqli $conn, int $group_id, string $date, ?string $start, ?string $end, int $user_id): bool {
    $token = generate_token(40);
    $stmt = $conn->prepare('INSERT INTO sessions (group_id, session_date, start_time, end_time, qr_token, created_by) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('issssi', $group_id, $date, $start, $end, $token, $user_id);
    return $stmt->execute();
}

function delete_session(mysqli $conn, int $id): bool {
    $stmt = $conn->prepare('DELETE FROM sessions WHERE id = ?');
    $stmt->bind_param('i', $id);
    return $stmt->execute();
}

function get_attendance_history(mysqli $conn, ?int $student_id = null): array {
    $sql = 'SELECT attendance.*, students.first_name, students.last_name, groups.label as group_label, sessions.session_date FROM attendance JOIN students ON attendance.student_id = students.id JOIN sessions ON attendance.session_id = sessions.id JOIN groups ON sessions.group_id = groups.id';
    $params = [];
    if ($student_id) {
        $sql .= ' WHERE student_id = ?';
        $params[] = $student_id;
    }
    $sql .= ' ORDER BY sessions.session_date DESC, attendance.marked_at DESC';
    $stmt = $conn->prepare($sql);
    if ($student_id) {
        $stmt->bind_param('i', $student_id);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function mark_attendance(mysqli $conn, int $session_id, int $student_id): array {
    $stmt = $conn->prepare('SELECT id, group_id FROM sessions WHERE id = ?');
    $stmt->bind_param('i', $session_id);
    $stmt->execute();
    $session = $stmt->get_result()->fetch_assoc();
    if (!$session) {
        return ['success' => false, 'message' => 'Session introuvable'];
    }

    $stmt = $conn->prepare('SELECT id, group_id FROM students WHERE id = ?');
    $stmt->bind_param('i', $student_id);
    $stmt->execute();
    $student = $stmt->get_result()->fetch_assoc();
    if (!$student) {
        return ['success' => false, 'message' => 'Étudiant introuvable'];
    }

    if ($student['group_id'] && (int)$student['group_id'] !== (int)$session['group_id']) {
        return ['success' => false, 'message' => 'Étudiant non associé à ce groupe'];
    }

    $stmt = $conn->prepare("INSERT INTO attendance (session_id, student_id, status) VALUES (?, ?, 'present') ON DUPLICATE KEY UPDATE status = 'present', marked_at = CURRENT_TIMESTAMP");
    $stmt->bind_param('ii', $session_id, $student_id);
    $stmt->execute();

    return ['success' => true, 'message' => 'Présence enregistrée'];
}

function mark_attendance_with_token(mysqli $conn, int $session_id, string $student_token): array {
    $session = get_session($conn, $session_id);
    if (!$session) {
        return ['success' => false, 'message' => 'Session introuvable'];
    }

    $student = get_student_by_token($conn, $student_token);
    if (!$student) {
        return ['success' => false, 'message' => 'QR étudiant invalide'];
    }

    if ($student['group_id'] && (int)$student['group_id'] !== (int)$session['group_id']) {
        return ['success' => false, 'message' => 'Cet étudiant n\'appartient pas au groupe de la séance'];
    }

    return mark_attendance($conn, $session_id, (int)$student['id']);
}
?>
