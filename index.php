<?php
require 'connect.php';
$error='';
$q = trim($_GET['q'] ?? '');
$search = '%' . $q . '%';
$stmt = $pdo->prepare('SELECT * FROM exam_movies WHERE title LIKE ? ORDER BY movieID');
$stmt->execute([$search]);
$fet = $stmt->fetchAll();
if(!$fet){
	$error = 'error';
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="exam.css">
	<title>Index</title>
</head>
<body>
	<h1>Movie List</h1>
	<div><a href="add.php">ADD</a></div>
	<?php foreach ($fet as $row): ?>
		<div class="card">
		<p>Title: <?=htmlspecialchars($row['title'])?></p>
		<p>Rating: <?=htmlspecialchars($row['rating'])?></p>
		</div>	
	<?php endforeach; ?>
	
</body>
</html>