# Laravel Backend + React JSX starter from your ERD

This repository now contains starter code that maps your ERD to a Laravel API and a React JSX frontend integration.

## Backend (Laravel)

### Included
- Migrations for: `Role`, `School`, `Department`, `Profession`, `User`, `NewsType`, `News`
- `RoleSeeder` with:
  - `Admin`
  - `Teacher`
- Eloquent models with table names, primary keys, and relationships
- API controllers and routes:
  - `GET /api/v1/schools`
  - `GET /api/v1/departments`
  - `GET /api/v1/professions`
  - `GET /api/v1/news`
  - `POST /api/v1/news`

### Notes for Laravel integration
Because this repo was initially empty, copy these folders into your Laravel project root if needed:
- `app/`
- `database/`
- `routes/`

Then run:

```bash
php artisan migrate
php artisan db:seed
php artisan serve
```

## Frontend (React JSX)

A minimal React setup is included under `frontend/src/`:
- `api/newsApi.js` for API calls
- `components/NewsManager.jsx` to list and create news

Set your API url with:

```bash
VITE_API_BASE_URL=http://localhost:8000/api/v1
```

## Next improvements (optional)
- Add authentication (Laravel Sanctum/JWT)
- Add policy/role checks (Admin vs Teacher)
- Create dedicated React pages for School/Department/Profession management
- Add pagination + filters to `GET /news`
