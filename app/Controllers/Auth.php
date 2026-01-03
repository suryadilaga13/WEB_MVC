<?php

class Auth extends Controller {
    public function login() {
        if (isset($_SESSION['user_id'])) {
            Response::redirect('/');
        }

        $data['judul'] = 'Login';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username']);
            $password = trim($_POST['password']);

            if (empty($username) || empty($password)) {
                Response::setFlash('error', 'Username dan password harus diisi');
                Response::redirect('/auth/login');
            }

            $userModel = $this->model('UserModel');
            $user = $userModel->login($username, $password);

            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                Response::setFlash('success', 'Login berhasil');
                Response::redirect('/');
            } else {
                Response::setFlash('error', 'Username atau password salah');
                Response::redirect('/auth/login');
            }
        }

        $this->view('auth/login', $data);
    }

    public function register() {
        if (isset($_SESSION['user_id'])) {
            Response::redirect('/');
        }

        $data['judul'] = 'Register';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username']);
            $email = trim($_POST['email']);
            $password = trim($_POST['password']);
            $confirm_password = trim($_POST['confirm_password']);

            if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
                Response::setFlash('error', 'Semua field harus diisi');
                Response::redirect('/auth/register');
            }

            if ($password !== $confirm_password) {
                Response::setFlash('error', 'Password tidak cocok');
                Response::redirect('/auth/register');
            }

            if (strlen($password) < 6) {
                Response::setFlash('error', 'Password minimal 6 karakter');
                Response::redirect('/auth/register');
            }

            $userModel = $this->model('UserModel');

            if ($userModel->checkUsernameExists($username)) {
                Response::setFlash('error', 'Username sudah digunakan');
                Response::redirect('/auth/register');
            }

            if ($userModel->checkEmailExists($email)) {
                Response::setFlash('error', 'Email sudah digunakan');
                Response::redirect('/auth/register');
            }

            $result = $userModel->register([
                'username' => $username,
                'email' => $email,
                'password' => $password
            ]);

            if ($result > 0) {
                Response::setFlash('success', 'Registrasi berhasil, silakan login');
                Response::redirect('/auth/login');
            } else {
                Response::setFlash('error', 'Registrasi gagal');
                Response::redirect('/auth/register');
            }
        }

        $this->view('auth/register', $data);
    }

    public function logout() {
        session_destroy();
        Response::redirect('/auth/login');
    }

    public function apiLogin() {
    
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Response::apiResponse(405, 'Method not allowed');
        }

        $input = file_get_contents('php://input');
        $data = json_decode($input, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            Response::apiResponse(400, 'Invalid JSON input');
        }

        $username = trim($data['username'] ?? '');
        $password = trim($data['password'] ?? '');

        if (empty($username) || empty($password)) {
            Response::apiResponse(400, 'Username dan password harus diisi');
        }

        $userModel = $this->model('UserModel');
        $user = $userModel->login($username, $password);

        if ($user) {
             Csrf::token();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            unset($user['password']); // Remove sensitive data
            Response::apiResponse(200, 'Login berhasil', $user);
        } else {
            Response::apiResponse(401, 'Username atau password salah');
        }
    }

    public function apiRegister() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Response::apiResponse(405, 'Method not allowed');
        }

        $input = file_get_contents('php://input');
        $data = json_decode($input, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            Response::apiResponse(400, 'Invalid JSON input');
        }

        $username = trim($data['username'] ?? '');
        $email = trim($data['email'] ?? '');
        $password = trim($data['password'] ?? '');
        $confirm_password = trim($data['confirm_password'] ?? '');

        if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
            Response::apiResponse(400, 'Semua field harus diisi');
        }

        if ($password !== $confirm_password) {
            Response::apiResponse(400, 'Password tidak cocok');
        }

        if (strlen($password) < 6) {
            Response::apiResponse(400, 'Password minimal 6 karakter');
        }

        $userModel = $this->model('UserModel');

        if ($userModel->checkUsernameExists($username)) {
            Response::apiResponse(409, 'Username sudah digunakan');
        }

        if ($userModel->checkEmailExists($email)) {
            Response::apiResponse(409, 'Email sudah digunakan');
        }

        $result = $userModel->register([
            'username' => $username,
            'email' => $email,
            'password' => $password
        ]);

        if ($result > 0) {
            Response::apiResponse(201, 'Registrasi berhasil, silakan login');
        } else {
            Response::apiResponse(500, 'Registrasi gagal');
        }
    }

    public function apiLogout() {
        if (isset($_SESSION['user_id'])) {
            session_destroy();
            Response::apiResponse(200, 'Logout berhasil');
        } else {
            Response::apiResponse(401, 'Anda belum login');
        }
    }
}