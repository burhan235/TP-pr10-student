<?php
declare(strict_types=1);
namespace App\Model;
final class OrderData {
    public function __construct(public readonly array $contact, public readonly array $delivery, public readonly array $items, public readonly int $subtotal, public readonly int $total) {}
    public function toArray(): array { return get_object_vars($this); }
}
