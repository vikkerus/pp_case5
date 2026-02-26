<?php
namespace App\Core;

use App\Models\User;
use App\Models\Trip;

class App
{
    protected $pdo;
    protected $session;
    protected $userModel;
    protected $tripModel;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
        $this->session = new Session();
        $this->userModel = new User($pdo);
        $this->tripModel = new Trip($pdo);
    }

    public function run()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri = trim($uri, '/');

        // Публичные маршруты (не требующие авторизации)
        if ($uri === '') {
            $this->renderHome();
            return;
        }

        if ($uri === 'login') {
            if ($method === 'POST') $this->handleLoginPost();
            else $this->render('login');
            return;
        }
        if ($uri === 'register') {
            if ($method === 'POST') $this->handleRegisterPost();
            else $this->render('register');
            return;
        }
        if ($uri === 'logout') {
            $this->handleLogout();
            return;
        }

        // Защищённые маршруты (требуется авторизация)
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        // Маршруты для путешествий
        if ($uri === '') {
            $this->renderHome();
            return;
        }
        if ($uri === 'profile') {
            $this->renderProfile();
            return;
        }
        if ($uri === 'trips') {
            $this->renderTripsIndex();
            return;
        }
        if ($uri === 'trips/create') {
            if ($method === 'POST') $this->handleTripCreatePost();
            else $this->render('trips/create', ['title' => 'Новая запись']);
            return;
        }
        if (preg_match('#^trips/(\d+)$#', $uri, $matches)) {
            $id = $matches[1];
            $this->renderTripShow($id);
            return;
        }
        if (preg_match('#^trips/edit/(\d+)$#', $uri, $matches)) {
            $id = $matches[1];
            if ($method === 'POST') $this->handleTripEditPost($id);
            else $this->renderTripEdit($id);
            return;
        }
        if (preg_match('#^trips/delete/(\d+)$#', $uri, $matches)) {
            $id = $matches[1];
            $this->handleTripDelete($id);
            return;
        }

        // 404
        http_response_code(404);
        $this->render('404', ['title' => 'Страница не найдена']);
    }

    // --- Методы рендеринга ---
    protected function render($view, $data = [])
    {
        extract($data);
        ob_start();
        $view_file = APP_PATH . "/views/{$view}.php";
        if (file_exists($view_file)) {
            require $view_file;
        } else {
            echo "<h1>View not found: {$view}</h1>";
        }
        $content = ob_get_clean();
        require APP_PATH . '/views/layout.php';
    }

    protected function renderHome()
    {
        $this->render('home', ['title' => 'Главная']);
    }

    protected function renderProfile()
    {
        $userId = $_SESSION['user_id'];
        $user = $this->userModel->getById($userId);
        $trips = $this->tripModel->getByUser($userId);
        $this->render('profile', [
            'title' => 'Мой профиль',
            'user' => $user,
            'trips' => $trips
        ]);
    }

    protected function renderTripsIndex()
    {
        $trips = $this->tripModel->getAllWithUsers();
        $this->render('trips/index', [
            'title' => 'Лента путешествий',
            'trips' => $trips
        ]);
    }

    protected function renderTripShow($id)
    {
        $trip = $this->tripModel->getByIdWithUser($id);
        if (!$trip) {
            $this->render('404', ['title' => 'Не найдено']);
            return;
        }
        $this->render('trips/show', [
            'title' => $trip['title'],
            'trip' => $trip
        ]);
    }

    protected function renderTripEdit($id)
    {
        $trip = $this->tripModel->getById($id);
        if (!$trip || $trip['user_id'] != $_SESSION['user_id']) {
            header('Location: /trips');
            exit;
        }
        $this->render('trips/edit', [
            'title' => 'Редактировать путешествие',
            'trip' => $trip
        ]);
    }

    // --- Обработчики POST ---
    protected function handleLoginPost()
    {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        $user = $this->userModel->findByUsernameOrEmail($username);
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_role'] = $user['role'];
            header('Location: /');
        } else {
            $this->render('login', ['error' => 'Неверные данные']);
        }
    }

    protected function handleRegisterPost()
    {
        $username = $_POST['username'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if (empty($username) || empty($email) || empty($password)) {
            $error = 'Заполните все поля';
        } elseif ($password !== $confirm) {
            $error = 'Пароли не совпадают';
        } elseif ($this->userModel->findByUsernameOrEmail($username)) {
            $error = 'Имя пользователя уже занято';
        } elseif ($this->userModel->findByUsernameOrEmail($email)) {
            $error = 'Email уже зарегистрирован';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            if ($this->userModel->create($username, $email, $hash)) {
                $_SESSION['user_id'] = $this->pdo->lastInsertId();
                $_SESSION['user_role'] = 'user';
                header('Location: /');
                return;
            } else {
                $error = 'Ошибка регистрации';
            }
        }
        $this->render('register', ['error' => $error]);
    }

    protected function handleLogout()
    {
        session_destroy();
        header('Location: /');
    }

    protected function handleTripCreatePost()
    {
        // Загрузка изображения, валидация, сохранение
        $imagePath = $this->uploadImage($_FILES['image'] ?? null);
        $data = [
            'user_id' => $_SESSION['user_id'],
            'title' => $_POST['title'] ?? '',
            'description' => $_POST['description'] ?? '',
            'location' => $_POST['location'] ?? '',
            'cost' => $_POST['cost'] ?? 0,
            'rating_mobility' => $_POST['rating_mobility'] ?? 0,
            'rating_safety' => $_POST['rating_safety'] ?? 0,
            'rating_crowded' => $_POST['rating_crowded'] ?? 0,
            'image_path' => $imagePath
        ];
        if (empty($data['title'])) {
            $this->render('trips/create', ['error' => 'Введите название']);
            return;
        }
        $this->tripModel->create($data);
        header('Location: /trips');
    }

    protected function handleTripEditPost($id)
    {
        $trip = $this->tripModel->getById($id);
        if (!$trip || $trip['user_id'] != $_SESSION['user_id']) {
            header('Location: /trips');
            exit;
        }
        // Если загружено новое изображение, удаляем старое и загружаем новое
        $imagePath = $trip['image_path'];
        if (!empty($_FILES['image']['name'])) {
            // удаляем старый файл
            if ($imagePath && file_exists(UPLOAD_PATH . '/' . $imagePath)) {
                unlink(UPLOAD_PATH . '/' . $imagePath);
            }
            $imagePath = $this->uploadImage($_FILES['image']);
        }
        $data = [
            'title' => $_POST['title'] ?? $trip['title'],
            'description' => $_POST['description'] ?? $trip['description'],
            'location' => $_POST['location'] ?? $trip['location'],
            'cost' => $_POST['cost'] ?? $trip['cost'],
            'rating_mobility' => $_POST['rating_mobility'] ?? $trip['rating_mobility'],
            'rating_safety' => $_POST['rating_safety'] ?? $trip['rating_safety'],
            'rating_crowded' => $_POST['rating_crowded'] ?? $trip['rating_crowded'],
            'image_path' => $imagePath
        ];
        $this->tripModel->update($id, $data);
        header('Location: /trips/' . $id);
    }

    protected function handleTripDelete($id)
    {
        $trip = $this->tripModel->getById($id);
        if (!$trip || $trip['user_id'] != $_SESSION['user_id']) {
            header('Location: /trips');
            exit;
        }
        // Удаляем изображение
        if ($trip['image_path'] && file_exists(UPLOAD_PATH . '/' . $trip['image_path'])) {
            unlink(UPLOAD_PATH . '/' . $trip['image_path']);
        }
        $this->tripModel->delete($id);
        header('Location: /trips');
    }

    // Вспомогательный метод для загрузки изображения
    protected function uploadImage($file)
    {
        if (!$file || $file['error'] !== UPLOAD_ERR_OK) return null;
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array(strtolower($ext), $allowed)) return null;
        $filename = uniqid() . '.' . $ext;
        $destination = UPLOAD_PATH . '/' . $filename;
        if (move_uploaded_file($file['tmp_name'], $destination)) {
            return $filename;
        }
        return null;
    }
}