<?php
$products = $products ?? [];
$e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$pageTitle = $category['title'];
include_once __DIR__ . "/header.php"; ?>
<a class="back-link" href="<?= $e(url('home')) ?>"><- All categories</a>
        <div class="page-heading">
            <p class="eyebrow">Category</p>
            <h1>
                <?= $e($category['title']) ?>
            </h1>
            <p class="intro">
                <?= count($products) ?> item
                <?= count($products) === 1 ? '' : 's' ?>
            </p>
        </div>

        <?php if (empty($products)): ?>
            <div class="empty-state">
                <strong>No items in this category yet</strong>
                <p><a href="<?= $e(url('home')) ?>">Browse other categories</a></p>
            </div>
        <?php else: ?>
            <div class="product-grid">
                <?php foreach ($products as $product): ?>
                    <article class="product-card">
                        <?php if ($product['image'] !== ''): ?>
                            <img src="/assets/images/products/<?= $e($product['image']) ?>" alt="<?= $e($product['name']) ?>">
                        <?php else: ?>
                            <div class="no-image" aria-hidden="true"></div>
                        <?php endif; ?>
                        <div class="product-body">
                            <h2>
                                <?= $e($product['name']) ?>
                            </h2>
                            <p>
                                <?= $e($product['description']) ?>
                            </p>
                            <strong class="price">
                                <?= (int) $product['price'] ?>
                            </strong>
                            <?php $inCart = (int) ($cartQuantities[$product['id']] ?? 0); ?>
                            <div class="cart-control" data-id="<?= (int) $product['id'] ?>" data-qty="<?= $inCart ?>">
                                <button type="button" class="btn add-to-cart" <?= $inCart ? 'hidden' : '' ?>>Add to cart</button>
                                <div class="cart-stepper" <?= $inCart ? '' : 'hidden' ?>>
                                    <button type="button" class="step-minus" aria-label="Remove one">&minus;</button>
                                    <span class="step-label">Added <span class="step-qty">
                                            <?= $inCart ?>
                                        </span></span>
                                    <button type="button" class="step-plus" aria-label="Add one more">+</button>
                                </div>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <?php include_once __DIR__ . "/footer.php"; ?>