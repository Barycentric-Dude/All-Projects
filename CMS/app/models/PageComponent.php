<?php
class PageComponent extends Model
{
    protected string $table = 'page_components';

    public function getByPageId(int $pageId): array
    {
        return $this->raw(
            "SELECT * FROM page_components WHERE page_id = ? ORDER BY sort_order ASC",
            [$pageId]
        );
    }

    public function getTree(int $pageId): array
    {
        $all = $this->getByPageId($pageId);

        $byParent = [];
        foreach ($all as $comp) {
            $pid = $comp['parent_id'] ?? 0;
            $byParent[$pid][] = $comp;
        }

        return $this->buildTree($byParent, 0);
    }

    private function buildTree(array &$byParent, int $parentId): array
    {
        $tree = [];
        if (!isset($byParent[$parentId])) return $tree;

        foreach ($byParent[$parentId] as $item) {
            $item['children'] = $this->buildTree($byParent, (int)$item['id']);
            $item['component_data'] = json_decode($item['component_data'] ?? '{}', true) ?: [];
            $item['settings'] = json_decode($item['settings'] ?? '{}', true) ?: [];
            $tree[] = $item;
        }

        return $tree;
    }

    public function saveComponents(int $pageId, array $components, ?int $parentId = null): void
    {
        $this->execute("DELETE FROM page_components WHERE page_id = ? AND parent_id " . ($parentId ? "= ?" : "IS NULL"), $parentId ? [$pageId, $parentId] : [$pageId]);

        foreach ($components as $order => $comp) {
            $compId = $this->create([
                'page_id' => $pageId,
                'parent_id' => $parentId,
                'component_type' => $comp['type'],
                'component_data' => json_encode($comp['data'] ?? []),
                'sort_order' => $order,
            ]);

            if (!empty($comp['children'])) {
                $this->saveComponents($pageId, $comp['children'], $compId);
            }
        }
    }

    public function countByType(int $pageId, string $type): int
    {
        $result = $this->rawSingle(
            "SELECT COUNT(*) as count FROM page_components WHERE page_id = ? AND component_type = ?",
            [$pageId, $type]
        );
        return (int)($result['count'] ?? 0);
    }
}
