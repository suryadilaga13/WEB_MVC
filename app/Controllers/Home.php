<?php

class Home extends Controller {
      public function __construct() {
        $this->middleware('auth');
         if (!isset($_SESSION['user_id'])) {
            Response::redirect('/auth/login');
        }
    }
    public function index() {

        
        $data['judul'] = 'Selamat Datang di Aplikasi Pencatatan Baju';

        $this->view('home/index', $data)    ;
    }
}
