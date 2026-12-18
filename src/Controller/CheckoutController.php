<?php
// src/Controller/CheckoutController.php

declare(strict_types=1);

namespace App\Controller;

use App\Dto\CheckoutData;
use App\Model\Order;
use App\Repository\DeliveryRepository;
use App\Service\CartService;
use App\Service\OrderService;
use App\Service\OrderValidator;

final class CheckoutController
{
    public function __construct(
        private CartService $cart,
        private DeliveryRepository $delivery,
        private OrderValidator $validator,
        private OrderService $orders
    ) {}

    public function form(): void
    {
        $details = $this->cart->details();
        if (empty($details['items'])) {
            header('Location: /cart');
            exit;
        }

        render('checkout', [
            'deliveries' => $this->delivery->all(),
            'cart'       => $details,
            'errors'     => [],
            'old'        => [],
            'title'      => 'Оформление заказа',
        ]);
    }

    public function submit(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        // CSRF (учебная мера)
        if (($_POST['csrf'] ?? '') !== ($_SESSION['csrf'] ?? '')) {
            http_response_code(419);
            echo 'CSRF token mismatch';
            return;
        }

        $input = [
            'name'     => trim((string)($_POST['name'] ?? '')),
            'email'    => trim((string)($_POST['email'] ?? '')),
            'delivery' => (string)($_POST['delivery'] ?? ''),
            'address'  => trim((string)($_POST['address'] ?? '')),
            'comment'  => trim((string)($_POST['comment'] ?? '')),
        ];

        $deliveries = $this->delivery->all();
        $allowedIds = array_column($deliveries, 'id');

        $errors = $this->validator->validate($input, $allowedIds);
        $details = $this->cart->details();

        if (empty($details['items'])) {
            $errors['cart'] = 'Корзина пуста.';
        }

        if ($errors !== []) {
            render('checkout', [
                'deliveries' => $deliveries,
                'cart'       => $details,
                'errors'     => $errors,
                'old'        => $input,
                'title'      => 'Оформление заказа',
            ]);
            return;
        }

        $data = new CheckoutData(
            $input['name'],
            $input['email'],
            $input['delivery'],
            $input['address'],
            $input['comment']
        );

        $method = $this->delivery->findById($data->deliveryId);
        $deliveryPrice = (float)($method['price'] ?? 0);
        $total = $details['total'] + $deliveryPrice;

        $number = $this->orders->nextNumber();
        $order = new Order(
            $number,
            $data->name,
            $data->email,
            $data->deliveryId,
            (string)($method['title'] ?? $data->deliveryId),
            $deliveryPrice,
            $data->address,
            $data->comment,
            array_map(fn($l) => [
                'product_id' => $l['product']->id,
                'name'       => $l['product']->name,
                'price'      => $l['product']->price,
                'qty'        => $l['qty'],
                'sum'        => $l['sum'],
            ], $details['items']),
            $total,
            date('Y-m-d H:i:s')
        );

        $this->orders->create($order);

        unset($_SESSION['cart']);
        $_SESSION['last_order'] = $number;

        header('Location: /checkout/success?number=' . urlencode($number));
        exit;
    }

    public function success(): void
    {
        $number = (string)($_GET['number'] ?? $_SESSION['last_order'] ?? '');
        $order = $number !== '' ? $this->orders->findByNumber($number) : null;

        if ($order === null) {
            http_response_code(404);
            render('404', ['title' => 'Заказ не найден']);
            return;
        }

        render('checkout-success', [
            'order' => $order,
            'title' => 'Заказ оформлен',
        ]);
    }
}