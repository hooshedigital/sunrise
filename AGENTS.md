# AGENTS.md — Sunrise

**Project ID:** `sunrise`  
**Canonical repository:** `hooshedigital/sunrise`  
**Lifecycle:** legacy PHP project; purpose and runtime ownership require confirmation.

## First read
Read the central catalog, `README.md`, source tree and any project documentation. Inspect PHP version requirements and dependencies before proposing a change.

## Hold boundaries
- Repository root includes configuration and log-like files. Do not copy, print or publish their contents.
- Treat `config.php`, certificates, logs and deployment settings as potentially sensitive.
- Do not execute PHP scripts, alter certificates, connect to databases or deploy until purpose, owner, secrets and environment are reviewed.
- Never commit credentials, private keys, cookies, user data, logs, database files or backups.

## Development
Start with static inspection and PHP syntax checks in an isolated environment. Do not invent business purpose or claim a production state from file names.

## Completion receipt
Record project ID, source provenance, baseline/commit SHA, changed files, static checks/tests, security findings, deployment state and next owner decision.

## Organization-wide project navigation

For cross-project context, read the [HooshDigital Portfolio Catalog](https://github.com/hooshedigital/hoosh-project-catalog), especially its [machine-readable project registry](https://github.com/hooshedigital/hoosh-project-catalog/blob/main/catalog/projects.json) and [agent onboarding contract](https://github.com/hooshedigital/hoosh-project-catalog/blob/main/docs/AGENT_ONBOARDING.md). Use the exact project ID and repository mapping. This repository's local `AGENTS.md` remains authoritative for its specific technical and security boundaries.

