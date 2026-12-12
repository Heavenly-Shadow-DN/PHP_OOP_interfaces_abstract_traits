<?php

declare(strict_types=1);

// Задача 3.1. Скидки через трейт

trait DiscountableTrait
{
    protected float $discountPercent = 0;

    // Класс обязан предоставить базовую цену
    abstract public function getBasePrice(): float;

    public function setDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 90) {
            throw new InvalidArgumentException('Скидка должна быть от 0 до 90%');
        }

        $this->discountPercent = $percent;
    }

    public function getFinalPrice(): float
    {
        return $this->getBasePrice() * (1 - $this->discountPercent / 100);
    }

    public function getDiscountInfo(): string
    {
        return sprintf(
            'Скидка %s%%: %.2f руб. → %.2f руб.',
            $this->discountPercent,
            $this->getBasePrice(),
            $this->getFinalPrice()
        );
    }
}

class Course
{
    use DiscountableTrait;

    public function __construct(private float $price)
    {
    }

    public function getBasePrice(): float
    {
        return $this->price;
    }
}

class Subscription
{
    use DiscountableTrait;

    public function __construct(
        private float $monthlyPrice,
        private int $months
    ) {
    }

    public function getBasePrice(): float
    {
        return $this->monthlyPrice * $this->months;
    }
}

$course = new Course(10000);
$course->setDiscount(15);
echo $course->getDiscountInfo() . PHP_EOL;

$subscription = new Subscription(1500, 6);
$subscription->setDiscount(20);
echo $subscription->getDiscountInfo() . PHP_EOL;

// Попытка установить скидку 95%
try {
    $course->setDiscount(95);
} catch (InvalidArgumentException $e) {
    echo 'Ошибка: ' . $e->getMessage() . PHP_EOL;
}

// Проверка, что оба класса используют трейт
$courseTraits = class_uses($course);
$subscriptionTraits = class_uses($subscription);

var_dump(isset($courseTraits[DiscountableTrait::class]));
var_dump(isset($subscriptionTraits[DiscountableTrait::class]));

/*
Вывод в терминале:
Скидка 15%: 10000.00 руб. → 8500.00 руб.
Скидка 20%: 9000.00 руб. → 7200.00 руб.
Ошибка: Скидка должна быть от 0 до 90%
bool(true)
bool(true)
*/
