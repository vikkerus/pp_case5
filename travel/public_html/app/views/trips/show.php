<h1><?= htmlspecialchars($trip['title']) ?></h1>
<p>Автор: <?= htmlspecialchars($trip['username']) ?></p>
<p>Дата: <?= $trip['created_at'] ?></p>

<?php if ($trip['image_path']): ?>
    <img src="/public/uploads/<?= htmlspecialchars($trip['image_path']) ?>" alt="<?= htmlspecialchars($trip['title']) ?>" class="trip-detail-image">
<?php endif; ?>

<p><strong>Местоположение:</strong> <?= htmlspecialchars($trip['location']) ?></p>
<p><strong>Стоимость:</strong> <?= $trip['cost'] ?> руб.</p>
<p><strong>Описание:</strong> <?= nl2br(htmlspecialchars($trip['description'])) ?></p>

<h3>Оценки</h3>
<ul>
    <li>Удобство передвижения: <?= $trip['rating_mobility'] ?>/5</li>
    <li>Безопасность: <?= $trip['rating_safety'] ?>/5</li>
    <li>Населённость: <?= $trip['rating_crowded'] ?>/5</li>
</ul>

<?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $trip['user_id']): ?>
    <p>
        <a href="/trips/edit/<?= $trip['id'] ?>" class="btn">Редактировать</a>
        <a href="/trips/delete/<?= $trip['id'] ?>" class="btn" onclick="return confirm('Удалить запись?')">Удалить</a>
    </p>
<?php endif; ?>
<p><a href="/trips">← Вернуться к ленте</a></p>