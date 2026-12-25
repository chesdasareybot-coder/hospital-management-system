# MediCare HMS — Hospital Management System (Laravel)

Original implementation inspired by the module scope of the YouTube video
"Build a Hospital Management System in Laravel with Claude Code"
(https://www.youtube.com/watch?v=lAL3HF9IxL8). No code was copied from the video.

Dark-blue / red theme, Blade + Tailwind (CDN), SQLite locally (MySQL-ready).

## Modules (13)
Auth + roles, Dashboard, Patients, Doctors, Departments, Appointments
(double-booking conflict check in a transaction), Medical Records,
Prescriptions (+ items), Pharmacy, Billing (invoice items with price
snapshot in integer cents + payments), Laboratory, Inventory
(stock-movement ledger + adjust), Reports (incl. audit log).

Roles: admin, doctor, nurse, receptionist, pharmacist, lab, billing, patient.
Money is stored as integer cents. Patients and medical records use soft deletes.
Changes are written to an audit log. PHI is never put in URLs or logs.

## Demo accounts (password for all: `password`)
| Role | Email |
|---|---|
| Admin | admin@hospital.test |
| Doctor | doctor@hospital.test |
| Receptionist | receptionist@hospital.test |
| Nurse | nurse@hospital.test |
| Pharmacist | pharmacist@hospital.test |
| Lab | lab@hospital.test |
| Billing | billing@hospital.test |
| Patient | patient@hospital.test |

Seed data: 6 departments, 6 doctors, 12 patients, appointments,
medical records, prescriptions, medications, invoices, lab orders, inventory.

## Run locally
Requires PHP 8.3+ and Composer.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
# open http://127.0.0.1:8000  (login above)
php artisan test --filter=HospitalTest
```

On this machine PHP/Composer were installed as a static binary at
`~/workspace/tools/php-static/php` (+ `composer.phar`) because apt mirrors
were unreachable, e.g. `~/workspace/tools/php-static/php artisan serve`.

## Switch to MySQL (like the video)
In `.env` set:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hospital
DB_USERNAME=root
DB_PASSWORD=
```
Then `php artisan migrate:fresh --seed`.

## Limitations
- Single-item invoice/prescription creation form (data model supports many items).
- No patient self-service portal screens yet (patient role exists, blocked from staff modules).
- Tailwind via CDN (needs internet for styling); no Vite build required.
- Demo credentials must be changed before any real deployment. Not deployed publicly.

## Deploy (free demo)
- **Render (recommended):** New > Blueprint/Web Service from this repo — `render.yaml` + `Dockerfile` included, free plan, Docker. It runs `migrate:fresh --seed` on startup (ephemeral demo DB, resets on restart; free tier sleeps when idle).
- **Vercel:** `vercel.json` + `api/index.php` included (vercel-php runtime, seeded SQLite copied to /tmp). Set env: APP_ENV=production, APP_DEBUG=false, APP_KEY, DB_CONNECTION=sqlite, SESSION_DRIVER=file, CACHE_STORE=file, LOG_CHANNEL=stderr.
- Demo login: admin@hospital.test / password
