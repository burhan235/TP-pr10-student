<?php
declare(strict_types=1);
namespace App\Repository;
use App\Model\OrderData;
use RuntimeException;
final class OrderRepository {
    public function __construct(private string $file, private string $seed) {}
    public function save(OrderData $order): array {
        $dir=dirname($this->file);
        if (!is_dir($dir) && !mkdir($dir,0700,true) && !is_dir($dir)) throw new RuntimeException('Не удалось создать хранилище.');
        $lock=fopen($this->file.'.lock','c');
        if (!$lock) throw new RuntimeException('Не удалось открыть блокировку.');
        $tmp=null;
        try {
            if (!flock($lock,LOCK_EX)) throw new RuntimeException('Не удалось заблокировать хранилище.');
            $raw=file_get_contents(is_file($this->file)?$this->file:$this->seed);
            if ($raw===false) throw new RuntimeException('Не удалось прочитать заказы.');
            $orders=json_decode($raw,true,512,JSON_THROW_ON_ERROR);
            if (!is_array($orders) || !array_is_list($orders)) throw new RuntimeException('Некорректное хранилище.');
            $record=['id'=>bin2hex(random_bytes(8)), 'created_at'=>date(DATE_ATOM)]+$order->toArray();
            $orders[]=$record;
            $json=json_encode($orders,JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT|JSON_THROW_ON_ERROR);
            $tmp=tempnam($dir,'order-');
            if ($tmp===false || file_put_contents($tmp,$json)!==strlen($json) || !rename($tmp,$this->file)) throw new RuntimeException('Не удалось сохранить заказ.');
            $tmp=null; return $record;
        } finally { if (is_string($tmp) && is_file($tmp)) unlink($tmp); flock($lock,LOCK_UN); fclose($lock); }
    }
}
