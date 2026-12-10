<?php
declare(strict_types=1);
use App\Core\Router;
use App\Core\View;
use App\Model\Page;
use App\Repository\ProductRepository;
use App\Controller\{HomeController,CatalogController,ErrorController,CartController,CheckoutController};
use App\Service\CartService;
$root = dirname(__DIR__);
require_once $root . '/src/autoload.php';
session_start();
$_SESSION['cart'] ??= [];
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
try {
    $page = new Page($root . '/data/pages.json');
    $router = new Router($root . '/data/routes.csv');
    $repository = new ProductRepository($root . '/data/products.json', $root . '/data/categories.json');
    $cart = new CartService($repository, $_SESSION['cart']);
    $flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
    $view = new View($root . '/views', ['store'=>$page->data()['store_name'], 'cartCount'=>$cart->count(), 'csrf'=>$_SESSION['csrf'], 'flash'=>$flash]);
    $controllers = ['HomeController'=>new HomeController($view,$page), 'CatalogController'=>new CatalogController($view,$repository), 'ErrorController'=>new ErrorController($view), 'CartController'=>new CartController($view,$cart), 'CheckoutController'=>new CheckoutController($view,$cart,new \App\Repository\OrderRepository($root.'/storage/orders.json',$root.'/dataset/orders_seed.json'),$root.'/dataset/delivery_methods.json')];
    [$controller,$action] = $route = $router->resolve($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
    if (!isset($controllers[$controller]) || !is_callable([$controllers[$controller],$action])) $controllers['ErrorController']->notFound();
    else $controllers[$controller]->$action(...array_slice($route,2));
} catch (Throwable $error) {
    error_log($error->getMessage()); http_response_code(500);
    echo 'Не удалось загрузить приложение. Проверьте файлы данных.';
}
