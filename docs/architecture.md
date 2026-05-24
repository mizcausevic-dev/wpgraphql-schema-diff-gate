# Architecture

`wpgraphql-schema-diff-gate` is a PHP starter that models how a headless WordPress team could review WPGraphQL schema drift before a release breaks consumers.

## Components

- `public/index.php`
  - route dispatcher for HTML surfaces and JSON APIs
- `src/Services/SchemaDiffGateService.php`
  - loads sample schema snapshots, diffs, impact lanes, and verification posture
- `src/Views/render.php`
  - renders the operator-facing control plane
- `plugin/wpgraphql-schema-diff-gate.php`
  - starter WordPress plugin export for schema-gate notices and manifest posture

## Route map

- `/`
  - release overview and lead recommendation
- `/schema-diffs`
  - diff-by-diff review of blocked, watch, and healthy schema changes
- `/impact-lane`
  - consumer-facing view of which surfaces fail and why
- `/verification`
  - release checks and gate posture
- `/docs`
  - architectural framing and implementation notes

## Why this matters

The failure usually shows up in the frontend, but the cause lives in schema change management. This repo makes schema drift visible before launch so teams can treat WPGraphQL as a governed interface, not just a convenient transport layer.
