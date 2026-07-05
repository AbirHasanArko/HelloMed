# 🛡️ HelloMed Middleware Documentation

This document outlines the middleware architecture and security protocols used in the HelloMed application to protect routes and enforce access control.

## 1. Built-in Middleware

Laravel provides several core middlewares out of the box that HelloMed relies on heavily:

- `auth`: Ensures that a user is logged in. If unauthenticated, it redirects web users to the login page, or returns a 401 JSON response for API routes.
- `guest`: Ensures that a user is **not** logged in. Used for routes like login and registration. If an authenticated user tries to access these, they are redirected to their respective dashboard.
- `throttle`: Limits the number of requests a user or IP can make to a specific route within a timeframe (e.g., `throttle:60,1` limits to 60 requests per minute).

## 2. Custom Middleware

HelloMed implements custom middleware to handle application-specific logic.

### `EnsureRole` (alias: `role`)
**Location:** `app/Http/Middleware/EnsureRole.php`

Enforces Role-Based Access Control (RBAC). It checks if the authenticated user's role matches any of the roles passed to the middleware. If the user does not have the required role, they receive a 403 Forbidden response (or an HTML abort page).

**Usage:**
```php
// Single role
Route::get('/patient/dashboard', ...)->middleware('role:patient');

// Multiple allowed roles
Route::get('/analytics', ...)->middleware('role:doctor,admin,staff');
```

### `ForceJsonResponse`
**Location:** `app/Http/Middleware/ForceJsonResponse.php`

Applied to all API routes to ensure that regardless of the request headers, the application always responds with JSON. This prevents the API from accidentally returning HTML redirect pages (like the login page) when an unauthenticated request is made to an API endpoint without the `Accept: application/json` header.

**Usage:**
Registered globally for the API group in `bootstrap/app.php`:
```php
->withRouting(
    web: __DIR__.'/../routes/web.php',
    api: __DIR__.'/../routes/api.php',
    // ...
)
->withMiddleware(function (Middleware $middleware) {
    $middleware->api(append: [
        \App\Http\Middleware\ForceJsonResponse::class,
    ]);
});
```

## 3. Route Groups & Protection Strategy

HelloMed organizes its routes logically in `routes/web.php` and `routes/api.php`, applying middleware at the group level wherever possible to prevent accidental exposure.

### Web Routes (`routes/web.php`)

- **Public Routes:** Home, About, Departments, Doctors list, Blog (no auth required).
- **Patient Dashboard (`/my/*`):** Grouped under `middleware(['auth', 'role:patient'])`. Protects profile, appointments, records, and orders.
- **Doctor Dashboard (`/doctor/*`):** Grouped under `middleware(['auth', 'role:doctor'])`. Protects schedule, appointments, and article authoring.
- **Admin Dashboard (`/admin/*`):** Grouped under `middleware(['auth', 'role:admin'])`. Protects all system management features.
- **Staff/Pharmacist Dashboards:** Similarly grouped with their respective `role` constraints.
- **Shopping Cart (`/shop/cart/*`):** Protected by `auth` middleware to ensure only logged-in users can modify their cart and checkout.
- **Analytics (`/analytics`):** Protected by `middleware(['auth', 'role:doctor,admin,staff'])` since multiple internal roles need access to performance data.

### API Routes (`routes/api.php`)

All routes in this file automatically inherit the `api` middleware group (which includes `throttle:api` and `ForceJsonResponse`), as well as the `web` session middleware to seamlessly share authentication state with the browser.

- **AI Chat (`/api/ai/*`):** Heavily throttled (`throttle:30,1`) to prevent abuse.
- **Medicine Search (`/api/medicines/*`):** Publicly accessible for fast typeahead suggestions.
- **Shopping Cart (`/api/cart/*`):** Protected by `auth` to ensure the session cart is linked to a logged-in user.
- **Notifications (`/api/notifications/*`):** Protected by `auth`.

---
*Note: Always use route middleware groups rather than inline `abort_unless` checks inside controllers to ensure security policies are visible and centralized.*
