<?php
// src/ContactRepository.php
// Repository responsible for data access related to `contacts`.
// Notes:
// - Uses prepared statements to avoid SQL injection.
// - For pagination we run a COUNT(*) query to compute total pages,
//   then a SELECT with LIMIT/OFFSET to fetch the current page.
declare(strict_types=1);

class ContactRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * List contacts with optional search and pagination.
     * Returns array: [items => [...], total => int, page => int, per_page => int, total_pages => int]
     */
    public function list(string $q = '', int $page = 1, int $perPage = 10): array
    {
        $q = trim($q);
        $page = max(1, $page);
        $perPage = max(1, min(100, $perPage));
        $offset = ($page - 1) * $perPage;

        $where = '';
        $params = [];
        if ($q !== '') {
            // Use separate placeholders for each column to avoid reusing the
            // same named parameter multiple times (can cause HY093 with native prepares).
            $where = 'WHERE name LIKE :q1 OR email LIKE :q2 OR phone LIKE :q3';
            $params[':q1'] = "%{$q}%";
            $params[':q2'] = "%{$q}%";
            $params[':q3'] = "%{$q}%";
        }

        // 1) Total count for pagination metadata
        $countSql = "SELECT COUNT(*) FROM contacts {$where}";
        $countStmt = $this->pdo->prepare($countSql);
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        // 2) Fetch page of results using prepared statement
        $limit = (int) $perPage;
        $offsetVal = (int) $offset;
        $sql = "SELECT id, name, email, phone, created_at FROM contacts {$where} ORDER BY id DESC LIMIT {$limit} OFFSET {$offsetVal}";
        $stmt = $this->pdo->prepare($sql);
        // execute with $params so search placeholders (if any) are bound correctly
        $stmt->execute($params);
        $items = $stmt->fetchAll();

        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => (int) max(1, ceil($total / $perPage)),
        ];
    }

    public function create(string $name, ?string $email, ?string $phone): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO contacts (name, email, phone) VALUES (:name, :email, :phone)');
        $stmt->execute([':name' => $name, ':email' => $email, ':phone' => $phone]);
        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, string $name, ?string $email, ?string $phone): bool
    {
        $stmt = $this->pdo->prepare('UPDATE contacts SET name = :name, email = :email, phone = :phone WHERE id = :id');
        $stmt->execute([':name' => $name, ':email' => $email, ':phone' => $phone, ':id' => $id]);
        return $stmt->rowCount() >= 0;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM contacts WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }
}
