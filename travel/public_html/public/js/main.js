document.addEventListener('DOMContentLoaded', function() {
    console.log('Дневник путешествий загружен');

    // Предпросмотр изображения при загрузке файла
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('image-preview');
    if (imageInput && imagePreview) {
        imageInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    imagePreview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else {
                imagePreview.src = '#';
                imagePreview.style.display = 'none';
            }
        });
    }

    // Установка минимальных и максимальных значений для рейтингов
    const ratingInputs = document.querySelectorAll('input[type="number"][min="1"][max="5"]');
    ratingInputs.forEach(input => {
        input.addEventListener('input', function() {
            let val = parseInt(this.value);
            if (val < 1) this.value = 1;
            if (val > 5) this.value = 5;
        });
    });

    // Подтверждение удаления
    const deleteLinks = document.querySelectorAll('.delete-link, a[href*="delete"]');
    deleteLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            if (!confirm('Вы уверены, что хотите удалить эту запись? Это действие необратимо.')) {
                e.preventDefault();
            }
        });
    });

    // Авто-скрытие сообщений об ошибках/успехе через 5 секунд
    const alerts = document.querySelectorAll('.error, .success');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });

    // Пример для поля местоположения: можно добавить геокодирование, но оставим просто подсказку
    const locationField = document.getElementById('location');
    if (locationField) {
        locationField.setAttribute('placeholder', 'Например: Москва, Россия или 55.7558,37.6173');
    }

    // Интерактивность для рейтингов в виде звёздочек (опционально)
    const ratingStars = document.querySelectorAll('.rating-star');
    ratingStars.forEach(star => {
        star.addEventListener('click', function() {
            const value = this.dataset.value;
            const input = this.closest('.rating-group').querySelector('input[type="hidden"]');
            if (input) {
                input.value = value;
                // визуальное обновление
                ratingStars.forEach(s => s.classList.remove('active'));
                for (let i = 0; i < value; i++) {
                    ratingStars[i].classList.add('active');
                }
            }
        });
    });
});