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
}
