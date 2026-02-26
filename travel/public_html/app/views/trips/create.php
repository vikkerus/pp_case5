<h1><?= $title ?></h1>

<?php if (isset($error)): ?>
    <div class="error"><?= $error ?></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
    <div>
        <label for="title">Название поездки:</label>
        <input type="text" id="title" name="title" required>
    </div>
    <div>
        <label for="location">Местоположение:</label>
        <input type="text" id="location" name="location" placeholder="Например, Москва или координаты" required>
    </div>
    <div>
        <label for="cost">Стоимость (руб):</label>
        <input type="number" step="0.01" id="cost" name="cost" value="0">
    </div>
    <div>
        <label for="image">Фото:</label>
        <input type="file" id="image" name="image" accept="image/*">
    </div>
    <div>
        <label for="rating_mobility">Удобство передвижения (1-5):</label>
        <input type="number" min="1" max="5" id="rating_mobility" name="rating_mobility" value="3">
    </div>
    <div>
        <label for="rating_safety">Безопасность (1-5):</label>
        <input type="number" min="1" max="5" id="rating_safety" name="rating_safety" value="3">
    </div>
    <div>
        <label for="rating_crowded">Населённость (1-5):</label>
        <input type="number" min="1" max="5" id="rating_crowded" name="rating_crowded" value="3">
    </div>
    <div>
        <label for="description">Описание:</label>
        <textarea id="description" name="description" rows="5"></textarea>
    </div>
    <button type="submit">Сохранить</button>
    <a href="/trips" class="btn">Отмена</a>
</form>