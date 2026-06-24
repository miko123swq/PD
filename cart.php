<?php
require_once 'includes/auth.php';
require_login();

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'remove') {
        $item_id = (int) ($_POST['item_id'] ?? 0);
        if ($item_id > 0) {
            $delete = mysqli_prepare($connection, 'DELETE FROM cart WHERE id = ? AND user_id = ?');
            mysqli_stmt_bind_param($delete, 'ii', $item_id, $user_id);
            mysqli_stmt_execute($delete);
            set_flash('Товар удален из корзины.');
            header('Location: cart.php');
            exit;
        }
    } elseif ($action === 'update') {
        $item_id = (int) ($_POST['item_id'] ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 1);
        if ($quantity < 1) $quantity = 1;
        
        if ($item_id > 0) {
            $update = mysqli_prepare($connection, 'UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?');
            mysqli_stmt_bind_param($update, 'iii', $quantity, $item_id, $user_id);
            mysqli_stmt_execute($update);
            header('Location: cart.php');
            exit;
        }
    } elseif ($action === 'checkout') {
        header('Location: checkout.php');
        exit;
    }
}

$cart_result = mysqli_prepare($connection, '
    SELECT c.id, c.quantity, p.id as product_id, p.name, p.price, p.image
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

$flash = flash_message();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Корзина</title>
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
        <?php if ($flash): ?>
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($flash); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <h2 class="mb-4">Корзина</h2>

        <?php if (empty($cart_items)): ?>
            <div class="alert alert-info">
                Корзина пуста. <a href="catalog.php">Перейти в каталог</a>
            </div>
        <?php else: ?>
            <div class="table-responsive mb-4">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Товар</th>
                            <th>Цена</th>
                            <th>Количество</th>
                            <th>Сумма</th>
                            <th>Действие</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart_items as $item): ?>
                            <tr>
                                <td>
                                    <a href="product.php?id=<?php echo $item['product_id']; ?>">
                                        <?php echo htmlspecialchars($item['name']); ?>
                                    </a>
                                </td>
                                <td>$<?php echo number_format($item['price'], 2); ?></td>
                                <td>
                                    <form method="post" class="d-flex gap-2" style="width: fit-content;">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                                        <input type="number" name="quantity" min="1" value="<?php echo $item['quantity']; ?>" class="form-control" style="width: 60px;">
                                        <button type="submit" class="btn btn-sm btn-outline-secondary">Изменить</button>
                                    </form>
                                </td>
                                <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                <td>
                                    <form method="post" style="display: inline;">
                                        <input type="hidden" name="action" value="remove">
                                        <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">Удалить</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <a href="catalog.php" class="btn btn-outline-secondary">Продолжить покупки</a>
                </div>
                <div class="col-md-6 text-end">
                    <div class="mb-3">
                        <h4>Итого: <span class="text-accent">$<?php echo number_format($total, 2); ?></span></h4>
                    </div>
                    <form method="post">
                        <input type="hidden" name="action" value="checkout">
                        <button type="submit" class="btn btn-accent">Оформить заказ</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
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
