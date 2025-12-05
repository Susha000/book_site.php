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
// book_id приходит из data-атрибута кнопки (JS)
$book_id = (int)($_POST['book_id'] ?? 0); 
// name и email приходят из полей формы в модальном окне
$user_name = $conn->real_escape_string($_POST['name'] ?? ''); 
$user_email = $conn->real_escape_string($_POST['email'] ?? ''); 

if ($book_id <= 0 || empty($user_name) || empty($user_email)) {
    echo json_encode(['success' => false, 'message' => 'Некорректные данные для бронирования. Пожалуйста, заполните все поля.']);
    exit;
}

// 2. Подготовленный запрос для вставки
// Используются правильные имена столбцов: book_id, user_name, user_email
$stmt = $conn->prepare("INSERT INTO reservations (book_id, user_name, user_email, reserved_at) VALUES (?, ?, ?, NOW())");

// Если подготовка не удалась, выдаем ошибку
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Ошибка подготовки SQL-запроса: ' . $conn->error]);
    exit;
}

// 3. Привязка параметров: i (integer - book_id), s (string - user_name), s (string - user_email)
$stmt->bind_param("iss", $book_id, $user_name, $user_email); 

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Книга успешно забронирована!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Ошибка сервера при сохранении бронирования: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>