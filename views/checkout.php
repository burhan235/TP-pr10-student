<p class="eyebrow">PHP · MVC · CHECKOUT</p><h1>Оформление заказа</h1>
<?php if ($empty): ?><section class="card"><p>Корзина пуста.</p><a class="button" href="/catalog">Перейти в каталог</a></section><?php else: ?>
<section class="card checkout"><p class="price">Товары: <?= e(number_format($total,0,',',' ')) ?> ₽</p>
<?php if ($errors): ?><p role="alert" class="flash bad">Проверьте данные заказа.</p><?php endif; ?>
<?php foreach (['cart','storage'] as $key): if(isset($errors[$key])): ?><p class="field-error"><?= e($errors[$key]) ?></p><?php endif; endforeach; ?>
<form method="post" action="/checkout" novalidate><input type="hidden" name="csrf" value="<?= e($csrf) ?>">
<?php foreach (['name'=>['Имя','text'],'email'=>['Email','email'],'phone'=>['Телефон (необязательно)','tel']] as $key=>$field): ?>
<label for="<?= e($key) ?>"><?= e($field[0]) ?></label><input id="<?= e($key) ?>" name="<?= e($key) ?>" type="<?= e($field[1]) ?>" value="<?= e($old[$key]??'') ?>"><?php if(isset($errors[$key])): ?><p class="field-error"><?= e($errors[$key]) ?></p><?php endif; endforeach; ?>
<label for="delivery">Способ доставки</label><select name="delivery" id="delivery"><option value="">Выберите способ</option><?php foreach($methods as $method): ?><option value="<?= e($method['id']) ?>" <?= ($old['delivery']??'')===$method['id']?'selected':'' ?>><?= e($method['title']) ?> — <?= e($method['price']) ?> ₽</option><?php endforeach; ?></select><?php if(isset($errors['delivery'])): ?><p class="field-error"><?= e($errors['delivery']) ?></p><?php endif; ?>
<?php foreach(['address'=>'Адрес (для курьера; самовывоз — пункт магазина)','comment'=>'Комментарий (необязательно)'] as $key=>$label): ?><label for="<?= e($key) ?>"><?= e($label) ?></label><textarea id="<?= e($key) ?>" name="<?= e($key) ?>" rows="2"><?= e($old[$key]??'') ?></textarea><?php if(isset($errors[$key])): ?><p class="field-error"><?= e($errors[$key]) ?></p><?php endif; endforeach; ?>
<p>Стоимость доставки включается в итоговую сумму заказа.</p><button class="button">Подтвердить заказ</button> <a href="/cart">Вернуться в корзину</a></form></section><?php endif; ?>
