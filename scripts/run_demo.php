<?php

declare(strict_types=1);

require __DIR__ . '/../src/Services/SchemaDiffGateService.php';

use WpgraphqlSchemaDiffGate\Services\SchemaDiffGateService;

$service = new SchemaDiffGateService();
$diffs = $service->diffs();
$blocked = array_values(array_filter($diffs, static fn(array $diff): bool => $diff['status'] === 'blocked'));

echo json_encode(
    [
        'dashboard' => $service->summary(),
        'blockedDiffs' => array_map(
            static fn(array $diff): array => [
                'schemaPath' => $diff['schemaPath'],
                'changeType' => $diff['changeType'],
                'owner' => $diff['owner'],
            ],
            $blocked
        ),
        'atRiskConsumers' => array_values(
            array_filter(
                $service->impactLanes(),
                static fn(array $lane): bool => $lane['status'] !== 'healthy'
            )
        ),
    ],
    JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
) . PHP_EOL;
