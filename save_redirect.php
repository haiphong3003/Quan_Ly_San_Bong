<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['redirect_url'])) {
    $_SESSION['redirect_url'] = $_POST['redirect_url'];
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false]);
}
?> 