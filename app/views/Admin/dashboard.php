<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$categories = $categories ?? [];
$currentDate = date('l, F j, Y');
$e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$money = fn($v) => ' ' . number_format((int) $v, 0, '.', ',');
$stats = $stats ?? ['revenue' => 0, 'orders' => 0, 'units' => 0, 'buyers' => 0, 'new_customers' => 0, 'products' => 0, 'customers' => 0];
$range = $range ?? ['period' => 'all', 'label' => 'All time', 'fromInput' => '', 'toInput' => ''];
$daily = $daily ?? [];
$recentOrders = $recentOrders ?? [];
$activity = $activity ?? [];
$customers = $customers ?? [];
$dashUrl = '/public/index.php?page=admin/dashboard'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | E-commerce</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet"
        href="/assets/CSS/dashboard.css?v=<?= filemtime(__DIR__ . '/../../../assets/CSS/dashboard.css') ?>">
    <script src="https://code.jquery.com/jquery-4.0.0.js"
        integrity="sha256-9fsHeVnKBvqh3FB2HYu7g2xseAZ5MlN6Kz/qnkASV8U=" crossorigin="anonymous"></script>
    <script src="/assets/JavaScript/categories.js"></script>
</head>

<body>
    <div class="layout">
        <aside class="sidebar" aria-label="Admin navigation">
            <a class="brand" href="#overview" aria-label="Store admin home">
                <span class="brand-mark" aria-hidden="true">S</span>
                <span class="brand-name">Store Admin</span>
            </a>

            <p class="nav-label">Workspace</p>
            <a class="nav-link active" href="#overview" aria-current="page">
                <span class="nav-icon" aria-hidden="true"><i class="fa fa-bar-chart" aria-hidden="true"></i></span>
                <span class="nav-text">Overview</span>
            </a>

            <a class="nav-link" href="/public/index.php?page=admin/products">
                <span class="nav-icon" aria-hidden="true"><i class="fa fa-cube" aria-hidden="true"></i></span>
                <span class="nav-text">Products</span>
            </a>

            <a class="nav-link nav-logout" href="/public/index.php?page=admin/logout">
                <span class="nav-icon" aria-hidden="true"><i class="fa fa-angle-double-left" aria-hidden="true"></i></span>
                <span class="nav-text">Logout</span>
            </a>

            <div class="sidebar-footer">
                E-commerce administration<br>
                Dashboard
            </div>
        </aside>

        <main id="overview">
            <header class="topbar">
                <div>
                    <p class="eyebrow">Store overview</p>
                    <h1>Dashboard</h1>
                    <h3>Welcome <?= htmlspecialchars($_SESSION['admin'], ENT_QUOTES, 'UTF-8') ?></h3>
                </div>
                <time class="date" datetime="<?= htmlspecialchars(date('Y-m-d'), ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($currentDate, ENT_QUOTES, 'UTF-8') ?>
                </time>
            </header>

            <section aria-labelledby="summary-heading">
                <div class="section-heading">
                    <h2 id="summary-heading">At a glance</h2>
                    <span class="section-note"><?= $e($range['label']) ?></span>
                </div>

                <form class="period-bar" method="get" action="/public/index.php">
                    <input type="hidden" name="page" value="admin/dashboard">
                    <nav class="period-presets" aria-label="Period">
                        <?php foreach (['today' => 'Today', '7d' => '7 days', '30d' => '30 days', 'all' => 'All time'] as $key => $label): ?>
                            <a class="period-link<?= $range['period'] === $key ? ' active' : '' ?>"
                                href="<?= $e($dashUrl . '&period=' . $key) ?>" <?= $range['period'] === $key ? 'aria-current="true"' : '' ?>><?= $e($label) ?></a>
                        <?php endforeach; ?>
                    </nav>
                    <div class="period-custom">
                        <label>From <input type="date" name="from" value="<?= $e($range['fromInput']) ?>"></label>
                        <label>To <input type="date" name="to" value="<?= $e($range['toInput']) ?>"></label>
                        <button type="submit" class="btn">Apply</button>
                    </div>
                </form>

                <div class="metrics">
                    <article class="card metric">
                        <div class="metric-top">
                            <span class="metric-label">Total revenue</span>
                            <span class="metric-icon" aria-hidden="true"><i class="fa fa-arrow-down" aria-hidden="true"></i></span>
                        </div>
                        <p class="metric-value"><?= $e($money($stats['revenue'])) ?></p>
                        <p class="metric-caption">
                            <?= $stats['orders'] ? 'Average order ' . $e($money(intdiv($stats['revenue'], $stats['orders']))) : 'No sales in this period' ?>
                        </p>
                    </article>
                    <article class="card metric">
                        <div class="metric-top">
                            <span class="metric-label">Orders</span>
                            <span class="metric-icon" aria-hidden="true"><i class="fa fa-archive" aria-hidden="true"></i></span>
                        </div>
                        <p class="metric-value"><?= number_format($stats['orders']) ?></p>
                        <p class="metric-caption"><?= number_format($stats['units']) ?>
                            item<?= $stats['units'] === 1 ? '' : 's' ?> sold</p>
                    </article>
                    <article class="card metric">
                        <div class="metric-top">
                            <span class="metric-label">Products</span>
                            <span class="metric-icon" aria-hidden="true"><i class="fa fa-cube" aria-hidden="true"></i></span>
                        </div>
                        <p class="metric-value"><?= number_format($stats['products']) ?></p>
                        <p class="metric-caption">In the catalog <?= count($categories) ?>
                            categor<?= count($categories) === 1 ? 'y' : 'ies' ?></p>
                    </article>
                    <button type="button" class="card metric metric-button"
                    id="open-customers" aria-haspopup="dialog"
                        aria-controls="customers-dialog">
                        <div class="metric-top">
                            <span class="metric-label">Customers</span>
                            <span class="metric-icon" aria-hidden="true"><i class="fa fa-user" aria-hidden="true"></i></span>
                        </div>
                        <p class="metric-value">
                            <?= number_format($range['period'] === 'all' ? $stats['customers'] : $stats['new_customers']) ?>
                        </p>
                        <p class="metric-caption">
                            <?= $range['period'] === 'all' ? 'Registered' : 'New sign-ups' ?>
                            <?= number_format($stats['buyers']) ?> bought something <strong>View all</strong>
                        </p>
                    </button>
                </div>
            </section>

            <section class="card panel panel-spaced" aria-labelledby="daily-heading">
                <div class="section-heading">
                    <h2 id="daily-heading">By date</h2>
                    <span class="section-note">Payments and sign-ups per day <?= $e($range['label']) ?></span>
                </div>
                <?php if (empty($daily)): ?>
                    <div class="empty-state">
                        <strong>No activity in this period</strong>
                        <p>Pick another period above.</p>
                    </div>
                <?php else: ?>
                    <div class="table-wrap">
                        <table class="categories-table stats-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th class="num">Orders</th>
                                    <th class="num">Items sold</th>
                                    <th class="num">Revenue</th>
                                    <th class="num">New customers</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($daily as $day): ?>
                                    <tr>
                                        <td><?= $e(date('D, M j, Y', strtotime($day['day']))) ?></td>
                                        <td class="num"><?= number_format($day['orders']) ?></td>
                                        <td class="num"><?= number_format($day['units']) ?></td>
                                        <td class="num"><?= $e($money($day['revenue'])) ?></td>
                                        <td class="num"><?= number_format($day['new_customers']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>Total</th>
                                    <th class="num"><?= number_format($stats['orders']) ?></th>
                                    <th class="num"><?= number_format($stats['units']) ?></th>
                                    <th class="num"><?= $e($money($stats['revenue'])) ?></th>
                                    <th class="num"><?= number_format($stats['new_customers']) ?></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                <?php endif; ?>
            </section>

            <section class="card panel panel-spaced" aria-labelledby="categories-heading">
                <div class="section-heading">
                    <h2 id="categories-heading">Categories</h2>
                    <span class="section-note"><?= count($categories) ?> total</span>
                </div>
                <div class="category-form">
                    <input type="text" id="name" placeholder="Category name">
                    <button id="add" class="btn">Add categories</button>
                </div>
                <?php if (empty($categories)): ?>
                    <div class="empty-state">
                        <strong>No categories yet</strong>
                        <p>Add your first category using the field above.</p>
                    </div>
                <?php else: ?>
                    <div class="bulk-bar">
                        <span id="selected-count">0 selected</span>
                        <button id="delete-selected" class="btn btn-delete" disabled>Delete selected</button>
                    </div>
                    <table class="categories-table" id="categories">
                        <thead>
                            <tr>
                                <th class="check-col"><input type="checkbox" id="select-all"
                                        aria-label="Select all categories"></th>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $category): ?>
                                <tr data-id="<?= (int) $category['id'] ?>">
                                    <td class="check-col"><input type="checkbox" class="row-check" aria-label="Select category">
                                    </td>
                                    <td><?= (int) $category['id'] ?></td>
                                    <td class="category-title"><?= htmlspecialchars($category['title'], ENT_QUOTES, 'UTF-8') ?>
                                    </td>
                                    <td class="actions">
                                        <a class="btn"
                                            href="/public/index.php?page=admin/products&category_id=<?= (int) $category['id'] ?>">Products</a>
                                        <button class="btn btn-update update-btn">Update</button>
                                        <button class="btn btn-delete delete-btn">Delete</button>

                                    </td>
                                    <td><a href="/admin/products?category_id=<?php echo $category['id'] ?>">Show</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </section>

            <div class="content-grid">
                <section class="card panel" aria-labelledby="orders-heading">
                    <div class="section-heading">
                        <h2 id="orders-heading">Recent orders</h2>
                        <span class="section-note">Latest 5 payments</span>
                    </div>
                    <?php if (empty($recentOrders)): ?>
                        <div class="empty-state">
                            <strong>No orders yet</strong>
                            <p>When customers pay, their orders will show up here.</p>
                        </div>
                    <?php else: ?>
                        <ul class="feed">
                            <?php foreach ($recentOrders as $order): ?>
                                <li>
                                    <div>
                                        <strong><?= $e($order['full_name'] ?? 'Deleted customer') ?></strong>
                                        <span class="feed-meta"><?= (int) $order['units'] ?>
                                            item<?= (int) $order['units'] === 1 ? '' : 's' ?>
                                            <?= $e(date('M j, Y H:i', (int) $order['created_date'])) ?></span>
                                    </div>
                                    <span class="feed-amount"><?= $e($money($order['total'])) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </section>

                <section class="card panel" aria-labelledby="activity-heading">
                    <div class="section-heading">
                        <h2 id="activity-heading">Store activity</h2>
                        <span class="section-note">Payments and sign-ups</span>
                    </div>
                    <?php if (empty($activity)): ?>
                        <div class="empty-state">
                            <strong>Nothing to report</strong>
                            <p>New payments and sign-ups will appear here.</p>
                        </div>
                    <?php else: ?>
                        <ul class="feed">
                            <?php foreach ($activity as $event): ?>
                                <li>
                                    <span class="feed-dot <?= $event['type'] === 'payment' ? 'is-payment' : 'is-signup' ?>"
                                        aria-hidden="true"></span>
                                    <div>
                                        <strong><?= $e($event['full_name'] ?? 'Deleted customer') ?></strong>
                                        <?= $event['type'] === 'payment' ? 'paid ' . $e($money($event['amount'])) : 'created an account' ?>
                                        <span
                                            class="feed-meta"><?= $e(date('M j, Y H:i', strtotime($event['happened_at']))) ?></span>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </section>
            </div>
        </main>
    </div>

    <dialog class="customers-dialog" id="customers-dialog" aria-labelledby="customers-title">
        <div class="customers-head">
            <h2 id="customers-title">Customers <span class="customers-count"><?= count($customers) ?></span></h2>
            <button type="button" class="customers-close" id="close-customers" aria-label="Close">&times;</button>
        </div>
        <div class="customers-body">
            <?php if (!$customers): ?>
                <p class="customers-empty">No registered customers.</p>
            <?php endif; ?>
            <?php foreach ($customers as $c): ?>
                <article class="customer">
                    <div class="customer-top">
                        <span class="customer-avatar"
                            aria-hidden="true"><?= $e(mb_strtoupper(mb_substr($c['full_name'], 0, 1))) ?></span>
                        <div class="customer-id">
                            <strong><?= $e($c['full_name']) ?></strong>
                            <span>Login: <?= $e($c['login']) ?></span>
                            <span><?= $e($c['email']) ?></span>
                        </div>
                        <div class="customer-paid">
                            <strong><?= $money($c['total_paid']) ?></strong>
                            <span><?= count($c['orders']) ?> order<?= count($c['orders']) === 1 ? '' : 's' ?>
                                <?= number_format($c['units']) ?> item<?= $c['units'] === 1 ? '' : 's' ?></span>
                        </div>
                    </div>
                    <?php if ($c['orders']): ?>
                        <details class="customer-orders">
                            <summary>Show orders</summary>
                            <?php foreach ($c['orders'] as $o): ?>
                                <div class="customer-order">
                                    <div class="customer-order-head">
                                        <span><?= $e(date('M j, Y, H:i', $o['date'])) ?></span>
                                        <strong><?= $money($o['total']) ?></strong>
                                    </div>
                                    <ul>
                                        <?php foreach ($o['items'] as $it): ?>
                                            <li><?= $e($it['product']) ?> x <?= (int) $it['quantity'] ?> <span>(<?= $money($it['price']) ?>
                                                    each)</span></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endforeach; ?>
                        </details>
                    <?php else: ?>
                        <p class="customer-none">No orders yet.</p>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </dialog>
    <script>
        (function () {
            var d = document.getElementById('customers-dialog');
            document.getElementById('open-customers').addEventListener('click', function () { d.showModal(); });
            document.getElementById('close-customers').addEventListener('click', function () { d.close(); });
            d.addEventListener('click', function (ev) { if (ev.target === d) d.close(); });
        })();
    </script>
    <?php include __DIR__ . "/../partials/site_footer.php"; ?>
</body>

</html>