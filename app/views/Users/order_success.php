<?php
$e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$pageTitle = 'Order placed';
include_once __DIR__ . "/header.php"; ?>
<div class="page-heading">
    <p class="eyebrow">Thank you</p>
    <h1>Payment successful</h1>
    <p class="intro">Your order has been placed. Payment id:
        <?= $e($order['payment_id']) ?>
    </p>
</div>

<div class="cart-list">
    <?php foreach ($order['items'] as $item): ?>
        <article class="cart-item no-check">
            <?php if ($item['image'] !== ''): ?>
                <img src="/assets/images/products/<?= $e($item['image']) ?>" alt="<?= $e($item['name']) ?>">
            <?php else: ?>
                <div class="no-image" aria-hidden="true"></div>
            <?php endif; ?>
            <div class="cart-item-info">
                <h2>
                    <?= $e($item['name']) ?>
                </h2>
                <p>&#1423
                    <?= (int) $item['price'] ?> x
                    <?= (int) $item['quantity'] ?>
                </p>
            </div>
            <strong class="cart-item-subtotal">&#1423
                <?= (int) $item['subtotal'] ?>
            </strong>
        </article>
    <?php endforeach; ?>
    <div class="cart-total">
        <span>Total paid</span>
        <strong>&#1423
            <?= (int) $order['total'] ?>
        </strong>
    </div>
</div>
<p class="page-actions">
    <a class="btn" href="<?= $e(url('user/orders')) ?>">View my orders</a>
    <a class="btn btn-secondary" href="<?= $e(url('home')) ?>">Continue shopping</a>
</p>
<?php include_once __DIR__ . "/footer.php"; ?>