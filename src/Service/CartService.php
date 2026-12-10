<?php
declare(strict_types=1);
namespace App\Service;
use App\Repository\ProductRepository;
use InvalidArgumentException;
final class CartService {
    private array $state;
    public function __construct(private ProductRepository $repository, array &$state) {
        $this->state =& $state;
    }
    public function quantities(): array { return $this->state; }
    private function checkProduct(int $id): void {
        if (!$this->repository->find($id)) throw new InvalidArgumentException('Товар не найден.');
    }
    public function add(int $id): void {
        $this->set($id, ($this->state[$id] ?? 0) + 1);
    }
    public function set(int $id, int $quantity): void {
        $this->checkProduct($id);
        if ($quantity < 1 || $quantity > 999) throw new InvalidArgumentException('Количество должно быть целым числом от 1 до 999.');
        $this->state[$id] = $quantity;
    }
    public function remove(int $id): void { $this->checkProduct($id); unset($this->state[$id]); }
    public function count(): int { return array_sum(array_column($this->lines(), 'quantity')); }
    public function lines(): array {
        $lines = [];
        foreach ($this->state as $id => $quantity) {
            $p = $this->repository->find((int)$id);
            if ($p && is_int($quantity) && $quantity > 0) $lines[] = ['product'=>$p,'quantity'=>$quantity,'subtotal'=>$p->price*$quantity];
        }
        return $lines;
    }
    public function total(): int { return array_sum(array_column($this->lines(), 'subtotal')); }
}
