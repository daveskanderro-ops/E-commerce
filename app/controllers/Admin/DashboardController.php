<?php
require_once __DIR__ . "/../../models/Admin/AdminModel.php";

class DashboardController
{
    private AdminModel $model;
    public function __construct()
    {
        $this->model = new AdminModel();
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function index(): void
    {
        if (!isset($_SESSION['admin'])) {
            $_SESSION['error'] = "Login FIrst";
            header("Location:/public/index.php?page=admin/login");
            exit;
        }
        $categories = $this->model->get_categories();
        $range = $this->dateRange();
        $stats = $this->model->get_dashboard_stats($range['from'], $range['to']);
        $daily = $this->model->get_daily_stats($range['from'], $range['to']);
        $recentOrders = $this->model->get_recent_orders(5);
        $activity = $this->model->get_recent_activity(6);
        $customers = $this->model->get_customers();
        require_once(__DIR__ . '/../../views/Admin/dashboard.php');
    }

    private function dateRange(): array
    {
        $valid = fn($d) => is_string($d) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $d) && strtotime($d) !== false;
        $fromInput = $_GET['from'] ?? '';
        $toInput = $_GET['to'] ?? '';
        if ($valid($fromInput) || $valid($toInput)) {
            $from = $valid($fromInput) ? strtotime($fromInput . ' 00:00:00') : null;
            $to = $valid($toInput) ? strtotime($toInput . ' 23:59:59') : null;
            if ($from !== null && $to !== null && $from > $to) {
                [$from, $to] = [strtotime($toInput . ' 00:00:00'), strtotime($fromInput . ' 23:59:59')];
            }
            $label = ($from ? date('M j, Y', $from) : 'Start') . ' ' . ($to ? date('M j, Y', $to) : 'today');
            return [
                'period' => 'custom',
                'from' => $from,
                'to' => $to,
                'label' => $label,
                'fromInput' => $from ? date('Y-m-d', $from) : '',
                'toInput' => $to ? date('Y-m-d', $to) : ''
            ];
        }
        $period = $_GET['period'] ?? 'all';
        $today = strtotime('today');
        [$from, $label] = match ($period) {
            'today' => [$today, 'Today'],
            '7d' => [strtotime('-6 days', $today), 'Last 7 days'],
            '30d' => [strtotime('-29 days', $today), 'Last 30 days'],
            default => [null, 'All time'],
        };
        if (!in_array($period, ['today', '7d', '30d'], true)) {
            $period = 'all';
        }
        return [
            'period' => $period,
            'from' => $from,
            'to' => null,
            'label' => $label,
            'fromInput' => $from ? date('Y-m-d', $from) : '',
            'toInput' => ''
        ];
    }

    public function handleRequest(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_SESSION['admin'])) {
                $this->json(['success' => false, 'message' => 'Login First'], 401);
            }
            $action = $_POST['action'] ?? '';
            switch ($action) {
                case "add":
                    $this->add();
                    break;
                case "update":
                    $this->update();
                    break;
                case "delete":
                    $this->delete();
                    break;
                case "delete_many":
                    $this->delete_many();
                    break;
                default:
                    $this->json(['success' => false, 'message' => "Unknown action"], 400);
            }
        }
        $this->index();
    }
    private function add(): void
    {
        $name = trim($_POST['name'] ?? '');
        if ($name === '') {
            $this->json(['success' => false, 'message' => 'Name is required'], 422);
        }
        $this->model->add_category($name);
        $this->json(['success' => true]);
    }

    private function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        if ($id <= 0 || $name === '') {
            $this->json(['success' => false, 'message' => 'Invalid data'], 422);
        }
        $this->json(['success' => $this - model->update_category($id, $name)]);
    }

    private function deleete(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id <= 0) {
            $this->json(['success' => false, 'message' => 'Invalid id'], 422);
        }
        $ok = $this->model->delete_category($id);
        $this - json(['success' => $ok], $ok ? 200 : 404);
    }

    private function delete_many(): void
    {
        $ids = $_POST['ids'] ?? [];
        if (!is_array($ids) || empty($ids)) {
            $this->json(['success' => false, 'message' => 'Nothing selected'], 422);
        }
        $deleted = $this->model->delete_categories($ids);
        $this->json(['success' => $deleted > 0, 'deleted' => $deleted], $deleted > 0 ? 200 : 404);
    }

    private function json(array $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

}