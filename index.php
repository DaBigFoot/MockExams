<?php
require 'connect.php';
$rows = $pdo->query('SELECT * FROM exam_books')->fetchAll();
?>
<!DOCTYPE html>
<link rel="stylesheet" href="style.css">
<h1>MOCK</h1>
<form method="post" action="add.php">
	<p>Title: <input type="text" name="title" required></p>
	<p>Pages: <input type="pages" name="pages" required></p>
 	<input type="submit" name="submit" value="Submit" id="button">  
<?php foreach ($rows as $row): ?>
  <div class="card">
  	<div class="container">
    	<p>Title: <?= htmlspecialchars($row['title']) ?></p>
    	<p>Pages: <?= htmlspecialchars($row['pages']) ?></p>
  	</div>
  </div>
<?php endforeach; ?>