<h1><?= $title ?></h1>

<?php if (empty($trips)): ?>
    <p>Пока нет ни одной записи. Будьте первым!</p>
<?php else: ?>
    <div class="trips-grid">
        <?php foreach ($trips as $trip): ?>
            <div class="trip-card">
                <?php if ($trip['image_path']): ?>
                    <img src="/public/uploads/<?= htmlspecialchars($trip['image_path']) ?>" class="trip-image">
                <?php endif; ?>
                <h3><a href="/trips/<?= $trip['id'] ?>"><?= htmlspecialchars($trip['title']) ?></a></h3>
                <p>Автор: <?= htmlspecialchars($trip['username']) ?></p>
                <p>Место: <?= htmlspecialchars($trip['location']) ?></p>
                <p>Стоимость: <?= $trip['cost'] ?> руб.</p>
                <p>Рейтинги: передвижение <?= $trip['rating_mobility'] ?>/5, безопасность <?= $trip['rating_safety'] ?>/5, населённость <?= $trip['rating_crowded'] ?>/5</p>
                <a href="/trips/<?= $trip['id'] ?>">Подробнее</a>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>