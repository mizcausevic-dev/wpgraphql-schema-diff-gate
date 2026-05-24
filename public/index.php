<?php

declare(strict_types=1);

use WpgraphqlSchemaDiffGate\Services\SchemaDiffGateService;

require __DIR__ . '/../src/Services/SchemaDiffGateService.php';
require __DIR__ . '/../src/Views/render.php';

$service = new SchemaDiffGateService();
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

if (str_starts_with($path, '/api/')) {
    header('Content-Type: application/json; charset=utf-8');

    $payload = match ($path) {
        '/api/dashboard/summary' => $service->summary(),
        '/api/schema-diffs' => $service->diffs(),
        '/api/impact-lane' => $service->impactLanes(),
        '/api/verification' => $service->verificationLanes(),
        '/api/sample' => $service->payload(),
        default => ['error' => 'Not found'],
    };

    if ($payload === ['error' => 'Not found']) {
        http_response_code(404);
    }

    echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    return;
}

$html = match ($path) {
    '/' => WpgraphqlSchemaDiffGate\Views\render_overview(),
    '/schema-diffs' => WpgraphqlSchemaDiffGate\Views\render_schema_diffs(),
    '/impact-lane' => WpgraphqlSchemaDiffGate\Views\render_impact_lane(),
    '/verification' => WpgraphqlSchemaDiffGate\Views\render_verification(),
    '/docs' => WpgraphqlSchemaDiffGate\Views\render_docs(),
    default => null,
};

if ($html === null) {
    http_response_code(404);
    echo 'Not found';
    return;
}

header('Content-Type: text/html; charset=utf-8');
echo $html;
