# Group 6 — Student Internship Application System

A disposable web prototype for the Group 6 internship application scenario. The project follows the **Throwaway Prototyping Model**: build an interface quickly, gather feedback, refine the design, and keep the prototype separate from any production implementation.

## Assignment scope

The faculty needs a system for students to record internship applications and for administrators to review them.

| Requirement                                                                   | Prototype status                                                        |
| ----------------------------------------------------------------------------- | ----------------------------------------------------------------------- |
| FR1: Students and administrators register and log in                          | Implemented. Registration returns users to the login page.              |
| FR2: Students create an application with company, position, date, and remarks | Implemented. The form also records the state/location.                  |
| FR3: Students delete a pending application                                    | Implemented with a confirmation dialog.                                 |
| FR4: Students update a pending application                                    | Implemented.                                                            |
| FR5: Administrators approve or reject pending applications                    | Not implemented yet. The admin account currently has a basic dashboard. |

This repository contains the prototype, not the separate production application. Administrator self-registration is enabled for this coursework prototype and should be restricted before any real deployment.

## Technology

- PHP 8.3 or newer and Laravel 13
- Vue 3, TypeScript, Inertia, and Fortify
- Tailwind CSS
- SQLite for the default local setup; Laravel can also be configured to use MySQL through `.env`

## Run locally

Requirements: PHP 8.3+, Composer, Node.js, and npm.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File -Path database/database.sqlite -Force
php artisan migrate
npm install
```

Start the Laravel server and Vite in separate terminals:

```powershell
php artisan serve
```

```powershell
npm run dev
```

Open `http://127.0.0.1:8000`. To use MySQL, update the `DB_*` values in `.env` before running migrations. Never commit `.env` or the local SQLite database.

## Student workflow

1. Register as Student or Administrator.
2. Log in with the newly created account.
3. As a Student, create an internship application.
4. Edit or delete the application while it is Pending.

This is coursework software and is intended for prototyping and evaluation.
