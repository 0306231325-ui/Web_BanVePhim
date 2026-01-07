# AI Agent Instructions for Movie Booking System

## Project Overview
This is a Laravel-based movie booking system with the following key features:
- Movie listings (Now Showing & Coming Soon)
- Seat booking system
- User authentication and profiles
- Theater management
- News and content management

## Architecture & Components

### Domain Models
Key models in `app/Models/`:
- `Phim.php`: Movie information
- `SuatChieu.php`: Showtime scheduling
- `Ghe.php` & `LoaiGhe.php`: Seat management
- `DonDatVe.php` & `ChiTietDonDatVe.php`: Booking system
- `KhachHang.php` & `User.php`: User management
- `TheLoai.php`, `DaoDien.php`, `DienVien.php`: Movie metadata
- `RapChieu.php` & `PhongChieu.php`: Theater management

### Key Workflows
1. Movie Booking Flow:
   ```
   /movies → /dat-ve/phim/{phimId} → /dat-ve/chon-ghe/{suatId}
   ```

2. User Management:
   ```
   /login → /thong-tin-ca-nhan
   ```

## Development Setup

### Environment
1. Configure database in `.env`:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   ```

2. Install dependencies:
   ```
   composer install
   npm install
   ```

3. Setup database:
   ```
   php artisan migrate
   ```

### Development Standards

#### Routing
- RESTful routes in `routes/web.php`
- Route names follow `resource.action` pattern (e.g., `phim.show`)
- Group related routes under prefixes (e.g., `dat-ve`)

#### Controllers
- Located in `app/Http/Controllers/`
- Follow Laravel resource controller conventions
- Keep business logic thin, delegate to services when complex

#### Views
- Located in `resources/views/`
- CSS assets in `public/css/`
- JavaScript in `public/js/`

## Common Tasks

### Adding New Features
1. Create/update migrations if needed
2. Add/modify model in `app/Models/`
3. Create/update controller in `app/Http/Controllers/`
4. Add routes in `routes/web.php`
5. Create views in `resources/views/`

### Testing
- PHPUnit tests in `tests/`
- Use `php artisan test` to run tests
- Database tests should use transactions

## External Services
- MySQL database for persistent storage
- Redis for caching (optional)