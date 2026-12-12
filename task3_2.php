<?php

declare(strict_types=1);

// Задача 3.2. Конфликты и абстрактные методы трейтов

trait HtmlRenderTrait
{
    public function render(array $data): string
    {
        return implode('', array_map(
            static fn (string $item): string => "<p>{$item}</p>",
            $data
        ));
    }

    public function getFormat(): string
    {
        return 'HTML';
    }
}

trait PlainRenderTrait
{
    public function render(array $data): string
    {
        return implode(PHP_EOL, $data);
    }

    public function getFormat(): string
    {
        return 'Plain text';
    }
}

trait IdentifiableTrait
{
    // Трейт требует от класса реализовать getId()
    abstract public function getId(): int;

    public function getLabel(): string
    {
        return 'Объект #' . $this->getId();
    }
}

class Document
{
    use HtmlRenderTrait, PlainRenderTrait, IdentifiableTrait {
        // Без insteadof PHP не сможет выбрать, какой из двух render() использовать,
        // и выдаст фатальную ошибку конфликта методов.
        HtmlRenderTrait::render insteadof PlainRenderTrait;
        PlainRenderTrait::render as renderPlain;

        HtmlRenderTrait::getFormat insteadof PlainRenderTrait;
        PlainRenderTrait::getFormat as getPlainFormat;

        // Метод трейта делаем приватным и вызываем через printLabel()
        IdentifiableTrait::getLabel as private;
    }

    public function __construct(private int $id)
    {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function printLabel(): string
    {
        return $this->getLabel();
    }
}

// Трейт может объявлять абстрактный метод, хотя сам не является классом:
// трейт – это фрагмент кода, который копируется в класс при use. Абстрактный
// метод в нём работает как требование к классу: PHP проверит при подключении,
// что класс реализовал getId(), но сам трейт объектом не является.

$document = new Document(42);
$data = ['Первый абзац', 'Второй абзац'];

echo $document->render($data) . PHP_EOL;
echo $document->renderPlain($data) . PHP_EOL;
echo $document->getFormat() . PHP_EOL;
echo $document->getPlainFormat() . PHP_EOL;
echo $document->getId() . PHP_EOL;
echo $document->printLabel() . PHP_EOL;

/*
Вывод в терминале:
<p>Первый абзац</p><p>Второй абзац</p>
Первый абзац
Второй абзац
HTML
Plain text
42
Объект #42
*/
