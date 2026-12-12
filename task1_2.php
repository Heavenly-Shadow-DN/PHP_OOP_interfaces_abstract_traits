<?php

declare(strict_types=1);

// Задача 1.2. Товары интернет-магазина (абстрактный класс)

abstract class Product
{
    public function __construct(
        protected string $title,
        protected float $price
    ) {
    }

    abstract public function getDeliveryCost(): float;

    abstract public function getCategory(): string;

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    // Цена с учётом доставки, которую определяет наследник
    public function getTotalPrice(): float
    {
        return $this->price + $this->getDeliveryCost();
    }
}

class Book extends Product
{
    public function getDeliveryCost(): float
    {
        return $this->price >= 1000 ? 0.0 : 300.0;
    }

    public function getCategory(): string
    {
        return 'Книги';
    }
}

class Appliance extends Product
{
    public function getDeliveryCost(): float
    {
        // 5% от цены, но не менее 500 руб.
        return max($this->price * 0.05, 500.0);
    }

    public function getCategory(): string
    {
        return 'Бытовая техника';
    }
}

class DigitalProduct extends Product
{
    public function getDeliveryCost(): float
    {
        return 0.0;
    }

    public function getCategory(): string
    {
        return 'Цифровой товар';
    }
}

function printCart(array $products): void
{
    $total = 0.0;

    foreach ($products as $product) {
        $delivery = $product->getDeliveryCost();
        $sum = $product->getTotalPrice();
        $total += $sum;

        echo sprintf(
            '%s | %s | цена: %.2f | доставка: %.2f | итого: %.2f',
            $product->getCategory(),
            $product->getTitle(),
            $product->getPrice(),
            $delivery,
            $sum
        ) . PHP_EOL;
    }

    echo sprintf('Общая сумма корзины: %.2f', $total) . PHP_EOL;
}

$cart = [
    new Book('PHP 8 на практике', 800),
    new Appliance('Пылесос', 12000),
    new DigitalProduct('Курс по ООП', 2000),
];

printCart($cart);

/*
Вывод в терминале:
Книги | PHP 8 на практике | цена: 800.00 | доставка: 300.00 | итого: 1100.00
Бытовая техника | Пылесос | цена: 12000.00 | доставка: 600.00 | итого: 12600.00
Цифровой товар | Курс по ООП | цена: 2000.00 | доставка: 0.00 | итого: 2000.00
Общая сумма корзины: 15700.00
*/
