<?php
$orders = $orders ?? [];
$e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$pageTitle = 'My orders';
include_once __DIR__ . "/header.php"; ?>
<a class="back-link" href="<?= $e(url('home')) ?>"><- Continue shopping</a>
        <div class="page-heading">
            <p class="eyebrow">Account</p>
            <h1>My orders</h1>
            <p class="intro">
                <?= count($orders) ?> order
                <?= count($orders) === 1 ? '' : 's' ?>
            </p>
        </div>

        <?php if (empty($orders)): ?>
            <div class="empty-state">
                <strong>You have no orders yet</strong>
                <p><a href="<?= $e(url('home')) ?>">Start shopping</a></p>
            </div>
        <?php else: ?>
            <div class="order-list">
                <?php foreach ($orders as $i => $order): ?>
                    <section class="cart-list order-card">
                        <div class="order-head">
                            <h2>Order #
                                <?= count($orders) - $i ?>
                            </h2>
                            <time datetime="<?= $e(date('c', $order['date'])) ?>">
                                <?= $e(date('F j, Y, H:i', $order['date'])) ?>
                            </time>
                        </div>
                        <?php foreach ($order['items'] as $item): ?>
                            <article class="cart-item no-check">
                                <?php if (!empty($item['image'])): ?>
                                    <img src="/assets/images/products/<?= $e($item['image']) ?>" alt="<?= $e($item['name']) ?>">
                                <?php else: ?>
                                    <div class="no-image" aria-hidden="true"></div>
                                <?php endif; ?>
                                <div class="cart-item-info">
                                    <?php if ($item['name'] !== null): ?>
                                        <h2>
                                            <?= $e($item['name']) ?>
                                        </h2>
                                    <?php else: ?>
                                        <h2 class="order-item-gone">Product no longer available</h2>
                                    <?php endif; ?>
                                    <p>&#1423
                                        <?= (int) $item['price'] ?> x
                                        <?= (int) $item['quantity'] ?>
                                    </p>
                                </div>
                                <strong class="cart-item-subtotal">&#1423
                                    <?= (int) $item['subtotal'] ?>
                                </strong>
                                <?php if ($item['name'] !== null): ?>
                                    <button type="button" class="buy-again" data-id="<?= (int) $item['prod_id'] ?>"
                                        data-qty="<?= min(99, max(1, (int) $item['quantity'])) ?>">Buy again</button>
                                <?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                        <div class="cart-total">
                            <span>Total paid</span>
                            <strong>&#1423
                                <?= (int) $order['total'] ?>
                            </strong>
                        </div>
                    </section>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <?php include_once __DIR__ . "/footer.php"; ?>