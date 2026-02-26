<h1><?= $title ?></h1>

<p>Добро пожаловать, <?= htmlspecialchars($user['username']) ?>!</p>

<h2>Мои записи</h2>
<?php if (empty($trips)): ?>
    <p>У вас пока нет записей. <a href="/trips/create">Добавить первую</a></p>
<?php else: ?>
    <ul>
    <?php foreach ($trips as $trip): ?>
        <li>
            <a href="/trips/<?= $trip['id'] ?>"><?= htmlspecialchars($trip['title']) ?></a>
            (<?= $trip['created_at'] ?>)
        </li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>