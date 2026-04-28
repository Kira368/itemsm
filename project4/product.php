<?php include "db.php"; ?>

<?php
$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$product) {
    die('Товар не найден');
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['title']); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1><?php echo htmlspecialchars($product['title']); ?></h1>
            <nav>
                <a href="index.php">Главная</a>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="addproduct.php">Добавить товар</a>
                    <a href="logout.php">Выйти</a>
                <?php else: ?>
                    <a href="login.php">Войти</a>
                    <a href="register.php">Регистрация</a>
                <?php endif; ?>
            </nav>
        </header>

        <main>
            <div class="product-detail">
                <h2><?php echo htmlspecialchars($product['title']); ?></h2>
                <p class="price"><?php echo number_format($product['price'], 2); ?> ₽</p>
                <div class="description">
                    <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                </div>
                <a href="index.php" class="btn">Назад к списку</a>
            </div>
        </main>
    </div>
</body>
</html>