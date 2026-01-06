<?php
session_start();

function auth($roles = []) {
    if (!isset($_SESSION['email'])) {
        header("Location: /account.php");
        exit;
    }

    if (!in_array($_SESSION['role'], $roles)) {
        header("Location: /account.php");
        exit;
    }
}