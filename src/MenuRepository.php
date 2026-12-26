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

    /** @return list<array<string, mixed>> */
    public function recommended(): array
    {
        return $this->pdo->query(
            'SELECT * FROM menu_items WHERE recommended_order IS NOT NULL ORDER BY recommended_order LIMIT 4'
        )->fetchAll();
    }

    /** @return list<array<string, mixed>> The first item is the large feature. */
    public function popular(): array
    {
        return $this->pdo->query(
            'SELECT * FROM menu_items WHERE popular_order IS NOT NULL ORDER BY popular_order LIMIT 6'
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

    /** @return array<string, mixed>|null */
    public function find(int $id): ?array
    {
        $statement = $this->pdo->prepare('SELECT * FROM menu_items WHERE id = ?');
        $statement->execute([$id]);

        return $statement->fetch() ?: null;
    }
}
