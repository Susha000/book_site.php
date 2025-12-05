<?php
// === НАСТРОЙКИ ОТЛАДКИ ===
ini_set('display_errors', 1);
error_reporting(E_ALL);
// =========================

include __DIR__ . '/db_config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Неверный метод запроса.']);
    exit;
}

// 1. Получение и очистка данных
$book_id = (int)($_POST['book_id'] ?? 0);
$rating = (int)($_POST['rating'] ?? 0);

if ($book_id <= 0 || $rating < 1 || $rating > 5) {
    echo json_encode(['success' => false, 'message' => 'Некорректные данные для оценки.']);
    exit;
}

// 2. Обновление полей rating_sum и rating_count в таблице books
$stmt = $conn->prepare("UPDATE books SET rating_sum = rating_sum + ?, rating_count = rating_count + 1 WHERE id = ?");

if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Ошибка подготовки SQL: ' . $conn->error]);
    exit;
}

$stmt->bind_param("ii", $rating, $book_id); 

if ($stmt->execute()) {
    // Получаем обновленные данные, чтобы обновить рейтинг на странице
    $new_data_stmt = $conn->prepare("SELECT rating_sum, rating_count FROM books WHERE id = ?");
    $new_data_stmt->bind_param("i", $book_id);
    $new_data_stmt->execute();
    $result = $new_data_stmt->get_result();
    $row = $result->fetch_assoc();
    
    // Расчет нового среднего рейтинга
    $avg_rating = $row['rating_count'] > 0 ? round($row['rating_sum'] / $row['rating_count'], 1) : 0;
    
    echo json_encode([
        'success' => true, 
        'message' => 'Спасибо за вашу оценку!',
        'new_rating' => $avg_rating
    ]);
    $new_data_stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Ошибка сервера при сохранении оценки: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>