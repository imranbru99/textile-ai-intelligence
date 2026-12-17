<div align="center">

# Textile AI Intelligence

**An open-source workspace for textile teams, from yarn lot to finished roll**

[![License MIT](https://img.shields.io/badge/license-MIT-312e81)](LICENSE)
![Phase 1](https://img.shields.io/badge/Phase_1-Foundation-fbbf24)
![Languages](https://img.shields.io/badge/English-Bangla-312e81)
![Local demo](https://img.shields.io/badge/local_demo-no_API_key-166534)

[Run the demo](#quick-start) · [Tour the app](#product-tour) · [Estimate time savings](#time-savings) · [Explore the roadmap](#roadmap) · [Developer guide](#developer-guide)

</div>

![Textile AI Intelligence demo with seven factory roles and an English and Bangla language switch](docs/screenshots/roles.png)

A buyer flags a shade difference. Which other rolls came from the same dye batch? Did the night shift see the same problem? Who reviewed the evidence before shipment?

Textile AI Intelligence is being built to answer questions like these from linked inspection, production and decision records. The goal is to help mills spend less time reconstructing events from paper forms, photos and spreadsheets.

> **Available today · Phase 1 of 9**<br>
> Try seven factory roles, compare permissions, switch between English and বাংলা, configure module access and review the audit trail. The demo runs locally without an AI account. Inspection scoring, traceability, production dashboards and AI are planned. The screenshots below show the current application.

## Quick start

Install [Docker Desktop](https://www.docker.com/products/docker-desktop/) or Docker Engine with Compose. Clone or download this repository, open a terminal in its root and run the following commands.

```sh
docker compose up -d --build
docker compose exec app sh setup.sh
```

Open **[localhost:8060/demo-login](http://localhost:8060/demo-login)** on the same computer. The first build downloads PHP dependencies and container images. Setup creates the local environment file if absent, initializes the database and seeds the fictional **Indigo Shuttle Works** factory.

| Try this | What to look for |
| --- | --- |
| Choose **Super Admin** | Workspace, Module settings and Audit log appear in the sidebar. |
| Turn off **Quality** in Module settings | Return to Workspace. Quality disappears from the access list. |
| Open **Audit log** | Find the actor, UTC timestamp and changed setting. Turn Quality back on when finished. |
| Sign out and choose **Demo Viewer** | Administrative menus disappear. Opening [settings directly](http://localhost:8060/admin/settings) returns 403. |
| Select বাংলা and Imperial, then save | The workspace changes language and remembers the display preference. |

**Keep the demo private.** One-click login includes Super Admin. The supplied Compose configuration binds the web port to the local computer. Use fictional data only.

## Product tour

### See what each person can access

![Super Admin workspace showing Indigo Shuttle Works, access badges and personal language and unit preferences](docs/screenshots/workspace.png)

The workspace shows a user's assigned role, factory and enabled areas. A badge indicates an access entitlement. Operational screens will appear as their phases ship.

| Role | Intended responsibility | Example question for a pilot |
| --- | --- | --- |
| Super Admin | Configure access and inspect changes | Who disabled a module? |
| Factory Manager | Review reports and approve workflows | Which orders are at risk this shift? |
| QA Manager | Maintain buyer standards, review evidence and decide lots | Which batches need a hold? |
| QC Inspector | Record defects and submit visual evidence | Where on the roll did the defect occur? |
| Production Supervisor | Track output, targets and stoppages | Which machine lost the most minutes? |
| Maintenance Technician | Investigate machine tickets | Has this fault recurred after repair? |
| Demo Viewer | Explore read-only operational views | What can a visitor see without changing records? |

### Configure a pilot for one department

<table>
<tr>
<td width="74%" valign="top">

<img src="docs/screenshots/modules.png" alt="Administrator module settings with eight access switches">

**Module controls**<br>
Administrators can switch access areas on or off and review the latest 100 login and module-change events. A useful first exercise is to agree which roles should enter records, review evidence and approve decisions.

</td>
<td width="26%" valign="top">

<img src="docs/screenshots/bangla.png" alt="Mobile role selector in Bangla with seven role cards">

**বাংলা on mobile**

</td>
</tr>
</table>

## Time savings

**What would two fewer minutes of paperwork per roll mean?** At 60 rolls a day, that would free two staff-hours per day, or **52 hours over 26 working days**. The physical inspection still takes place.

The table models a future rollout of inspection, analytics and reporting. These are **illustrative assumptions**, with no measured customer savings or production benchmarks yet. Phase 1 does not automate these tasks.

| Separate administrative task | Daily volume | Assumed minutes before → after | Minutes saved per day |
| --- | ---: | ---: | ---: |
| Transcribe inspection notes and calculate roll scores | 60 rolls | 3 → 1 | 120 |
| Consolidate downtime entries across machines | 3 shifts | 20 → 8 | 36 |
| Assemble and review a daily management report | 1 report | 45 → 15 | 30 |
| **Total** | | | **186** |

At 26 working days, this example yields **80.6 staff-hours per month**, equivalent to about **10 eight-hour shifts** of capacity. That time could go toward checking recurring defects, following up on corrective actions or coaching inspectors. It becomes a cash saving only when actual costs fall.

### Build your own estimate

```text
Monthly hours released = daily task count × minutes saved per task × working days ÷ 60
Capacity value        = monthly hours released × fully loaded hourly labor cost
Net monthly benefit   = verified cost reductions − recurring operating costs
```

1. **Baseline one line.** Time a representative week across shifts. Record roll mix, staff time, corrections and exceptions.
2. **Repeat with the same work mix** when the relevant module is available. Include verification, data entry, rejected suggestions and rework.
3. **Count each minute once.** If report preparation already includes downtime consolidation, remove the overlapping time. Track one-time training, integration and equipment costs separately.
4. **Check quality alongside speed.** Compare missed defects, incorrect holds and complaints. A faster process that misses more defects needs another review.

## Business opportunities

These are pilot ideas for the planned modules. Each has a measurable outcome so a mill can decide whether to expand.

| Team or process | Opportunity | Measure before and after |
| --- | --- | --- |
| Spinning | Trace recurring neps or contamination to yarn lots | Minutes to identify affected batches |
| Knitting and weaving | Connect needle lines, broken ends or floats to machine history | Repeat defects per 100 rolls |
| Dyeing and finishing | Find sibling rolls when one lot shows shade variation | Time to isolate stock, first-time-right rate |
| Quality and merchandising | Apply buyer-specific limits and retrieve inspection evidence | Certificate preparation time, disputed releases |
| Production planning | Compare actual output with rated capacity and order targets | Schedule variance, late orders |
| Maintenance | Group recurring stoppages and verify repairs | Downtime minutes, repeat tickets |
| Utilities | Compare resource use across comparable batches | Water, steam and energy per kilogram |
| Training and research | Practice inspection decisions with annotated fictional samples | Reviewer agreement and training time |
| Software teams | Connect shop-floor devices and existing systems through the planned API | Duplicate entries and reconciliation errors |

## Roadmap

**Phase 1 is complete. Phases 2–9 are planned.** The sequence below shows how operational records will support analytics and human-reviewed AI.

```mermaid
flowchart LR
    A[Yarn lot] --> B[Fabric batch] --> C[QR roll]
    C --> D[Inspection]
    E[Optional AI suggestion] --> F[Human review] --> D
    D --> G[QA decision]
    G --> H[Release certificate]
    G --> I[Hold or reprocess] --> J[Corrective action] --> K[Verify]
    K --> D
```

### 1 · Foundation — available

- Session and email authentication, seven seeded accounts, permission checks, factory scope and policies.
- Configurable module access, persisted settings, activity history, English and Bangla labels, metric and imperial preferences.
- Docker Compose, MySQL, Redis, Horizon and continuous integration checks.

### 2 · Master data and traceability

- Factories, departments, lines, shifts, operators and machines covering spinning frames, circular knitting, looms, jet dyeing, stenters and compactors.
- Buyers, orders, fabric construction, composition, GSM, width, yarn lots, batches and QR-coded rolls.
- Bilingual defect library with severity, causes, corrective actions and sample images. Buyer-specific quality standards.
- Planned fictional dataset of 3 departments, 20 machines, 3 shifts, 4 buyers, 200 rolls, 90 days of production and 40 annotated images.

### 3 · Quality inspection and lot decisions

- Tablet inspection with QR scanning, meter position, photo evidence, offline-safe drafts, running scores and reasoned supervisor overrides.
- Configurable four-point scoring in square yards and square metres, hole rules, linear-yard caps and buyer thresholds.
- Lab tolerances for GSM, width, shrinkage, spirality, bowing, skew, colour fastness, pilling, bursting and tensile strength, plus CIEDE2000 and CMC 2:1 shade comparisons.
- Accept, reject, hold, reprocess or downgrade. PDF certificates with QR verification. Corrective and preventive actions (CAPA) with 5 Whys, fishbone categories, owners, deadlines and effectiveness checks.

### 4 · AI-assisted visual inspection

- Queue a sample or upload. Review boxes, defect classes, confidence and inference time. Confirm, reject, relabel or resize suggestions.
- Only confirmed defects contribute to scores. Physical length requires camera calibration or an inspector's measurement.
- **Demo / Simulated** will replay stored annotations for known samples. Unknown images without a model will be identified as unsupported.
- Optional ONNX inference through FastAPI, structured OpenAI and Gemini responses, class validation, synthetic texture generation and training guidance.
- Model version, precision, recall, confusion matrix and reviewer agreement when supported by evaluation data. No accuracy claim is available today.

### 5 · Production and analytics

- Hourly entry, CSV import, simulated production, downtime reasons, order progress and delay risk.
- Overall equipment effectiveness (OEE), loom and knitting efficiency, first-time-right, rework, rejection, defects per hundred units where applicable, throughput and utility intensity.
- Factory overview, Pareto analysis, defect trends, p-charts, machine heatmaps and shift comparisons. Filterable records and Excel/PDF exports.

### 6 · Factory workflows

- English and Bangla questions through permission-checked, read-only queries. Root-cause suggestions linked to defect references and machine history.
- Human-approved shift reports, rule-based alerts, maintenance suggestions, notifications and a timeline from detection to verification.
- Prompt and response logging, token budgets, cost tracking and rate limits. People retain approval authority.

### 7–9 · Public access, integration and release

| Phase | Planned deliverables |
| --- | --- |
| **7 · Public website** | Browser demos, four-point calculator, searchable defect library, analytics preview, workflow guides, architecture, documentation, FAQ, contact, certificate verification, accessibility and SEO. |
| **8 · API** | Sanctum-protected REST endpoints for rolls, inspections, defects, production and detection. Pagination, rate limits, idempotent device submissions and OpenAPI documentation. |
| **9 · Hardening** | Public sandbox reset, upload controls, metadata removal, outbound mail restrictions, permission reviews, large-dataset performance testing, backup, deployment and rollback guides. |

## Developer guide

| Layer | Current implementation |
| --- | --- |
| Application | PHP 8.4 in Docker, Laravel 13, Filament 5, Livewire 4, Blade |
| Data and background work | MySQL 8.4, Redis 7, Laravel Horizon |
| Access and audit | Spatie Laravel Permission and Activitylog |
| Verification | Pest, isolated SQLite, Laravel Pint, Composer audit, GitHub Actions with Semgrep |

### Find your way around

| Path | Purpose |
| --- | --- |
| [Foundation](app/Modules/Foundation) | Filament pages, factory and setting models |
| [Policies](app/Policies) | Factory and settings authorization |
| [Module defaults](config/modules.php) · [Roles](config/textile.php) | Availability, demo configuration and permissions |
| [Seeders](database/seeders) | Fictional factory and role accounts |
| [Language files](lang) · [Views](resources/views) | English and Bangla copy and interfaces |
| [Tests](tests) · [CI](.github/workflows/ci.yml) | Access, preferences, audit, translations and automated checks |
| [Architecture and ERD](docs/PLAN.md) · [Decisions](docs/DECISIONS.md) · [Progress](docs/PROGRESS.md) | Design, trade-offs and verification history |

### Configuration and login

Copy [.env.example](.env.example) to `.env` before setup if you want to change the initial defaults. Keep credentials out of Git.

| Setting | Behavior |
| --- | --- |
| `DEMO_MODE=true` | Enables the local role selector, including administrator access. |
| `DEMO_MODE=false` | Disables both demo login endpoints. Use [email login](http://localhost:8060/admin/login). |
| `SEED_PASSWORD` | Optional shared password for initial local accounts. If empty, each account receives a random password. Reseeding preserves existing passwords. |
| `APP_KEY` | Generated by setup for a fresh installation. Preserve it when keeping existing encrypted data. |

Email addresses follow the role name in lowercase with hyphens, for example `qc-inspector@example.test` and `factory-manager@example.test`. To test email authentication, set a private seed password **before first seeding**. Restart the app after environment changes.

### Verify the installation

```sh
docker compose ps
docker compose exec app php artisan horizon:status
docker compose exec app php vendor/bin/pest
docker compose exec app php vendor/bin/pint --test
docker compose exec app composer audit
```

Phase 1 verification recorded **13 passing tests and 199 assertions**. The test harness checks for in-memory SQLite and an isolated cache before database tests run. See [progress](docs/PROGRESS.md) for the scope of the checks.

### Troubleshooting

| Symptom | Check |
| --- | --- |
| Browser cannot connect | Confirm port 8060 is available. Run both setup commands and inspect `docker compose logs --tail=60 app mysql`. |
| Role selector returns 404 | Check `DEMO_MODE`. A disabled selector is expected with email-only login. |
| Email password fails after reseeding | The initial password is preserved. Changing `SEED_PASSWORD` does not reset existing users. |
| A module is missing | Check role permissions and the persisted module setting. Future features have no operational pages yet. |
| Horizon appears inactive | Check `docker compose ps` and `docker compose logs --tail=60 app redis`. |

Stop with `docker compose down`. Named volumes retain local data. Restart with `docker compose up -d`. Avoid removing volumes unless you intend to erase the local database.

## Contributing

Factory teams can contribute anonymized workflow examples, buyer-rule edge cases and Bangla terminology. Developers can propose a focused change against the [phase plan](docs/PLAN.md), include tests for permissions and boundary cases, and attach screenshots for interface changes. Keep formulas in tested services and simulated results clearly labeled. Do not submit private mill records, buyer files or unlicensed images.

## License and limitations

Released under the [MIT License](LICENSE). The demo uses fictional data. No hosted public trial, trained detector or production deployment is included in this release. **The application is not certified for production quality decisions.** Validate scoring, equipment calibration, buyer requirements, security and human approval procedures before operational use.

---

## 🤝 Let's Connect & Collaborate

I am open to **Senior Remote Full-Stack Roles**, **AI Platform Architecture Contracts**, and **Enterprise Technical Advisory**.

**Timezone:** UTC+6 (Dhaka / Rangpur, Bangladesh) — Flexible overlap with US, UK, and European business hours.

**Delivery Mode:** Async-ready, Slack, Discord, Jira, GitHub, and production-first accountability.

| Channel | Address / Handle | Quick Action |
| --- | --- | --- |
| 🌐 Primary Portfolio | imrandev.bd | [Visit Site ↗](https://imrandev.bd/) |
| 📦 Packagist Packages | packagist.org/packages/imrandevbd/ | [View Packages ↗](https://packagist.org/packages/imrandevbd/) |
| 💼 LinkedIn Profile | linkedin.com/in/imranbru99 | [Connect ↗](https://www.linkedin.com/in/imranbru99/) |
| 🐙 GitHub Profile | github.com/imranbru99 | [Follow ↗](https://github.com/imranbru99) |
| 💬 WhatsApp Direct | +880 1576-918420 | [Chat Now ↗](https://wa.me/8801576918420) |
| 📧 Direct Email | me@imrandev.bd | [Send Email ↗](mailto:me@imrandev.bd) |
| 🐦 X (Twitter) | @imrandev_bd | [Follow ↗](https://x.com/imrandev_bd) |
| 📺 YouTube Tech | @ImranDevBD | [Subscribe ↗](https://www.youtube.com/@ImranDevBD?sub_confirmation=1) |
