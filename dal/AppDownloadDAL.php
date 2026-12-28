<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/schema_guard.php';

class AppDownloadDAL
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
        if ($this->conn === null) {
            throw new Exception('Database connection failed.');
        }

        ezymart_schema_once('app_downloads_schema_v1', function () {
            $this->conn->exec("CREATE TABLE IF NOT EXISTS app_downloads (
                id INT AUTO_INCREMENT PRIMARY KEY,
                platform ENUM('android','ios') NOT NULL,
                title VARCHAR(180) NOT NULL,
                subtitle VARCHAR(255) NULL,
                version VARCHAR(40) NULL,
                file_path VARCHAR(500) NULL,
                original_name VARCHAR(255) NULL,
                file_size BIGINT NULL DEFAULT 0,
                store_url VARCHAR(500) NULL,
                status ENUM('active','inactive') DEFAULT 'active',
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                UNIQUE KEY uq_app_platform (platform)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            $this->seedDefaults();
        });
    }

    private function seedDefaults(): void
    {
        $count = (int)$this->conn->query('SELECT COUNT(*) FROM app_downloads')->fetchColumn();
        if ($count > 0) {
            return;
        }
        $stmt = $this->conn->prepare(
            "INSERT INTO app_downloads (platform, title, subtitle, version, status)
             VALUES (:platform, :title, :subtitle, :version, 'active')"
        );
        $stmt->execute([
            ':platform' => 'android',
            ':title' => 'BraveX Speakers — Android',
            ':subtitle' => 'Control and enjoy BraveX speakers from your Android phone.',
            ':version' => '1.0.0',
        ]);
        $stmt->execute([
            ':platform' => 'ios',
            ':title' => 'BraveX Speakers — iOS',
            ':subtitle' => 'Control and enjoy BraveX speakers from your iPhone or iPad.',
            ':version' => '1.0.0',
        ]);
    }

    public function getAll(): array
    {
        $stmt = $this->conn->query('SELECT * FROM app_downloads ORDER BY FIELD(platform, \'android\', \'ios\'), id ASC');
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function getActive(): array
    {
        $stmt = $this->conn->query(
            "SELECT * FROM app_downloads WHERE status = 'active' ORDER BY FIELD(platform, 'android', 'ios'), id ASC"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function getByPlatform(string $platform): ?array
    {
        $platform = strtolower(trim($platform));
        if (!in_array($platform, ['android', 'ios'], true)) {
            return null;
        }
        $stmt = $this->conn->prepare('SELECT * FROM app_downloads WHERE platform = :p LIMIT 1');
        $stmt->execute([':p' => $platform]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->conn->prepare('SELECT * FROM app_downloads WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function updateMeta(int $id, array $data): bool
    {
        $stmt = $this->conn->prepare(
            "UPDATE app_downloads SET
                title = :title,
                subtitle = :subtitle,
                version = :version,
                store_url = :store_url,
                status = :status
             WHERE id = :id"
        );
        return $stmt->execute([
            ':title' => trim((string)($data['title'] ?? '')),
            ':subtitle' => trim((string)($data['subtitle'] ?? '')),
            ':version' => trim((string)($data['version'] ?? '')),
            ':store_url' => trim((string)($data['store_url'] ?? '')),
            ':status' => (($data['status'] ?? 'active') === 'inactive') ? 'inactive' : 'active',
            ':id' => $id,
        ]);
    }

    public function updateFile(int $id, string $filePath, string $originalName, int $fileSize): bool
    {
        $stmt = $this->conn->prepare(
            "UPDATE app_downloads SET file_path = :path, original_name = :name, file_size = :size WHERE id = :id"
        );
        return $stmt->execute([
            ':path' => $filePath,
            ':name' => $originalName,
            ':size' => $fileSize,
            ':id' => $id,
        ]);
    }

    public function clearFile(int $id): bool
    {
        $row = $this->getById($id);
        if ($row && !empty($row['file_path'])) {
            $abs = dirname(__DIR__) . '/' . ltrim(str_replace('\\', '/', $row['file_path']), '/');
            if (is_file($abs)) {
                @unlink($abs);
            }
        }
        $stmt = $this->conn->prepare(
            "UPDATE app_downloads SET file_path = NULL, original_name = NULL, file_size = 0 WHERE id = :id"
        );
        return $stmt->execute([':id' => $id]);
    }

    public function toggleStatus(int $id): bool
    {
        $row = $this->getById($id);
        if (!$row) {
            return false;
        }
        $next = ($row['status'] ?? '') === 'active' ? 'inactive' : 'active';
        $stmt = $this->conn->prepare('UPDATE app_downloads SET status = :s WHERE id = :id');
        return $stmt->execute([':s' => $next, ':id' => $id]);
    }
}
