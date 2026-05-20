<?php
class Page extends Model
{
    protected string $table = 'pages';

    public function findBySlug(string $slug): ?array
    {
        return $this->findBy('slug', $slug);
    }

    public function getPublished(): array
    {
        return $this->where('status', 'published', 'created_at', 'DESC');
    }

    public function getByStatus(string $status): array
    {
        return $this->where('status', $status, 'created_at', 'DESC');
    }

    public function getAllWithAuthor(): array
    {
        return $this->raw(
            "SELECT p.*, u.username as author_name, u.first_name as author_first, u.last_name as author_last
             FROM pages p
             LEFT JOIN users u ON p.author_id = u.id
             ORDER BY p.updated_at DESC"
        );
    }

    public function search(string $query): array
    {
        return $this->raw(
            "SELECT p.*, u.username as author_name
             FROM pages p
             LEFT JOIN users u ON p.author_id = u.id
             WHERE p.title LIKE ? OR p.slug LIKE ?
             ORDER BY p.updated_at DESC
             LIMIT 50",
            ["%{$query}%", "%{$query}%"]
        );
    }

    public function generateSlug(string $title, ?int $excludeId = null): string
    {
        $slug = strtolower(trim(preg_replace('/[^a-z0-9-]+/', '-', $title), '-'));
        $baseSlug = $slug;
        $counter = 1;

        while (true) {
            $existing = $this->findBy('slug', $slug);
            if (!$existing || ($excludeId && $existing['id'] === $excludeId)) {
                break;
            }
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    public function getCountByStatus(): array
    {
        return $this->raw(
            "SELECT status, COUNT(*) as count FROM pages GROUP BY status"
        );
    }

    public function getRecentPages(int $limit = 5): array
    {
        return $this->raw(
            "SELECT p.*, u.username as author_name
             FROM pages p
             LEFT JOIN users u ON p.author_id = u.id
             ORDER BY p.updated_at DESC
             LIMIT ?",
            [$limit]
        );
    }
}
