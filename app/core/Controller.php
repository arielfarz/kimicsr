<?php

class Controller {
    /**
     * Instantiate model
     * @param string $model Model name
     * @return object Model instance
     */
    public function model($model) {
        $modelFile = dirname(__DIR__) . '/models/' . $model . '.php';
        if (file_exists($modelFile)) {
            require_once $modelFile;
            return new $model();
        } else {
            die("Model $model not found.");
        }
    }

    /**
     * Render view
     * @param string $view View file path relative to views/
     * @param array $data Data to be extracted and used in the view
     */
    public function view($view, $data = []) {
        if (!empty($data)) {
            extract($data);
        }
        
        $headerPath = dirname(__DIR__) . '/views/templates/header.php';
        $sidebarPath = dirname(__DIR__) . '/views/templates/sidebar.php';
        $footerPath = dirname(__DIR__) . '/views/templates/footer.php';
        $viewPath = dirname(__DIR__) . '/views/' . $view . '.php';
        
        if (file_exists($viewPath)) {
            // If the view requires no layout (e.g. login, print pages)
            if (isset($data['no_layout']) && $data['no_layout'] === true) {
                require_once $viewPath;
            } else {
                require_once $headerPath;
                require_once $sidebarPath;
                require_once $viewPath;
                require_once $footerPath;
            }
        } else {
            die("View $view not found.");
        }
    }
}
