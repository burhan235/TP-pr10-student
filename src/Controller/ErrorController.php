<?php
declare(strict_types=1);
namespace App\Controller;
use RuntimeException;
use App\Core\View;
use App\Model\Page;
final class ErrorController {
    public function __construct(private View $view) {}
    public function notFound(): void {
        http_response_code(404);
        $this->view->render('404', ['title'=>'Страница не найдена']);
    }
}
