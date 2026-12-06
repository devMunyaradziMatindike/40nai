# 4onai

Phones and mobile plans for Zimbabwe — Laravel API + Next.js storefront (giffgaff-style UX, original 4onai brand).

## Stack

| Layer | Tech |
|--------|------|
| API | Laravel 13, Sanctum, SQLite (dev) |
| Web | Next.js 16, React 19, TypeScript, Tailwind CSS 4, Framer Motion |

## Quick start

### Backend

```bash
cd backend
composer install
php artisan migrate --seed
php artisan serve
```

API: [http://localhost:8000/api](http://localhost:8000/api)

Demo user: `demo@4onai.com` / `password`

### Frontend

```bash
cd frontend
npm install
npm run dev
```

App: [http://localhost:3000](http://localhost:3000)

Set `NEXT_PUBLIC_API_URL` in `frontend/.env.local` (defaults to `http://localhost:8000/api`).

## API routes

| Method | Path | Description |
|--------|------|-------------|
| GET | `/api/phones` | List phones (`?featured=1`) |
| GET | `/api/phones/{slug}` | Phone detail |
| GET | `/api/plans` | List plans |
| GET | `/api/plans/{slug}` | Plan detail |
| POST | `/api/register` | Register |
| POST | `/api/login` | Login |
| GET | `/api/me` | Current user (Bearer token) |
| POST | `/api/logout` | Logout (Bearer token) |

## Project layout

```
4onai/
  backend/     Laravel API
  frontend/    Next.js storefront
  README.md
```
