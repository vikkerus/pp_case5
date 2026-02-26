<h1>Добро пожаловать в Дневник путешествий!</h1>

<p>Здесь вы можете делиться своими поездками, оценивать места и вдохновляться историями других путешественников.</p>

<?php if (!isset($_SESSION['user_id'])): ?>
    <p><a href="/register" class="btn">Присоединиться</a> или <a href="/login" class="btn">войти</a></p>
<?php else: ?>
    <p><a href="/trips/create" class="btn">Добавить запись</a></p>
    <p><a href="/trips" class="btn">Смотреть ленту</a></p>
<?php endif; ?>