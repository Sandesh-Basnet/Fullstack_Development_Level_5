<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/blade.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM Course_gyan_bahadur WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$course = $stmt->fetch();

if (!$course) {
    exit('Record not found.');
}

$title = $course['Title'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare('DELETE FROM Resource_gyan_bahadur WHERE CourseID = :id');
        $stmt->execute(['id' => $id]);
        $stmt = $pdo->prepare('DELETE FROM Course_gyan_bahadur WHERE CourseID = :id');
        $stmt->execute(['id' => $id]);
        if ($course['ThumbnailFile']) {
            $uploadPath = __DIR__ . '/uploads/' . basename($course['ThumbnailFile']);
            if (file_exists($uploadPath)) {
                unlink($uploadPath);
            }
        }
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        exit('This record could not be deleted. It may still be in use.');
    }
}
$username = $_SESSION['username'] ?? null;

echo $blade->run('delete', ['id' => $id, 'title' => $title, 'username' => $username]);
