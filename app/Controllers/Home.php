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

        // Get dashboard statistics
        $barangModel = $this->model('BarangModel');
        $data['stats'] = [
            'total_products' => $barangModel->getTotalProducts(),
            'total_stock' => $barangModel->getTotalStock(),
            'total_in' => $barangModel->getTotalInTransactions(),
            'total_out' => $barangModel->getTotalOutTransactions()
        ];

        $data['stock_by_category'] = $barangModel->getStockByCategory();
        $data['recent_transactions'] = $barangModel->getRecentTransactions(5);
        $data['low_stock_products'] = $barangModel->getLowStockProducts(10);

        $this->view('home/index', $data)    ;
    }
}
