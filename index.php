<?php

$data = file_get_contents('notes.json');
$notes = json_decode($data, true);

if (!$notes) {
   	$notes = [];
}

if (isset($_POST['title']) && isset($_POST['text'])) {
	$newNote = [
		'id' => time(),
		'title' => $_POST['title'],
		'text' => $_POST['text']
];

	$notes[] = $newNote;
	
	$json = json_encode($notes, JSON_PRETTY_PRINT);
	file_put_contents('notes.json', $json);

	header('Location: index.php');
	exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<title>Каталог заметок - ЛАБА 11</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
	<h1>Каталог заметок</h1>
	<div class="form-box">
		<h2>Добавить заметку</h2>
		<form method="post" action="index.php">
			<label>Заголовок:</label>
			<input type="text" name="title" required>

			<label>Текст заметки:</label>
			<textarea name="text" rows="5" required></textarea>

			<button type="submit">Добавить</button>
		</form>
	</div>

	<div class="notes-list">
		<h2> Все заметки (<?php echo count($notes); ?>)</h2>

		<?php if (count($notes) > 0): ?>
			<?php foreach ($notes as $note): ?>
				<div class="note-card">
					<h3><?php echo htmlspecialchars($note['title']); ?></h3>
					<p><?php echo nl2br(htmlspecialchars($note['text'])); ?></p>
					<small>ID: <?php echo $note['id']; ?></small>
				</div>
			<?php endforeach; ?>
		<?php else: ?>
			<p class="empty">Заметок пока нет. Добавьте первую!</p>
		<?php endif; ?>
	</div>
</div>

</body>
</html>
			
	















