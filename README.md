# deploy/sadeq

Puts a commit of fidatech/sadeq live on sadeq.fida.af. Only the files that changed between
SERVER_REF (what the server holds) and SADEQ_REF are copied, into ~/sadeq.fida.af only.
Every file it replaces is first saved in ~/backups/sadeq/<time>.tgz, with the list of new files,
so a deploy can be undone by extracting that archive and deleting the new files.
Edit deploy.env and push to run it.
