<?php
// Код: UA коментарі (Логіка відправки пошти Hosting Ukraine)
// Файл: assets/php/send-mail.php

// Налаштування (ЗМІНІТЬ ЦІ ДАНІ)
$admin_email = "your-email@example.com"; // CHANGE THIS // Куди приходитимуть листи (Ваша пошта)
$server_email = "no-reply@your-domain.com"; // CHANGE THIS // Скринька, створена в панелі хостингу (ОБОВ'ЯЗКОВО!)
$subject_prefix = "[WATT STREAM YUZ] Нова заявка: ";

// Перевірка методу запиту
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Очистка та отримання даних
    $name = strip_tags(trim($_POST["name"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $phone = strip_tags(trim($_POST["phone"]));
    $message = strip_tags(trim($_POST["message"]));

    // Валідація
    if (empty($name) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo "Будь ласка, заповніть всі поля коректно.";
        exit;
    }

    // Формування тіла листа
    $email_content = "Ім'я: $name\n";
    $email_content .= "Email: $email\n";
    $email_content .= "Телефон: $phone\n\n";
    $email_content .= "Повідомлення:\n$message\n";

    // Заголовки (Вимога Hosting Ukraine: From має бути локальним ящиком)
    $headers = "From: $server_email\r\n";
    $headers .= "Reply-To: $email\r\n"; // Щоб ви могли натиснути "Відповісти" і лист пішов клієнту
    $headers .= "X-Mailer: PHP/" . phpversion();

    // Відправка
    if (mail($admin_email, $subject_prefix . $name, $email_content, $headers)) {
        http_response_code(200);
        echo "Дякуємо! Ваше повідомлення надіслано.";
    } else {
        http_response_code(500);
        echo "Помилка відправки. Спробуйте пізніше.";
    }

} else {
    http_response_code(403);
    echo "Спроба несанкціонованого доступу.";
}
?>