<?php

class AuthController
{
    public function loginForm(): void
    {
        if (isset($_SESSION['user_id'])) redirect('/');
        render('login', ['title' => 'Вход — Мята']);
    }

    public function login(): void
    {
        $login    = trim($_POST['login'] ?? '');
        $password = $_POST['password'] ?? '';
        $errors   = [];

        if (!$login) $errors['login'] = 'Введите логин';
        if (!$password) $errors['password'] = 'Введите пароль';

        if (!$errors) {
            $user = Database::fetch('SELECT * FROM users WHERE login = ?', [$login]);
            if (!$user || !password_verify($password, $user['password'])) {
                $errors['general'] = 'Неверный логин или пароль';
            } else {
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_role'] = $user['role'];
                redirect($user['role'] === 'admin' ? '/admin/orders' : '/');
            }
        }

        render('login', ['title' => 'Вход — Мята', 'errors' => $errors, 'old' => ['login' => $login]]);
    }

    public function registerForm(): void
    {
        if (isset($_SESSION['user_id'])) redirect('/');
        render('register', ['title' => 'Регистрация — Мята']);
    }

    public function register(): void
    {
        $data = [
            'name'       => trim($_POST['name'] ?? ''),
            'surname'    => trim($_POST['surname'] ?? ''),
            'patronymic' => trim($_POST['patronymic'] ?? ''),
            'login'      => trim($_POST['login'] ?? ''),
            'email'      => trim($_POST['email'] ?? ''),
            'password'   => $_POST['password'] ?? '',
            'password_repeat' => $_POST['password_repeat'] ?? '',
            'rules'      => $_POST['rules'] ?? '',
        ];

        $errors = $this->validateRegister($data);

        if (isAjax()) {
            if ($errors) {
                json(['success' => false, 'errors' => $errors]);
            }
            $this->createUser($data);
            json(['success' => true, 'redirect' => '/login']);
        }

        if (!$errors) {
            $this->createUser($data);
            redirect('/login');
        }

        render('register', ['title' => 'Регистрация — Мята', 'errors' => $errors, 'old' => $data]);
    }

    private function validateRegister(array $d): array
    {
        $errors = [];
        $cyrPattern = '/^[а-яёА-ЯЁ\s\-]+$/u';

        if (!$d['name']) {
            $errors['name'] = 'Введите имя';
        } elseif (!preg_match($cyrPattern, $d['name'])) {
            $errors['name'] = 'Только кириллица, пробел и тире';
        }

        if (!$d['surname']) {
            $errors['surname'] = 'Введите фамилию';
        } elseif (!preg_match($cyrPattern, $d['surname'])) {
            $errors['surname'] = 'Только кириллица, пробел и тире';
        }

        if ($d['patronymic'] && !preg_match($cyrPattern, $d['patronymic'])) {
            $errors['patronymic'] = 'Только кириллица, пробел и тире';
        }

        if (!$d['login']) {
            $errors['login'] = 'Введите логин';
        } elseif (!preg_match('/^[a-zA-Z0-9\-]+$/', $d['login'])) {
            $errors['login'] = 'Только латиница, цифры и тире';
        } elseif (Database::fetchColumn('SELECT COUNT(*) FROM users WHERE login = ?', [$d['login']]) > 0) {
            $errors['login'] = 'Этот логин уже занят';
        }

        if (!$d['email']) {
            $errors['email'] = 'Введите email';
        } elseif (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Некорректный email';
        } elseif (Database::fetchColumn('SELECT COUNT(*) FROM users WHERE email = ?', [$d['email']]) > 0) {
            $errors['email'] = 'Этот email уже зарегистрирован';
        }

        if (!$d['password']) {
            $errors['password'] = 'Введите пароль';
        } elseif (mb_strlen($d['password']) < 6) {
            $errors['password'] = 'Минимум 6 символов';
        }

        if ($d['password'] !== $d['password_repeat']) {
            $errors['password_repeat'] = 'Пароли не совпадают';
        }

        if (!$d['rules']) {
            $errors['rules'] = 'Необходимо принять правила';
        }

        return $errors;
    }

    private function createUser(array $d): void
    {
        $hash = password_hash($d['password'], PASSWORD_BCRYPT);
        Database::query(
            'INSERT INTO users (name, surname, patronymic, login, email, password) VALUES (?, ?, ?, ?, ?, ?)',
            [
                $d['name'],
                $d['surname'],
                $d['patronymic'] ?: null,
                $d['login'],
                $d['email'],
                $hash,
            ]
        );
    }

    public function logout(): void
    {
        session_destroy();
        redirect('/');
    }
}
