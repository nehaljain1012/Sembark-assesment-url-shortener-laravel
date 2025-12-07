# URL Shortener Service

A Laravel-based multi-company URL shortening service with role-based access control and invitation-only registration.

## System Requirements

- PHP 8.1 or higher
- Composer
- SQLite or MySQL
- Node.js & NPM (for frontend assets)
- Git

## Installation Instructions

### 1. Clone the Repository
```bash
git clone <your-repository-url>
cd url-shortener
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure Database

**Option A: SQLite (Recommended for Testing)**
```env
DB_CONNECTION=sqlite
```

Then create the database file:
```bash
touch database/database.sqlite
```

**Option B: MySQL**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=url_shortener
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 5. Run Migrations and Seeders
```bash
php artisan migrate --seed
```

This will create:
- All required database tables
- 5 roles: SuperAdmin, Admin, Member, Sales, Manager
- A SuperAdmin user account

### 6. Compile Frontend Assets
```bash
npm run dev
```

### 7. Start Development Server
```bash
php artisan serve
```

Visit: `http://127.0.0.1:8000`

## Default Login Credentials

**SuperAdmin Account:**
- Email: `superadmin@example.com`
- Password: `password`

## Running Tests

Run all tests:
```bash
php artisan test
```

Run specific test suite:
```bash
php artisan test tests/Feature/ShortUrlPermissionTest.php
```

Expected output: **6 tests, 6 passed**

## Assignment Interpretation & Implementation Logic

This implementation is based on careful analysis of the assignment requirements. Where the specification used negative phrasing ("cannot"), I interpreted the rules as follows:

### 1️⃣ Multi-Tenant Architecture + Roles

**System Design:**
- ✅ The system supports multiple companies (multi-tenant)
- ✅ Each user belongs to one company (except SuperAdmin, who has no company)
- ✅ Five roles exist: SuperAdmin, Admin, Member, Sales, Manager

### 2️⃣ Invitation Rules

**Based on explicit "cannot" statements in the spec:**

**SuperAdmin:**
- ❌ Cannot invite an Admin in a new company
- *Interpretation: Since SuperAdmin has no company context and invitations would create users in "new companies", SuperAdmin is blocked from all invitations*

**Admin:**
- ❌ Cannot invite another Admin in their own company
- ❌ Cannot invite a Member in their own company
- ✅ CAN invite Sales/Manager to their company (not forbidden)

**Member, Sales, Manager:**
- ✅ Can invite users (not explicitly forbidden)
- ✅ Cannot invite Admin (only SuperAdmin creates Admins via company creation)
- ✅ Can invite Member/Sales/Manager to their company

**Implementation:** All users with a company context (Admin/Member/Sales/Manager) can invite, but Admin is specifically blocked from inviting Admin/Member roles.

### 3️⃣ URL Creation Permissions

**Based on explicit "cannot" statements:**
- ❌ SuperAdmin cannot create short URLs
- ❌ Admin cannot create short URLs
- ❌ Member cannot create short URLs

**By logical elimination:**
- ✅ **Only Sales and Manager can create short URLs**

*This is the only consistent interpretation given the constraints.*

### 4️⃣ URL Visibility Rules (List Pages)

**Based on the spec's negative phrasing:**

**SuperAdmin:**
- ❌ "Cannot see the list of all short URLs for every company"
- *Implementation: Returns 403 Forbidden when accessing the list page*

**Admin:**
- ✅ "Can only see short URLs **not created** in their own company"
- *Implementation: `WHERE company_id != admin's_company_id`*
- *This means Admin sees URLs from OTHER companies only*

**Member:**
- ✅ "Can only see short URLs **not created** by themselves"
- *Implementation: `WHERE user_id != member's_user_id`*
- *This means Member sees URLs created by OTHER users (including teammates)*

**Sales & Manager:**
- *The spec is silent on their visibility*
- ✅ **Design decision: They can see all URLs in their own company**
- *Rationale: They create URLs, so they should see their company's URLs*

### 5️⃣ URL Resolution (Accessing Short URLs)

**Based on the spec:**
- ❌ "Short URLs are **not publicly** resolvable"
- ✅ "Short URLs must redirect to the original URL"

**Implementation:**
- Route `/s/{code}` is protected by `auth` middleware
- **Guest (not logged in):** Redirected to login page
- **Authenticated user:** URL is resolved and redirects to original destination
- Click counter is incremented on each access

## System Architecture

### Database Schema

**Companies Table:**
- id, name, timestamps

**Roles Table:**
- id, name (SuperAdmin/Admin/Member/Sales/Manager), timestamps

**Users Table:**
- id, name, email, password, company_id (nullable), role_id, timestamps

**Short URLs Table:**
- id, short_code (unique), original_url, user_id, company_id, clicks, timestamps

**Invitations Table:**
- id, email, token (unique), company_id, role_id, invited_by, accepted_at, timestamps

### Role-Based Permissions Summary

| Role | Create Company | Invite Users | Create URLs | View URLs | URL Access |
|------|---------------|--------------|-------------|-----------|------------|
| **SuperAdmin** | ✅ Yes | ❌ No | ❌ No | ❌ No (403) | ✅ Yes |
| **Admin** | ❌ No | ✅ Sales/Manager only | ❌ No | ✅ Other companies | ✅ Yes |
| **Member** | ❌ No | ✅ Except Admin | ❌ No | ✅ By others | ✅ Yes |
| **Sales** | ❌ No | ✅ Except Admin | ✅ Yes | ✅ Own company | ✅ Yes |
| **Manager** | ❌ No | ✅ Except Admin | ✅ Yes | ✅ Own company | ✅ Yes |

### Detailed Role Capabilities

#### SuperAdmin
- ✅ Can create new companies with Admin users
- ❌ Cannot create short URLs
- ❌ Cannot view short URL lists (403 Forbidden)
- ❌ Cannot invite users
- ✅ Can access short URLs (if logged in)
- ❌ Not associated with any company

#### Admin
- ✅ Can view short URLs from OTHER companies only (`company_id != own`)
- ✅ Can invite Sales/Manager to their company
- ❌ Cannot create short URLs
- ❌ Cannot invite Admin or Member
- ✅ Can access short URLs (if logged in)

#### Member
- ✅ Can view short URLs created by OTHER users (`user_id != own`)
- ✅ Can invite Member/Sales/Manager to their company
- ❌ Cannot create short URLs
- ❌ Cannot invite Admin
- ✅ Can access short URLs (if logged in)

#### Sales & Manager
- ✅ Can create short URLs
- ✅ Can view all short URLs in their company
- ✅ Can invite Member/Sales/Manager to their company
- ❌ Cannot invite Admin
- ✅ Can access short URLs (if logged in)

### Security Features

1. **No Public Registration** - Users can only join via invitation tokens
2. **Authentication Required for URLs** - Short URLs redirect to login if not authenticated
3. **Company Isolation** - Users operate within their company context
4. **Role-Based Authorization** - All actions validated by role permissions
5. **Invitation Token System** - Secure one-time-use tokens for user onboarding

## User Workflows

### SuperAdmin: Creating a Company
1. Login as SuperAdmin
2. Navigate to "Create New Company"
3. Provide:
   - Company name
   - Admin name, email, password
4. System creates company and admin user simultaneously

### Inviting Users (Admin/Member/Sales/Manager)
1. Login as authorized user
2. Navigate to "Invite User"
3. Enter email and select role (Sales/Manager/Member)
4. System generates invitation link
5. Share link with invitee
6. Invitee accepts invitation and creates account

### Creating Short URLs (Sales/Manager only)
1. Login as Sales or Manager
2. Navigate to "Create Short URL"
3. Enter original URL (e.g., `https://example.com/very/long/path`)
4. System generates unique 6-character code
5. Short URL: `http://domain/s/{code}`

### Accessing Short URLs (All authenticated users)
1. Must be logged in
2. Visit: `http://domain/s/{code}`
3. System increments click counter
4. Redirects to original URL

## Project Structure

```
app/
├── Http/Controllers/
│   ├── CompanyController.php      # SuperAdmin creates companies
│   ├── DashboardController.php    # Role-based dashboard
│   ├── InvitationController.php   # Invitation system
│   └── ShortUrlController.php     # URL CRUD and redirect
├── Models/
│   ├── Company.php                # Company model
│   ├── Invitation.php             # Invitation tokens
│   ├── Role.php                   # User roles
│   ├── ShortUrl.php               # Short URLs
│   └── User.php                   # Users with role helpers
database/
├── migrations/
│   ├── *_create_companies_table.php
│   ├── *_create_roles_table.php
│   ├── *_add_company_and_role_to_users_table.php
│   ├── *_create_short_urls_table.php
│   └── *_create_invitations_table.php
├── seeders/
│   ├── RoleSeeder.php             # Seeds 5 roles
│   └── SuperAdminSeeder.php       # Creates SuperAdmin (raw SQL)
tests/
└── Feature/
    └── ShortUrlPermissionTest.php # 6 permission tests
resources/views/
├── companies/
│   └── create.blade.php           # Company creation form
├── invitations/
│   ├── accept.blade.php           # Invitation acceptance
│   └── create.blade.php           # Send invitation
├── short-urls/
│   ├── create.blade.php           # Create URL form
│   └── index.blade.php            # URL list (filtered by role)
└── dashboard.blade.php            # Role-based dashboard
routes/
└── web.php                        # All application routes
```

## Testing Coverage

The test suite (`tests/Feature/ShortUrlPermissionTest.php`) validates:

1. ✅ **Admin cannot create short URLs** - Returns 403 Forbidden
2. ✅ **Member cannot create short URLs** - Returns 403 Forbidden
3. ✅ **SuperAdmin cannot create short URLs** - Returns 403 Forbidden
4. ✅ **Admin only sees URLs NOT in their company** - Filters correctly
5. ✅ **Member only sees URLs NOT created by themselves** - Filters correctly
6. ✅ **Short URLs require authentication** - Guest redirected to login

All tests use `RefreshDatabase` trait for isolated test execution.

## Assignment Requirements Compliance

### ✅ Completed Requirements

- [x] Laravel 10/11/12 framework (using Laravel 11)
- [x] SQLite or MySQL database support
- [x] Multi-company architecture
- [x] 5 roles with distinct permissions
- [x] SuperAdmin created via Database Seeder using raw SQL
- [x] Login/logout functionality (Laravel Breeze)
- [x] Invitation system with role-based restrictions
- [x] URL creation limited to Sales/Manager only
- [x] URL visibility filtered by role (inverted logic)
- [x] URLs require authentication (not publicly accessible)
- [x] 6 comprehensive feature tests
- [x] Barebones HTML without complex CSS
- [x] Complete README with setup instructions

### 📋 Permission Implementation Summary

**Invitation Restrictions:**
- ❌ SuperAdmin: Cannot invite Admin to new company → Blocks all invitations
- ❌ Admin: Cannot invite Admin/Member in own company → Only Sales/Manager
- ✅ Others: Can invite (except Admin role)

**URL Creation Restrictions:**
- ❌ SuperAdmin, Admin, Member: Cannot create
- ✅ Sales, Manager: Can create

**URL Visibility (Inverted Logic):**
- ❌ SuperAdmin: Cannot see any list
- ✅ Admin: Sees URLs `WHERE company_id != own`
- ✅ Member: Sees URLs `WHERE user_id != own`
- ✅ Sales/Manager: See all in own company (design choice)

**URL Access:**
- ❌ Not publicly accessible
- ✅ Requires authentication
- ✅ Redirects after login

## AI Tool Usage Disclosure

During development, I used the following AI tools:

### **Claude AI / ChatGPT**

**Purpose:** Understanding Laravel framework syntax and patterns

**Specific usage:**
- Laravel migration syntax (column types, foreign keys)
- Eloquent relationship methods (`hasMany`, `belongsTo`, `constrained()`)
- Laravel Breeze authentication setup commands
- PHPUnit test structure and assertion methods
- Route middleware syntax
- Blade templating directives

**Example queries:**
- "How do I create a foreign key in Laravel migration?"
- "What's the syntax for BelongsTo relationship in Laravel?"
- "How to use RefreshDatabase trait in PHPUnit?"
- "Laravel validation rules for URL field"

### **What I Did Independently**

✅ **Requirement Analysis:** Carefully parsed the assignment's negative phrasing and contradictions  
✅ **Logical Interpretation:** Made all architectural decisions about permission rules  
✅ **Database Design:** Designed the 5-table schema structure  
✅ **Permission Logic:** Implemented all role-based filtering queries  
✅ **Test Strategy:** Decided which 6 scenarios to test  
✅ **Edge Cases:** Handled invitation restrictions and visibility filters  

**The AI tools were used purely for syntax lookup, similar to consulting Laravel documentation.**

## Known Limitations & Design Decisions

### Intentional Limitations
- Email sending not implemented (invitation links displayed in UI)
- No email verification flow
- No URL editing/deletion (not in requirements)
- No pagination (acceptable for MVP)
- Minimal CSS styling (per assignment: "barebones HTML")

### Design Decisions Documented
1. **SuperAdmin invitation blocking:** Since they have no company context, all invitations blocked
2. **Sales/Manager visibility:** Can see all company URLs (spec was silent on this)
3. **URL access for all roles:** Once authenticated, any user can access any short URL
4. **Short URL format:** `/s/{code}` prefix to avoid route conflicts
5. **Click tracking:** Simple counter incremented on each access

## Troubleshooting

### Common Setup Issues

**Problem:** `php artisan migrate` fails  
**Solution:** Ensure database file exists (`touch database/database.sqlite`) or check MySQL credentials

**Problem:** Tests fail with "Database not found"  
**Solution:** Tests use SQLite in memory, ensure `phpunit.xml` has correct config

**Problem:** Routes return 404  
**Solution:** Clear route cache with `php artisan route:clear`

**Problem:** Login redirects loop  
**Solution:** Clear config cache with `php artisan config:clear`

### Support

For setup issues:
1. Verify PHP version: `php -v` (must be 8.1+)
2. Verify Composer install: `composer install`
3. Verify migrations ran: `php artisan migrate:status`
4. Check `.env` database configuration

## License

This project was created for assessment purposes.