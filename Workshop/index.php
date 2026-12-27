<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/blade.php';
require __DIR__ . '/functions.php';

$q = filter_var($_GET['q'] ?? '', FILTER_SANITIZE_STRING);
$level = filter_var($_GET['level'] ?? '', FILTER_VALIDATE_INT);

// Fetch levels for dropdown
$levelsStmt = $pdo->query('SELECT LevelID, LevelName FROM CourseLevel_gyan_bahadur ORDER BY LevelID');
$levels = $levelsStmt->fetchAll();

// Build WHERE clauses for filtered query
$where = '';
$params = [];

if (!empty($q)) {
    $where .= ' AND c.Title LIKE :q';
    $params[':q'] = '%' . $q . '%';
}

if ($level !== false && $level !== '') {
    $where .= ' AND c.LevelID = :level';
    $params[':level'] = (int)$level;
}

// Count total for pagination
$countSql = 'SELECT COUNT(*) FROM Course_gyan_bahadur c INNER JOIN CourseLevel_gyan_bahadur l ON c.LevelID = l.LevelID WHERE 1=1' . $where;
$stmt = $pdo->prepare($countSql);
$stmt->execute($params);
$total = $stmt->fetchColumn();

// Pagination
$perPage = 3;
$page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT) ?: 1;

// Count total records for pagination
$totalRecords = $total;

// Calculate total pages
$totalPages = max(1, (int) ceil($totalRecords / $perPage));

// Clamp page number
$page = max(1, min($page, $totalPages));

// Calculate offset
$offset = ($page > 1) ? ($page * $perPage - $perPage) : 0;

// Prev and Next URLs
$baseParams = [];
if ($q !== '') { $baseParams['q'] = $q; }
if ($level !== false && $level !== '') { $baseParams['level'] = $level; }

$prevUrl = 'index.php?' . http_build_query(array_merge($baseParams, ['page' => $page - 1]));
$nextUrl = 'index.php?' . http_build_query(array_merge($baseParams, ['page' => $page + 1]));

// Main query for Curated Resources with pagination
$mainWhere = '1=1' . $where;
$mainSql = 'SELECT c.CourseID, c.Title, c.Description, c.Image, c.AltText,
             c.LengthWeeks, c.ThumbnailFile, l.LevelName
          FROM Course_gyan_bahadur c
          INNER JOIN CourseLevel_gyan_bahadur l ON c.LevelID = l.LevelID
          WHERE ' . $mainWhere . ' ORDER BY c.CourseID LIMIT :offset, :perPage';

$stmt = $pdo->prepare($mainSql);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->bindValue(':perPage', $perPage, PDO::PARAM_INT);
foreach ($params as $name => $val) {
    $stmt->bindValue($name, $val);
}
$stmt->execute();
$courses = $stmt->fetchAll();

// All courses (for Course at a Glance - unpaginated, unaffected by filter)
$allSql = 'SELECT c.CourseID, c.Title, c.Description, c.Image, c.AltText,
            c.LengthWeeks, c.ThumbnailFile, l.LevelName
         FROM Course_gyan_bahadur c
         INNER JOIN CourseLevel_gyan_bahadur l ON c.LevelID = l.LevelID
         ORDER BY c.CourseID';
$allStmt = $pdo->prepare($allSql);
$allStmt->execute();
$allCourses = $allStmt->fetchAll();

// Beginner courses (unpaginated, unaffected by filter)
$beginnerSql = 'SELECT c.CourseID, c.Title, c.Description, c.Image, c.AltText,
                c.LengthWeeks, c.ThumbnailFile, l.LevelName
          FROM Course_gyan_bahadur c
          INNER JOIN CourseLevel_gyan_bahadur l ON c.LevelID = l.LevelID
          WHERE l.LevelName = :level ORDER BY c.CourseID';
$beginnerStmt = $pdo->prepare($beginnerSql);
$beginnerStmt->execute(['level' => 'Beginner']);
$beginnerCourses = $beginnerStmt->fetchAll();

$username = $_SESSION['username'] ?? null;

echo $blade->run('index', ['courses' => $courses, 'allCourses' => $allCourses, 'beginnerCourses' => $beginnerCourses, 'levels' => $levels, 'q' => $q, 'level' => $level, 'totalPages' => $totalPages, 'page' => $page, 'username' => $username, 'baseParams' => $baseParams, 'pdo' => $pdo]);
