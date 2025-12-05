<?php
// === НАСТРОЙКИ ОТЛАДКИ ===
ini_set('display_errors', 1);
error_reporting(E_ALL);
// =========================

// Подключаем конфигурацию БД
include __DIR__ . '/db_config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Неверный метод запроса.']);
    exit;
}

// 1. Получение и очистка данных
$user_name = $conn->real_escape_string($_POST['name'] ?? '');
$user_email = $conn->real_escape_string($_POST['email'] ?? '');
$message_text = $conn->real_escape_string($_POST['message'] ?? '');

if (empty($user_name) || empty($user_email) || empty($message_text)) {
    echo json_encode(['success' => false, 'message' => 'Все поля формы обратной связи обязательны.']);
    exit;
}

// 2. ИСПРАВЛЕННЫЙ Подготовленный запрос для вставки
// Используются правильные имена столбцов: name, email, message, sent_at
$stmt = $conn->prepare("INSERT INTO messages (name, email, message, sent_at) VALUES (?, ?, ?, NOW())");

// Если подготовка не удалась, выдаем ошибку БД
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Ошибка подготовки SQL-запроса: ' . $conn->error]);
    exit;
}

// 3. Привязка параметров: sss (string, string, string)
$stmt->bind_param("sss", $user_name, $user_email, $message_text); 

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Ваше сообщение получено! Мы ответим в течение 24 часов.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Ошибка сервера при сохранении сообщения: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>