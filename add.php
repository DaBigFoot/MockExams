<?php
require 'connect.php';
$title = $price = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title  = trim($_POST['title'] ?? '');
    $pages = trim($_POST['pages'] ?? '');
    $author = trim($_POST['author'] ?? '');
    if ($title === '' || !is_numeric($pages) || $pages < 0) {
        $error = 'Enter a title and a page of more than 0.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO exam_books (title, pages, author) VALUES (?, ?, ?)');
        $stmt->execute([$title, $pages, $author]);
        header('Location: index.php');
        exit;
    }
}
?>
<html>
<body>
    <p> <?=$error ?></p>
</body>
</html>