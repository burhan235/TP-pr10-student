<?php
declare(strict_types=1);
namespace App\Controller;
use RuntimeException;
use App\Core\View;
use App\Model\Page;
final class HomeController {
    public function __construct(private View $view, private Page $page) {}
    public function index(): void {
        $this->view->render('home', ['title'=>'Главная', 'page'=>$this->page->data()]);
    }
    public function about(): void {
        $this->view->render('about', ['title'=>'О магазине', 'page'=>$this->page->data()]);
    }
}
