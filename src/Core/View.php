<?php
declare(strict_types=1);
namespace App\Core;
use RuntimeException;
use App\Core\View;
use App\Model\Page;
final class View {
    public function __construct(private string $directory, private array $common) {}
    public function render(string $template, array $data = []): void {
        extract(array_merge($this->common, $data), EXTR_SKIP);
        ob_start();
        require $this->directory . '/' . $template . '.php';
        $content = ob_get_clean();
        require $this->directory . '/layout.php';
    }
}
