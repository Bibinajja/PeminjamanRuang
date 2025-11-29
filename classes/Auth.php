<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class Auth
{
    public static function checkLogin()
    {
        if (!isset($_SESSION['user'])) {
            header("Location: login.php");
            exit();
        }
    }

    public static function isAdmin()
    {
        return isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin';
    }

    public static function isWarek()
    {
        return isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'warek';
    }
}
