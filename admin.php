<?php
require_once 'includes/auth.php';

require_admin();

$errors = [];
$message = flash_message();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $name = trim($_POST['name'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $image = trim($_POST['image'] ?? '');

    if ($name === '' || $description === '' || $price === '' || $image === '') {
        $errors[] = 'Все поля обязательны для действий администратора.';
    } elseif (!is_numeric($price) || (float)$price <= 0) {
        $errors[] = 'Цена должна быть действительным числом.';
    }

    if (empty($errors)) {
        if ($action === 'add') {
            $stmt = mysqli_prepare($connection, 'INSERT INTO products (name, price, description, image) VALUES (?, ?, ?, ?)');
            mysqli_stmt_bind_param($stmt, 'sdss', $name, $price, $description, $image);
            mysqli_stmt_execute($stmt);
            set_flash('Товар добавлен.');
            header('Location: admin.php');
            exit;
        } elseif ($action === 'edit') {
            $product_id = (int) ($_POST['product_id'] ?? 0);
            $stmt = mysqli_prepare($connection, 'UPDATE products SET name = ?, price = ?, description = ?, image = ? WHERE id = ?');
            mysqli_stmt_bind_param($stmt, 'sdssi', $name, $price, $description, $image, $product_id);
            mysqli_stmt_execute($stmt);
            set_flash('Товар обновлен.');
            header('Location: admin.php');
            exit;
        }
    }
}

if (isset($_GET['delete'])) {
    $delete_id = (int) $_GET['delete'];
    if ($delete_id > 0) {
        $stmt = mysqli_prepare($connection, 'DELETE FROM products WHERE id = ?');
        mysqli_stmt_bind_param($stmt, 'i', $delete_id);
        mysqli_stmt_execute($stmt);
        set_flash('Товар удален.');
        header('Location: admin.php');
        exit;
    }
}

$edit_product = null;
if (isset($_GET['edit'])) {
    $edit_id = (int) $_GET['edit'];
    if ($edit_id > 0) {
        $stmt = mysqli_prepare($connection, 'SELECT * FROM products WHERE id = ?');
        mysqli_stmt_bind_param($stmt, 'i', $edit_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $edit_product = mysqli_fetch_assoc($result);
    }
}

$products = [];
$res = mysqli_query($connection, 'SELECT * FROM products ORDER BY id DESC');
while ($row = mysqli_fetch_assoc($res)) {
    $products[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Администратор – DFA</title>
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
                    <li class="nav-item"><a class="nav-link active" href="admin.php">Администратор</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Выход</a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>
<main class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="product-card p-4">
                    <h2 class="h5 mb-3"><?= $edit_product ? 'Редактировать товар' : 'Добавить товар' ?></h2>
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <?php foreach ($errors as $error): ?>
                                <p class="mb-0"><?= htmlspecialchars($error) ?></p>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <?php if ($message): ?>
                        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
                    <?php endif; ?>
                    <form method="post">
                        <input type="hidden" name="action" value="<?= $edit_product ? 'edit' : 'add' ?>">
                        <?php if ($edit_product): ?>
                            <input type="hidden" name="product_id" value="<?= $edit_product['id'] ?>">
                        <?php endif; ?>
                        <div class="mb-3">
                            <label class="form-label" for="name">Название</label>
                            <input class="form-control" name="name" id="name" type="text" required value="<?= htmlspecialchars($edit_product['name'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="price">Цена</label>
                            <input class="form-control" name="price" id="price" type="number" step="0.01" required value="<?= htmlspecialchars($edit_product['price'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="description">Описание</label>
                            <textarea class="form-control" name="description" id="description" rows="3" required><?= htmlspecialchars($edit_product['description'] ?? '') ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="image">URL изображения</label>
                            <input class="form-control" name="image" id="image" type="text" required value="<?= htmlspecialchars($edit_product['image'] ?? '') ?>">
                        </div>
                        <button class="btn btn-accent" type="submit"><?= $edit_product ? 'Сохранить изменения' : 'Добавить товар' ?></button>
                        <?php if ($edit_product): ?>
                            <a class="btn btn-outline-secondary ms-2" href="admin.php">Отмена</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
            <div class="col-lg-7">
                <h2 class="h5">Список товаров</h2>
                <div class="row g-3">
                    <?php foreach ($products as $product): ?>
                        <div class="col-12">
                            <div class="product-card p-3 d-flex align-items-center gap-3">
                                <div class="ratio ratio-1x1" style="width: 120px;">
                                    <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="img-fluid object-fit-cover">
                                </div>
                                <div class="flex-grow-1">
                                    <h3 class="h6 mb-1"><?= htmlspecialchars($product['name']) ?></h3>
                                    <p class="mb-1 small-muted">$<?= number_format($product['price'], 2) ?> � ID <?= $product['id'] ?></p>
                                    <p class="mb-0 text-secondary small"><?= htmlspecialchars($product['description']) ?></p>
                                </div>
                                <div class="text-end">
                                    <a class="btn btn-sm btn-outline-dark" href="admin.php?edit=<?= $product['id'] ?>">Редактировать</a>
                                    <a class="btn btn-sm btn-outline-danger" href="admin.php?delete=<?= $product['id'] ?>" onclick="return confirm('Удалить этот товар?');">Удалить</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <?php if (empty($products)): ?>
                        <div class="col-12">
                            <div class="review-box">
                                <p class="mb-0">Каталог пуст. Оставте товар для сохранения.</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>
<footer>
    <div class="container py-4">
        <span>© <?= date('Y') ?> DFA</span>
        <span class="small-muted">Набор инструментов администратора</span>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
