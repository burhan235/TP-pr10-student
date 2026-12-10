<?php
declare(strict_types=1);
namespace App\Repository;
use App\Model\Category;
use App\Model\Product;
final class ProductRepository {
    private array $categories = [];
    private array $products = [];
    public function __construct(string $productFile, string $categoryFile) {
        foreach ($this->read($categoryFile) as $row) {
            $category = new Category($row['id'], $row['name']);
            $this->categories[$category->id] = $category;
        }
        foreach ($this->read($productFile) as $row) {
            $category = isset($row['category_id']) ? ($this->categories[$row['category_id']] ?? throw new \RuntimeException('Категория не найдена')) : null;
            $product = new Product($row['id'], $row['name'], $row['price'], $category, $row['stock'] ?? null);
            $this->products[$product->id] = $product;
        }
    }
    private function read(string $path): array {
        if (!is_readable($path)) throw new \RuntimeException('Файл данных недоступен');
        $raw = file_get_contents($path);
        if ($raw === false) throw new \RuntimeException('Ошибка чтения данных');
        $rows = json_decode($raw, true, flags: JSON_THROW_ON_ERROR);
        if (!is_array($rows) || !array_is_list($rows)) throw new \RuntimeException('Ожидался массив JSON');
        return $rows;
    }
    public function all(): array { return array_values($this->products); }
    public function categories(): array { return array_values(array_filter($this->categories, fn(Category $c) => count(array_filter($this->products, fn(Product $p) => $p->category?->id === $c->id)) > 0)); }
    public function find(int $id): ?Product { return $this->products[$id] ?? null; }
    public function search(?int $category, string $sort): array {
        $items = array_values(array_filter($this->all(), fn(Product $p) => $category === null || $p->category?->id === $category));
        usort($items, fn(Product $a, Product $b) => match($sort) {
            'price' => $a->price <=> $b->price,
            'price_desc' => $b->price <=> $a->price,
            default => strnatcasecmp($a->name, $b->name)
        });
        return $items;
    }
}
