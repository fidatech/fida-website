# deploy/sadeq-app

Builds the Android app in fidatech/sadeq (mobile/), signs it and puts it on
https://sadeq.fida.af/downloads/sadeq.apk, where the sign-in page offers it for download.

The signing key lives only on the server, in ~/keys/sadeq-app/ (made on the first run).
Every update must be signed with this same key, or phones refuse to install it over the old app:
keep a copy of that folder somewhere safe.

Edit app.env and push to build a new version. The version number is the run number of this workflow.
