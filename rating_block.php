<?php
// Этот блок включается в index.php
// Предполагаем, что $conn уже установлен

// 1. Запрос для поиска книги с наивысшим средним рейтингом
$top_sql = "
    SELECT 
        id, 
        title, 
        author, 
        image as cover_url, 
        (rating_sum / NULLIF(rating_count, 0)) AS avg_rating,
        rating_count
    FROM books
    WHERE rating_count > 0 
    ORDER BY avg_rating DESC, rating_count DESC
    LIMIT 1";

$top_result = $conn->query($top_sql);
$top_book = $top_result ? $top_result->fetch_assoc() : null;

// Начинаем вывод HTML
?>
<div class="card rating-block">
    <div class="rating-header">
        <span role="img" aria-label="star">⭐</span>
        <h3>Рейтинг книг</h3>
    </div>
    
    <?php if ($top_book): 
        $stars_top = '';
        $rating_val = round($top_book['avg_rating'], 1);
        for($i = 1; $i <= 5; $i++) {
            $stars_top .= $i <= floor($rating_val) ? '★' : '☆';
        }
    ?>
    
    <div class="top-book-card">
        <h4>🔥 Лучшая книга библиотеки</h4>
        <p class="top-title"><?= htmlspecialchars($top_book['title']) ?></p>
        <p class="top-author">Автор: <?= htmlspecialchars($top_book['author']) ?></p>
        
        <div class="top-rating">
            <span class="top-rating-stars"><?= $stars_top ?></span>
            <span class="top-rating-value">(<?= $rating_val ?> из 5, <?= $top_book['rating_count'] ?> оценок)</span>
        </div>
        
    </div>
    
    <?php else: ?>
        <div class="placeholder">
            <p>Ошибка загрузки рейтингов</p>
            <p>Оцените первую книгу, чтобы увидеть лидера!</p>
        </div>
    <?php endif; ?>
</div>