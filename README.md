# deploy/khpalwali

This branch only deploys the **test site** of fidatech/khpalwali to **rohani.fida.af** (folder `~/rohani`) on the
fida.af cPanel account, using this repository's production SSH secrets. It holds no website code and never touches
fida.af itself or another subdomain. The site holds invented families only.

`deploy.env` says which commit of khpalwali to deploy. Every push to this branch runs the workflow:

- `MODE=preflight` only looks; nothing is changed.
- `MODE=deploy` runs `deploy/release.sh` of khpalwali.
- `MODE=check` opens the pages for every role and writes only the page codes.

The logs are public, so passwords appear there only sealed for the holder of a private key.
