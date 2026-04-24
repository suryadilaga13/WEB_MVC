<?php

class Response {
    public static function redirect($url){
       echo "<script>window.location.href='" .BASEURL. $url . "';</script>";
       exit;
    }

    public static function setFlash($type, $message){
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }

  public static function getFlash()
    {
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];

            // Map ke ikon SweetAlert
            $icon = match ($flash['type']) {
                'success' => 'success',
                'error'   => 'error',
                'warning' => 'warning',
                default   => 'info',
            };

            echo "
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({
                            icon: '$icon',
                            title: '". ucfirst($flash['type']) ."',
                            text: '". addslashes($flash['message']) ."',
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true
                        });
                    });
                </script>
            ";

            unset($_SESSION['flash']);
        }
    }

    public static function apiResponse($status = 200, $message = '', $data = []) {
        header('Content-Type: application/json');
        http_response_code($status);
        echo json_encode([
            'status' => $status,
            'message' => $message,
            'data' => $data
        ]);
        exit;
    }
}