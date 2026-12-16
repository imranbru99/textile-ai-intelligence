# Phase 1 decisions

- PHP 8.4 is the tested runtime for this lockfile. Horizon runs under Linux. Native Windows validation skips the pcntl and posix platform requirements only.
- Local demos use fictional accounts with random passwords unless SEED_PASSWORD is provided before first seeding. The demo role identifier is separate from email. Disable DEMO_MODE outside a private sandbox. Public reset and restrictions belong to Phase 9.
- Only implemented pages appear in navigation. The workspace lists enabled module entitlements for each role. Later modules must check the module gate alongside their action permission and factory policy. Settings override configuration defaults. Settings and audit remain available to administrators if all modules are off.
- Global factory scope fails closed for guests. Explicit seeding bypasses it. Users are authentication identities. Factory ownership applies to operational data as it is introduced.
- Personal language and display units are editable even by viewers. The audit page displays the latest 100 login and module events. Horizon is restricted to administrators with demo mode off.
- Integration uses MySQL and Redis. Pest forces an isolated in-memory database even inside Compose. The local container starts Horizon alongside the development server. Production processes need separate supervision.
