<?php
// src/Service/OrderValidator.php

declare(strict_types=1);

namespace App\Service;

final class OrderValidator
{
    /**
     * @param array<string,mixed> $input
     * @param string[] $allowedDeliveryIds
     * @return array<string,string>
     */
    public function validate(array $input, array $allowedDeliveryIds): array
    {
        $errors = [];

        $name     = trim((string)($input['name'] ?? ''));
        $email    = trim((string)($input['email'] ?? ''));
        $delivery = (string)($input['delivery'] ?? '');

        if ($name === '') {
            $errors['name'] = 'Укажите имя.';
        } elseif (mb_strlen($name) < 2) {
            $errors['name'] = 'Имя слишком короткое.';
        }

        if ($email === '') {
            $errors['email'] = 'Укажите email.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Проверьте формат email.';
        }

        if ($delivery === '') {
            $errors['delivery'] = 'Выберите способ доставки.';
        } elseif (!in_array($delivery, $allowedDeliveryIds, true)) {
            $errors['delivery'] = 'Неизвестный способ доставки.';
        }

        // Адрес обязателен только для курьера
        $address = trim((string)($input['address'] ?? ''));
        if ($delivery === 'courier' && $address === '') {
            $errors['address'] = 'Для доставки курьером укажите адрес.';
        }

        return $errors;
    }
}