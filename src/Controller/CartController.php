<?php
// src/Controller/CartController.php

declare(strict_types=1);

namespace App\Controller;

use App\Service\CartService;

final class CartController
{
    public function __construct(private CartService $cart) {}

    public function index(): void
    {
        $details = $this->cart->details();
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        render('cart', [
            'details' => $details,
            'flash'   => $flash,
            'title'   => 'Корзина',
        ]);
    }

    public function add(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        $productId = (int)($_POST['product_id'] ?? 0);
        $qty = max(1, (int)($_POST['qty'] ?? 1));

        $_SESSION['flash'] = $this->cart->add($productId, $qty)
            ? 'Товар добавлен в корзину.'
            : 'Не удалось добавить товар.';

        header('Location: /cart');
        exit;
    }

    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        $productId = (int)($_POST['product_id'] ?? 0);
        $qty = (int)($_POST['qty'] ?? 0);

        $_SESSION['flash'] = $this->cart->update($productId, $qty)
            ? 'Корзина обновлена.'
            : 'Некорректное количество.';

        header('Location: /cart');
        exit;
    }

    public function remove(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        $productId = (int)($_POST['product_id'] ?? 0);

        $_SESSION['flash'] = $this->cart->remove($productId)
            ? 'Товар удалён из корзины.'
            : 'Товар не найден в корзине.';

        header('Location: /cart');
        exit;
    }
}