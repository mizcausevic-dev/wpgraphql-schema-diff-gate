<?php

declare(strict_types=1);

namespace WpgraphqlSchemaDiffGate\Services;

final class SchemaDiffGateService
{
    /** @var array<string, mixed> */
    private array $payload;

    public function __construct()
    {
        /** @var array<string, mixed> $payload */
        $payload = require __DIR__ . '/../Data/sample_schema_gate.php';
        $this->payload = $payload;
    }

    /**
     * @return array<string, mixed>
     */
    public function summary(): array
    {
        $diffs = $this->diffs();
        $blocked = array_values(array_filter($diffs, static fn(array $diff): bool => $diff['status'] === 'blocked'));
        $watch = array_values(array_filter($diffs, static fn(array $diff): bool => $diff['status'] === 'watch'));
        $impacts = $this->impactLanes();
        $atRiskConsumers = array_values(array_filter($impacts, static fn(array $lane): bool => $lane['status'] !== 'healthy'));

        return [
            'changeCount' => count($diffs),
            'blockedCount' => count($blocked),
            'watchCount' => count($watch),
            'consumerCount' => count($impacts),
            'atRiskConsumerCount' => count($atRiskConsumers),
            'schemaPair' => sprintf(
                '%s -> %s',
                (string) $this->snapshots()['baseline']['version'],
                (string) $this->snapshots()['candidate']['version']
            ),
            'leadRecommendation' => 'Do not publish the candidate schema until the Pricing CTA contract and article answer-card fragments are updated for the removed and tightened fields.',
        ];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function snapshots(): array
    {
        /** @var array<string, array<string, mixed>> $snapshots */
        $snapshots = $this->payload['snapshots'];

        return $snapshots;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function diffs(): array
    {
        /** @var array<int, array<string, mixed>> $diffs */
        $diffs = $this->payload['diffs'];

        return $diffs;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function impactLanes(): array
    {
        /** @var array<int, array<string, mixed>> $lanes */
        $lanes = $this->payload['impactLanes'];

        return $lanes;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function verificationLanes(): array
    {
        /** @var array<int, array<string, mixed>> $lanes */
        $lanes = $this->payload['verificationLanes'];

        return $lanes;
    }

    /**
     * @return array<string, mixed>
     */
    public function payload(): array
    {
        return [
            'product' => 'WPGraphQL Schema Diff Gate',
            'purpose' => 'PHP control plane for reviewing WPGraphQL schema drift, breaking changes, and consumer impact before a headless release.',
            'routes' => [
                '/',
                '/schema-diffs',
                '/impact-lane',
                '/verification',
                '/docs',
            ],
            'priorities' => [
                'Catch breaking field removals before frontend routes or prompts ship against stale contracts',
                'Separate safe additive change from release-blocking schema drift',
                'Explain which consumers, routes, and operators are affected by the candidate schema',
                'Turn WPGraphQL change management into a visible operator review surface',
            ],
        ];
    }
}
