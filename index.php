<?php
require_once 'includes/auth.php';

$stmt = mysqli_query($connection, 'SELECT * FROM products ORDER BY id DESC LIMIT 3');
$featured = [];
while ($row = mysqli_fetch_assoc($stmt)) {
    $featured[] = $row;
}

$flash = flash_message();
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
                    <li class="nav-item"><a class="nav-link" href="index.php">Главная</a></li>
                    <li class="nav-item"><a class="nav-link" href="catalog.php">Каталог</a></li>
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
        <?php if ($flash): ?>
            <div class="alert alert-success"><?= htmlspecialchars($flash) ?></div>
        <?php endif; ?>
        <section class="mb-5 text-center">
            <h1 class="display-5 text-accent">Арсенал для комплексной защиты и военной стратегии</h1>
            <p class="lead text-secondary">Чистый, простой и готовый к демонстрации на территории кампуса. Ознакомьтесь с шлемами, бронежилетами и аксессуарами.</p>
            <div class="d-flex justify-content-center gap-3">
                <a class="btn btn-accent" href="catalog.php">Посмотреть каталог</a>
                <?php if (!is_logged_in()): ?>
                    <a class="btn btn-outline-secondary" href="register.php">Зарегистрироваться</a>
                <?php endif; ?>
            </div>
        </section>
        <section>
            <h2 class="h4 mb-4">Новые товары</h2>
            <div class="row g-4">
                <?php foreach ($featured as $product): ?>
                    <div class="col-md-4">
                        <div class="product-card p-3 h-100">
                            <div class="ratio ratio-16x9 mb-3">
                                <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="img-fluid object-fit-cover">
                            </div>
                            <h3 class="h5"><?= htmlspecialchars($product['name']) ?></h3>
                            <p class="small text-muted"><?= htmlspecialchars($product['description']) ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <strong>$<?= number_format($product['price'], 2) ?></strong>
                                <a href="product.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-outline-dark">Детали</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($featured)): ?>
                    <div class="col-12">
                        <p class="text-muted">Товаров пока нет. Администратор может добавить товар в панель администратора.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </div>
</main>
<footer>
    <div class="container py-4">
        <span><?= date('Y') ?> DFA</span>
        <span class="small-muted">Военные товары</span>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
