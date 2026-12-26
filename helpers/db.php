<?php
// ============================================================
// Настройки подключения к БД
// ============================================================
const DB_HOST = 'localhost';
const DB_NAME = 'portal_edu';
const DB_USER = 'root';
const DB_PASS = '';

// ============================================================
// Класс подключения к БД
// ============================================================
class Database
{
    private static ?PDO $pdo = null;

    public static function get(): PDO
    {
        if (self::$pdo === null) {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            self::$pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        }
        return self::$pdo;
    }
}

// ============================================================
// Валидация
// ============================================================
class Validator
{
    public static function login(string $v): ?string
    {
        if (!preg_match('/^[A-Za-z0-9]{6,}$/', $v)) return 'Логин: латиница/цифры, минимум 6 символов';
        return null;
    }
    public static function password(string $v): ?string
    {
        if (mb_strlen($v) < 8) return 'Пароль: минимум 8 символов';
        return null;
    }
    public static function fio(string $v): ?string
    {
        if (!preg_match('/^[А-Яа-яЁё\s]+$/u', $v)) return 'ФИО: только кириллица и пробелы';
        return null;
    }
    public static function phone(string $v): ?string
    {
        if (!preg_match('/^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/', $v)) return 'Телефон: 8(XXX)XXX-XX-XX';
        return null;
    }
    public static function email(string $v): ?string
    {
        if (!filter_var($v, FILTER_VALIDATE_EMAIL)) return 'Некорректный email';
        return null;
    }
}

// ============================================================
// Пользователи
// ============================================================
class User
{
    public static function findByLogin(string $login): ?array
    {
        $st = Database::get()->prepare('SELECT * FROM users WHERE login = ?');
        $st->execute([$login]);
        return $st->fetch() ?: null;
    }

    public static function loginExists(string $login): bool
    {
        return self::findByLogin($login) !== null;
    }

    public static function register(array $d): int
    {
        $st = Database::get()->prepare(
            'INSERT INTO users (login, password, fio, phone, email, role_id)
             VALUES (?, ?, ?, ?, ?, 1)'
        );
        $st->execute([$d['login'], $d['password'], $d['fio'], $d['phone'], $d['email']]);
        return (int)Database::get()->lastInsertId();
    }

    public static function auth(string $login, string $password): ?array
    {
        $u = self::findByLogin($login);
        if ($u && $u['password'] === $password) return $u;
        return null;
    }

    public static function isAdmin(): bool
    {
        return isset($_SESSION['user']) && (int)$_SESSION['user']['role_id'] === 2;
    }

    public static function requireAuth(): void
    {
        if (empty($_SESSION['user'])) {
            header('Location: ./login.php');
            exit;
        }
    }

    public static function requireAdmin(): void
    {
        self::requireAuth();
        if (!self::isAdmin()) {
            header('Location: ./login.php');
            exit;
        }
    }
}

// ============================================================
// Заявки
// ============================================================
class Request
{
    public static function create(int $userId, int $courseId, string $date, int $paymentId): int
    {
        $st = Database::get()->prepare(
            'INSERT INTO requests (course_id, date_start, payment_id, status_id, user_id)
             VALUES (?, ?, ?, 1, ?)'
        );
        $st->execute([$courseId, $date, $paymentId, $userId]);
        return (int)Database::get()->lastInsertId();
    }

    public static function byUser(int $userId): array
    {
        $st = Database::get()->prepare(
            'SELECT r.*,
                    c.name_course,
                    p.name AS payment_name,
                    s.name_status,
                    rv.comment AS review_comment
             FROM requests r
             JOIN courses  c ON c.id_course  = r.course_id
             JOIN payments p ON p.id_payment = r.payment_id
             JOIN statuses s ON s.id_status  = r.status_id
             LEFT JOIN reviews rv ON rv.id_review = r.review_id
             WHERE r.user_id = ?
             ORDER BY r.id_request DESC'
        );
        $st->execute([$userId]);
        return $st->fetchAll();
    }

    public static function all(?string $statusFilter = null, int $limit = 10, int $offset = 0): array
    {
        $sql = 'SELECT r.*,
                       u.login, u.fio,
                       c.name_course,
                       p.name AS payment_name,
                       s.name_status,
                       rv.comment AS review_comment
                FROM requests r
                JOIN users    u ON u.id_user    = r.user_id
                JOIN courses  c ON c.id_course  = r.course_id
                JOIN payments p ON p.id_payment = r.payment_id
                JOIN statuses s ON s.id_status  = r.status_id
                LEFT JOIN reviews rv ON rv.id_review = r.review_id';
        $params = [];
        if ($statusFilter) {
            $sql .= ' WHERE r.status_id = ?';
            $params[] = $statusFilter;
        }
        $sql .= ' ORDER BY r.id_request DESC LIMIT ' . (int)$limit . ' OFFSET ' . (int)$offset;
        $st = Database::get()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    public static function countAll(?string $statusFilter = null): int
    {
        $sql = 'SELECT COUNT(*) FROM requests';
        $params = [];
        if ($statusFilter) { $sql .= ' WHERE status_id = ?'; $params[] = $statusFilter; }
        $st = Database::get()->prepare($sql);
        $st->execute($params);
        return (int)$st->fetchColumn();
    }

    public static function setStatus(int $id, int $statusId): void
    {
        $st = Database::get()->prepare('UPDATE requests SET status_id = ? WHERE id_request = ?');
        $st->execute([$statusId, $id]);
    }

    public static function addReview(int $requestId, string $comment): void
    {
        $pdo = Database::get();
        $st = $pdo->prepare('INSERT INTO reviews (comment) VALUES (?)');
        $st->execute([$comment]);
        $rid = (int)$pdo->lastInsertId();
        $pdo->prepare('UPDATE requests SET review_id = ? WHERE id_request = ?')
            ->execute([$rid, $requestId]);
    }

    public static function courses(): array
    {
        return Database::get()->query('SELECT * FROM courses ORDER BY id_course')->fetchAll();
    }

    public static function payments(): array
    {
        return Database::get()->query('SELECT * FROM payments ORDER BY id_payment')->fetchAll();
    }

    public static function statuses(): array
    {
        return Database::get()->query('SELECT * FROM statuses ORDER BY id_status')->fetchAll();
    }
}

// ============================================================
// Старт сессии
// ============================================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
