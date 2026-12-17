<?php
// src/Model/Order.php

declare(strict_types=1);

namespace App\Model;

final class Order
{
    /**
     * @param array<int,array{product_id:int,name:string,price:float,qty:int,sum:float}> $items
     */
    public function __construct(
        public readonly string $number,
        public readonly string $name,
        public readonly string $email,
        public readonly string $deliveryId,
        public readonly string $deliveryTitle,
        public readonly float $deliveryPrice,
        public readonly string $address,
        public readonly string $comment,
        public readonly array $items,
        public readonly float $total,
        public readonly string $createdAt
    ) {}

    public function toArray(): array
    {
        return [
            'number'         => $this->number,
            'name'           => $this->name,
            'email'          => $this->email,
            'delivery_id'    => $this->deliveryId,
            'delivery_title' => $this->deliveryTitle,
            'delivery_price' => $this->deliveryPrice,
            'address'        => $this->address,
            'comment'        => $this->comment,
            'items'          => $this->items,
            'total'          => $this->total,
            'created_at'     => $this->createdAt,
        ];
    }
}