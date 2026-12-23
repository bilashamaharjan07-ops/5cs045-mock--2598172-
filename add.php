<?php
require 'connect.php';
$movieID='';
$title = '';
$rating = '';
$error = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
	$title = trim($_POST['title'] ?? '');
	$rating = trim($_POST['rating'] ?? '');
	if($title === '' || mb_strlen($title)<1){
		$error = 'Enter a valid name';
	} elseif(!is_numeric($rating) || $rating === ''){
		$error = 'Enter a valid rating';
	} else {
		$stmt = $pdo->prepare('INSERT INTO exam_movies (movieID, title, rating) VALUES (?, ?, ?)');
		$stmt->execute([$movieID, $title, $rating]);
		header('Location: index.php');
		exit;
	}
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Add</title>
</head>
<body>
	<?php if ($error): ?>
		<p><?= htmlspecialchars($error)?></p>
	<?php endif; ?>
	<form method="post">
		<p>Title: <input type="text" name="name" value="<?=htmlspecialchars($title)?>">
		<p>Rating: <input type="text" name="rating" value="<?=htmlspecialchars($rating)?>"></p>
		<button type="submit">ADD</button>
	</form>	
	<a href="index.php">Back </a>
</body>
</html>