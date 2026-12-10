<?php
declare(strict_types=1);
namespace App\Controller;
use App\Core\View;
use App\Model\OrderData;
use App\Repository\OrderRepository;
use App\Service\{CartService,OrderValidator};
final class CheckoutController {
    private array $methods;
    private OrderValidator $validator;
    public function __construct(private View $view,private CartService $cart,private OrderRepository $orders,string $methodsFile) {
        $this->methods=array_column(json_decode(file_get_contents($methodsFile),true,512,JSON_THROW_ON_ERROR),null,'id');
        $this->validator=new OrderValidator($this->methods);
    }
    public function index(): void { $this->form([],[]); }
    private function form(array $old,array $errors): void {
        $this->view->render('checkout',['title'=>'Оформление заказа','old'=>$old,'errors'=>$errors,'methods'=>$this->methods,'total'=>$this->cart->total(),'empty'=>$this->cart->count()===0]);
    }
    public function submit(): void {
        $token=$_POST['csrf']??'';
        if (!is_string($token)||!hash_equals($_SESSION['csrf'],$token)) { http_response_code(403); echo 'Недействительный запрос.'; return; }
        $old=$this->validator->normalize($_POST); $errors=$this->validator->validate($old);
        if (!$this->cart->count()) $errors['cart']='Корзина пуста.';
        if ($errors) { http_response_code(422); $this->form($old,$errors); return; }
        $method=$this->methods[$old['delivery']]; $items=[];
        foreach ($this->cart->lines() as $line) $items[]=['id'=>$line['product']->id,'name'=>$line['product']->name,'price'=>$line['product']->price,'quantity'=>$line['quantity'],'subtotal'=>$line['subtotal']];
        $subtotal=$this->cart->total();
        $order=new OrderData(['name'=>$old['name'],'email'=>$old['email'],'phone'=>$old['phone']],$method+['address'=>$old['address'],'comment'=>$old['comment']],$items,$subtotal,$subtotal+$method['price']);
        try { $saved=$this->orders->save($order); } catch (\Throwable $e) { error_log($e->getMessage()); http_response_code(500); $this->form($old,['storage'=>'Не удалось сохранить заказ. Попробуйте ещё раз.']); return; }
        $_SESSION['cart']=[]; $_SESSION['last_order']=['id'=>$saved['id'],'total'=>$saved['total'],'delivery'=>$method['title']];
        header('Location: /checkout/success',true,303); exit;
    }
    public function success(): void { $this->view->render('success',['title'=>'Заказ оформлен','order'=>$_SESSION['last_order']??null]); }
}
