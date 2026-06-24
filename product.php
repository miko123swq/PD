<?php
require_once 'includes/auth.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    die('Неверный ID товара.');
}

$product = null;
$stmt = mysqli_prepare($connection, 'SELECT * FROM products WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

$reviews = [];
if ($product) {
    $reviews_result = mysqli_query($connection, "SELECT r.*, u.username FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.product_id = {$product['id']} ORDER BY r.id DESC");
    while ($row = mysqli_fetch_assoc($reviews_result)) {
        $reviews[] = $row;
    }
} else {
    die('Товар не найден.');
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'wishlist') {
        if (!is_logged_in()) {
            $errors[] = 'Вы должны быть вооружены, чтобы добавить элементы в искомые.';
        } else {
            $user_id = $_SESSION['user_id'];
            if (is_in_wishlist($user_id, $product['id'])) {
                remove_from_wishlist($user_id, $product['id']);
                set_flash('Товар удален из карточек.');
            } else {
                add_to_wishlist($user_id, $product['id']);
                set_flash('Товар добавлен в карточки.');
            }
            header("Location: product.php?id={$product['id']}");
            exit;
        }
    } elseif ($action === 'add_to_cart') {
        if (!is_logged_in()) {
            $errors[] = 'Вы должны быть вооружены, чтобы добавить элементы в корзинку.';
        } else {
            $user_id = $_SESSION['user_id'];
            $quantity = (int) ($_POST['quantity'] ?? 1);
            if ($quantity < 1) $quantity = 1;
            
            $check = mysqli_prepare($connection, 'SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?');
            mysqli_stmt_bind_param($check, 'ii', $user_id, $product['id']);
            mysqli_stmt_execute($check);
            $check_result = mysqli_stmt_get_result($check);
            
            if ($existing = mysqli_fetch_assoc($check_result)) {
                $new_qty = $existing['quantity'] + $quantity;
                $update = mysqli_prepare($connection, 'UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?');
                mysqli_stmt_bind_param($update, 'iii', $new_qty, $user_id, $product['id']);
                mysqli_stmt_execute($update);
            } else {
                $insert = mysqli_prepare($connection, 'INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)');
                mysqli_stmt_bind_param($insert, 'iii', $user_id, $product['id'], $quantity);
                mysqli_stmt_execute($insert);
            }
            set_flash('Продукт добавлен в корзинку.');
            header("Location: product.php?id={$product['id']}");
            exit;
        }
    } elseif ($action === 'review') {
        if (!is_logged_in()) {
            $errors[] = 'Вы должны быть вооружены, чтобы оставить отзыв.';
        } else {
            $content = trim($_POST['content'] ?? '');
            if ($content === '') {
                $errors[] = 'Отзыв не может быть пустым.';
            }
            if (!$errors) {
                $user_id = $_SESSION['user_id'];
                $insert = mysqli_prepare($connection, 'INSERT INTO reviews (product_id, user_id, content) VALUES (?, ?, ?)');
                mysqli_stmt_bind_param($insert, 'iis', $product['id'], $user_id, $content);
                mysqli_stmt_execute($insert);
                set_flash('Отзыв сохранен.');
                header("Location: product.php?id={$product['id']}");
                exit;
            }
        }
    }
}

$is_in_wishlist = is_logged_in() && is_in_wishlist($_SESSION['user_id'], $product['id']);
$flash = flash_message();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['name']) ?> DFA</title>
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
            <div class="alert alert-success"><?= htmlspecialchars($flash) ?></div>
        <?php endif; ?>
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="ratio ratio-4x3">
                    <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="img-fluid object-fit-cover">
                </div>
            </div>
            <div class="col-lg-6">
                <h1 class="h3 text-accent"><?= htmlspecialchars($product['name']) ?></h1>
                <p class="small-muted">Product #<?= $product['id'] ?></p>
                <p class="lead">$<?= number_format($product['price'], 2) ?></p>
                <p><?= htmlspecialchars($product['description']) ?></p>
                <div class="d-flex gap-2 mb-3">
                    <form method="post" class="d-flex gap-2">
                        <input type="hidden" name="action" value="add_to_cart">
                        <div>
                            <input type="number" name="quantity" min="1" value="1" class="form-control" style="width: 80px;">
                        </div>
                        <?php if (is_logged_in()): ?>
                            <button type="submit" class="btn btn-accent">Добавить в корзину</button>
                        <?php else: ?>
                            <a class="btn btn-outline-secondary" href="login.php">Войти для покупки</a>
                        <?php endif; ?>
                    </form>
                </div>
                <div class="d-flex gap-2 mb-3">
                    <a class="btn btn-outline-secondary" href="catalog.php">Вернуться в каталог</a>
                    <?php if (is_logged_in()): ?>
                        <a class="btn btn-outline-secondary" href="cart.php">Корзина</a>
                        <form method="post" style="display: inline;">
                            <input type="hidden" name="action" value="wishlist">
                            <button type="submit" class="btn <?php echo $is_in_wishlist ? 'btn-accent' : 'btn-outline-secondary'; ?>">
                                <?php echo $is_in_wishlist ? '❤ Убрать из карточек' : '🤍 Добавить в карточки'; ?>
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <section class="mt-5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5">Отзывы</h2>
                <span class="small-muted"><?= count($reviews) ?> комментарии</span>
            </div>
            <div class="row g-3">
                <?php if (empty($reviews)): ?>
                    <div class="col-12">
                        <div class="review-box">
                            <p class="small-muted mb-0">Отзывов пока нет. Будьте первым, кто оставит комментарий.</p>
                        </div>
                    </div>
                <?php endif; ?>
                <?php foreach ($reviews as $review): ?>
                    <div class="col-12">
                        <div class="review-box">
                            <p class="mb-1"><strong><?= htmlspecialchars($review['username']) ?></strong> <span class="small-muted">написать</span></p>
                            <p class="mb-0"><?= htmlspecialchars($review['content']) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="mt-4">
                <h3 class="h6">Оставьте отзыв</h3>
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <?php foreach ($errors as $error): ?>
                            <p class="mb-0"><?= htmlspecialchars($error) ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <form method="post">
                    <input type="hidden" name="action" value="review">
                    <div class="mb-3">
                        <label class="form-label" for="content">Сообщение</label>
                        <textarea name="content" id="content" rows="3" class="form-control" required><?= htmlspecialchars($_POST['content'] ?? '') ?></textarea>
                    </div>
                    <?php if (is_logged_in()): ?>
                        <button class="btn btn-accent" type="submit">Отправить отзыв</button>
                    <?php else: ?>
                        <a class="btn btn-outline-secondary" href="login.php">Войдите, чтобы оставить отзыв.</a>
                    <?php endif; ?>
                </form>
            </div>
        </section>
    </div>
</main>
<footer>
    <div class="container py-4">
        <span><?= date('Y') ?>DFA</span>
        <span class="small-muted">Простые обзоры</span>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
