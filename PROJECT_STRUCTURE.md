# Project Structure Overview

## Directory Structure

```
Portfolio/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Frontend/
│   │       │   ├── HomeController.php      # Homepage & About page
│   │       │   ├── ProjectController.php   # Project listing & details
│   │       │   └── ContactController.php   # Contact form handling
│   │       └── Admin/
│   │           ├── Auth/
│   │           │   └── LoginController.php # Admin authentication
│   │           ├── DashboardController.php # Admin dashboard
│   │           ├── ProjectController.php   # Project CRUD
│   │           ├── SkillController.php     # Skill CRUD
│   │           ├── ExperienceController.php # Experience CRUD
│   │           ├── EducationController.php  # Education CRUD
│   │           └── SettingController.php    # Portfolio settings
│   ├── Models/
│   │   ├── User.php          # Admin user model
│   │   ├── Project.php       # Portfolio projects
│   │   ├── Skill.php         # Skills/technologies
│   │   ├── Experience.php    # Work experience
│   │   ├── Education.php     # Education history
│   │   ├── Setting.php       # Site settings
│   │   └── Contact.php       # Contact messages
│   └── Providers/
│       └── AppServiceProvider.php
├── database/
│   ├── migrations/           # Database schema
│   └── seeders/
│       └── DatabaseSeeder.php # Sample data
├── resources/
│   └── views/
│       ├── frontend/         # Public-facing views
│       │   ├── home.blade.php
│       │   ├── about.blade.php
│       │   └── projects/
│       ├── admin/            # Admin panel views
│       │   ├── auth/
│       │   ├── dashboard.blade.php
│       │   ├── projects/
│       │   ├── skills/
│       │   ├── experiences/
│       │   ├── education/
│       │   └── settings/
│       ├── layouts/          # Layout templates
│       │   ├── frontend.blade.php
│       │   └── admin.blade.php
│       └── errors/           # Error pages
├── routes/
│   └── web.php               # All application routes
├── public/                   # Public web root
└── config/                   # Configuration files
```

## Key Features

### Frontend Module
- **Homepage**: Hero section, featured projects, skills showcase, experience timeline
- **Projects Page**: All projects with pagination
- **Project Detail**: Individual project view with related projects
- **About Page**: Complete profile with skills, experience, and education
- **Contact Form**: Visitor contact form

### Admin Module
- **Dashboard**: Statistics and recent activity
- **Projects Management**: Full CRUD for portfolio projects
- **Skills Management**: Add/edit skills with categories and proficiency
- **Experience Management**: Manage work experience entries
- **Education Management**: Manage education history
- **Settings**: Configure portfolio details (name, bio, contact info, social links)

## Database Tables

1. **users** - Admin users
2. **projects** - Portfolio projects
3. **skills** - Technical skills
4. **experiences** - Work experience
5. **education** - Education history
6. **settings** - Site configuration (key-value pairs)
7. **contacts** - Contact form submissions
8. **sessions** - User sessions
9. **password_reset_tokens** - Password reset tokens

## Routes

### Frontend Routes
- `GET /` - Homepage
- `GET /projects` - Projects listing
- `GET /projects/{slug}` - Project details
- `GET /about` - About page
- `POST /contact` - Submit contact form

### Admin Routes (prefix: `/admin`)
- `GET /admin/login` - Login page
- `POST /admin/login` - Login processing
- `POST /admin/logout` - Logout
- `GET /admin/dashboard` - Dashboard (protected)
- Resource routes for projects, skills, experiences, education
- `GET /admin/settings` - Settings page (protected)
- `PUT /admin/settings` - Update settings (protected)

## Technologies

- **Backend**: PHP 8.1+, Laravel 10
- **Database**: MySQL
- **Frontend**: Bootstrap 5, Bootstrap Icons
- **Authentication**: Laravel's built-in auth system

## Security Features

- Password hashing with bcrypt
- CSRF protection on all forms
- Authentication middleware for admin routes
- SQL injection protection via Eloquent ORM
- XSS protection with Blade templating

