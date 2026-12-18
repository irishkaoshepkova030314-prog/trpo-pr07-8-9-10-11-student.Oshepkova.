# Практическая работа №7 — MVC каркас интернет-магазина

## Запуск
1. Установите PHP 8+.
2. В корне проекта выполните: `php -S localhost:8000 -t public`
3. Откройте http://127.0.0.1:8080

## Таблица маршрутов
| Маршрут  | Контроллер         | Метод  | Представление       |
|----------|--------------------|--------|---------------------|
| `/`      | HomeController     | index  | views/home.php      |
| `/catalog`| CatalogController | index  | views/catalog.php   |
| `/about` | HomeController     | about  | views/about.php     |
| *неизвестный* | —             | —      | views/404.php (404) |

## Распределение ответственности
- **Router** — сопоставляет URL с контроллером, не формирует HTML.
- **Controller** — готовит данные и выбирает представление.
- **View** — только HTML, не читает файлы и не решает, куда идти.


# Практическая работа №8 — Модели каталога и источник данных

## Подход
Продолжаем репозиторий работы 7 в ветке `pr08`.

## Запуск
1. PHP 8+
2. В корне: `php -S 127.0.0.1:8080 -t public`
3. Открыть http://127.0.0.1:8080

## Схема MVC

- **Router** — определяет, какой контроллер и метод вызвать, не формирует HTML.
- **Controller** — получает репозитории через конструктор, готовит данные (фильтр, сортировка).
- **Repository** — читает JSON, возвращает массивы моделей.
- **Model** — описывает сущность и предметные методы (например, `formattedPrice()`).
- **View** — только HTML, не читает файлы и не фильтрует.

## Сценарии проверки
| URL | Ожидание |
|-----|----------|
| `/catalog` | Все товары |
| `/catalog?category=1` | Товары категории 1 |
| `/catalog?category=999` | Пустой список + сообщение |
| `/catalog?sort=price_asc` | Сортировка по цене ↑ |
| `/catalog/1` | Карточка товара 1 |
| `/catalog/99999` | 404 |

## Корзина (PR09)
- В `$_SESSION['cart']` хранится только `product_id => qty`. Полные описания товаров берутся из `ProductRepository`.
- Все изменения корзины выполняются **POST-запросами** (`/cart/add`, `/cart/update`, `/cart/remove`) с последующим `redirect` на `/cart` (PRG-паттерн), чтобы обновление страницы не повторяло действие.
- Расчёт стоимости позиции и итоговой суммы находится в `App\Service\CartService::details()` — view только выводит готовые числа.
- Flash-сообщение хранится в `$_SESSION['flash']` и удаляется после первого показа в `CartController::index()`.
- Счётчик корзины в шапке вычисляется как сумма количеств из `$_SESSION['cart']`.
- Сессия запускается централизованно в `public/index.php`.

## Checkout (PR10)

### Последовательность
GET /checkout → форма с методами доставки из delivery_methods.json
POST /checkout/submit → OrderValidator проверяет поля
  ├─ ошибки → снова форма с $errors и $old
  └─ успех → CheckoutData → Order → сохраняем в dataset/orders_seed.json
              → очищаем $_SESSION['cart']
              → redirect на /checkout/success?number=...

- Валидация в `App\Service\OrderValidator`.
- Заказ создаётся только после успешной валидации.
- `OrderService` читает/пишет JSON с `LOCK_EX` и контролем ошибок.
- CSRF-токен в `$_SESSION['csrf']` проверяется в POST.
- Страница подтверждения показывает номер, доставку и сумму, без адреса и email.


## Checkout (PR11)
## Architecture checklist (architecture_checklist.csv)

| Item | Required | Где реализовано |
|------|----------|-----------------|
| Single entry point | yes | `public/index.php` — единственный вход |
| Router without HTML | yes | `src/Core/Router.php` только вызывает контроллеры, HTML не формирует |
| Controllers choose views | yes | `CatalogController`, `CartController`, `CheckoutController`, `HomeController` вызывают `render()` |
| Models without HTTP globals | yes | `src/Model/*` не используют `$_GET/$_POST/$_SESSION` |
| Views without data access | yes | `views/*.php` только выводят данные через `e()` |
| Namespaces | yes | `namespace App\...` во всех классах `src/` |
| Autoload | yes | `src/autoload.php` (spl_autoload_register) |
| 404 handler | yes | `Router::notFound()` → `ErrorController::notFound()` → `views/404.php` |

## Route tests (route_tests.csv)

| Method | Path | Expected | Реальный результат |
|--------|------|----------|--------------------|
| GET | `/` | 200 | 200 |
| GET | `/catalog` | 200 | 200 |
| GET | `/cart` | 200 | 200 |
| GET | `/unknown` | 404 | 404 |
| POST | `/cart/add` | 302 | 302 → /cart |

## Security cases (security_cases.json)

| Кейс | Ожидание | Как проверено |
|------|----------|---------------|
| `<script>alert(1)</script>` в имени | escaped | Выводится через `e()` как `&lt;script&gt;...` |
| `qty: -1` | rejected | `CartService::add` возвращает false, в корзину не попадает |
| `product_id: 99999` | not_found | `findById` → null, товар не добавляется, flash-сообщение |