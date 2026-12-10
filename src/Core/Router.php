<?php
declare(strict_types=1);
namespace App\Core;
use RuntimeException;
use App\Core\View;
use App\Model\Page;
final class Router {
    private array $routes = [];
    public function __construct(string $file) {
        $handle = fopen($file, 'rb');
        if ($handle === false) throw new RuntimeException('Не удалось открыть маршруты.');
        try {
            fgetcsv($handle, 0, ';', '"', '');
            while (($row = fgetcsv($handle, 0, ';', '"', '')) !== false) {
                if (count($row) !== 4) continue;
                [$method, $path, $controller, $action] = $row;
                $this->routes[$method][$path] = [$controller, $action];
            }
        } finally { fclose($handle); }
    }
    public function resolve(string $method, string $uri): array {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        if ($method === 'GET' && preg_match('~^/product/([0-9]+)$~D', $path, $m)) return ['CatalogController','show',(int)$m[1]];
        return $this->routes[$method][$path] ?? ['ErrorController', 'notFound'];
    }
}
