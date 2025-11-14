<?php

class Middleware {
    public static function auth() {
        if (!isset($_SESSION['user_id'])) {
            Response::redirect('/auth/login');
        }
    }

    public static function guest() {
        if (isset($_SESSION['user_id'])) {
            Response::redirect('/');
        }
    }
}
