<?php

declare(strict_types=1);

// Задача 1.1. Геометрические фигуры (абстрактный класс)

abstract class Figure
{
    abstract public function area(): float;

    abstract public function perimeter(): float;

    // Общий метод для всех фигур
    public function info(): string
    {
        return sprintf(
            '%s: S = %.2f, P = %.2f',
            static::class,
            $this->area(),
            $this->perimeter()
        );
    }

    // Сравнение фигур по площади для usort()
    public static function compareByArea(Figure $a, Figure $b): int
    {
        return $a->area() <=> $b->area();
    }
}

class Square extends Figure
{
    public function __construct(private float $side)
    {
    }

    public function area(): float
    {
        return $this->side ** 2;
    }

    public function perimeter(): float
    {
        return 4 * $this->side;
    }
}

class Triangle extends Figure
{
    public function __construct(
        private float $a,
        private float $b,
        private float $c
    ) {
    }

    // Площадь по формуле Герона
    public function area(): float
    {
        $p = $this->perimeter() / 2;

        return sqrt($p * ($p - $this->a) * ($p - $this->b) * ($p - $this->c));
    }

    public function perimeter(): float
    {
        return $this->a + $this->b + $this->c;
    }
}

class Circle extends Figure
{
    public function __construct(private float $radius)
    {
    }

    public function area(): float
    {
        return M_PI * $this->radius ** 2;
    }

    // Длина окружности 2πr
    public function perimeter(): float
    {
        return 2 * M_PI * $this->radius;
    }
}

// Попытка создать объект абстрактного класса:
// $figure = new Figure();
// Результат: Fatal error: Uncaught Error: Cannot instantiate abstract class Figure.
// Абстрактный класс нельзя инстанцировать напрямую, можно только наследовать.

$figures = [
    new Circle(3),
    new Square(4),
    new Triangle(3, 4, 5),
    new Square(2),
];

usort($figures, [Figure::class, 'compareByArea']);

foreach ($figures as $figure) {
    echo $figure->info() . PHP_EOL;
}

/*
Вывод в терминале:
Square: S = 4.00, P = 8.00
Triangle: S = 6.00, P = 12.00
Square: S = 16.00, P = 16.00
Circle: S = 28.27, P = 18.85
*/
