<?php

class App {
    protected $controller = 'Dashboard';
    protected $method = 'index';
    protected $params = [];

    public function __construct() {
        // Start session if not already active
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        $url = $this->parseURL();

        // Match Controller
        if ($url && file_exists(dirname(__DIR__) . '/controllers/' . ucfirst($url[0]) . '.php')) {
            $this->controller = ucfirst($url[0]);
            unset($url[0]);
        } elseif ($url && !empty($url[0])) {
            // Fallback for invalid controllers
            $this->controller = 'Dashboard';
            $this->method = 'notFound';
        }

        require_once dirname(__DIR__) . '/controllers/' . $this->controller . '.php';
        $this->controller = new $this->controller;

        // Match Method
        if (isset($url[1])) {
            if (method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            } else {
                $this->method = 'notFound';
            }
        }

        // Match Params
        if (!empty($url)) {
            $this->params = array_values($url);
        }

        // Execute controller action
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    /**
     * Parse and sanitize URL
     * @return array|null Split URL segments
     */
    public function parseURL() {
        if (isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            $url = explode('/', $url);
            return $url;
        }
        return null;
    }
}
