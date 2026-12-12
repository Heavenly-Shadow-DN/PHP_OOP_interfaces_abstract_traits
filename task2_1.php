<?php

declare(strict_types=1);

// Задача 2.1. Система уведомлений (интерфейс)

interface NotificationInterface
{
    public const MAX_LENGTH = 250;

    public function send(string $recipient, string $message): bool;

    public function getChannelName(): string;
}

class EmailNotification implements NotificationInterface
{
    private string $error = '';

    public function getChannelName(): string
    {
        return 'Email';
    }

    public function send(string $recipient, string $message): bool
    {
        if (!str_contains($recipient, '@')) {
            $this->error = 'получатель должен содержать @';

            return false;
        }

        if (mb_strlen($message) > self::MAX_LENGTH) {
            $this->error = 'сообщение длиннее ' . self::MAX_LENGTH . ' символов';

            return false;
        }

        return true;
    }

    public function getError(): string
    {
        return $this->error;
    }
}

class SmsNotification implements NotificationInterface
{
    private string $error = '';

    public function getChannelName(): string
    {
        return 'SMS';
    }

    public function send(string $recipient, string $message): bool
    {
        if (!str_starts_with($recipient, '+')) {
            $this->error = 'получатель должен начинаться с +';

            return false;
        }

        if (mb_strlen($message) > 70) {
            $this->error = 'сообщение длиннее 70 символов';

            return false;
        }

        return true;
    }

    public function getError(): string
    {
        return $this->error;
    }
}

class PushNotification implements NotificationInterface
{
    private string $lastMessage = '';

    public function getChannelName(): string
    {
        return 'Push';
    }

    public function send(string $recipient, string $message): bool
    {
        // Push всегда успешен, но сообщение обрезается до MAX_LENGTH
        $this->lastMessage = mb_substr($message, 0, self::MAX_LENGTH);

        return true;
    }

    public function getLastMessage(): string
    {
        return $this->lastMessage;
    }
}

class NotificationService
{
    public function sendAll(array $channels, string $recipient, string $message): void
    {
        foreach ($channels as $channel) {
            /** @var NotificationInterface $channel */
            $result = $channel->send($recipient, $message);

            if ($result) {
                echo $channel->getChannelName() . ': успешно' . PHP_EOL;
            } else {
                $reason = method_exists($channel, 'getError')
                    ? $channel->getError()
                    : 'неизвестная причина';

                echo $channel->getChannelName() . ': ошибка – ' . $reason . PHP_EOL;
            }
        }
    }
}

$push = new PushNotification();
$channels = [new EmailNotification(), new SmsNotification(), $push];
$service = new NotificationService();

echo 'Короткое сообщение:' . PHP_EOL;
$service->sendAll($channels, '+user@mail.com', 'Ваш заказ готов');

echo PHP_EOL . 'Длинное сообщение:' . PHP_EOL;
$longMessage = str_repeat('Очень длинное сообщение. ', 20);
$service->sendAll($channels, '+user@mail.com', $longMessage);
echo 'Push отправил ' . mb_strlen($push->getLastMessage()) . ' символов из ' . mb_strlen($longMessage) . PHP_EOL;

/*
Вывод в терминале:
Короткое сообщение:
Email: успешно
SMS: успешно
Push: успешно

Длинное сообщение:
Email: ошибка – сообщение длиннее 250 символов
SMS: ошибка – сообщение длиннее 70 символов
Push: успешно
Push отправил 250 символов из 500
*/
