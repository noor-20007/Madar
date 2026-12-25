# Madar (مدار)

**Madar** is a Laravel-based project management and progress-tracking platform built for teams that need a clear view of projects, execution, and daily progress in one place.

It provides an Arabic-first experience with full RTL support, plus English, Urdu, and Hindi translations.

## Overview

Madar helps teams plan projects, break work into structured items, record daily progress, follow up on issues, and review performance through dashboards and reports. It is designed for practical day-to-day project operations, from setup to delivery tracking.

## Features

### Dashboard & Analytics
- Main dashboard with key project KPIs (total/completed/active/pending/overdue projects, overall progress, team count).
- Filter dashboard data by status, project, employee, project type, work item, and date range.
- Visual charts for project status distribution, project progress, and planned vs. actual progress.
- Projects overview table with quick access to project details.
- Printable dashboard view.

### Project Management
- Create, edit, view, and delete projects.
- Draft projects and publish them when ready.
- Copy existing projects to speed up setup.
- Manage subprojects and update subproject weights (individually or in bulk).
- Project details page with progress tracking.
- Dedicated project dashboard and printable project dashboard.
- Gantt chart view with project timeline data.

### Work Structure & Templates
- Manage work items catalog (create, edit, delete, reorder, search).
- Organize work with categories, project types, and item statuses.
- Add and manage project items inside each project (quantities, status, updates).
- Project templates for reusable project structures.
- Create templates from a form or save an existing project as a template.
- Load template items/data when building projects.
- Reorder template items.

### Daily Progress Tracking
- Record daily progress entries per project/item.
- Edit and manage daily progress records.
- Track executed quantities and progress over time.
- Progress report view for reviewing execution.

### Issues & Follow-up
- Issue management module with list and Kanban board views.
- Issue statistics for quick follow-up.
- Create, edit, view, and delete issues.
- Issue comments (add/delete).
- Issue attachments (upload/download/delete).
- Update issue status (including Kanban status updates).

### Team, Clients & Access Control
- Clients management (CRUD).
- Employees management (CRUD).
- Employee permissions management.
- Role/permission-based access control using Spatie Laravel Permission.
- Authentication (login/logout) and password reset flow.

### Activity, Safety & Data Operations
- Activity logs with detailed views, user activity history, and subject activity history.
- Recycle bin for restoring or permanently deleting removed records.
- Backup module: export, import, download, and delete backups.
- Data export page for exporting system data (ZIP) and SQL dump.
- Project progress export.

### Localization & User Experience
- Arabic-first interface with RTL support.
- Multi-language support: Arabic, English, Urdu, and Hindi.
- Language switcher from the app interface.
- Light/Dark mode toggle.
- Responsive layout for desktop and mobile use.

## Tech Stack

- **Backend:** PHP 8.2, Laravel 12
- **Frontend:** Blade Templates, Bootstrap 5, JavaScript, jQuery, Sass
- **Build Tool:** Vite
- **Database:** MySQL (or any Laravel-supported database)
- **Charts & UI:** Chart.js, Font Awesome
- **Key Packages:**
  - `spatie/laravel-permission` — roles and permissions
  - `barryvdh/laravel-dompdf` — PDF generation
  - `rap2hpoutre/fast-excel` — Excel export
  - `laravel/ui` — auth scaffolding/utilities

## Getting Started

### Prerequisites

- PHP 8.2+
- Composer
- Node.js & npm
- MySQL (or another database supported by Laravel)

### Installation

```bash
git clone https://github.com/noor-20007/Madar.git
cd Madar
composer install
npm install
cp .env.example .env
```

Update your database credentials in `.env`, then run:

```bash
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

The application will be available at the local URL shown by Artisan (usually `http://127.0.0.1:8000`).

> **Note:** The seeder creates a default local administrator account. Review `database/seeders/UserSeeder.php` and change seeded credentials before using outside local development.

## Useful Commands

```bash
# Run the app (development)
php artisan serve

# Run frontend dev server
npm run dev

# Build frontend assets
npm run build

# Run tests
php artisan test
```

## Project Structure

```text
app/
├── Http/Controllers/      # Application controllers (projects, dashboard, reports, etc.)
├── Models/                # Eloquent models
├── Services/              # Business logic/services
└── Repositories/          # Data access/repository layer

resources/
├── views/                 # Blade views (dashboard, projects, issues, etc.)
├── lang/                  # Translations (ar, en, ur, hi)
└── js/css                 # Frontend source assets

routes/
└── web.php                # Web routes

database/
├── migrations/            # Database schema
└── seeders/               # Seed data
```

## Security Notes

- Do not commit `.env` or any real credentials.
- Change default seeded accounts/passwords before deploying.
- Configure mail, storage, and database settings for your production environment.

## License

This project is licensed under the MIT License.
