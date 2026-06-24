<?php
require_once 'includes/auth.php';
require_login();

$user_id = $_SESSION['user_id'];
$order_id = isset($_GET['order_id']) ? (int) $_GET['order_id'] : 0;

if ($order_id <= 0) {
    die('Неверный ID заказа.');
}

$order_result = mysqli_prepare($connection, 'SELECT * FROM orders WHERE id = ? AND user_id = ?');
mysqli_stmt_bind_param($order_result, 'ii', $order_id, $user_id);
mysqli_stmt_execute($order_result);
$order = mysqli_fetch_assoc(mysqli_stmt_get_result($order_result));

if (!$order) {
    die('Заказ не найден.');
}

$items_result = mysqli_prepare($connection, '
    SELECT oi.*, p.name
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = ?
');
mysqli_stmt_bind_param($items_result, 'i', $order_id);
mysqli_stmt_execute($items_result);
$items = mysqli_fetch_all(mysqli_stmt_get_result($items_result), MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Заказ успешно оплачен</title>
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
                        <li class="nav-item"><a class="nav-link" href="admin.php">Админ-панель</a></li>
                    <?php endif; ?>
                    <?php if (is_logged_in()): ?>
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
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card border-success">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <span style="font-size: 48px; color: #28a745;">✓</span>
                        </div>
                        <h2 class="card-title mb-2">Заказ успешно оплачен!</h2>
                        <p class="text-muted">Спасибо за вашу покупку</p>
                        
                        <hr class="my-4">
                        
                        <div class="text-start">
                            <p><strong>Номер заказа:</strong> #<?php echo htmlspecialchars($order['id']); ?></p>
                            <p><strong>Статус:</strong> <span class="badge bg-success">Оплачено</span></p>
                            <p><strong>Сумма:</strong> $<?php echo number_format($order['total'], 2); ?></p>
                            <p><strong>Дата:</strong> <?php echo htmlspecialchars($order['created_at']); ?></p>
                        </div>
                        
                        <hr class="my-4">
                        
                        <h5 class="mb-3">Товары в заказе</h5>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Товар</th>
                                        <th>Количество</th>
                                        <th>Цена</th>
                                        <th>Сумма</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($items as $item): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                                            <td><?php echo $item['quantity']; ?></td>
                                            <td>$<?php echo number_format($item['price'], 2); ?></td>
                                            <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="3" class="text-end">Итого:</th>
                                        <th>$<?php echo number_format($order['total'], 2); ?></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="d-flex gap-2 justify-content-center">
                            <a href="cabinet.php" class="btn btn-accent">Мои заказы</a>
                            <a href="catalog.php" class="btn btn-outline-secondary">Продолжить покупки</a>
                        </div>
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
