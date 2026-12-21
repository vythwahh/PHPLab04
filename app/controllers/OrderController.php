<?php
declare(strict_types=1);

final class OrderController extends Controller
{
    private Cart $cart;
    private ProductModel $products;
    private OrderModel $orders;

    public function __construct()
    {
        $this->cart = new Cart();
        $this->products = new ProductModel();
        $this->orders = new OrderModel();
    }

    // GET /checkout
    public function checkout(): void
    {
        $me = Auth::requireLogin();
        $lines = $this->linesOrRedirect();
        $this->view('orders/checkout', $this->checkoutData($lines, [
            'receiver_name' => $me->fullName,
            'phone'         => '',
            'address'       => '',
            'payment'       => 'cod',
        ], []));
    }

    // POST /checkout
    public function store(): void
    {
        $me = Auth::requireLogin();
        Csrf::verify();
        $lines = $this->linesOrRedirect();

        $data = [
            'receiver_name' => trim((string) ($_POST['receiver_name'] ?? '')),
            'phone'         => trim((string) ($_POST['phone'] ?? '')),
            'address'       => trim((string) ($_POST['address'] ?? '')),
            'payment'       => (string) ($_POST['payment'] ?? ''),
        ];

        $errors = [];
        if (mb_strlen($data['receiver_name']) < 2 || mb_strlen($data['receiver_name']) > 100) {
            $errors['receiver_name'] = 'Tên người nhận dài 2-100 ký tự.';
        }
        if (!preg_match('/^0[0-9]{9}$/', $data['phone'])) {
            $errors['phone'] = 'Số điện thoại gồm 10 chữ số, bắt đầu bằng 0.';
        }
        if (mb_strlen($data['address']) < 5 || mb_strlen($data['address']) > 200) {
            $errors['address'] = 'Địa chỉ dài 5-200 ký tự.';
        }

        $payment = Payments::find($data['payment']);
        if ($payment === null) {
            $errors['payment'] = 'Hãy chọn phương thức thanh toán.';
        }

        if (!$errors) {
            try {
                $orderId = $this->orders->place($me->id, $lines, $data, $payment);
                $this->cart->clear();
                Flash::set('success', "Đặt hàng thành công. Mã đơn #{$orderId}.");
                $this->redirect("/orders/{$orderId}");
            } catch (DomainException $ex) {
                $errors['cart'] = $ex->getMessage();
                $lines = $this->cart->lines($this->products);
            }
        }

        $this->view('orders/checkout', $this->checkoutData($lines, $data, $errors), 422);
    }

    // GET /orders
    public function index(): void
    {
        $me = Auth::requireLogin();
        $this->view('orders/index', [
            'title'  => $me->isAdmin() ? 'Tất cả đơn hàng' : 'Đơn hàng của tôi',
            'orders' => $this->orders->listFor($me),
        ]);
    }

    // GET /orders/{id}
    public function show(string $id): void
    {
        $me = Auth::requireLogin();
        $orderId = $this->toId($id);
        $order = $orderId ? $this->orders->find($orderId) : null;
        if ($order === null) {
            abort(404, 'Đơn hàng không tồn tại.');
        }
        if (!$me->isAdmin() && (int) $order['user_id'] !== $me->id) {
            abort(403, 'Đây không phải đơn hàng của bạn.');
        }

        $this->view('orders/show', [
            'title'   => 'Đơn hàng #' . $order['id'],
            'order'   => $order,
            'payment' => Payments::find((string) $order['payment_method']),
        ]);
    }

    private function linesOrRedirect(): array
    {
        $lines = $this->cart->lines($this->products);
        if (!$lines) {
            Flash::set('error', 'Giỏ hàng đang trống.');
            $this->redirect('/products');
        }
        return $lines;
    }

    private function checkoutData(array $lines, array $data, array $errors): array
    {
        $subtotal = array_sum(array_column($lines, 'subtotal'));
        return [
            'title'    => 'Thanh toán',
            'lines'    => $lines,
            'subtotal' => $subtotal,
            'payments' => Payments::all(),
            'data'     => $data,
            'errors'   => $errors,
        ];
    }
}
