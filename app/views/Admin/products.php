<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$categories = $categories ?? [];
$products = $products ?? [];
$categoryId = $categoryId ?? null;
$e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products | E-commerce</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet"
        href="/assets/CSS/dashboard.css?v=<?= filemtime(__DIR__ . '/../../../assets/CSS/dashboard.css') ?>">
    <link rel="stylesheet"
        href="/assets/CSS/products.css?v=<?= filemtime(__DIR__ . '/../../../assets/CSS/products.css') ?>">
    <script src="https://code.jquery.com/jquery-4.0.0.js"
        integrity="sha256-9fsHeVnKBvqh3FB2HYu7g2xseAZ5MlN6Kz/qnkASV8U=" crossorigin="anonymous"></script>
    <script src="/assets/JavaScript/products.js"></script>
</head>

<body>
    <div class="layout">
        <aside class="sidebar" aria-label="Admin navigation">
            <a class="brand" href="/public/index.php?page=admin/dashboard" aria-label="Store admin home">
                <span class="brand-mark" aria-hidden="true">S</span>
                <span class="brand-name">Store Admin</span>
            </a>

            <p class="nav-label">Workspace</p>
            <a class="nav-link" href="/public/index.php?page=admin/dashboard">
                <span class="nav-icon" aria-hidden="true"><i class="fa fa-bar-chart" aria-hidden="true"></i></span>
                <span class="nav-text">Overview</span>
            </a>
            <a class="nav-link active" href="/public/index.php?page=admin/products" aria-current="page">
                <span class="nav-icon" aria-hidden="true"><i class="fa fa-cube" aria-hidden="true"></i></span>
                <span class="nav-text">Products</span>
            </a>

            <a class="nav-link nav-logout" href="/public/index.php?page=admin/logout">
                <span class="nav-icon" aria-hidden="true"><i class="fa fa-angle-double-left" aria-hidden="true"></i></span>
                <span class="nav-text">Logout</span>
            </a>

            <div class="sidebar-footer">
                E-commerce administration<br>
                Products
            </div>
        </aside>

        <main>
            <header class="topbar">
                <div>
                    <p class="eyebrow">Catalog</p>
                    <h1>Products</h1>
                </div>
                <label class="filter">
                    <span class="section-note">Category</span>
                    <select id="category-filter">
                        <option value="">All categories</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= (int) $category['id'] ?>" <?= $categoryId === (int) $category['id'] ? 'selected' : '' ?>>
                                <?= $e($category['title']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </header>

            <section class="card panel" aria-labelledby="add-heading">
                <div class="section-heading">
                    <h2 id="add-heading">Add product</h2>
                    <span class="section-note">Name up to 15 characters, description up to 120</span>
                </div>
                <form id="add-form" class="product-form" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="add">
                    <input type="text" name="name" placeholder="Name" maxlength="15" required>
                    <input type="text" name="description" placeholder="Description" maxlength="120" required>
                    <input type="number" name="price" placeholder="Price" min="0" step="1" required>
                    <select name="category_id" required>
                        <option value="">Category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= (int) $category['id'] ?>" <?= $categoryId === (int) $category['id'] ? 'selected' : '' ?>>
                                <?= $e($category['title']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif">
                    <button type="submit" class="btn">Add product</button>
                </form>
            </section>

            <section class="card panel panel-spaced" aria-labelledby="list-heading">
                <div class="section-heading">
                    <h2 id="list-heading">All products</h2>
                    <span class="section-note">
                        <?= count($products) ?> total
                    </span>
                </div>
                <?php if (empty($products)): ?>
                    <div class="empty-state">
                        <span class="empty-icon" aria-hidden="true"><i class="fa fa-cube" aria-hidden="true"></i></span>
                        <strong>No products yet</strong>
                        <p>Add your first product using the form above.</p>
                    </div>
                <?php else: ?>
                    <div class="bulk-bar">
                        <span id="selected-count">0 selected</span>
                        <button id="delete-selected" class="btn btn-delete" disabled>Delete selected</button>
                    </div>
                    <div class="table-wrap">
                        <table class="categories-table" id="products">
                            <thead>
                                <tr>
                                    <th class="check-col"><input type="checkbox" id="select-all"
                                            aria-label="Select all products"></th>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Price</th>
                                    <th>Category</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($products as $product): ?>
                                    <tr data-id="<?= (int) $product['id'] ?>" data-name="<?= $e($product['name']) ?>"
                                        data-description="<?= $e($product['description']) ?>"
                                        data-price="<?= (int) $product['price'] ?>"
                                        data-category="<?= (int) $product['category_id'] ?>">
                                        <td class="check-col"><input type="checkbox" class="row-check"
                                                aria-label="Select product"></td>
                                        <td>
                                            <?= (int) $product['id'] ?>
                                        </td>
                                        <td>
                                            <?php if ($product['image'] !== ''): ?>
                                                <img class="thumb" src="/assets/images/products/<?= $e($product['image']) ?>"
                                                    alt="<?= $e($product['name']) ?>">
                                            <?php else: ?>
                                                <span class="thumb thumb-empty" aria-hidden="true"></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="p-name">
                                            <?= $e($product['name']) ?>
                                        </td>
                                        <td class="p-desc">
                                            <?= $e($product['description']) ?>
                                        </td>
                                        <td class="p-price">
                                            <?= (int) $product['price'] ?>
                                        </td>
                                        <td>
                                            <?= $e($product['category_title'] ?? ' ') ?>
                                        </td>
                                        <td class="actions">
                                            <button class="btn btn-update update-btn">Update</button>
                                            <button class="btn btn-delete delete-btn">Remove</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </section>
        </main>
    </div>

    <dialog id="edit-dialog">
        <form id="edit-form" enctype="multipart/form-data">
            <h2>Update product</h2>
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id">
            <label>Name <input type="text" name="name" maxlength="15" required></label>
            <label>Description <input type="text" name="description" maxlength="120" required></label>
            <label>Price <input type="number" name="price" min="0" step="1" required></label>
            <label>Category
                <select name="category_id" required>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int) $category['id'] ?>">
                            <?= $e($category['title']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label> <input type="file" name="image"></label>
            <div class="dialog-actions">
                <button type="button" class="btn btn-update" id="edit-cancel">Cancel</button>
                <button type="submit" class="btn">Save</button>
            </div>
        </form>
    </dialog>
    <?php include __DIR__ . "/../partials/site_footer.php"; ?>
</body>

</html>