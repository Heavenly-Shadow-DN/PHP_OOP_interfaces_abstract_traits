<?php

declare(strict_types=1);

// Задача 2.2. Валидаторы данных (два интерфейса)

interface ValidatorInterface
{
    public function validate(mixed $value): bool;

    public function getErrorMessage(): string;
}

interface NamedInterface
{
    public function getName(): string;
}

class MinLengthValidator implements ValidatorInterface, NamedInterface
{
    private string $error = '';

    public function __construct(private int $minLength)
    {
    }

    public function getName(): string
    {
        return 'Минимальная длина (' . $this->minLength . ')';
    }

    public function validate(mixed $value): bool
    {
        if (!is_string($value)) {
            $this->error = 'значение должно быть строкой';

            return false;
        }

        if (mb_strlen($value) < $this->minLength) {
            $this->error = 'длина меньше ' . $this->minLength . ' символов';

            return false;
        }

        return true;
    }

    public function getErrorMessage(): string
    {
        return $this->error;
    }
}

class RangeValidator implements ValidatorInterface, NamedInterface
{
    private string $error = '';

    public function __construct(private float $min, private float $max)
    {
    }

    public function getName(): string
    {
        return 'Диапазон [' . $this->min . ', ' . $this->max . ']';
    }

    public function validate(mixed $value): bool
    {
        if (!is_int($value) && !is_float($value)) {
            $this->error = 'значение должно быть числом';

            return false;
        }

        if ($value < $this->min || $value > $this->max) {
            $this->error = 'значение вне диапазона';

            return false;
        }

        return true;
    }

    public function getErrorMessage(): string
    {
        return $this->error;
    }
}

class EmailValidator implements ValidatorInterface, NamedInterface
{
    private string $error = '';

    public function getName(): string
    {
        return 'Email';
    }

    public function validate(mixed $value): bool
    {
        if (!is_string($value) || filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
            $this->error = 'некорректный адрес почты';

            return false;
        }

        return true;
    }

    public function getErrorMessage(): string
    {
        return $this->error;
    }
}

function runValidation(array $validators, mixed $value): bool
{
    $allValid = true;

    foreach ($validators as $validator) {
        /** @var ValidatorInterface&NamedInterface $validator */
        $result = $validator->validate($value);

        if ($result) {
            echo $validator->getName() . ': успешно' . PHP_EOL;
        } else {
            echo $validator->getName() . ': ошибка – ' . $validator->getErrorMessage() . PHP_EOL;
            $allValid = false;
        }
    }

    return $allValid;
}

echo 'Логин (корректный):' . PHP_EOL;
var_dump(runValidation([new MinLengthValidator(5)], 'ivan123'));

echo PHP_EOL . 'Логин (короткий):' . PHP_EOL;
var_dump(runValidation([new MinLengthValidator(5)], 'ivan'));

echo PHP_EOL . 'Возраст (корректный):' . PHP_EOL;
var_dump(runValidation([new RangeValidator(18, 99)], 25));

echo PHP_EOL . 'Возраст (некорректный):' . PHP_EOL;
var_dump(runValidation([new RangeValidator(18, 99)], 17));

echo PHP_EOL . 'Почта (корректная):' . PHP_EOL;
var_dump(runValidation([new EmailValidator()], 'user@mail.com'));

echo PHP_EOL . 'Почта (некорректная):' . PHP_EOL;
var_dump(runValidation([new EmailValidator()], 'user@mail'));

/*
Вывод в терминале:
Логин (корректный):
Минимальная длина (5): успешно
bool(true)

Логин (короткий):
Минимальная длина (5): ошибка – длина меньше 5 символов
bool(false)

Возраст (корректный):
Диапазон [18, 99]: успешно
bool(true)

Возраст (некорректный):
Диапазон [18, 99]: ошибка – значение вне диапазона
bool(false)

Почта (корректная):
Email: успешно
bool(true)

Почта (некорректная):
Email: ошибка – некорректный адрес почты
bool(false)
*/
