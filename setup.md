# Phone Number Directory Setup

## Quick Setup Commands

Run these commands to set up the application:

```bash
# 1. Copy environment file
cp .env.example .env

# 2. Generate application key
php artisan key:generate

# 3. Run migrations
php artisan migrate:fresh

# 4. Seed the database with sample phone numbers
php artisan db:seed --class=PhoneNumberSeeder

# 5. Build assets (optional - using CDN for Tailwind)
npm install
npm run build

# 6. Start the development server
php artisan serve
```

## Database Configuration

The application is configured to use SQLite by default. Make sure the following is in your `.env` file:

```
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

## Features

- **Phone Number Validation**: Validates numbers for 5 countries (Cameroon, Ethiopia, Morocco, Mozambique, Uganda)
- **Server-side Filtering**: Filter by country and validation state
- **Pagination**: Server-side pagination with 15 items per page
- **Search**: Search across phone numbers and countries
- **Statistics**: Real-time statistics dashboard
- **Modern UI**: Responsive design with Tailwind CSS

## API Endpoints

- `GET /` - Main application page
- `GET /api/phone-numbers` - Get phone numbers data (JSON)
- `GET /api/phone-numbers/statistics` - Get statistics (JSON)
- `GET /api/phone-numbers/filters` - Get filter options (JSON)
- `POST /api/phone-numbers/validate` - Bulk validate numbers
- `POST /api/phone-numbers/import` - Import numbers

## Architecture

The application follows OOP principles with:

- **Models**: PhoneNumber model with validation logic
- **Services**: CountryPhoneValidator service with regex patterns
- **Controllers**: PhoneNumberController with filtering and pagination
- **Views**: Blade templates with modern UI
- **Clean Code**: Following Laravel conventions and best practices