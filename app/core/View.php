<?php
namespace App\Core;

class View
{
    public static function render(string $view, array $data = []): string
    {
        // Extract variables to be used in the view
        extract($data);
        ob_start();
        include __DIR__ . "/../views/{$view}.php";
        return ob_get_clean();
    }
}
