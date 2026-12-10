<?php
declare(strict_types=1);
namespace App\Controller;
use App\Core\View;
use App\Service\CartService;
use InvalidArgumentException;
final class CartController {
    public function __construct(private View $view, private CartService $cart) {}
    public function index(): void {
        $this->view->render('cart', ['title'=>'Корзина','lines'=>$this->cart->lines(),'total'=>$this->cart->total()]);
    }
    public function add(): void { $this->change('add'); }
    public function update(): void { $this->change('set'); }
    public function remove(): void { $this->change('remove'); }
    private function change(string $action): void {
        try {
            $token = $_POST['csrf'] ?? '';
            if (!is_string($token) || !hash_equals($_SESSION['csrf'], $token)) { http_response_code(403); echo 'Недействительный запрос.'; return; }
            $id = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
            if ($id === false) throw new InvalidArgumentException('Некорректный идентификатор товара.');
            if ($action === 'set') {
                $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1,'max_range'=>999]]);
                if ($quantity === false) throw new InvalidArgumentException('Количество должно быть целым числом от 1 до 999.');
                $this->cart->set($id, $quantity);
            } elseif ($action === 'add') $this->cart->add($id);
            else $this->cart->remove($id);
            $_SESSION['flash'] = ['ok'=>true,'text'=>match($action){'add'=>'Товар добавлен в корзину.','remove'=>'Товар удалён из корзины.',default=>'Количество обновлено.'}];
        } catch (InvalidArgumentException $e) { $_SESSION['flash'] = ['ok'=>false,'text'=>$e->getMessage()]; }
        header('Location: /cart', true, 303); exit;
    }
}
