<?php
require_once __DIR__ . '/../../../vendor/autoload.php';
use Stripe\StripeClient;
use Stripe\PaymentIntent;

use App\Models\Users\UsersModel;
require_once __DIR__ . "/../../models/Users/UsersModel.php";

class OrderController
{
    private const ZERO_DECIMAL = ['bif', 'clp', 'djf', 'gnf', 'jpy', 'kmf', 'krw', 'mga', 'pyg', 'rwf', 'ugx', 'vnd', 'vuv', 'xaf', 'xof', 'xpf'];

    private UsersModel $usersmodel;
    private ?StripeClient $stripe = null;
    private int $userId;
    public function __construct(string $stripeSecretKey = STRIPE_SECRET_KEY)
    {
        if ($stripeSecretKey !== '') {
            $this->stripe = new StripeClient($stripeSecretKey);
        }
        $this->usersmodel = new UsersModel();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->userId = (int)($_SESSION['user_id'] ?? 0);
    }

    public function handleRequest(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location:/public/index.php?page=cart");
            exit;
        }
        if ($this->userId <= 0) {
            $this->fail('Please log in first', 401);
        }
        if ($this->stripe === null) {
            $this->fail('Payments are not configured: set STRIPE_SECRET_KEY in config.php', 500);
        }
        switch ($_POST['action'] ?? '') {
            case 'order-item':
                $this->orderItem();
                break;
            case 'confirm':
                $this->confirm();
                break;
            default:
                $this->fail('Unknown action', 400);
        }
    }

    private function orderItem(): void
    {
        $paymentMethodId = (string)($_POST['paymentMethodId'] ?? '');
        if (!preg_match('/^pm_\w+$/', $paymentMethodId)) {
            $this->fail('Invalid payment method', 422);
        }

        $chosen = $_SESSION['checkout_items'] ?? [];
        $items = array_values(array_filter(
            $this->usersmodel->get_cart_items($this->userId),
            fn($item) => in_array((int)$item['product_id'], $chosen, true)
        ));
        if (empty($items)) {
            $this->fail('No items selected. Go back to your cart and choose items to buy.', 422);
        }
        $totalAmount = (int)array_sum(array_column($items, 'subtotal'));

        try {
            $paymentIntent = $this->stripe->paymentIntents->create([
                'amount' => $this->toStripeAmount($totalAmount),
                'currency' => STRIPE_CURRENCY,
                'payment_method' => $paymentMethodId,
                'automatic_payment_methods' => ['enabled' => true, 'allow_redirects' => 'never'],
                'confirm' => true,
                'metadata' => ['user_id' => $this->userId],
            ]);
        } catch (\Stripe\Exception\ApiErrorException $e) {
            $this->fail('Stripe error: ' . $e->getMessage(), 402);
        }

        $_SESSION['pending_payment'] = ['intent_id' => $paymentIntent->id, 'items' => $items, 'total' => $totalAmount];
        $this->respondToIntent($paymentIntent);
    }

    private function confirm(): void
    {
        $pending = $_SESSION['pending_payment'] ?? null;
        $intentId = (string)($_POST['paymentIntentId'] ?? '');
        if ($pending === null || $intentId !== $pending['intent_id']) {
            $this->fail('No payment in progress', 409);
        }
        try {
            $paymentIntent = $this->stripe->paymentIntents->retrieve($intentId);
        } catch (\Stripe\Exception\ApiErrorException $e) {
            $this->fail('Stripe error: ' . $e->getMessage(), 502);
        }
        $this->respondToIntent($paymentIntent);
    }

    private function respondToIntent(PaymentIntent $paymentIntent): void
    {
        $pending = $_SESSION['pending_payment'] ?? null;
        if ($pending === null || $pending['intent_id'] !== $paymentIntent->id) {
            $this->fail('No payment in progress', 409);
        }

        if ($paymentIntent->status === PaymentIntent::STATUS_PROCESSING) {
            $this->json([
                'success' => false,
                'action' => '0',
                'message' => 'Your bank is still processing the payment. Please wait a moment and try again.',
            ], 202);
        }
        if ($paymentIntent->status === PaymentIntent::STATUS_REQUIRES_ACTION) {
            $this->json([
                'success' => false,
                'action' => '0',
                'requires_action' => true,
                'client_secret' => $paymentIntent->client_secret,
            ]);
        }
        if ($paymentIntent->status !== PaymentIntent::STATUS_SUCCEEDED) {
            unset($_SESSION['pending_payment']);
            $this->fail('Payment was not completed. Please try another card.', 402);
        }

        if (!$this->usersmodel->place_order($this->userId, $pending['items'])) {
            $this->fail('Payment succeeded but the order could not be saved. Payment id: ' . $paymentIntent->id, 500);
        }
        unset($_SESSION['pending_payment'], $_SESSION['checkout_items']);
        $_SESSION['last_order'] = ['items' => $pending['items'], 'total' => $pending['total'], 'payment_id' => $paymentIntent->id];
        $this->json([
            'success' => true,
            'action' => '1',
            'message' => 'Payment successful. Order created',
            'redirect' => '/public/index.php?page=users/order/success',
        ]);
    }

    public function success(): void
    {
        $order = $_SESSION['last_order'] ?? null;
        if ($this->userId <= 0 || $order === null) {
            header("Location:/public/index.php?page=home");
            exit;
        }
        $cartCount = $this->usersmodel->cart_count($this->userId);
        require_once __DIR__ . '/../../views/Users/order_success.php';
    }

    public function orders(): void
    {
        if ($this->userId <= 0) {
            $_SESSION['error'] = "Please log in to see your orders";
            header("Location:/public/index.php?page=users/login");
            exit;
        }
        $orders = [];
        foreach ($this->usersmodel->get_orders($this->userId) as $row) {
            $key = (int)$row['created_date'];
            $orders[$key] ??= ['date' => $key, 'items' => [], 'total' => 0];
            $orders[$key]['items'][] = $row;
            $orders[$key]['total'] += (int)$row['subtotal'];
        }
        $orders = array_values($orders);
        $cartCount = $this->usersmodel->cart_count($this->userId);
        require_once __DIR__ . '/../../views/Users/orders.php';
    }

    private function toStripeAmount(int $amount): int
    {
        return in_array(STRIPE_CURRENCY, self::ZERO_DECIMAL, true) ? $amount : $amount * 100;
    }

    private function fail(string $message, int $status): never
    {
        $this->json(['success' => false, 'action' => '0', 'message' => $message], $status);
    }

    private function json(array $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
