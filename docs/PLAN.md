# Textile AI Intelligence

## Architecture
Laravel 13 serves Blade, Livewire 4 and Filament 5. Session authentication feeds Spatie roles and permissions. Each feature checks its configuration switch, persisted setting and policy at navigation and request time. Factory-owned records use a global scope and policy. Store SI, localize output for English and Bangla. MySQL 8 is authoritative. Redis backs cache and Horizon queues with bounded retries and recorded failures. Pest uses isolated SQLite for fast checks.

## ERD
Each arrow denotes one to many unless marked otherwise.
- factories → users ↔ roles ↔ permissions. Users → activity_log as actors. Global settings use unique keys.
- factories → departments → lines → machines. Factories → shifts, operators, buyers, fabric_types, yarn_lots. Buyers → orders and quality_standards. Orders and fabric_types → batches → rolls. Yarn lots ↔ batches.
- rolls → inspections → inspection_defects ← defect_types. Inspections → lab_tests and inference_runs → detections. Confirmed detections link to inspection defects. Batches → lot_decisions. Decisions and defects → capas.
- machines and shifts → production_logs, downtimes and utility_readings. Machines → alerts and tickets. Users → ai_interactions.
- Operational tables also reference factory directly. Index foreign keys and time filters, soft delete audited business records and expose public certificates via UUID.

## Layout
app/Modules/{Module}/{Models,Services,Actions,Jobs,Policies,Filament,Tests} owns domain code and tested formulas. Shared authentication lives in app/Models. config/modules.php defines availability. lang/{en,bn} holds translations. database contains migrations and fictional fixtures. resources holds Blade and styles. inference will contain optional FastAPI ONNX workers. DefectDetector and AssistantModel abstract demo and external drivers. Demo output must be identified and human reviewed.

## Phase gates
Run migrations and seeders, Pest and Pint, document decisions and progress, commit and pause for approval after each phase.

- [x] 1 Foundation — verify seven logins, menu isolation, settings and audit, localization, Docker and CI.
- [ ] 2 Master data — trace seeded yarn to roll through factory and buyer records.
- [ ] 3 Inspection — test scoring boundaries, lab tolerances, decisions, certificates and CAPA.
- [ ] 4 Vision — verify calibrated, human-reviewed detection without keys and optional model integration.
- [ ] 5 Analytics — reconcile seeded production, downtime, utilities and exports with dashboards.
- [ ] 6 Workflows — verify read-only tools, citations, budgets and approvals.
- [ ] 7 Website — test bilingual demos, documentation, accessibility and performance.
- [ ] 8 API — verify Sanctum scopes, idempotency, limits and OpenAPI.
- [ ] 9 Release — audit demo isolation, performance, backup, rollback and contributor documentation.

