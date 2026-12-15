<?php
class Router {
    protected $controller = 'LandingController'; // Default controller
    protected $method = 'index';

    public function __construct() {
        $url = $this->parseUrl();

        // Cek apakah file controller ada
        if (is_file(ROOT . '/app/Controllers/' . ucfirst($url[0]) . 'Controller.php')) {
            $this->controller = ucfirst($url[0]) . 'Controller';
            unset($url[0]);
        }

        require_once ROOT . '/app/Controllers/' . $this->controller . '.php';
        $this->controller = new $this->controller;

        // Cek apakah method ada dan public di controller tersebut
        if (isset($url[1]) && is_callable([$this->controller, $url[1]])) {
            $this->method = $url[1];
            unset($url[1]);
        }

        // Jalankan controller & method, sisa URL jadi parameter
        call_user_func_array([$this->controller, $this->method], array_values($url));
    }

    private function parseUrl() {
        // Apache mengirim ?url= lewat .htaccess. Server lain (Vercel, php -S) cukup dari path-nya.
        $path = $_GET['url'] ?? parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        return explode('/', trim(filter_var($path, FILTER_SANITIZE_URL), '/'));
    }
}
