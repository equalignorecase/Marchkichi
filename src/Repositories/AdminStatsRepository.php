<?php

declare(strict_types=1);

/** Aggregated metrics for the admin dashboard. */
final class AdminStatsRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    /**
     * @return array{
     *   today_sales: float,
     *   today_orders: int,
     *   total_sales: float,
     *   total_orders: int,
     *   counts: array{pending: int, active: int, delivered: int, cancelled: int},
     *   recent_orders: list<array<string, mixed>>,
     *   top_dishes: list<array{name_th: string, quantity: int, revenue: float}>,
     *   sold_out: list<array<string, mixed>>
     * }
     */
    public function dashboard(OrderRepository $orderRepo): array
    {
        $allOrders = $orderRepo->allForAdmin(null, '', 500);
        $tz = new DateTimeZone('Asia/Bangkok');
        $todayStart = (new DateTimeImmutable('today', $tz))->getTimestamp();

        $todaySales = 0.0;
        $todayOrders = 0;
        $totalSales = 0.0;
        $counts = ['pending' => 0, 'active' => 0, 'delivered' => 0, 'cancelled' => 0];

        foreach ($allOrders as $order) {
            $state = $order['state'];
            if ($state === 'cancelled') {
                $counts['cancelled']++;
                continue;
            }
            if (in_array($state, ['unpaid', 'failed', 'expired', 'checking'], true)) {
                $counts['pending']++;
            } elseif ($state === 'active') {
                $counts['active']++;
            } elseif ($state === 'delivered') {
                $counts['delivered']++;
            }

            if (in_array($state, ['active', 'delivered'], true)) {
                $totalSales += (float) $order['total'];
                if ($order['placed'] >= $todayStart) {
                    $todaySales += (float) $order['total'];
                    $todayOrders++;
                }
            }
        }

        $topDishes = array_map(
            static fn (array $row): array => [
                'name_th' => (string) $row['name_th'],
                'quantity' => (int) $row['total_qty'],
                'revenue' => round((float) $row['total_revenue'], 2),
            ],
            $this->pdo->query(
                'SELECT oi.name_th, SUM(oi.quantity) AS total_qty, SUM(oi.unit_price * oi.quantity) AS total_revenue
                 FROM order_items oi
                 JOIN orders o ON o.id = oi.order_id
                 WHERE o.cancelled_at IS NULL AND o.confirmed_at IS NOT NULL
                 GROUP BY oi.name_th
                 ORDER BY total_qty DESC, total_revenue DESC
                 LIMIT 5'
            )->fetchAll()
        );

        $soldOut = $this->pdo->query(
            'SELECT m.id, m.name_th, m.price, c.name_th AS category_name
             FROM menu_items m JOIN categories c ON c.id = m.category_id
             WHERE NOT m.is_available
             ORDER BY m.sort_order, m.id'
        )->fetchAll();

        return [
            'today_sales' => round($todaySales, 2),
            'today_orders' => $todayOrders,
            'total_sales' => round($totalSales, 2),
            'total_orders' => count($allOrders),
            'counts' => $counts,
            'recent_orders' => array_slice($allOrders, 0, 8),
            'top_dishes' => $topDishes,
            'sold_out' => $soldOut,
        ];
    }
}
