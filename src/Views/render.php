<?php

declare(strict_types=1);

namespace WpgraphqlSchemaDiffGate\Views;

use WpgraphqlSchemaDiffGate\Services\SchemaDiffGateService;

function status_class(string $status): string
{
    return match ($status) {
        'blocked', 'critical' => 'status is-blocked',
        'watch' => 'status is-watch',
        'healthy', 'done' => 'status is-healthy',
        default => 'status',
    };
}

function render_shell(string $active, string $title, string $eyebrow, string $hero, string $intro, string $content): string
{
    $service = new SchemaDiffGateService();
    $summary = $service->summary();
    $links = [
        '/' => 'Overview',
        '/schema-diffs' => 'Schema diffs',
        '/impact-lane' => 'Impact lane',
        '/verification' => 'Verification',
        '/docs' => 'Docs',
    ];

    $nav = '';
    foreach ($links as $href => $label) {
        $class = $href === $active ? 'nav-link is-active' : 'nav-link';
        $nav .= sprintf('<a class="%s" href="%s">%s</a>', $class, $href, htmlspecialchars($label, ENT_QUOTES));
    }

    $safeTitle = htmlspecialchars($title, ENT_QUOTES);
    $safeEyebrow = htmlspecialchars($eyebrow, ENT_QUOTES);
    $safeHero = htmlspecialchars($hero, ENT_QUOTES);
    $safeIntro = htmlspecialchars($intro, ENT_QUOTES);
    $leadRecommendation = htmlspecialchars((string) $summary['leadRecommendation'], ENT_QUOTES);
    $schemaPair = htmlspecialchars((string) $summary['schemaPair'], ENT_QUOTES);

    return <<<HTML
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{$safeTitle}</title>
    <style>
      :root {
        color-scheme: dark;
        --bg: #091121;
        --panel: rgba(12, 22, 40, 0.92);
        --panel-2: rgba(18, 31, 54, 0.9);
        --line: rgba(124, 167, 255, 0.14);
        --text: #f2f6ff;
        --muted: #93a3c3;
        --accent: #4ea6ff;
        --accent-2: #8d7dff;
        --good: #25d38f;
        --watch: #ffc247;
        --bad: #ff6f91;
        --shadow: 0 32px 80px rgba(0, 0, 0, 0.34);
      }

      * { box-sizing: border-box; }

      body {
        margin: 0;
        min-height: 100vh;
        font-family: "IBM Plex Sans", "Segoe UI", sans-serif;
        color: var(--text);
        background:
          radial-gradient(circle at top left, rgba(78, 166, 255, 0.15), transparent 18%),
          radial-gradient(circle at top right, rgba(141, 125, 255, 0.18), transparent 22%),
          linear-gradient(180deg, #08111d 0%, #0b1321 100%);
      }

      .page {
        width: min(1450px, calc(100% - 40px));
        margin: 28px auto 48px;
      }

      .topbar,
      .hero,
      .card {
        border: 1px solid var(--line);
        box-shadow: var(--shadow);
      }

      .topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 22px;
        padding: 18px 22px;
        border-radius: 28px;
        background: rgba(7, 13, 25, 0.92);
      }

      .brand {
        display: flex;
        align-items: center;
        gap: 16px;
        min-width: 0;
      }

      .brand-badge {
        width: 56px;
        height: 56px;
        border-radius: 18px;
        display: grid;
        place-items: center;
        background: linear-gradient(135deg, #0f62fe, #8d7dff);
        color: #fff;
        font-weight: 700;
      }

      .brand-title {
        margin: 0;
        font-size: 17px;
        font-weight: 700;
      }

      .brand-subtitle {
        margin-top: 5px;
        font-size: 12px;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: #8fc7ff;
        font-weight: 700;
      }

      .nav {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        justify-content: flex-end;
      }

      .nav-link {
        padding: 12px 18px;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.07);
        color: #d1ddfb;
        text-decoration: none;
        font-size: 12px;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        font-weight: 700;
        background: rgba(255, 255, 255, 0.02);
      }

      .nav-link.is-active {
        background: linear-gradient(135deg, #0f62fe, #6c87ff);
        border-color: transparent;
        color: #fff;
      }

      .hero {
        margin-top: 22px;
        padding: 38px;
        border-radius: 32px;
        background:
          linear-gradient(180deg, rgba(15, 27, 49, 0.94), rgba(11, 21, 38, 0.94)),
          radial-gradient(circle at top left, rgba(78, 166, 255, 0.16), transparent 35%);
      }

      .eyebrow {
        margin: 0 0 14px;
        font-size: 12px;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        color: var(--accent);
        font-weight: 700;
      }

      h1 {
        margin: 0;
        max-width: 1050px;
        font-family: "IBM Plex Serif", Georgia, serif;
        font-size: clamp(48px, 5vw, 76px);
        line-height: 0.96;
        letter-spacing: -0.04em;
      }

      .intro {
        margin: 18px 0 0;
        max-width: 920px;
        color: var(--muted);
        font-size: 18px;
        line-height: 1.55;
      }

      .lead {
        margin-top: 24px;
        padding: 18px 20px;
        border-radius: 22px;
        border: 1px solid rgba(255, 111, 145, 0.24);
        background: rgba(255, 111, 145, 0.08);
      }

      .lead-label {
        margin: 0 0 8px;
        font-size: 12px;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: #ffb6c6;
        font-weight: 700;
      }

      .lead-copy {
        margin: 0;
        font-size: 17px;
        line-height: 1.5;
        font-weight: 700;
      }

      .metrics {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
        margin-top: 24px;
      }

      .card {
        padding: 24px;
        border-radius: 28px;
        background: var(--panel);
      }

      .metric-label {
        margin: 0;
        color: var(--muted);
        font-size: 12px;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        font-weight: 700;
      }

      .metric-value {
        margin: 16px 0 8px;
        font-size: 50px;
        line-height: 0.94;
        font-weight: 700;
      }

      .metric-copy {
        margin: 0;
        color: var(--muted);
        line-height: 1.45;
      }

      .section-grid {
        display: grid;
        grid-template-columns: 1.2fr 0.88fr;
        gap: 18px;
        margin-top: 18px;
      }

      .section-title {
        margin: 0 0 14px;
        font-family: "IBM Plex Serif", Georgia, serif;
        font-size: 34px;
        line-height: 1.05;
        letter-spacing: -0.03em;
      }

      .section-copy {
        margin: 0 0 18px;
        color: var(--muted);
        line-height: 1.6;
      }

      .status-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
      }

      .status {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 11px;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        font-weight: 700;
        border: 1px solid transparent;
      }

      .is-healthy { color: #bbffe4; background: rgba(37, 211, 143, 0.12); border-color: rgba(37, 211, 143, 0.24); }
      .is-watch { color: #ffe8b2; background: rgba(255, 194, 71, 0.12); border-color: rgba(255, 194, 71, 0.24); }
      .is-blocked,
      .is-critical { color: #ffd0dc; background: rgba(255, 111, 145, 0.12); border-color: rgba(255, 111, 145, 0.24); }

      .list,
      .diff-list {
        display: grid;
        gap: 14px;
      }

      .item {
        padding: 18px;
        border-radius: 22px;
        border: 1px solid var(--line);
        background: var(--panel-2);
      }

      .item-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 10px;
      }

      .item-title {
        margin: 0;
        font-size: 18px;
        line-height: 1.3;
      }

      .item-meta,
      .mono {
        font-family: "IBM Plex Mono", "SFMono-Regular", monospace;
      }

      .item-meta {
        margin: 0;
        color: var(--accent);
        font-size: 12px;
        letter-spacing: 0.08em;
      }

      .item-copy {
        margin: 0;
        color: var(--muted);
        line-height: 1.55;
      }

      .pill-row {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 12px;
      }

      .pill {
        padding: 7px 10px;
        border-radius: 999px;
        border: 1px solid rgba(124, 167, 255, 0.16);
        color: #c7d8ff;
        background: rgba(124, 167, 255, 0.08);
        font-size: 12px;
      }

      .code-compare {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        margin-top: 14px;
      }

      .code-card {
        padding: 16px;
        border-radius: 20px;
        background: rgba(6, 12, 22, 0.76);
        border: 1px solid rgba(124, 167, 255, 0.12);
      }

      .code-label {
        margin: 0 0 8px;
        font-size: 11px;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: var(--muted);
        font-weight: 700;
      }

      .code-value {
        margin: 0;
        font-size: 16px;
        line-height: 1.5;
      }

      .docs-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
      }

      a.inline-link {
        color: #9cd3ff;
        text-decoration: none;
      }

      @media (max-width: 1120px) {
        .metrics,
        .section-grid,
        .docs-grid,
        .code-compare {
          grid-template-columns: 1fr;
        }
      }

      @media (max-width: 760px) {
        .page {
          width: min(100% - 20px, 100%);
          margin: 14px auto 32px;
        }

        .topbar,
        .hero,
        .card {
          border-radius: 24px;
        }

        .topbar {
          align-items: flex-start;
          flex-direction: column;
        }

        .metrics,
        .status-grid {
          grid-template-columns: 1fr;
        }

        h1 {
          font-size: 42px;
        }
      }
    </style>
  </head>
  <body>
    <div class="page">
      <header class="topbar">
        <div class="brand">
          <div class="brand-badge">WG</div>
          <div>
            <p class="brand-title">WPGraphQL Schema Diff Gate</p>
            <div class="brand-subtitle">WordPress + Headless Release Control Plane</div>
          </div>
        </div>
        <nav class="nav">{$nav}</nav>
      </header>

      <section class="hero">
        <p class="eyebrow">{$safeEyebrow}</p>
        <h1>{$safeHero}</h1>
        <p class="intro">{$safeIntro}</p>
        <div class="lead">
          <p class="lead-label">Lead recommendation</p>
          <p class="lead-copy">{$leadRecommendation}</p>
        </div>

        <div class="metrics">
          <article class="card">
            <p class="metric-label">Schema pair</p>
            <div class="metric-value mono">{$schemaPair}</div>
            <p class="metric-copy">Baseline and candidate schemas currently under review.</p>
          </article>
          <article class="card">
            <p class="metric-label">Blocked changes</p>
            <div class="metric-value">{$summary['blockedCount']}</div>
            <p class="metric-copy">Diffs that should stop release until a contract fix or bridge ships.</p>
          </article>
          <article class="card">
            <p class="metric-label">Watch changes</p>
            <div class="metric-value">{$summary['watchCount']}</div>
            <p class="metric-copy">Changes that are survivable if migration work lands on time.</p>
          </article>
          <article class="card">
            <p class="metric-label">At-risk consumers</p>
            <div class="metric-value">{$summary['atRiskConsumerCount']}</div>
            <p class="metric-copy">Frontend or operator surfaces with a live dependency on the drift.</p>
          </article>
        </div>
      </section>

      {$content}
    </div>
  </body>
</html>
HTML;
}

function render_overview(): string
{
    $service = new SchemaDiffGateService();
    $snapshots = $service->snapshots();
    $diffs = array_slice($service->diffs(), 0, 3);
    $verification = $service->verificationLanes();
    $safeTitle = 'WPGraphQL Schema Diff Gate';
    $content = '<section class="section-grid">';

    $content .= '<article class="card">';
    $content .= '<h2 class="section-title">Schema drift becomes a release decision, not a frontend surprise.</h2>';
    $content .= '<p class="section-copy">This operator view compares a stable production schema to a release candidate, then ties every breaking field shift back to a real consumer. It is built for headless WordPress teams that need safer launches across marketing, SEO, and editorial lanes.</p>';
    $content .= '<div class="status-grid">';

    foreach ($snapshots as $label => $snapshot) {
        $content .= '<div class="item">';
        $content .= '<div class="item-head">';
        $content .= '<div>';
        $content .= sprintf('<p class="item-meta">%s snapshot</p>', htmlspecialchars(ucfirst($label), ENT_QUOTES));
        $content .= sprintf('<h3 class="item-title mono">%s</h3>', htmlspecialchars((string) $snapshot['version'], ENT_QUOTES));
        $content .= '</div>';
        $content .= '<span class="status is-healthy">captured</span>';
        $content .= '</div>';
        $content .= sprintf(
            '<p class="item-copy">%d types, %d fields, %d deprecated. Captured at %s.</p>',
            (int) $snapshot['types'],
            (int) $snapshot['fields'],
            (int) $snapshot['deprecated'],
            htmlspecialchars((string) $snapshot['capturedAt'], ENT_QUOTES)
        );
        $content .= '</div>';
    }

    $content .= '</div>';
    $content .= '</article>';

    $content .= '<article class="card">';
    $content .= '<h2 class="section-title">Release pulse</h2>';
    $content .= '<div class="list">';
    foreach ($verification as $lane) {
        $content .= '<div class="item">';
        $content .= '<div class="item-head">';
        $content .= sprintf('<h3 class="item-title">%s</h3>', htmlspecialchars((string) $lane['label'], ENT_QUOTES));
        $content .= sprintf('<span class="%s">%s</span>', status_class((string) $lane['status']), htmlspecialchars((string) $lane['status'], ENT_QUOTES));
        $content .= '</div>';
        $content .= sprintf('<p class="item-copy">%s</p>', htmlspecialchars((string) $lane['detail'], ENT_QUOTES));
        $content .= '</div>';
    }
    $content .= '</div>';
    $content .= '</article>';
    $content .= '</section>';

    $content .= '<section class="card" style="margin-top:18px">';
    $content .= '<h2 class="section-title">Highest-risk diffs</h2>';
    $content .= '<div class="diff-list">';
    foreach ($diffs as $diff) {
        $content .= '<div class="item">';
        $content .= '<div class="item-head">';
        $content .= '<div>';
        $content .= sprintf('<p class="item-meta">%s</p>', htmlspecialchars((string) $diff['changeType'], ENT_QUOTES));
        $content .= sprintf('<h3 class="item-title mono">%s</h3>', htmlspecialchars((string) $diff['schemaPath'], ENT_QUOTES));
        $content .= '</div>';
        $content .= sprintf('<span class="%s">%s</span>', status_class((string) $diff['status']), htmlspecialchars((string) $diff['status'], ENT_QUOTES));
        $content .= '</div>';
        $content .= sprintf('<p class="item-copy">%s</p>', htmlspecialchars((string) $diff['releaseNote'], ENT_QUOTES));
        $content .= '<div class="code-compare">';
        $content .= sprintf('<div class="code-card"><p class="code-label">before</p><p class="code-value mono">%s</p></div>', htmlspecialchars((string) $diff['before'], ENT_QUOTES));
        $content .= sprintf('<div class="code-card"><p class="code-label">after</p><p class="code-value mono">%s</p></div>', htmlspecialchars((string) $diff['after'], ENT_QUOTES));
        $content .= '</div>';
        $content .= '<div class="pill-row">';
        foreach ($diff['affectedConsumers'] as $consumer) {
            $content .= sprintf('<span class="pill">%s</span>', htmlspecialchars((string) $consumer, ENT_QUOTES));
        }
        $content .= sprintf('<span class="pill">owner: %s</span>', htmlspecialchars((string) $diff['owner'], ENT_QUOTES));
        $content .= '</div>';
        $content .= '</div>';
    }
    $content .= '</div>';
    $content .= '</section>';

    return render_shell(
        '/',
        $safeTitle,
        'WPGraphQL change governance',
        'Catch schema drift before it ships into marketing, SEO, and headless release lanes.',
        'Schema review is where release trust starts. This surface turns WPGraphQL changes into a visible control plane for frontend consumers, editorial teams, and platform operators.',
        $content
    );
}

function render_schema_diffs(): string
{
    $service = new SchemaDiffGateService();
    $diffs = $service->diffs();
    $content = '<section class="card" style="margin-top:18px">';
    $content .= '<h2 class="section-title">Diff-by-diff review</h2>';
    $content .= '<p class="section-copy">Every change is classified by release posture so platform teams can separate additive evolution from actual consumer-breaking drift.</p>';
    $content .= '<div class="diff-list">';

    foreach ($diffs as $diff) {
        $content .= '<div class="item">';
        $content .= '<div class="item-head">';
        $content .= '<div>';
        $content .= sprintf('<p class="item-meta">%s</p>', htmlspecialchars((string) $diff['changeType'], ENT_QUOTES));
        $content .= sprintf('<h3 class="item-title mono">%s</h3>', htmlspecialchars((string) $diff['schemaPath'], ENT_QUOTES));
        $content .= '</div>';
        $content .= sprintf('<span class="%s">%s</span>', status_class((string) $diff['status']), htmlspecialchars((string) $diff['status'], ENT_QUOTES));
        $content .= '</div>';
        $content .= sprintf('<p class="item-copy">%s</p>', htmlspecialchars((string) $diff['releaseNote'], ENT_QUOTES));
        $content .= '<div class="code-compare">';
        $content .= sprintf('<div class="code-card"><p class="code-label">before</p><p class="code-value mono">%s</p></div>', htmlspecialchars((string) $diff['before'], ENT_QUOTES));
        $content .= sprintf('<div class="code-card"><p class="code-label">after</p><p class="code-value mono">%s</p></div>', htmlspecialchars((string) $diff['after'], ENT_QUOTES));
        $content .= '</div>';
        $content .= '<div class="pill-row">';
        foreach ($diff['affectedConsumers'] as $consumer) {
            $content .= sprintf('<span class="pill">%s</span>', htmlspecialchars((string) $consumer, ENT_QUOTES));
        }
        $content .= sprintf('<span class="pill">owner: %s</span>', htmlspecialchars((string) $diff['owner'], ENT_QUOTES));
        $content .= '</div>';
        $content .= '</div>';
    }

    $content .= '</div></section>';

    return render_shell(
        '/schema-diffs',
        'Schema diffs | WPGraphQL Schema Diff Gate',
        'Schema diff review',
        'Review the exact drift before a release candidate hits shared frontend contracts.',
        'Removed fields, tighter nullability, renamed arguments, and new deprecations all carry very different rollout implications. This lane makes those differences legible.',
        $content
    );
}

function render_impact_lane(): string
{
    $service = new SchemaDiffGateService();
    $lanes = $service->impactLanes();
    $content = '<section class="card" style="margin-top:18px">';
    $content .= '<h2 class="section-title">Consumer impact posture</h2>';
    $content .= '<p class="section-copy">Schema drift only matters insofar as it breaks somebody. This lane ties candidate changes back to the surfaces that actually depend on them.</p>';
    $content .= '<div class="list">';

    foreach ($lanes as $lane) {
        $content .= '<div class="item">';
        $content .= '<div class="item-head">';
        $content .= '<div>';
        $content .= sprintf('<p class="item-meta">%s</p>', htmlspecialchars((string) $lane['surface'], ENT_QUOTES));
        $content .= sprintf('<h3 class="item-title">%s</h3>', htmlspecialchars((string) $lane['consumer'], ENT_QUOTES));
        $content .= '</div>';
        $content .= sprintf('<span class="%s">%s</span>', status_class((string) $lane['status']), htmlspecialchars((string) $lane['status'], ENT_QUOTES));
        $content .= '</div>';
        $content .= sprintf('<p class="item-copy"><strong>Risk:</strong> %s</p>', htmlspecialchars((string) $lane['risk'], ENT_QUOTES));
        $content .= sprintf('<p class="item-copy" style="margin-top:10px"><strong>Required action:</strong> %s</p>', htmlspecialchars((string) $lane['requiredAction'], ENT_QUOTES));
        $content .= '</div>';
    }

    $content .= '</div></section>';

    return render_shell(
        '/impact-lane',
        'Impact lane | WPGraphQL Schema Diff Gate',
        'Consumer impact lane',
        'See which routes, fragments, and operators actually fail when the schema drifts.',
        'This is the commercial side of schema governance: marketing pages, answer-engine cards, persisted queries, and editorial operations all need different types of remediation.',
        $content
    );
}

function render_verification(): string
{
    $service = new SchemaDiffGateService();
    $verification = $service->verificationLanes();
    $payload = $service->payload();
    $content = '<section class="section-grid">';
    $content .= '<article class="card">';
    $content .= '<h2 class="section-title">Release gate checklist</h2>';
    $content .= '<div class="list">';
    foreach ($verification as $lane) {
        $content .= '<div class="item">';
        $content .= '<div class="item-head">';
        $content .= sprintf('<h3 class="item-title">%s</h3>', htmlspecialchars((string) $lane['label'], ENT_QUOTES));
        $content .= sprintf('<span class="%s">%s</span>', status_class((string) $lane['status']), htmlspecialchars((string) $lane['status'], ENT_QUOTES));
        $content .= '</div>';
        $content .= sprintf('<p class="item-copy">%s</p>', htmlspecialchars((string) $lane['detail'], ENT_QUOTES));
        $content .= '</div>';
    }
    $content .= '</div></article>';

    $content .= '<article class="card">';
    $content .= '<h2 class="section-title">Control priorities</h2>';
    $content .= '<p class="section-copy">These are the operating promises the repo is designed to prove.</p>';
    $content .= '<div class="list">';
    foreach ($payload['priorities'] as $priority) {
        $content .= '<div class="item">';
        $content .= sprintf('<p class="item-copy">%s</p>', htmlspecialchars((string) $priority, ENT_QUOTES));
        $content .= '</div>';
    }
    $content .= '</div></article>';
    $content .= '</section>';

    return render_shell(
        '/verification',
        'Verification | WPGraphQL Schema Diff Gate',
        'Verification gate',
        'Schema releases should pass a visible checklist before they reach production consumers.',
        'The point is not just to diff the schema. It is to decide whether the candidate can ship safely, what still blocks it, and who owns the fix.',
        $content
    );
}

function render_docs(): string
{
    $content = '<section class="docs-grid" style="margin-top:18px">';
    $content .= '<article class="card">';
    $content .= '<h2 class="section-title">Architecture notes</h2>';
    $content .= '<p class="section-copy">The control plane keeps the PHP + WordPress lane consistent with the rest of the portfolio: server-rendered surfaces, sample operator data, plugin-side export posture, and readable release gates.</p>';
    $content .= '<p class="item-copy">Companion file: <span class="mono">docs/architecture.md</span>.</p>';
    $content .= '</article>';

    $content .= '<article class="card">';
    $content .= '<h2 class="section-title">Origin and framing</h2>';
    $content .= '<p class="section-copy">This repo exists because schema drift is often invisible until the failure shows up downstream in the frontend, SEO surfaces, or operator dashboards.</p>';
    $content .= '<p class="item-copy">Companion file: <span class="mono">docs/ORIGIN.md</span>.</p>';
    $content .= '</article>';
    $content .= '</section>';

    return render_shell(
        '/docs',
        'Docs | WPGraphQL Schema Diff Gate',
        'Implementation docs',
        'Document the interface, then govern the release.',
        'The docs route keeps the story tight: why the repo exists, how the control plane is shaped, and where the plugin-side release posture fits.',
        $content
    );
}
