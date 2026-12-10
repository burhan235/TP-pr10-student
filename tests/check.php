<?php
declare(strict_types=1);
require_once __DIR__.'/../src/autoload.php';
use App\Repository\ProductRepository;
use App\Service\CartService;
use App\Core\Router;
$r=new ProductRepository(__DIR__.'/../data/products.json',__DIR__.'/../data/categories.json');
$n=0;$fail=0;
function check(bool $ok,string $label):void {global $n,$fail;$n++;if(!$ok)$fail++;echo ($ok?'PASS':'FAIL')." $label\n";}
$cases=json_decode(file_get_contents(__DIR__.'/../data/cart_scenarios.json'),true,flags:JSON_THROW_ON_ERROR);
foreach($cases as $i=>$case){$state=[];$cart=new CartService($r,$state);foreach($case['steps'] as $step){$parts=explode(':',$step);$id=(int)$parts[1];match($parts[0]){'add'=>$cart->add($id),'remove'=>$cart->remove($id),'set'=>$cart->set($id,(int)$parts[2])};}check($cart->quantities()===$case['expected'],'scenario '.($i+1));check($cart->total()===[4300,0,12900][$i],'total '.($i+1));}
$state=[];$cart=new CartService($r,$state);check($cart->count()===0,'empty cart');$cart->add(1);$cart->add(1);check($cart->count()===2 && $state===[1=>2],'session count');
try{$cart->set(1,-1);check(false,'negative quantity');}catch(InvalidArgumentException){check($state===[1=>2],'negative quantity');}
try{$cart->add(999);check(false,'unknown product');}catch(InvalidArgumentException){check($state===[1=>2],'unknown product');}
$router=new Router(__DIR__.'/../data/routes.csv');check($router->resolve('GET','/cart')===['CartController','index'],'GET cart');check($router->resolve('POST','/cart/add')===['CartController','add'],'POST add');check($router->resolve('GET','/cart/add')===['ErrorController','notFound'],'GET cannot mutate');
echo ($n-$fail)."/$n tests passed\n";exit($fail?1:0);
