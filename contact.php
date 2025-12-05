<?php
include 'db_config.php';
include 'functions.php';
render_header("Контакты");
?>
<div class="card">
    <h1>Контакты</h1>
    <p>Свяжитесь с нами — мы всегда рады общению!</p>

    <form id="contact-form">
        <div class="form-group">
            <label for="contact_name">Ваше имя *</label>
            <input type="text" id="contact_name" name="name" required>
        </div>
        <div class="form-group">
            <label for="contact_email">Ваш email *</label>
            <input type="email" id="contact_email" name="email" required>
        </div>
        <div class="form-group">
            <label for="contact_message">Сообщение *</label>
            <textarea id="contact_message" name="message" required></textarea>
        </div>
        <button type="submit" class="btn" style="width: 100%;">Отправить</button>
    </form>
</div>
<?php
render_footer();
?>