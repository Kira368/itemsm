<?php include 'db.php';?>

<?php
if (isset($_POST['add'])) {
	$title = $_POST['title'];
	$price = $_POST['price'];
	$description = $_POST['description'];

	$stmt = $conn->prepare("INSERT INTO prducts (title, price, description) VALUES (?,?,?)");
	$stmt->bind_param("sis", $title, $price, $description);

	if ($stmt->execute()) {
		header("Location: index.php");
	}else {
		echo "Ошибка добавления";
	}
}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Добавление товара</title>
</head>
<body>
	<h2>Добавление товара</h2>
	<form method="POST">
		Название: <br>
		<input type="text" name="title" required><br><br>
		Цена: <br>
		<input type="number" name="price" required><br><br>
		Описание: <br>
		<input type="description" required></textarea><br><br>
	</form>
</body>
</html>