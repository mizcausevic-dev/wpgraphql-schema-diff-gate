<?php
/**
 * Plugin Name: WPGraphQL Schema Diff Gate
 * Description: Starter plugin export for capturing WPGraphQL schema snapshots and surfacing release-gate risk.
 * Version: 0.1.0
 * Author: Kinetic Gain
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

/**
 * @return array<string, mixed>
 */
function wpgraphql_schema_diff_gate_manifest(): array
{
    return [
        'snapshotVersion' => '2026.05.24-rc1',
        'blockedPaths' => [
            'RootQuery.pricingCta',
            'Article.answerCard.summary',
        ],
        'watchPaths' => [
            'RootQuery.caseStudies(first: Int)',
            'FaqItem.legacyAnswer',
        ],
        'releaseNote' => 'Block publish until fragment replay and persisted query regeneration both pass.',
    ];
}

add_action(
    'admin_notices',
    static function (): void {
        if (!current_user_can('manage_options')) {
            return;
        }

        $manifest = wpgraphql_schema_diff_gate_manifest();
        $blockedCount = count($manifest['blockedPaths']);

        printf(
            '<div class="notice notice-warning"><p><strong>WPGraphQL Schema Diff Gate:</strong> %d blocked schema paths still require release review.</p></div>',
            $blockedCount
        );
    }
);
