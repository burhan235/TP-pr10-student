<?php
declare(strict_types=1);
namespace App\Model;
final class Product {
    public function __construct(public readonly int $id, public readonly string $name, public readonly int $price, public readonly ?Category $category = null, public readonly ?int $stock = null) {
        if ($id < 1 || trim($name) === '' || $price < 0 || ($stock !== null && $stock < 0)) throw new \InvalidArgumentException('Некорректный товар');
    }
    public function formattedPrice(): string { return number_format($this->price, 0, ',', ' ') . ' ₽'; }
    public function available(): bool { return $this->stock === null || $this->stock > 0; }
}
