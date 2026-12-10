<?php
declare(strict_types=1);
namespace App\Service;
final class OrderValidator {
    public function __construct(private array $methods) {}
    public function normalize(array $input): array {
        $out=[]; foreach (['name','email','phone','delivery','address','comment'] as $key) $out[$key]=is_string($input[$key]??null)?trim($input[$key]):'';
        return $out;
    }
    public function validate(array $input): array {
        $v=$this->normalize($input); $errors=[];
        if ($v['name']==='' || strlen($v['name'])>200) $errors['name']='Введите имя (не более 200 байт).';
        if (!filter_var($v['email'],FILTER_VALIDATE_EMAIL)) $errors['email']='Введите корректный email.';
        if ($v['phone']!=='' && !preg_match('/^\+?[0-9 ()-]{7,25}$/D',$v['phone'])) $errors['phone']='Проверьте номер телефона.';
        if (!isset($this->methods[$v['delivery']])) $errors['delivery']='Выберите доступный способ доставки.';
        if ($v['delivery']==='courier' && $v['address']==='') $errors['address']='Укажите адрес доставки.';
        if (strlen($v['address'])>1000) $errors['address']='Адрес слишком длинный.';
        if (strlen($v['comment'])>2000) $errors['comment']='Комментарий слишком длинный.';
        return $errors;
    }
}
