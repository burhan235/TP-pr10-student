<?php
declare(strict_types=1);
require dirname(__DIR__).'/src/autoload.php';
use App\Service\OrderValidator;
use App\Repository\OrderRepository;
use App\Model\OrderData;
$root=dirname(__DIR__); $methods=array_column(json_decode(file_get_contents($root.'/dataset/delivery_methods.json'),true),null,'id'); $v=new OrderValidator($methods); $n=0;$pass=0;
function check(bool $ok,string $label): void { global $n,$pass; $n++; if($ok)$pass++; echo ($ok?'PASS ':'FAIL ').$label.PHP_EOL; }
foreach(json_decode(file_get_contents($root.'/dataset/order_cases.json'),true) as $case) check(($v->validate($case['input'])===[])===$case['valid'],$case['case']);
$valid=['name'=>'Иван','email'=>'ivan@example.test','delivery'=>'pickup'];
check(isset($v->validate(array_replace($valid,['delivery'=>'unknown']))['delivery']),'unknown delivery');
check(isset($v->validate(array_replace($valid,['delivery'=>'courier']))['address']),'courier needs address');
check($v->validate(array_replace($valid,['delivery'=>'courier','address'=>'Тестовая улица 1']))===[],'courier valid');
check(isset($v->validate(array_replace($valid,['name'=>'   ']))['name']),'blank name');
check($v->normalize(['name'=>['bad']])['name']==='','array input');
$dir=sys_get_temp_dir().'/pr10-'.bin2hex(random_bytes(6));$repo=new OrderRepository($dir.'/orders.json',$root.'/dataset/orders_seed.json');
try { $order=new OrderData(['name'=>'Test'], $methods['courier'], [['id'=>1,'quantity'=>1]],900,1350); $a=$repo->save($order); $b=$repo->save($order); $saved=json_decode(file_get_contents($dir.'/orders.json'),true);check($a['total']===1350,'delivery total');check(count($saved)===2 && $a['id']!==$b['id'],'save two distinct orders'); } finally {foreach(glob($dir.'/*')?:[] as $f)unlink($f);if(is_dir($dir))rmdir($dir);}
echo "$pass/$n tests passed\n";exit($pass===$n?0:1);
