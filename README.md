# Phone Number Directory

A Laravel-based web application that categorizes and validates country phone numbers based on their specific country codes.

## Supported Countries

- **Cameroon** (+237)
- **Ethiopia** (+251)
- **Morocco** (+212)
- **Mozambique** (+258)
- **Uganda** (+256)

## Key Features

- Automatic country detection and validation of phone numbers.
- Filter numbers by country and validation state (Valid / Invalid).
- Server-side pagination.
- Modern and responsive user interface using Tailwind CSS.
- Clean architecture based on the Service & Repository Pattern.

---

## 🚀 Quick Start

Follow these steps to run the application on your local machine:

**1. Install Dependencies:**

```bash
composer install
npm install
```

**2. Environment Setup:**

```bash
cp .env.example .env
php artisan key:generate
```

**3. Database Setup & Seeding:**
The project uses SQLite as the default database. Run the following commands to create the tables and seed the sample data:

```bash
php artisan migrate:fresh
php artisan db:seed --class=PhoneNumberSeeder
```

**4. Start Development Servers:**
You need to run both commands below (preferably in separate terminal windows):

```bash
# To compile Tailwind CSS assets
npm run dev
```

```bash
# To start the Laravel development server
php artisan serve
```

**5. Access the Application:**
Open your browser and navigate to:
[http://localhost:8000](http://localhost:8000)
