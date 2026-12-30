<?php

declare(strict_types=1);

final class MenuRepository
{
    public const SORTS = [
        'recommended' => 'แนะนำ',
        'price-asc' => 'ราคา: ต่ำไปสูง',
        'price-desc' => 'ราคา: สูงไปต่ำ',
        'name' => 'ชื่อ: ก–ฮ',
    ];

    private const ORDER_BY = [
        'recommended' => 'm.sort_order, m.id',
        'price-asc' => 'm.price, m.sort_order',
        'price-desc' => 'm.price DESC, m.sort_order',
        'name' => 'm.name_th, m.id',
    ];

    public function __construct(private readonly PDO $pdo)
    {
    }

    /** @return list<array<string, mixed>> */
    public function categories(): array
    {
        return $this->pdo->query(
            'SELECT c.slug, c.name_th, c.image, COUNT(m.id) AS item_count
             FROM categories c LEFT JOIN menu_items m ON m.category_id = c.id
             GROUP BY c.id ORDER BY c.sort_order'
        )->fetchAll();
    }

    /** @return list<array<string, mixed>> Recommended dishes first, then popular ones until there are eight. */
    public function recommended(): array
    {
        return $this->pdo->query(
            'SELECT * FROM menu_items WHERE recommended_order IS NOT NULL OR popular_order IS NOT NULL
             ORDER BY recommended_order IS NULL, recommended_order, popular_order, id LIMIT 8'
        )->fetchAll();
    }

    /** @return list<array<string, mixed>> */
    public function search(string $keyword, ?string $category, string $sort): array
    {
        $where = [];
        $params = [];
        if ($category !== null) {
            $where[] = 'c.slug = ?';
            $params[] = $category;
        }
        if ($keyword !== '') {
            $where[] = '(m.name_th LIKE ? OR m.name_en LIKE ? OR c.name_th LIKE ?)';
            $like = '%' . addcslashes($keyword, '%_\\') . '%';
            array_push($params, $like, $like, $like);
        }

        $sql = 'SELECT m.* FROM menu_items m JOIN categories c ON c.id = m.category_id'
            . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
            . ' ORDER BY ' . (self::ORDER_BY[$sort] ?? self::ORDER_BY['recommended']);
        $statement = $this->pdo->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll();
    }

    /**
     * @param list<int> $ids
     * @return array<int, array<string, mixed>> Items by id. Ids that no longer exist are left out.
     */
    public function findMany(array $ids): array
    {
        if ($ids === []) {
            return [];
        }
        $statement = $this->pdo->prepare(
            'SELECT * FROM menu_items WHERE id IN (' . implode(',', array_fill(0, count($ids), '?')) . ')'
        );
        $statement->execute($ids);

        return array_column($statement->fetchAll(), null, 'id');
    }

    /**
     * Snacks, drinks and desserts to go with a meal, taking one from each category before a second one.
     *
     * @param list<int> $excludedIds
     * @return list<array<string, mixed>>
     */
    public function sides(array $excludedIds): array
    {
        $exclude = $excludedIds ? 'AND m.id NOT IN (' . implode(',', array_fill(0, count($excludedIds), '?')) . ')' : '';
        $statement = $this->pdo->prepare(
            "SELECT m.* FROM menu_items m JOIN categories c ON c.id = m.category_id
             WHERE c.slug IN ('snacks', 'drinks', 'dessert') AND m.is_available $exclude
             ORDER BY ROW_NUMBER() OVER (PARTITION BY c.id ORDER BY m.sort_order, m.id), c.sort_order
             LIMIT 4"
        );
        $statement->execute($excludedIds);

        return $statement->fetchAll();
    }

    /** @return array<string, mixed>|null The item with the slug and name of its category. */
    public function findBySlug(string $slug): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT m.*, c.slug AS category_slug, c.name_th AS category_name
             FROM menu_items m JOIN categories c ON c.id = m.category_id WHERE m.slug = ?'
        );
        $statement->execute([$slug]);

        return $statement->fetch() ?: null;
    }

    /** @return list<array<string, mixed>> Other available items, those of the same category first. */
    public function related(array $item): array
    {
        $statement = $this->pdo->prepare(
            'SELECT * FROM menu_items WHERE id <> ? AND is_available ORDER BY category_id = ? DESC, sort_order, id LIMIT 4'
        );
        $statement->execute([$item['id'], $item['category_id']]);

        return $statement->fetchAll();
    }

    /** @return array<string, mixed>|null */
    public function find(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT m.*, c.slug AS category_slug, c.name_th AS category_name
             FROM menu_items m JOIN categories c ON c.id = m.category_id WHERE m.id = ?'
        );
        $statement->execute([$id]);

        return $statement->fetch() ?: null;
    }

    /** @return list<array<string, mixed>> Categories with id for admin dropdowns. */
    public function allCategories(): array
    {
        return $this->pdo->query('SELECT id, slug, name_th FROM categories ORDER BY sort_order, id')->fetchAll();
    }

    /** @return list<array<string, mixed>> Menu items joined with category name for admin listing. */
    public function allForAdmin(?string $categorySlug = null, string $keyword = ''): array
    {
        $where = [];
        $params = [];
        if ($categorySlug !== null && $categorySlug !== '') {
            $where[] = 'c.slug = ?';
            $params[] = $categorySlug;
        }
        if ($keyword !== '') {
            $where[] = '(m.name_th LIKE ? OR m.name_en LIKE ? OR m.slug LIKE ?)';
            $like = '%' . addcslashes($keyword, '%_\\') . '%';
            array_push($params, $like, $like, $like);
        }
        $sql = 'SELECT m.*, c.name_th AS category_name, c.slug AS category_slug
                FROM menu_items m JOIN categories c ON c.id = m.category_id'
            . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
            . ' ORDER BY m.sort_order, m.id';
        $statement = $this->pdo->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll();
    }

    public function slugExists(string $slug, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT 1 FROM menu_items WHERE slug = ?' . ($ignoreId !== null ? ' AND id <> ?' : '');
        $statement = $this->pdo->prepare($sql);
        $statement->execute($ignoreId !== null ? [$slug, $ignoreId] : [$slug]);

        return $statement->fetchColumn() !== false;
    }

    /** @param array<string, mixed> $data */
    public function create(array $data): int
    {
        $this->pdo->prepare(
            'INSERT INTO menu_items (category_id, slug, name_th, name_en, description_th, price, image, is_available, sort_order, recommended_order, popular_order)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        )->execute([
            $data['category_id'],
            $data['slug'],
            $data['name_th'],
            $data['name_en'],
            $data['description_th'],
            $data['price'],
            $data['image'],
            $data['is_available'] ? 1 : 0,
            $data['sort_order'],
            $data['recommended_order'],
            $data['popular_order'],
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    /** @param array<string, mixed> $data */
    public function update(int $id, array $data): bool
    {
        $statement = $this->pdo->prepare(
            'UPDATE menu_items
             SET category_id = ?, slug = ?, name_th = ?, name_en = ?, description_th = ?, price = ?, image = ?, is_available = ?, sort_order = ?, recommended_order = ?, popular_order = ?
             WHERE id = ?'
        );
        $statement->execute([
            $data['category_id'],
            $data['slug'],
            $data['name_th'],
            $data['name_en'],
            $data['description_th'],
            $data['price'],
            $data['image'],
            $data['is_available'] ? 1 : 0,
            $data['sort_order'],
            $data['recommended_order'],
            $data['popular_order'],
            $id,
        ]);

        return $statement->rowCount() > 0 || $this->find($id) !== null;
    }

    /** Toggles availability and returns the new boolean state, or null when the item does not exist. */
    public function toggleAvailable(int $id): ?bool
    {
        $item = $this->find($id);
        if ($item === null) {
            return null;
        }
        $next = !(bool) $item['is_available'];
        $this->pdo->prepare('UPDATE menu_items SET is_available = ? WHERE id = ?')->execute([$next ? 1 : 0, $id]);

        return $next;
    }

    public function delete(int $id): bool
    {
        $statement = $this->pdo->prepare('DELETE FROM menu_items WHERE id = ?');
        $statement->execute([$id]);

        return $statement->rowCount() === 1;
    }
}
