document.addEventListener('DOMContentLoaded', () => {
    
    // --- 1. Всплывающие сообщения (Popup) ---
    function showPopup(message) {
        let popup = document.querySelector('.popup-message');
        if (!popup) {
            popup = document.createElement('div');
            popup.className = 'popup-message';
            document.body.appendChild(popup);
        }

        popup.textContent = message;
        popup.classList.add('show');

        setTimeout(() => {
            popup.classList.remove('show');
        }, 4000);
    }

    // --- 2. Логика модального окна бронирования ---
    const modal = document.getElementById('reservation-modal');
    const btnReserves = document.querySelectorAll('.btn-reserve');
    const closeBtn = document.querySelector('.close-btn');
    const bookTitleModal = document.getElementById('book-title-modal');
    const bookIdInput = document.getElementById('book-id-input');
    const reservationForm = document.getElementById('reservation-form');

    // Открытие модального окна
    btnReserves.forEach(btn => {
        btn.addEventListener('click', () => {
            const bookId = btn.dataset.bookId;
            const bookTitle = btn.dataset.bookTitle;
            
            if (bookTitleModal && bookIdInput) {
                bookTitleModal.textContent = bookTitle;
                bookIdInput.value = bookId;
            }
            if (modal) {
                modal.style.display = 'block';
            }
        });
    });

    // Закрытие модального окна
    if (closeBtn && modal) {
        closeBtn.addEventListener('click', () => {
            modal.style.display = 'none';
        });
        
        window.addEventListener('click', (event) => {
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        });
    }

    // --- 3. AJAX-обработка формы бронирования (reserve.php) ---
    if (reservationForm) {
        reservationForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);

            fetch('reserve.php', {
                method: 'POST', 
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (modal) {
                    modal.style.display = 'none'; 
                }
                if (data.success) {
                    showPopup(data.message); 
                    reservationForm.reset();
                } else {
                    showPopup('Ошибка бронирования: ' + data.message);
                }
            })
            .catch(error => {
                if (modal) {
                     modal.style.display = 'none';
                }
                showPopup('Ошибка сети или сервера. Пожалуйста, проверьте консоль (F12) для деталей.');
                console.error('Fetch Error:', error);
            });
        });
    }

    // --- 4. AJAX-обработка формы обратной связи (contact_submit.php) ---
    const contactForm = document.getElementById('contact-form');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);

            fetch('contact_submit.php', {
                method: 'POST', 
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                showPopup(data.message);
                
                if (data.success) {
                    contactForm.reset();
                }
            })
            .catch(error => {
                showPopup('Ошибка сети. Попробуйте отправить сообщение еще раз.');
                console.error('Contact Form Error:', error);
            });
        });
    }
    
    // --- 5. Логика голосования (Рейтинг) ---
    document.querySelectorAll('.rating-stars-interactive .star').forEach(star => {
        
        // Обработка клика (Отправка оценки)
        star.addEventListener('click', function() {
            const bookId = this.parentNode.dataset.bookId;
            const rating = this.dataset.rating;
            const interactiveContainer = this.parentNode;

            // Визуально выделяем выбранную звезду и предыдущие
            interactiveContainer.querySelectorAll('.star').forEach(s => {
                const sRating = parseInt(s.dataset.rating);
                s.textContent = sRating <= parseInt(rating) ? '★' : '☆';
            });
            
            // Отправка AJAX-запроса
            const formData = new FormData();
            formData.append('book_id', bookId);
            formData.append('rating', rating);

            fetch('rate_book.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showPopup(data.message);
                    
                    // Обновление статического рейтинга после голосования
                    const staticContainer = document.querySelector(`.rating-stars-static[data-book-id='${bookId}']`);
                    if (staticContainer) {
                        let stars = '';
                        for (let i = 1; i <= 5; i++) {
                            stars += i <= Math.floor(data.new_rating) ? '★' : '☆';
                        }
                        // Обновляем текст (звезды и среднее значение)
                        staticContainer.innerHTML = `${stars} (${data.new_rating})`;
                        staticContainer.setAttribute('title', `Средний рейтинг: ${data.new_rating}`);
                    }
                    
                    // Обновление блока ТОП-книги
                    // (Для этого нужно вручную перезагрузить страницу или сделать отдельный AJAX-запрос, 
                    // но для простоты оставим перезагрузку страницы, если нужно)
                    
                    // Убираем возможность голосовать повторно сразу 
                    interactiveContainer.style.pointerEvents = 'none'; 
                    interactiveContainer.style.opacity = '0.6';
                    
                } else {
                    showPopup('Ошибка оценки: ' + data.message);
                }
            })
            .catch(error => {
                showPopup('Ошибка сети при отправке оценки.');
                console.error('Rating Error:', error);
            });
        });
        
        // Добавляем эффект наведения
        star.addEventListener('mouseover', function() {
            const currentRating = parseInt(this.dataset.rating);
            this.parentNode.querySelectorAll('.star').forEach(s => {
                s.textContent = parseInt(s.dataset.rating) <= currentRating ? '★' : '☆';
            });
        });
        star.addEventListener('mouseout', function() {
            // Возвращаем исходный вид после ухода курсора (только пустые звезды)
            this.parentNode.querySelectorAll('.star').forEach(s => {
                s.textContent = '☆';
            });
        });
    });

});