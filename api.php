<?php
require_once __DIR__ . '/config.php';
header('Content-Type: application/json; charset=utf-8');

function respond($success, $message, $data = null, $status = 200) {
    http_response_code($status);
    echo json_encode(['success' => $success, 'message' => $message, 'data' => $data]);
    exit;
}

$action = $_GET['action'] ?? '';
if ($action === 'list') {
    $rows = $pdo->query("SELECT id, student_name, email, subject, rating, comments, created_at FROM feedback ORDER BY created_at DESC")->fetchAll();
    respond(true, 'Feedback loaded.', $rows);
}

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) respond(false, 'Invalid request data.', null, 400);

if ($action === 'save') {
    $id = filter_var($input['id'] ?? '', FILTER_VALIDATE_INT) ?: null;
    $name = trim($input['student_name'] ?? '');
    $email = trim($input['email'] ?? '');
    $subject = trim($input['subject'] ?? '');
    $rating = filter_var($input['rating'] ?? '', FILTER_VALIDATE_INT);
    $comments = trim($input['comments'] ?? '');

    if ($name === '' || mb_strlen($name) > 100) respond(false, 'Enter a valid student name (maximum 100 characters).', null, 422);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) respond(false, 'Enter a valid email address.', null, 422);
    if ($subject === '' || mb_strlen($subject) > 150) respond(false, 'Enter a valid subject (maximum 150 characters).', null, 422);
    if (!$rating || $rating < 1 || $rating > 5) respond(false, 'Choose a rating from 1 to 5.', null, 422);
    if ($comments === '' || mb_strlen($comments) > 1000) respond(false, 'Comments are required and must be under 1000 characters.', null, 422);

    if ($id) {
        $stmt = $pdo->prepare("UPDATE feedback SET student_name=?, email=?, subject=?, rating=?, comments=? WHERE id=?");
        $stmt->execute([$name, $email, $subject, $rating, $comments, $id]);
        respond(true, 'Feedback updated successfully.');
    } else {
        $stmt = $pdo->prepare("INSERT INTO feedback (student_name, email, subject, rating, comments) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $email, $subject, $rating, $comments]);
        respond(true, 'Feedback submitted successfully.');
    }
}

if ($action === 'delete') {
    $id = filter_var($input['id'] ?? '', FILTER_VALIDATE_INT);
    if (!$id) respond(false, 'Invalid feedback ID.', null, 400);
    $stmt = $pdo->prepare("DELETE FROM feedback WHERE id = ?");
    $stmt->execute([$id]);
    if (!$stmt->rowCount()) respond(false, 'Feedback entry was not found.', null, 404);
    respond(true, 'Feedback deleted successfully.');
}

respond(false, 'Unknown action.', null, 404);
