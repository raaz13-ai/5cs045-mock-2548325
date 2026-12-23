<?php
require __DIR__ . '/connect.php';

$exam_book = $pdo->query("SELECT * FROM exam_book ORDER BY book_ID")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>exam_book</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1 id="title">exam_book</h1>

<form id="form" method="post" action="add.php">
  <input type="text" name="title" placeholder="book Name" required>
  <input type="number" name="pages" placeholder="pages" min="0" step="0.01" required>
  <input type="submit" value="Add bookid">
</form>
<br>

<table id="table">
  <tr>
    <th>bookid</th>
    <th>title</th>
    <th>pages</th>
  </tr>
  <?php foreach ($ as $exam_book): ?>
  <tr>
    <td><?= htmlspecialchars($exam_book['book_ID']) ?></td>
    <td><?= htmlspecialchars($exam_book['book_NAME']) ?></td>
    <td><?= htmlspecialchars($exam_book['PRICE']) ?></td>
    <td>
      <a href="edit.php?id=<?= urlencode($exam_book['book_ID']) ?>">Edit</a>
      <form method="post" action="delete.php" style="display:inline"
            onsubmit="return confirm('Delete this book?')">
        <input type="hidden" name="id" value="<?= htmlspecialchars($exam_book['book_ID']) ?>">
        <input type="submit" value="Delete">
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>

</body>
</html>