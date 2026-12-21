<?php
declare(strict_types=1);

final class CartController extends Controller
{
    private Cart $cart;
    private ProductModel $products;

    public function __construct()
    {
        $this->cart = new Cart();
        $this->products = new ProductModel();
    }

    // GET /cart
    public function index(): void
    {
        $lines = $this->cart->lines($this->products);
        $this->view('cart/index', [
            'title'    => 'Giỏ hàng',
            'lines'    => $lines,
            'subtotal' => array_sum(array_column($lines, 'subtotal')),
        ]);
    }

    // POST /cart/add
    public function add(): void
    {
        Csrf::verify();
        $id = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $product = $id ? $this->products->find($id) : null;
        if ($product === null) {
            abort(404, 'Sản phẩm không tồn tại.');
        }
        if (!$product->inStock()) {
            Flash::set('error', 'Sản phẩm đã hết hàng.');
            $this->redirect('/products/' . $product->id());
        }

        $this->cart->add($product->id(), max(1, (int) ($_POST['qty'] ?? 1)));
        Flash::set('success', 'Đã thêm "' . $product->name() . '" vào giỏ.');
        $this->redirect('/cart');
    }

    // POST /cart/update
    public function update(): void
    {
        Csrf::verify();
        foreach ((array) ($_POST['qty'] ?? []) as $id => $qty) {
            $this->cart->set((int) $id, (int) $qty);
        }
        Flash::set('success', 'Đã cập nhật giỏ hàng.');
        $this->redirect('/cart');
    }
}
