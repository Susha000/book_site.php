<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include __DIR__ . '/db_config.php';
include __DIR__ . '/functions.php';

// 2. Логика поиска
$search = $_GET['search'] ?? '';
$search_query = "";

if (!empty($search)) {
    $search = $conn->real_escape_string($search);
    $search_query = "WHERE title LIKE '%$search%' OR author LIKE '%$search%'";
}

// 3. Запрос для выборки книг
$sql = "SELECT 
             id, 
             title, 
             author, 
             image as cover_url, 
             rating_sum, 
             rating_count, 
             online_link as read_online_url,
             description
           FROM books 
           $search_query 
           ORDER BY id DESC";

$result = $conn->query($sql);

render_header("Главная - Онлайн-библиотека");
?>

<div class="search-block">
    <h1>Добро пожаловать в онлайн-библиотеку!</h1>
    <p>Откройте для себя мир книг и знаний</p>
    
    <form action="index.php" method="get" class="search-form">
        <input 
            type="text" 
            name="search" 
            class="search-input" 
            placeholder="Поиск по названию или автору..." 
            value="<?= htmlspecialchars($search) ?>"
        >
        <button type="submit" class="btn">Поиск</button>
    </form>
</div>

<div class="card">
    <h2>📚 Каталог книг</h2>
    <div class="book-catalog">
        <?php
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                
                $avg_rating = $row['rating_count'] > 0 ? round($row['rating_sum'] / $row['rating_count'], 1) : 0;
                
                $cover_style = !empty($row['cover_url']) 
                    ? "background-image: url('images/{$row['cover_url']}');" 
                    : ""; 
        ?>
        
        <div class="book-card">
            <div class="book-cover-wrapper">
                <div class="book-cover" style="<?= $cover_style ?>"></div>
                
                <div class="book-annotation">
                    <div class="annotation-content">
                        <h4>Аннотация</h4>
                        <p>
                            <?= !empty($row['description']) ? htmlspecialchars($row['description']) : 'Краткое описание книги отсутствует.' ?>
                        </p>
                        <?php if (!empty($row['read_online_url'])): ?>
                            <a href="<?= htmlspecialchars($row['read_online_url']) ?>" target="_blank" class="btn btn-small btn-annotation">Читать онлайн</a>
                        <?php endif; ?>
                    </div>
                </div>
                </div>
            
            <div class="book-info">
                <h3 class="book-title"><?= htmlspecialchars($row['title']) ?></h3>
                <p class="book-author"><?= htmlspecialchars($row['author']) ?></p>
                
                <div class="rating-display">
                    <?php 
                    // Статический рейтинг
                    $stars_static_html = '';
                    for($i = 1; $i <= 5; $i++) {
                        $stars_static_html .= $i <= floor($avg_rating) ? '★' : '☆';
                    }
                    echo "<div class='rating-stars-static' data-book-id='{$row['id']}' title='Средний рейтинг: $avg_rating'>$stars_static_html ({$row['rating_count']})</div>";
                    ?>
                    
                    <div class="rating-stars-interactive" data-book-id="<?= $row['id'] ?>">
                        <?php 
                        for($i = 1; $i <= 5; $i++) {
                            echo "<span class='star' data-rating='$i' title='Оценить в $i звезд'>☆</span>";
                        }
                        ?>
                    </div>
                </div>

                <div class="book-actions">
                    <button 
                        class="btn btn-reserve" 
                        data-book-id="<?= $row['id'] ?>" 
                        data-book-title="<?= htmlspecialchars($row['title']) ?>" 
                        style="background-color: #FFA726;"
                    >
                        Бронировать
                    </button>
                    
                    <?php if (!empty($row['read_online_url'])): ?>
                        <?php endif; ?>
                </div>
            </div>
        </div>
        
        <?php
            }
        } else {
            echo "<p>Книги не найдены.</p>";
        }
        ?>
    </div>
</div>

<?php
include __DIR__ . '/rating_block.php';
include __DIR__ . '/modal_reservation.php';

render_footer();
$conn->close();
?>