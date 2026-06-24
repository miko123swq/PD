<?php
require_once 'includes/auth.php';

$result = mysqli_query($connection, 'SELECT * FROM products ORDER BY name ASC');
$products = [];
while ($row = mysqli_fetch_assoc($result)) {
    $products[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DFA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">DFA</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="index.php">Главная страница</a></li>
                    <li class="nav-item"><a class="nav-link active" href="catalog.php">Каталог</a></li>
                    <?php if (is_admin()): ?>
                        <li class="nav-item"><a class="nav-link" href="admin.php">Админ</a></li>
                    <?php endif; ?>
                    <?php if (is_logged_in()): ?>
                        <li class="nav-item"><a class="nav-link" href="cart.php">Корзина</a></li>
                        <li class="nav-item"><a class="nav-link" href="wishlist.php">Карточки</a></li>
                        <li class="nav-item"><a class="nav-link" href="cabinet.php">Кабинет</a></li>
                        <li class="nav-item"><a class="nav-link" href="logout.php">Выход</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="login.php">Логин</a></li>
                        <li class="nav-item"><a class="nav-link" href="register.php">Регистрация</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
</header>
<main class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3">Каталог</h1>
                <p class="text-muted">Ознакомьтесь с ассортиментом шлемов, бронежилетов и аксессуаров.</p>
            </div>
            <?php if (!is_logged_in()): ?>
                <a class="btn btn-outline-secondary" href="register.php">Зарегистрируйтесь, чтобы оставлять отзывы</a>
            <?php endif; ?>
        </div>
        <div class="row g-4">
            <?php foreach ($products as $product): ?>
                <div class="col-md-4">
                    <div class="product-card p-3 h-100 d-flex flex-column">
                        <div class="ratio ratio-16x9 mb-3">
                            <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="img-fluid object-fit-cover">
                        </div>
                        <h3 class="h5"><?= htmlspecialchars($product['name']) ?></h3>
                        <p class="small text-muted">$<?= number_format($product['price'], 2) ?></p>
                        <p class="flex-grow-1 text-secondary"><?= htmlspecialchars($product['description']) ?></p>
                        <div class="d-flex justify-content-between align-items-center">
                            <a class="btn btn-sm btn-accent" href="product.php?id=<?= $product['id'] ?>">Подробнее</a>
                            <span class="small-muted">ID #<?= $product['id'] ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php if (empty($products)): ?>
                <div class="col-12">
                    <p class="text-muted">Каталог пуст. Обратитесь к администратору с просьбой добавить товары.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>
<footer>
    <div class="container py-4">
        <span><?= date('Y') ?></span>
        <span class="small-muted"></span>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
