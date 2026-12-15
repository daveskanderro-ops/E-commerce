<?php
require_once __DIR__ . "/../../models/Admin/AdminModel.php";

class ProductController
{
    private const NAME_MAX = 15;
    private const DESC_MAX = 120;
    private const IMAGE_MAX_BYTES = 2 * 1024 * 1024;
    private const IMAGE_TYPES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];

    private AdminModel $model;
    public function __construct()
    {
        $this->model = new AdminModel();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function index():void{
        if(!isset($_SESSION['admin'])) {
            $_SESSION['error'] = "Login First";
            header("Location:/public/index.php?page=admin/login");
            exit;
        }
        $categoryId = (int)($_GET['category_id'] ?? 0);
        $categoryId = $categoryId > 0 ? $categoryId : null;
        $categories = $this->model->get_categories();
        $products = $this->model->get_products($categoryId);
        require_once (__DIR__.'/../../views/Admin/products.php');
    }

    public function handleRequest():void{
        if($_SERVER['REQUEST_METHOD'] === "POST") {
            if(!isset($_SESSION['admin'])) {
                $this->json(['success' => false, 'message' => 'Login First'], 401);
            }
            switch ($_POST['action'] ?? '') {
                case "add":
                    $this->addProduct();
                    break;
                case "update":
                    $this->updateProduct();
                    break;
                case "delete":
                    $this->deleteProducts([$_POST['id'] ?? 0]);
                    break;
                case "delete_many":
                    $this->deleteProducts((array)($_POST['ids'] ?? []));
                    break;
                default:
                    $this->json(['success' => false, 'message' => 'Unknown action'], 400);
            }
        }
        $this->index();
    }

    private function addProduct():void{
        [$name, $desc, $price, $categoryId] = $this->validatedFields();
        $image = $this->saveImage() ?? '';
        $ok = $this->model->add_product($name, $desc, $image, $price, $categoryId);
        $this->json(['success' => $ok], $ok ? 200 : 500);
    }

    private function updateProduct():void{
        $id = (int)($_POST['id'] ?? 0);
        if($id <= 0) {
            $this->json(['success' => false, 'message' => 'Invalid id'], 422);
        }
        [$name, $desc, $price, $categoryId] = $this->validatedFields();
        $old = $this->model->get_products_by_ids([$id])[0] ?? null;
        if($old === null) {
            $this->json(['success' => false, 'message' => 'Product not found'], 404);
        }
        $image = $this->saveImage();
        $ok = $this->model->update_product($id, $name, $desc, $price, $categoryId, $image);
        if($ok && $image !== null) {
            $this->removeImage($old['image']);
        }
        $this->json(['success' => $ok], $ok ? 200 : 500);
    }

    private function deleteProducts(array $ids):void{
        if(empty($ids)) {
            $this->json(['success' => false, 'message' => 'Nothing selected'], 422);
        }
        $products = $this->model->get_products_by_ids($ids);
        $deleted = $this->model->delete_products($ids);
        foreach ($products as $product) {
            $this->removeImage($product['image']);
        }
        $this->json(['success' => $deleted > 0, 'deleted' => $deleted], $deleted > 0 ? 200 : 404);
    }

    private function validatedFields():array{
        $name = trim($_POST['name'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        $price = $_POST['price'] ?? '';
        $categoryId = (int)($_POST['category_id'] ?? 0);

        if($name === '' || $desc === '' || $price === '') {
            $this->json(['success' => false, 'message' => 'Fill all the fields'], 422);
        }
        if(mb_strlen($name) > self::NAME_MAX) {
            $this->json(['success' => false, 'message' => 'Name must be at most ' . self::NAME_MAX . ' characters'], 422);
        }
        if(mb_strlen($desc) > self::DESC_MAX) {
            $this->json(['success' => false, 'message' => 'Description must be at most ' . self::DESC_MAX . ' characters'], 422);
        }
        if(!ctype_digit((string)$price)) {
            $this->json(['success' => false, 'message' => 'Price must be a whole number, 0 or more'], 422);
        }
        $validCategory = array_filter($this->model->get_categories(), fn($c) => (int)$c['id'] === $categoryId);
        if(empty($validCategory)) {
            $this->json(['success' => false, 'message' => 'Choose a category'], 422);
        }
        return [$name, $desc, (int)$price, $categoryId];
    }

    private function saveImage():?string{
        $file = $_FILES['image'] ?? null;
        if($file === null || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if($file['error'] !== UPLOAD_ERR_OK || $file['size'] > self::IMAGE_MAX_BYTES) {
            $this->json(['success' => false, 'message' => 'Image upload failed (max 2 MB)'], 422);
        }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if(!isset(self::IMAGE_TYPES[$mime])) {
            $this->json(['success' => false, 'message' => 'Image must be JPG, PNG, WEBP or GIF'], 422);
        }
        $dir = $this->imageDir();
        if(!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $fileName = 'prod_' . bin2hex(random_bytes(8)) . '.' . self::IMAGE_TYPES[$mime];
        if(!move_uploaded_file($file['tmp_name'], $dir . '/' . $fileName)) {
            $this->json(['success' => false, 'message' => 'Could not save the image'], 500);
        }
        return $fileName;
    }

    private function removeImage(string $fileName):void{
        if($fileName === '') {
            return;
        }
        $path = $this->imageDir() . '/' . basename($fileName);
        if(is_file($path)) {
            unlink($path);
        }
    }

    private function imageDir():string{
        return __DIR__ . '/../../../assets/images/products';
    }

    private function json(array $data, int $status = 200):never{
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
