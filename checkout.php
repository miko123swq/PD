<?php
require_once 'includes/auth.php';
require_login();

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'pay') {
        $card_number = trim($_POST['card_number'] ?? '');
        $card_exp = trim($_POST['card_exp'] ?? '');
        $card_cvv = trim($_POST['card_cvv'] ?? '');
        
        if (empty($card_number) || empty($card_exp) || empty($card_cvv)) {
            $error = 'Все поля платежной информации обязательны.';
        } else {
            $cart_result = mysqli_prepare($connection, '
                SELECT c.quantity, p.id as product_id, p.price
                FROM cart c
                JOIN products p ON c.product_id = p.id
                WHERE c.user_id = ?
            ');
            mysqli_stmt_bind_param($cart_result, 'i', $user_id);
            mysqli_stmt_execute($cart_result);
            $cart_items = mysqli_fetch_all(mysqli_stmt_get_result($cart_result), MYSQLI_ASSOC);
            
            if (empty($cart_items)) {
                $error = 'Корзина пуста.';
            } else {
                $total = 0;
                foreach ($cart_items as $item) {
                    $total += $item['price'] * $item['quantity'];
                }
                
                $status = 'paid';
                $payment_method = 'test_card';
                
                $order_insert = mysqli_prepare($connection, 'INSERT INTO orders (user_id, total, status, payment_method) VALUES (?, ?, ?, ?)');
                mysqli_stmt_bind_param($order_insert, 'idss', $user_id, $total, $status, $payment_method);
                mysqli_stmt_execute($order_insert);
                $order_id = mysqli_insert_id($connection);
                
                foreach ($cart_items as $item) {
                    $item_insert = mysqli_prepare($connection, 'INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)');
                    mysqli_stmt_bind_param($item_insert, 'iiid', $order_id, $item['product_id'], $item['quantity'], $item['price']);
                    mysqli_stmt_execute($item_insert);
                }
                
                $cart_delete = mysqli_prepare($connection, 'DELETE FROM cart WHERE user_id = ?');
                mysqli_stmt_bind_param($cart_delete, 'i', $user_id);
                mysqli_stmt_execute($cart_delete);
                
                header("Location: order_success.php?order_id=$order_id");
                exit;
            }
        }
    }
}

$cart_result = mysqli_prepare($connection, '
    SELECT c.quantity, p.id as product_id, p.name, p.price
    FROM cart c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = ?
    ORDER BY c.created_at DESC
');
mysqli_stmt_bind_param($cart_result, 'i', $user_id);
mysqli_stmt_execute($cart_result);
$cart_items = mysqli_fetch_all(mysqli_stmt_get_result($cart_result), MYSQLI_ASSOC);

$total = 0;
foreach ($cart_items as $item) {
    $total += $item['price'] * $item['quantity'];
}

if (empty($cart_items)) {
    header('Location: cart.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Оформление заказа</title>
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
            <div class="col-md-6">
                <h2 class="mb-4">Оформление заказа</h2>
                
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Сумма заказа</h5>
                        <h3 class="text-accent">$<?php echo number_format($total, 2); ?></h3>
                        
                        <hr>
                        
                        <h5 class="card-title mt-4 mb-3">Тестовая оплата</h5>
                        <p class="text-muted small">Используйте следующие тестовые реквизиты:</p>
                        <ul class="text-muted small">
                            <li>Номер карты: 4111 1111 1111 1111</li>
                            <li>Дата: 12/25</li>
                            <li>CVV: 123</li>
                        </ul>
                        
                        <form method="post">
                            <input type="hidden" name="action" value="pay">
                            
                            <div class="mb-3">
                                <label class="form-label" for="card_number">Номер карты</label>
                                <input type="text" name="card_number" id="card_number" class="form-control" placeholder="4111 1111 1111 1111" required>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="card_exp">Дата истечения</label>
                                        <input type="text" name="card_exp" id="card_exp" class="form-control" placeholder="MM/YY" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="card_cvv">CVV</label>
                                        <input type="text" name="card_cvv" id="card_cvv" class="form-control" placeholder="123" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-accent">Оплатить $<?php echo number_format($total, 2); ?></button>
                                <a href="cart.php" class="btn btn-outline-secondary">Назад</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <h5 class="mb-3">Товары в заказе</h5>
                <div class="card">
                    <div class="card-body">
                        <?php foreach ($cart_items as $item): ?>
                            <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                                <div>
                                    <p class="mb-1"><strong><?php echo htmlspecialchars($item['name']); ?></strong></p>
                                    <p class="mb-0 text-muted">Количество: <?php echo $item['quantity']; ?></p>
                                </div>
                                <p class="mb-0">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></p>
                            </div>
                        <?php endforeach; ?>
                        <div class="d-flex justify-content-between">
                            <strong>Итого:</strong>
                            <strong class="text-accent">$<?php echo number_format($total, 2); ?></strong>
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
