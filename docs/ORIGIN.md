# Origin

Headless WordPress teams often have query-cost tooling, cache dashboards, and frontend tests, but they still miss the release where the schema itself drifts under active consumers.

A field disappears during a refactor. A nullable field becomes required. A renamed argument invalidates persisted queries. None of that looks dramatic in a pull request until pricing blocks, AEO cards, or editorial previews stop rendering correctly.

That is the problem this repo is meant to model. `wpgraphql-schema-diff-gate` treats schema change review as an operator surface, not a buried implementation detail. It shows what changed, who gets hurt, and what has to pass before the release is safe.
