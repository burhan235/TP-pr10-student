<?php
declare(strict_types=1);
namespace App\Controller;
use App\Core\View;
use App\Repository\ProductRepository;
final class CatalogController {
    public function __construct(private View $view, private ProductRepository $repository) {}
    public function index(): void {
        $raw = $_GET['category'] ?? '';
        $category = $raw === '' ? null : (is_string($raw) && ctype_digit($raw) ? (int)$raw : -1);
        $sort = $_GET['sort'] ?? 'name';
        if (!in_array($sort, ['name','price','price_desc'], true)) $sort = 'name';
        $items = $this->repository->search($category, $sort);
        $categories = $this->repository->categories();
        $this->view->render('catalog', compact('items','categories','category','sort') + ['title'=>'Каталог']);
    }
    public function show(int $id): void {
        $product = $this->repository->find($id);
        if ($product === null) { (new ErrorController($this->view))->notFound(); return; }
        $this->view->render('product', ['title'=>$product->name, 'product'=>$product]);
    }
}
