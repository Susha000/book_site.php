<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'db_config.php';
include 'functions.php';

// --- ЛОГИКА ОБРАБОТКИ ФОРМЫ (ДОБАВЛЕНИЕ/РЕДАКТИРОВАНИЕ) ---

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $title = $conn->real_escape_string($_POST['title'] ?? '');
    $author = $conn->real_escape_string($_POST['author'] ?? '');
    $year = (int)($_POST['year'] ?? 0);
    // Используем 'description' вместо 'annotation'
    $description = $conn->real_escape_string($_POST['description'] ?? ''); 
    $image = $conn->real_escape_string($_POST['image'] ?? ''); 
    $online_link = $conn->real_escape_string($_POST['online_link'] ?? ''); 
    $book_id = (int)($_POST['book_id'] ?? 0);

    if ($action === 'add') {
        // Запрос для добавления книги
        $sql = "INSERT INTO books (title, author, year, description, image, online_link, rating_sum, rating_count) 
                 VALUES ('$title', '$author', $year, '$description', '$image', '$online_link', 0, 0)";
        $conn->query($sql);
    } elseif ($action === 'edit' && $book_id > 0) {
        // Запрос для редактирования книги
        $sql = "UPDATE books SET 
                 title='$title', author='$author', year=$year, description='$description', 
                 image='$image', online_link='$online_link' 
                 WHERE id=$book_id";
        $conn->query($sql);
    }
    header('Location: admin.php');
    exit();
}

// --- ЛОГИКА УДАЛЕНИЯ КНИГИ ---
if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];
    $sql = "DELETE FROM books WHERE id=$delete_id";
    $conn->query($sql);
    header('Location: admin.php');
    exit();
}

// --- ПОЛУЧЕНИЕ СПИСКА КНИГ ДЛЯ ОТОБРАЖЕНИЯ ---
$books_sql = "SELECT id, title, author, year, rating_sum, rating_count, image, online_link, description FROM books ORDER BY id DESC";
$books_result = $conn->query($books_sql);

// --- ПОЛУЧЕНИЕ ДАННЫХ ДЛЯ РЕДАКТИРОВАНИЯ ---
$edit_book = null;
if (isset($_GET['edit_id'])) {
    $edit_id = (int)$_GET['edit_id'];
    $edit_sql = "SELECT * FROM books WHERE id=$edit_id";
    $edit_result = $conn->query($edit_sql);
    if ($edit_result->num_rows > 0) {
        $edit_book = $edit_result->fetch_assoc();
    }
}

// --- ПОЛУЧЕНИЕ СПИСКА БРОНИРОВАНИЙ ---
$reservations_sql = "
    SELECT r.id as res_id, r.user_name, r.user_email, r.reserved_at, b.title 
    FROM reservations r 
    JOIN books b ON r.book_id = b.id 
    ORDER BY r.reserved_at DESC";
$reservations_result = $conn->query($reservations_sql);


render_header("Админ-панель");
?>

<div class="card" style="padding: 50px;">
    <h1>🔑 Админ-панель</h1>
    <p style="margin-bottom: 40px;">Управление книгами и бронированием</p>

    <div class="card" style="background-color: var(--background-color);">
        <h2><?= $edit_book ? '✏️ Редактировать книгу' : '➕ Добавить книгу' ?></h2>
        <form action="admin.php" method="post">
            <input type="hidden" name="action" value="<?= $edit_book ? 'edit' : 'add' ?>">
            <?php if ($edit_book): ?>
                <input type="hidden" name="book_id" value="<?= $edit_book['id'] ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="title">Название *</label>
                <input type="text" id="title" name="title" required value="<?= htmlspecialchars($edit_book['title'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="author">Автор *</label>
                <input type="text" id="author" name="author" required value="<?= htmlspecialchars($edit_book['author'] ?? '') ?>">
            </div>
             <div class="form-group">
                <label for="year">Год</label>
                <input type="number" id="year" name="year" value="<?= htmlspecialchars($edit_book['year'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="description">Описание / Аннотация</label>
                <textarea id="description" name="description"><?= htmlspecialchars($edit_book['description'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label for="image">Ссылка на обложку (Название файла, например 'voina.jpg')</label>
                <input type="text" id="image" name="image" value="<?= htmlspecialchars($edit_book['image'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="online_link">Ссылка на онлайн-чтение (URL)</label>
                <input type="text" id="online_link" name="online_link" value="<?= htmlspecialchars($edit_book['online_link'] ?? '') ?>">
            </div>

            <button type="submit" class="btn" style="width: 100%;">
                <?= $edit_book ? 'Сохранить изменения' : 'Добавить книгу' ?>
            </button>
        </form>
    </div>

    <h2 style="margin-top: 40px;">🗂️ Каталог книг (Управление)</h2>
    <table style="width: 100%;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Автор</th>
                <th>Рейтинг</th>
                <th style="text-align: center;">Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($books_result && $books_result->num_rows > 0): ?>
                <?php while($book = $books_result->fetch_assoc()): ?>
                <tr>
                    <td><?= $book['id'] ?></td>
                    <td><?= htmlspecialchars($book['title']) ?></td>
                    <td><?= htmlspecialchars($book['author']) ?></td>
                    <td><?= $book['rating_count'] > 0 ? round($book['rating_sum'] / $book['rating_count'], 1) : 'Нет' ?></td>
                    <td style="text-align: center;">
                        <a href="admin.php?edit_id=<?= $book['id'] ?>" class="btn" style="background-color: #FFC107; padding: 5px 10px; margin-right: 10px;">Редактировать</a>
                        <a href="admin.php?delete_id=<?= $book['id'] ?>" class="btn" onclick="return confirm('Вы уверены?')" style="background-color: #E91E63; padding: 5px 10px;">Удалить</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center;">Каталог пуст.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <h2 style="margin-top: 40px;">📖 Бронирования (reservations)</h2>
    <table style="width: 100%;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Книга</th>
                <th>Имя</th>
                <th>Email</th>
                <th>Дата</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($reservations_result && $reservations_result->num_rows > 0): ?>
                <?php while($res = $reservations_result->fetch_assoc()): ?>
                <tr>
                    <td><?= $res['res_id'] ?></td>
                    <td><?= htmlspecialchars($res['title']) ?></td>
                    <td><?= htmlspecialchars($res['user_name']) ?></td>
                    <td><?= htmlspecialchars($res['user_email']) ?></td>
                    <td><?= date('d.m.Y H:i', strtotime($res['reserved_at'])) ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center;">Нет активных бронирований.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
render_footer();
$conn->close();
?>