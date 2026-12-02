<?php

declare(strict_types=1);

use App\Report\Enum\Warehouse;
use App\Report\StockReport;

require __DIR__ . '/../vendor/autoload.php';

$rows = StockReport::fromEnv()->rows();
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Остатки товаров</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 24px; }
        table { border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 6px 12px; text-align: left; }
        th { background: #f3f3f3; }
        .num { text-align: right; }
        .error { color: #c00; }
    </style>
</head>
<body>
<h1>Остатки товаров</h1>
<table>
    <tr>
        <th>Артикул</th>
        <th>Название</th>
        <?php foreach (Warehouse::cases() as $warehouse): ?>
            <th><?= $warehouse->value ?></th>
        <?php endforeach; ?>
    </tr>
    <?php foreach ($rows as $row): ?>
        <tr>
            <td><?= $row->sku ?></td>
            <?php if ($row->hasError()): ?>
                <td colspan="<?= count(Warehouse::cases()) + 1 ?>" class="error"><?= $row->error ?></td>
            <?php else: ?>
                <td><?= $row->name ?></td>
                <?php foreach (Warehouse::cases() as $warehouse): ?>
                    <td class="num"><?= $row->quantity($warehouse) ?></td>
                <?php endforeach; ?>
            <?php endif; ?>
        </tr>
    <?php endforeach; ?>
</table>
</body>
</html>
