# Textile AI Intelligence

Phase 1 provides a bilingual Filament workspace, seven role accounts, module controls and an audit history. Authentication and authorization are real. All sample identities and factory data are fictional. Demo / Simulated identifies the sandbox. No inference, inspection scoring or production analytics are included yet. This project is not certified for production quality decisions without validation.

## Local demo

With Docker Compose installed, run from the repository root.

```sh
docker compose up -d --build
docker compose exec app sh setup.sh
```

Open [the role selector](http://localhost:8060/demo-login). No API key is required. Choose Super Admin, change a module in Module settings, then check Audit log and Workspace. Sign out and try Demo Viewer. Both administrative links should be absent and their URLs should return 403. Change language and units on Workspace.

Keep this sandbox local. One-click access includes Super Admin. For email login set DEMO_MODE=false and provide a private SEED_PASSWORD in .env before first seeding. Account addresses use the lowercase hyphenated role, e.g. qc-inspector@example.test. Existing passwords survive reseeding. Without a seed password each account gets a random password.

## Checks

```sh
docker compose exec app php vendor/bin/pest
docker compose exec app php vendor/bin/pint --test
docker compose exec app composer audit
```

See [plan](docs/PLAN.md), [decisions](docs/DECISIONS.md) and [progress](docs/PROGRESS.md). MIT licensed.
