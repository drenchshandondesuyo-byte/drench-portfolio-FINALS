# Drench Desuyo — Personal Portfolio

A personal portfolio website with an integrated admin dashboard, developed as a final project for IT 110 at Caraga State University.

## About the Project

This project showcases my background, technical skills, and development projects through a responsive personal portfolio. It also includes a protected admin dashboard where the portfolio owner can manage project entries.

## Features

### Public Portfolio
- Personal introduction and profile
- About section
- Technical skills showcase
- Dynamic projects section connected to the database
- Contact information
- Responsive layout for desktop and mobile devices
- Dark interface with cyan accents

### Admin Dashboard
- Secure owner login
- Dashboard overview and project statistics
- Add new projects
- Edit existing projects
- Delete projects
- View saved projects
- Changes automatically appear on the public portfolio

### Security and Validation
- Authentication-protected management pages
- Owner-only access authorization
- Server-side validation using Laravel Form Requests
- Required project title and description
- URL validation for project links

## Technologies Used

- **Backend:** Laravel 13, PHP
- **Frontend:** Vue.js, TypeScript, Inertia.js
- **Styling:** Tailwind CSS
- **Forms:** FormKit
- **Database:** SQLite
- **Authentication:** Laravel Starter Kit
- **Version Control:** Git and GitHub

## Installation and Setup

### Requirements

- PHP and Composer
- Node.js and npm
- Git

### 1. Clone the repository

```bash
git clone https://github.com/drenchshandondesuyo-byte/drench-portfolio-FINALS.git
cd drench-portfolio-FINALS
```

### 2. Install dependencies

```bash
composer install
npm install
```

### 3. Configure the environment

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure the database

This project uses SQLite.

Create the database file if it does not exist:

```bash
touch database/database.sqlite
```

Make sure your `.env` contains:

```env
DB_CONNECTION=sqlite
```

### 5. Run migrations

```bash
php artisan migrate
```

### 6. Build frontend assets

```bash
npm run build
```

### 7. Start the development server

```bash
composer run dev
```

Open the local URL displayed in your terminal.

## Project Structure

```text
app/
  Http/Controllers/
  Http/Requests/
  Models/

database/
  migrations/

resources/
  js/
    components/
    pages/

routes/
  web.php
```

## Testing and Verification

The following functions were manually checked during development:

| Test | Result |
|---|---|
| Public portfolio loads | Passed |
| Admin login | Passed |
| Add project | Passed |
| View saved projects | Passed |
| Edit project | Passed |
| Delete project | Passed |
| Project persistence after refresh | Passed |
| Public portfolio updates after project changes | Passed |
| Required-field validation | Passed |
| Unauthenticated access restriction | Passed |
| Non-owner access restriction | Passed |
| Mobile responsiveness | Passed |
| Desktop responsiveness | Passed |

## Developer

**Drench Shandon U. Desuyo**

Information Systems Student  
Caraga State University  
Butuan City, Philippines

---

*Developed as an IT 110 Final Project.*
## Screenshots

### Desktop — Public Portfolio

![Homepage](screenshots/01-homepage-hero.png)

![About Section](screenshots/02-about.png)

![Skills Section](screenshots/03-skills.png)

![Projects Section](screenshots/04-projects.png)

![Contact Section](screenshots/05-contact.png)

### Admin Dashboard

![Admin Dashboard](screenshots/06-admin-dashboard.png)

![Manage Projects](screenshots/07-manage-projects.png)

### Mobile Responsiveness

![Mobile Homepage](screenshots/08-mobile-homepage.png)

![Mobile Navigation](screenshots/09-mobile-navigation.webp)

![Mobile Admin Dashboard](screenshots/10-mobile-dashboard.webp)

![Mobile Manage Projects](screenshots/11-mobile-manage-projects.webp)
