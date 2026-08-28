# Give Back Festival App — Backend Handoff

For deploying on Eleven2 (cPanel shared hosting: PHP + MySQL).

## Setup steps
1. In cPanel → MySQL Databases: create a database (e.g. `givebackfest`) and a DB user with full privileges on it.
2. In cPanel → phpMyAdmin: run `schema.sql` then `seed-data.sql` against that database.
3. Upload `api.php` to your hosting (e.g. `public_html/api/index.php`).
4. Edit the `$config` array at the top of `api.php` with your real DB host/name/user/password (cPanel prefixes db/user names with your account name).
5. Point the frontend's data fetches at `https://yourdomain.com/api/index.php?resource=...` instead of the hardcoded JS arrays.

## Endpoints
- `GET  ?resource=contacts`
- `GET  ?resource=schedule`
- `GET  ?resource=vendors`
- `GET  ?resource=map_zones`
- `GET  ?resource=settings`
- `POST ?resource=vendors&action=checkin&id=<id>&checked_in=1|0`
- `POST ?resource=settings&action=set&key=<key>&value=<value>`

## Why MySQL over CSV
Multiple staff will check vendors in from their own phones simultaneously — a CSV file has no safe way to handle concurrent writes and will corrupt or overwrite data. MySQL handles concurrent updates safely and is included free with Eleven2 hosting.

## Next step for the frontend
The current prototype (`PhoneApp.dc.html`) holds all data as inline JS arrays. Wiring it to this API means replacing those arrays with `fetch('/api/index.php?resource=...')` calls on load, and calling the checkin endpoint from the vendor toggle handler. That's a development task best done by a developer or via a Claude Code handoff, since it needs a live PHP/MySQL environment to test against — this project's tools can't provision or run a real server.
