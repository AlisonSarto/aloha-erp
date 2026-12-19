---
name: PostgreSQL tests need the testing app environment
description: Pass APP_ENV=testing when Docker supplies .env to PostgreSQL tests, or Filament's form test helper will not fill state.
type: reference
modified: 2026-12-19
---

When running PHPUnit against the Compose PostgreSQL service from a container with `--env-file .env`, explicitly set `APP_ENV=testing`. Otherwise `.env` sets `APP_ENV=local`, which overrides PHPUnit's XML setting and makes Filament's test-only form helper a no-op.

**How to apply:** Add `-e APP_ENV=testing` to the Docker test command when also passing `--env-file .env`.
