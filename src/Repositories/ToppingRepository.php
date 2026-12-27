<?php

declare(strict_types=1);

/** Reads and writes toppings and quick-pick special requests stored in config/toppings.php. */
final class ToppingRepository
{
    public const MAX_PER_DISH = 10;

    private string $file;

    /** @var ?array{toppings: list<array<string, mixed>>, special_requests: array<string, list<string>>} */
    private ?array $data = null;

    public function __construct(?string $file = null)
    {
        $this->file = $file ?? dirname(__DIR__, 2) . '/config/toppings.php';
    }

    /** @return list<array{id: string, name_th: string, price: float, categories: list<string>, is_available: bool}> */
    public function all(?string $categorySlug = null, string $keyword = ''): array
    {
        $items = $this->load()['toppings'];
        $result = [];
        foreach ($items as $item) {
            if ($categorySlug !== null && $categorySlug !== '' && !in_array($categorySlug, $item['categories'], true)) {
                continue;
            }
            if ($keyword !== '' && mb_stripos($item['name_th'] . ' ' . $item['id'], $keyword) === false) {
                continue;
            }
            $result[] = $item;
        }

        return $result;
    }

    /** @return list<array{id: string, name_th: string, price: float, categories: list<string>, is_available: bool}> */
    public function availableForCategory(string $categorySlug): array
    {
        return array_values(array_filter(
            $this->load()['toppings'],
            static fn (array $item): bool => $item['is_available'] && in_array($categorySlug, $item['categories'], true)
        ));
    }

    /** @return list<string> Quick-pick special request labels for a category. */
    public function specialRequestsForCategory(string $categorySlug): array
    {
        $presets = $this->load()['special_requests'];

        return $presets[$categorySlug] ?? $presets['default'] ?? [];
    }

    /** @return array{id: string, name_th: string, price: float, categories: list<string>, is_available: bool}|null */
    public function find(string $id): ?array
    {
        foreach ($this->load()['toppings'] as $item) {
            if ($item['id'] === $id) {
                return $item;
            }
        }

        return null;
    }

    /**
     * Resolves topping IDs into valid toppings (optionally restricting to a category & availability).
     *
     * @param list<string> $ids
     * @return list<array{id: string, name_th: string, price: float, categories: list<string>, is_available: bool}>
     */
    public function resolve(array $ids, ?string $categorySlug = null, bool $onlyAvailable = false): array
    {
        $byId = array_column($this->load()['toppings'], null, 'id');
        $resolved = [];
        $seen = [];
        foreach ($ids as $id) {
            if (!is_string($id) || isset($seen[$id]) || !isset($byId[$id])) {
                continue;
            }
            $topping = $byId[$id];
            if ($onlyAvailable && !$topping['is_available']) {
                continue;
            }
            if ($categorySlug !== null && !in_array($categorySlug, $topping['categories'], true)) {
                continue;
            }
            $seen[$id] = true;
            $resolved[] = $topping;
            if (count($resolved) >= self::MAX_PER_DISH) {
                break;
            }
        }

        return $resolved;
    }

    /** Formats toppings + special request text into a concise string bounded to Cart::MAX_NOTE chars. */
    public static function formatNote(array $toppings, string $special): string
    {
        $parts = [];
        if ($toppings !== []) {
            $labels = array_map(
                static fn (array $t): string => $t['name_th'] . ($t['price'] > 0 ? ' (+' . baht($t['price']) . ')' : ''),
                $toppings
            );
            $parts[] = 'ท็อปปิ้ง: ' . implode(', ', $labels);
        }
        $special = trim($special);
        if ($special !== '') {
            $parts[] = $toppings !== [] ? 'พิเศษ: ' . $special : $special;
        }
        $combined = implode(' | ', $parts);

        return mb_strlen($combined) > Cart::MAX_NOTE ? mb_substr($combined, 0, Cart::MAX_NOTE - 1) . '…' : $combined;
    }

    public function idExists(string $id, ?string $ignoreId = null): bool
    {
        foreach ($this->load()['toppings'] as $item) {
            if ($item['id'] === $id && $item['id'] !== $ignoreId) {
                return true;
            }
        }

        return false;
    }

    /** @param array{id: string, name_th: string, price: float, categories: list<string>, is_available: bool} $topping */
    public function create(array $topping): void
    {
        $data = $this->load();
        $data['toppings'][] = $this->normalizeItem($topping);
        $this->save($data);
    }

    /** @param array{id: string, name_th: string, price: float, categories: list<string>, is_available: bool} $topping */
    public function update(string $originalId, array $topping): bool
    {
        $data = $this->load();
        foreach ($data['toppings'] as $index => $existing) {
            if ($existing['id'] === $originalId) {
                $data['toppings'][$index] = $this->normalizeItem($topping);
                $this->save($data);

                return true;
            }
        }

        return false;
    }

    public function toggleAvailable(string $id): ?bool
    {
        $data = $this->load();
        foreach ($data['toppings'] as $index => $existing) {
            if ($existing['id'] === $id) {
                $next = !$existing['is_available'];
                $data['toppings'][$index]['is_available'] = $next;
                $this->save($data);

                return $next;
            }
        }

        return null;
    }

    public function delete(string $id): bool
    {
        $data = $this->load();
        $before = count($data['toppings']);
        $data['toppings'] = array_values(array_filter(
            $data['toppings'],
            static fn (array $item): bool => $item['id'] !== $id
        ));
        if (count($data['toppings']) === $before) {
            return false;
        }
        $this->save($data);

        return true;
    }

    /** @return array{toppings: list<array{id: string, name_th: string, price: float, categories: list<string>, is_available: bool}>, special_requests: array<string, list<string>>} */
    private function load(): array
    {
        if ($this->data !== null) {
            return $this->data;
        }
        $raw = is_file($this->file) ? require $this->file : [];
        $toppings = array_map(fn (array $item): array => $this->normalizeItem($item), $raw['toppings'] ?? []);
        $this->data = [
            'toppings' => array_values($toppings),
            'special_requests' => $raw['special_requests'] ?? [],
        ];

        return $this->data;
    }

    /** @return array{id: string, name_th: string, price: float, categories: list<string>, is_available: bool} */
    private function normalizeItem(array $item): array
    {
        return [
            'id' => (string) $item['id'],
            'name_th' => (string) $item['name_th'],
            'price' => round((float) $item['price'], 2),
            'categories' => array_values(array_unique(array_map('strval', $item['categories'] ?? []))),
            'is_available' => (bool) ($item['is_available'] ?? true),
        ];
    }

    /** @param array{toppings: list<array<string, mixed>>, special_requests: array<string, list<string>>} $data */
    private function save(array $data): void
    {
        $content = "<?php\n\ndeclare(strict_types=1);\n\n/**\n * Toppings and quick-pick special requests per category slug.\n * Managed by /admin/toppings (writes back to this file).\n */\nreturn " . var_export($data, true) . ";\n";
        $temp = $this->file . '.tmp.' . bin2hex(random_bytes(4));
        if (file_put_contents($temp, $content, LOCK_EX) === false || !rename($temp, $this->file)) {
            @unlink($temp);
            throw new RuntimeException('Unable to save config/toppings.php');
        }
        if (function_exists('opcache_invalidate')) {
            @opcache_invalidate($this->file, true);
        }
        $this->data = $data;
    }
}
