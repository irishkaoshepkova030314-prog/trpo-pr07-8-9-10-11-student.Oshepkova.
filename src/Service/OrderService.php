<?php
// src/Service/OrderService.php

declare(strict_types=1);

namespace App\Service;

use App\Model\Order;

final class OrderService
{
    public function __construct(private string $storageFile) {}

    /** @return array<int,array<string,mixed>> */
    private function load(): array
    {
        if (!is_file($this->storageFile)) return [];
        $raw = file_get_contents($this->storageFile);
        if ($raw === false || trim($raw) === '') return [];
        try {
            $data = json_decode($raw, true, flags: JSON_THROW_ON_ERROR);
            return is_array($data) ? $data : [];
        } catch (\Throwable) {
            return [];
        }
    }

    private function save(array $orders): void
    {
        $json = json_encode($orders, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        if (file_put_contents($this->storageFile, $json, LOCK_EX) === false) {
            throw new \RuntimeException('Не удалось сохранить заказ.');
        }
    }

    public function nextNumber(): string
    {
        $orders = $this->load();
        return 'ORD-' . date('Ymd') . '-' . str_pad((string)(count($orders) + 1), 4, '0', STR_PAD_LEFT);
    }

    public function create(Order $order): void
    {
        $orders = $this->load();
        $orders[] = $order->toArray();
        $this->save($orders);
    }

    public function findByNumber(string $number): ?array
    {
        foreach ($this->load() as $o) {
            if (($o['number'] ?? '') === $number) return $o;
        }
        return null;
    }
}