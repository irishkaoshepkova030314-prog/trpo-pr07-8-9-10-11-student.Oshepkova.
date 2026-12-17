<?php
// src/Controller/HomeController.php

declare(strict_types=1);
namespace App\Controller;

final class HomeController
{
    private array $page;

    public function __construct()
    {
        $json = file_get_contents(__DIR__ . '/../../dataset/pages.json');
        $this->page = json_decode($json, true, flags: JSON_THROW_ON_ERROR);
    }

    public function index(): void
    {
        render('home', [
            'page'  => $this->page,
            'title' => $this->page['store_name'] ?? 'Главная',
        ]);
    }

    public function about(): void
    {
        render('about', [
            'page'  => $this->page,
            'title' => 'О магазине — ' . ($this->page['store_name'] ?? ''),
        ]);
    }
}