<div id="reservation-modal" class="modal">
    <div class="modal-content card">
        <span class="close-btn">&times;</span>
        <h2>Забронировать книгу: <span id="book-title-modal"></span></h2>
        
        <form id="reservation-form">
            <input type="hidden" name="book_id" id="book-id-input">
            
            <div class="form-group">
                <label for="res_name">Ваше имя *</label>
                <input type="text" id="res_name" name="name" required>
            </div>
            <div class="form-group">
                <label for="res_email">Ваш email *</label>
                <input type="email" id="res_email" name="email" required>
            </div>
            
            <button type="submit" class="btn" style="width: 100%; margin-top: 15px;">Подтвердить бронирование</button>
        </form>
    </div>
</div>