<?php

declare(strict_types=1);

return [
    'snapshots' => [
        'baseline' => [
            'version' => '2026.05.17-prod',
            'types' => 73,
            'fields' => 486,
            'deprecated' => 12,
            'capturedAt' => '2026-05-17T03:10:00Z',
        ],
        'candidate' => [
            'version' => '2026.05.24-rc1',
            'types' => 76,
            'fields' => 492,
            'deprecated' => 19,
            'capturedAt' => '2026-05-24T04:42:00Z',
        ],
    ],
    'diffs' => [
        [
            'status' => 'blocked',
            'changeType' => 'field_removed',
            'schemaPath' => 'RootQuery.pricingCta',
            'before' => 'PricingCtaBlock',
            'after' => 'removed',
            'affectedConsumers' => ['marketing-site', 'pricing-page', 'ai-offer-brief'],
            'owner' => 'growth engineering',
            'releaseNote' => 'Pricing CTA fragment was deleted during package refactor and no alias bridge was shipped.',
        ],
        [
            'status' => 'blocked',
            'changeType' => 'nullability_tightened',
            'schemaPath' => 'Article.answerCard.summary',
            'before' => 'String',
            'after' => 'String!',
            'affectedConsumers' => ['answer-engine-landing', 'seo-brief-agent'],
            'owner' => 'content platform',
            'releaseNote' => 'Resolver now hard-fails on empty summary values and would break old content without backfill.',
        ],
        [
            'status' => 'watch',
            'changeType' => 'argument_renamed',
            'schemaPath' => 'RootQuery.caseStudies(limit: Int)',
            'before' => 'limit',
            'after' => 'first',
            'affectedConsumers' => ['case-study-index', 'sales-proof-widget'],
            'owner' => 'web platform',
            'releaseNote' => 'Safer long term, but persisted query manifests still reference the old argument name.',
        ],
        [
            'status' => 'watch',
            'changeType' => 'deprecation_added',
            'schemaPath' => 'FaqItem.legacyAnswer',
            'before' => 'active',
            'after' => '@deprecated(reason: "Use answerRichText")',
            'affectedConsumers' => ['faq-page', 'buyer-research-bot'],
            'owner' => 'editorial systems',
            'releaseNote' => 'Deprecated lane is acceptable if consumers are migrated in the next sprint.',
        ],
        [
            'status' => 'healthy',
            'changeType' => 'field_added',
            'schemaPath' => 'GrowthSprint.signalTags',
            'before' => 'missing',
            'after' => '[String!]',
            'affectedConsumers' => ['services-page', 'crm-enrichment'],
            'owner' => 'revops',
            'releaseNote' => 'Additive field only; no existing callers depend on it.',
        ],
    ],
    'impactLanes' => [
        [
            'consumer' => 'Marketing site fragments',
            'status' => 'critical',
            'surface' => '/services and /packages landing fragments',
            'risk' => 'Pricing CTA block removal breaks launch copy assembly and route hydration.',
            'requiredAction' => 'Restore alias bridge or patch the fragment map before merge.',
        ],
        [
            'consumer' => 'Answer-engine landing cards',
            'status' => 'watch',
            'surface' => 'AEO pages and excerpt builders',
            'risk' => 'Nullability change can fail render on older articles with empty summary content.',
            'requiredAction' => 'Backfill content and add resolver fallback before publish.',
        ],
        [
            'consumer' => 'Persisted sales queries',
            'status' => 'watch',
            'surface' => 'Case study widgets inside outbound proof pages',
            'risk' => 'Argument rename invalidates previously stored query signatures.',
            'requiredAction' => 'Regenerate persisted queries and rerun route smoke checks.',
        ],
        [
            'consumer' => 'Editorial queue',
            'status' => 'healthy',
            'surface' => 'CMS authoring and draft previews',
            'risk' => 'No authoring loss if deprecation notice is communicated clearly.',
            'requiredAction' => 'Post migration note in the editor release brief.',
        ],
    ],
    'verificationLanes' => [
        [
            'label' => 'Schema snapshot export',
            'status' => 'done',
            'detail' => 'Baseline and candidate introspection manifests both captured and stored.',
        ],
        [
            'label' => 'Frontend fragment replay',
            'status' => 'blocked',
            'detail' => 'Pricing CTA and answer-card fragments still fail against the candidate schema.',
        ],
        [
            'label' => 'Persisted query refresh',
            'status' => 'watch',
            'detail' => 'Case study query signatures need regeneration after the argument rename.',
        ],
        [
            'label' => 'Editorial migration note',
            'status' => 'done',
            'detail' => 'Deprecation notice prepared for FAQ and article editors.',
        ],
    ],
];
