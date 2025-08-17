<?php
namespace App\Core;

class Controller
{
    protected function view(string $view, array $data = []): string
    {
        extract($data);
        ob_start();
        include __DIR__ . '/../views/' . $view . '.php';
        return ob_get_clean();
    }
}
