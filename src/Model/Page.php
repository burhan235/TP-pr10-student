<?php
declare(strict_types=1);
namespace App\Model;
use RuntimeException;
use App\Core\View;
use App\Model\Page;
final class Page {
    public function __construct(private string $file) {}
    public function data(): array {
        $raw = file_get_contents($this->file);
        if ($raw === false) throw new RuntimeException('Не удалось прочитать данные страницы.');
        $data = json_decode($raw, true, flags: JSON_THROW_ON_ERROR);
        if (!is_array($data) || !isset($data['store_name'], $data['tagline'], $data['benefits'])) throw new RuntimeException('Некорректные данные страницы.');
        return $data;
    }
}
