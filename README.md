# deploy/manufacturing-erp

This branch only deploys **fidatech/manufacturing-erp** to two subdomains of the fida.af cPanel account,
using this repository's production SSH secrets. It holds no website code and never touches fida.af itself.

| Site | Folder on the server | What it is |
|---|---|---|
| karkhana.fida.af | `~/karkhana` | the demo |
| kanozay.fida.af | `~/kanozay.fida.af` | Kanozay Foods, the client |

`deploy.env` says which commit of manufacturing-erp to deploy and how. Every push to this branch runs
`.github/workflows/deploy-manufacturing-erp.yml`:

- `MODE=preflight` only looks (folders, subdomains, databases, cron lines, PHP); nothing is changed.
- `MODE=deploy` deploys karkhana first, then kanozay only if karkhana worked, with
  `deploy/release.sh` of manufacturing-erp. It touches only `~/karkhana` and `~/kanozay.fida.af`, their subdomains,
  their databases, their own cron lines and their PHP version.
- `FRESH=karkhana|kanozay|both` drops that site's tables and builds it again (only while Kanozay is testing).

Pushes here run neither the website's CI nor its production deploy (those run on `main` and `feature/**`).
