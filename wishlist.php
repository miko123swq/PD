<?php
require_once 'includes/auth.php';
require_login();

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'remove') {
        $product_id = (int) ($_POST['product_id'] ?? 0);
        if ($product_id > 0) {
            remove_from_wishlist($user_id, $product_id);
            set_flash('Товар удален из карточек.');
            header('Location: wishlist.php');
            exit;
        }
    } elseif ($action === 'add_to_cart') {
        $product_id = (int) ($_POST['product_id'] ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 1);
        if ($quantity < 1) $quantity = 1;
        
        if ($product_id > 0) {
            $check = mysqli_prepare($connection, 'SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?');
            mysqli_stmt_bind_param($check, 'ii', $user_id, $product_id);
            mysqli_stmt_execute($check);
            $check_result = mysqli_stmt_get_result($check);
            
            if ($existing = mysqli_fetch_assoc($check_result)) {
                $new_qty = $existing['quantity'] + $quantity;
                $update = mysqli_prepare($connection, 'UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?');
                mysqli_stmt_bind_param($update, 'iii', $new_qty, $user_id, $product_id);
                mysqli_stmt_execute($update);
            } else {
                $insert = mysqli_prepare($connection, 'INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)');
                mysqli_stmt_bind_param($insert, 'iii', $user_id, $product_id, $quantity);
                mysqli_stmt_execute($insert);
            }
            set_flash('Товар добавлен в корзинку.');
            header('Location: wishlist.php');
            exit;
        }
    }
}

$wishlist_result = mysqli_prepare($connection, '
    SELECT w.id as wish_id, p.id, p.name, p.price, p.description, p.image
    FROM wishlist w
    JOIN products p ON w.product_id = p.id
    WHERE w.user_id = ?
    ORDER BY w.created_at DESC
');
mysqli_stmt_bind_param($wishlist_result, 'i', $user_id);
mysqli_stmt_execute($wishlist_result);
$wishlist_items = mysqli_fetch_all(mysqli_stmt_get_result($wishlist_result), MYSQLI_ASSOC);

$flash = flash_message();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мои карточки товаров</title>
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
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($flash); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <h2 class="mb-4">Мои карточки товаров</h2>

        <?php if (empty($wishlist_items)): ?>
            <div class="alert alert-info">
                У вас нет сохраненных товаров. <a href="catalog.php">Перейти в каталог</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($wishlist_items as $item): ?>
                    <div class="col-md-4">
                        <div class="product-card p-3 h-100 d-flex flex-column">
                            <div class="ratio ratio-16x9 mb-3">
                                <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="img-fluid object-fit-cover">
                            </div>
                            <h3 class="h5"><?= htmlspecialchars($item['name']) ?></h3>
                            <p class="small text-muted">$<?= number_format($item['price'], 2) ?></p>
                            <p class="flex-grow-1 text-secondary text-truncate"><?= htmlspecialchars($item['description']) ?></p>
                            <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                                <a class="btn btn-sm btn-accent" href="product.php?id=<?= $item['id'] ?>">Подробнее</a>
                                <form method="post" style="display: inline;">
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="product_id" value="<?= $item['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Удалить</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="mt-4">
                <a href="catalog.php" class="btn btn-outline-secondary">Продолжить покупки</a>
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
