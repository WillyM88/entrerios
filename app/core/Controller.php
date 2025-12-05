<?php
class Controller
{
    protected function view($view, $data = [])
    {
        // $view format: 'folder/file' → app/views/folder/file.php
        $viewPath = __DIR__ . '/../views/' . $view . '.php';
        extract($data); // makes $data keys available as variables

        // Layout wrapper
        require __DIR__ . '/../views/layouts/main.php';
    }

    protected function redirect($path)
    {
        header('Location: ' . BASE_URL . '/' . ltrim($path, '/'));
        exit;
    }
}
