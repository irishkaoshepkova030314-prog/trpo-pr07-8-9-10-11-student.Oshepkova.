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
            header('Allow: POST');
            echo 'Method Not Allowed';
            return;
        }

        $productId = (int)($_POST['product_id'] ?? 0);
        $qty = (int)($_POST['qty'] ?? 1);

        if ($productId <= 0 || $this->cart->add($productId, max(1, $qty))) {
            $_SESSION['flash'] = 'Товар добавлен в корзину.';
        } else {
            $_SESSION['flash'] = 'Товар не найден или некорректное количество.';
        }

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

        if ($qty <= 0) {
            $this->cart->remove($productId);
            $_SESSION['flash'] = 'Количество должно быть положительным — товар удалён.';
        } elseif ($this->cart->update($productId, $qty)) {
            $_SESSION['flash'] = 'Корзина обновлена.';
        } else {
            $_SESSION['flash'] = 'Некорректное количество или товар не найден.';
        }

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