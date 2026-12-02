<?php use App\Core\View; ?>
<h1>Каталог</h1>
<div class="cards">
    <?php foreach ($products as $product): ?>
        <article class="card">
            <h2><?= View::e($product['name']) ?></h2>
            <p><?= View::e($product['price']) ?> ₽</p>
        </article>
    <?php endforeach; ?>
</div>
