<?php
$categories = $categories ?? [];
$e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$pageTitle = 'Home';
include_once __DIR__ . "/header.php";
require_once __DIR__ . "/category_icon.php"; ?>
<div class="page-heading">
    <p class="eyebrow">Shop</p>
    <h1>Categories</h1>
    <p class="intro">Choose a category to see its items.</p>
</div>

<?php if (empty($categories)): ?>
    <div class="empty-state">
        <strong>No categories yet</strong>
        <p>Check back soon.</p>
    </div>
<?php else: ?>
    <div class="category-grid">
        <?php foreach ($categories as $category): ?>
            <?php $icon = category_icon($category['title']); ?>
            <article class="category-card">
                <div class="category-head">
                    <span class="category-icon icon-<?= $e($icon['type']) ?>">
                        <?= $icon['svg'] ?>
                    </span>
                    <h2>
                        <?= $e($category['title']) ?>
                    </h2>
                </div>
                <a class="btn" href="<?= $e(url('users/products&category_id=' . (int) $category['id'])) ?>">Show items</a>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php include_once __DIR__ . "/footer.php"; ?>