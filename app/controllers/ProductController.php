<?php
declare(strict_types=1);

final class ProductController extends Controller
{
    private ProductModel $products;
    private ImageUploader $uploader;

    public function __construct()
    {
        $this->products = new ProductModel();
        $this->uploader = new ImageUploader(BASE_PATH . '/public/uploads/products', (int) config('upload_max_bytes'));
    }

    // GET /products
    public function index(): void
    {
        $q       = trim((string) ($_GET['q'] ?? ''));
        $sortRaw = is_string($_GET['sort'] ?? null) ? $_GET['sort'] : '';
        $sort    = array_key_exists($sortRaw, ProductModel::SORTS) ? $sortRaw : 'newest';
        $page    = max(1, (int) ($_GET['page'] ?? 1));

        $result = $this->products->search($q, $sort, $page, (int) config('per_page'));
        $this->view('products/index', ['title' => 'Sản phẩm', 'q' => $q, 'sort' => $sort] + $result);
    }

    // GET /products/{id}
    public function show(string $id): void
    {
        $product = $this->findOr404($id);
        $this->view('products/show', ['title' => $product->name(), 'product' => $product]);
    }

    // GET /products/create
    public function create(): void
    {
        Auth::requireRole('admin');
        $this->view('products/form', [
            'title'   => 'Thêm sản phẩm',
            'action'  => '/products',
            'product' => null,
            'data'    => ['name' => '', 'price' => '', 'qty' => '0'],
            'errors'  => [],
        ]);
    }

    // POST /products
    public function store(): void
    {
        $me = Auth::requireRole('admin');
        Csrf::verify();

        [$product, $errors] = Product::fromInput($_POST);
        if (!$errors) {
            try {
                $product->setImage($this->uploader->save($_FILES['image'] ?? null));
            } catch (RuntimeException $ex) {
                $errors['image'] = $ex->getMessage();
            }
        }

        if ($errors) {
            $this->view('products/form', [
                'title'   => 'Thêm sản phẩm',
                'action'  => '/products',
                'product' => null,
                'data'    => $_POST,
                'errors'  => $errors,
            ], 422);
            return;
        }

        $id = $this->products->create($product, $me->id);
        Flash::set('success', "Đã thêm sản phẩm #{$id}.");
        $this->redirect("/products/{$id}");
    }

    // GET /products/{id}/edit
    public function edit(string $id): void
    {
        Auth::requireRole('admin');
        $product = $this->findOr404($id);
        $this->view('products/form', [
            'title'   => 'Sửa sản phẩm',
            'action'  => '/products/' . $product->id(),
            'product' => $product,
            'data'    => ['name' => $product->name(), 'price' => $product->price(), 'qty' => $product->qty()],
            'errors'  => [],
        ]);
    }

    // POST /products/{id}
    public function update(string $id): void
    {
        Auth::requireRole('admin');
        Csrf::verify();

        $old = $this->findOr404($id);
        [$product, $errors] = Product::fromInput($_POST, $old->id(), $old->image());
        $newImage = null;

        if (!$errors) {
            try {
                $newImage = $this->uploader->save($_FILES['image'] ?? null);
            } catch (RuntimeException $ex) {
                $errors['image'] = $ex->getMessage();
            }
        }

        if ($errors) {
            $this->view('products/form', [
                'title'   => 'Sửa sản phẩm',
                'action'  => '/products/' . $old->id(),
                'product' => $old,
                'data'    => $_POST,
                'errors'  => $errors,
            ], 422);
            return;
        }

        if ($newImage !== null) {
            $product->setImage($newImage);
        }
        $this->products->update($product);
        if ($newImage !== null) {
            $this->uploader->delete($old->image());
        }

        Flash::set('success', 'Đã cập nhật sản phẩm #' . $product->id() . '.');
        $this->redirect('/products/' . $product->id());
    }

    // POST /products/{id}/delete
    public function destroy(string $id): void
    {
        Auth::requireRole('admin');
        Csrf::verify();

        $product = $this->findOr404($id);
        if ($this->products->delete($product->id())) {
            $this->uploader->delete($product->image());
            Flash::set('success', 'Đã xoá "' . $product->name() . '".');
        }
        $this->redirect('/products');
    }

    private function findOr404(string $rawId): Product
    {
        $id = $this->toId($rawId);
        $product = $id ? $this->products->find($id) : null;
        if ($product === null) {
            abort(404, 'Sản phẩm không tồn tại.');
        }
        return $product;
    }
}
