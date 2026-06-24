<?php
require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in()
{
    return !empty($_SESSION['user_id']);
}

function is_admin()
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function require_login()
{
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function require_admin()
{
    if (!is_admin()) {
        header('Location: login.php');
        exit;
    }
}

function flash_message()
{
    if (!empty($_SESSION['flash'])) {
        $message = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $message;
    }
    return null;
}

function set_flash($message)
{
    $_SESSION['flash'] = $message;
}

function add_to_wishlist($user_id, $product_id)
{
    global $connection;
    $stmt = mysqli_prepare($connection, 'INSERT IGNORE INTO wishlist (user_id, product_id) VALUES (?, ?)');
    mysqli_stmt_bind_param($stmt, 'ii', $user_id, $product_id);
    return mysqli_stmt_execute($stmt);
}

function remove_from_wishlist($user_id, $product_id)
{
    global $connection;
    $stmt = mysqli_prepare($connection, 'DELETE FROM wishlist WHERE user_id = ? AND product_id = ?');
    mysqli_stmt_bind_param($stmt, 'ii', $user_id, $product_id);
    return mysqli_stmt_execute($stmt);
}

function is_in_wishlist($user_id, $product_id)
{
    global $connection;
    $stmt = mysqli_prepare($connection, 'SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?');
    mysqli_stmt_bind_param($stmt, 'ii', $user_id, $product_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_num_rows($result) > 0;
}
?>
