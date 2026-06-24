<?php
require_once 'includes/auth.php';
require_login();

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

$stmt = mysqli_prepare($connection, '
    SELECT r.id, r.content, p.name, p.id as product_id 
    FROM reviews r 
    JOIN products p ON r.product_id = p.id 
    WHERE r.user_id = ? 
    ORDER BY r.id DESC
');
mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);
$reviews = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

$orders_stmt = mysqli_prepare($connection, '
    SELECT id, total, status, payment_method, created_at
    FROM orders
    WHERE user_id = ?
    ORDER BY created_at DESC
');
mysqli_stmt_bind_param($orders_stmt, 'i', $user_id);
mysqli_stmt_execute($orders_stmt);
$orders = mysqli_fetch_all(mysqli_stmt_get_result($orders_stmt), MYSQLI_ASSOC);

$flash = flash_message();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет</title>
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
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($flash); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-12">
                <h2>Личный кабинет</h2>
                <hr>
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Информация профиля</h5>
                        <p><strong>Имя пользователя:</strong> <?php echo htmlspecialchars($username); ?></p>
                        <p><strong>ID:</strong> <?php echo htmlspecialchars($user_id); ?></p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Мои отзывы (<?php echo count($reviews); ?>)</h5>
                        <?php if (empty($reviews)): ?>
                            <p class="text-muted">Вы еще не оставляли отзывов.</p>
                        <?php else: ?>
                            <div class="list-group">
                                <?php foreach ($reviews as $review): ?>
                                    <div class="list-group-item">
                                        <h6 class="mb-2">
                                            <a href="product.php?id=<?php echo $review['product_id']; ?>">
                                                <?php echo htmlspecialchars($review['name']); ?>
                                            </a>
                                        </h6>
                                        <p class="mb-0"><?php echo htmlspecialchars($review['content']); ?></p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card mt-4">
                    <div class="card-body">
                        <h5 class="card-title">Мои заказы (<?php echo count($orders); ?>)</h5>
                        <?php if (empty($orders)): ?>
                            <p class="text-muted">У вас еще нет заказов. <a href="catalog.php">Начните покупать</a></p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Номер заказа</th>
                                            <th>Дата</th>
                                            <th>Сумма</th>
                                            <th>Статус</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($orders as $order): ?>
                                            <tr>
                                                <td><a href="order_details.php?order_id=<?php echo $order['id']; ?>">#<?php echo $order['id']; ?></a></td>
                                                <td><?php echo date('d.m.Y H:i', strtotime($order['created_at'])); ?></td>
                                                <td>$<?php echo number_format($order['total'], 2); ?></td>
                                                <td>
                                                    <?php if ($order['status'] === 'paid'): ?>
                                                        <span class="badge bg-success">Оплачено</span>
                                                    <?php elseif ($order['status'] === 'pending'): ?>
                                                        <span class="badge bg-warning">Ожидание</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger">Отменено</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<footer class="mt-5">
    <div class="container text-center py-4 border-top">
        <p class="text-muted">&copy; 2024 DFA. Все права защищены.</p>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
