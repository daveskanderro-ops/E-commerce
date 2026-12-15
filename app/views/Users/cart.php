<?php
$items = $items ?? [];
$total = $total ?? 0;
$e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$pageTitle = 'Cart';
include_once __DIR__ . "/header.php"; ?>
<a class="back-link" href="<?= $e(url('home')) ?>"><- Continue shopping</a>
        <div class="page-heading">
            <p class="eyebrow">Your cart</p>
            <h1>Cart</h1>
            <p class="intro">
                <?= $cartCount ?> item
                <?= $cartCount === 1 ? '' : 's' ?>
            </p>
        </div>

        <?php if (empty($items)): ?>
            <div class="empty-state">
                <strong>Your cart is empty</strong>
                <p><a href="<?= $e(url('home')) ?>">Browse categories</a></p>
            </div>
        <?php else: ?>
            <div class="cart-list" id="cart-list">
                <div class="cart-toolbar">
                    <label class="cart-select-all">
                        <input type="checkbox" id="select-all" checked> Select all
                    </label>
                    <div class="cart-toolbar-actions">
                        <button type="button" class="empty-cart" id="delete-selected">Delete selected</button>
                        <button type="button" class="empty-cart" id="empty-cart">Empty cart</button>
                    </div>
                </div>
                <?php foreach ($items as $item): ?>
                    <?php $qty = (int) $item['quantity']; ?>
                    <article class="cart-item" data-id="<?= (int) $item['product_id'] ?>" data-price="<?= (int) $item['price'] ?>">
                        <input type="checkbox" class="item-check" checked aria-label="Select <?= $e($item['name']) ?>">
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
                                <?= (int) $item['price'] ?> each
                            </p>
                            <div class="cart-item-actions">
                                <label>Qty
                                    <select class="item-qty">
                                        <?php for ($i = 1; $i <= max(10, $qty); $i++): ?>
                                            <option value="<?= $i ?>" <?= $i === $qty ? 'selected' : '' ?>>
                                                <?= $i ?>
                                            </option>
                                        <?php endfor; ?>
                                    </select>
                                </label>
                                <button type="button" class="item-remove">Remove</button>
                            </div>
                        </div>
                        <strong class="cart-item-subtotal">&#1423 <span>
                                <?= (int) $item['subtotal'] ?>
                            </span></strong>
                    </article>
                <?php endforeach; ?>
                <div class="cart-total">
                    <span>Total (<span id="selected-count">
                            <?= count($items) ?>
                        </span> selected)</span>
                    <strong>&#1423 <span id="cart-total">
                            <?= (int) $total ?>
                        </span></strong>
                    <a class="btn" id="purchase-btn" href="<?= $e(url('payment')) ?>">Purchase</a>
                </div>
            </div>
        <?php endif; ?>
        <?php include_once __DIR__ . "/footer.php"; ?>