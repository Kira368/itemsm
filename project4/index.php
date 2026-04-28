<?php include "db.php"; ?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Главная - Магазин</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Магазин товаров</h1>
            <nav>
                <a href="index.php">Главная</a>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="addproduct.php">Добавить товар</a>
                    <a href="logout.php">Выйти (<?php echo htmlspecialchars($_SESSION['login']); ?>)</a>
                <?php else: ?>
                    <a href="login.php">Войти</a>
                    <a href="register.php">Регистрация</a>
                <?php endif; ?>
            </nav>
        </header>

        <main>
            <h2>Все товары</h2>
            
            <?php if(empty($products)): ?>
                <p>Товаров пока нет.</p>
            <?php else: ?>
                <div class="products-grid">
                    <?php foreach($products as $product): ?>
                        <div class="product-card">
                            <h3><?php echo htmlspecialchars($product['title']); ?></h3>
                            <p class="price"><?php echo number_format($product['price'], 2); ?> ₽</p>
                            <p class="description">
                                <?php 
                                $description = htmlspecialchars($product['description']);
                                echo mb_strlen($description) > 100 ? mb_substr($description, 0, 100) . '...' : $description;
                                ?>
                            </p>
                            <a href="product.php?id=<?php echo $product['id']; ?>" class="btn">Подробнее</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>


