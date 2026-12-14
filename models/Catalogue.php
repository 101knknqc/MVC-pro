<?php
declare(strict_types=1);

require_once __DIR__ . '/Database.php';

final class Catalogue
{
    public function latest(int $limit = 12): array
    {
        $limit = max(1, min(48, $limit));
        $sql = Database::connection()->query(
            'SELECT id, title, slug, type, synopsis, poster, release_year, created_at
             FROM titles WHERE status = "published"
             ORDER BY created_at DESC LIMIT ' . $limit
        );
        return $sql->fetchAll();
    }

    public function findBySlug(string $slug): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT * FROM titles WHERE slug = :slug AND status = "published" LIMIT 1'
        );
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
