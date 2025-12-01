# AKPLL - Aplikasi Kasir Parkir

Aplikasi manajemen parkir dengan fitur tiket, QR code, dan pelaporan.

## Tech Stack

### Backend
- Laravel (PHP)
- MySQL Database

### Frontend
- Vue.js 3
- Vite
- Tailwind CSS

## Setup Instructions

### Backend Setup

1. Navigate to backend directory:
```bash
cd backend
```

2. Copy environment file:
```bash
copy .env.example .env
```

3. Configure your `.env` file with your database credentials

4. Install dependencies and setup:
```bash
composer install
php artisan key:generate
php artisan migrate
php artisan db:seed
```

5. Start the server:
```bash
php artisan serve
```

### Frontend Setup

1. Navigate to frontend directory:
```bash
cd frontend
```

2. Copy environment file:
```bash
copy .env.example .env
```

3. Configure your `.env` file with the backend API URL

4. Install dependencies:
```bash
npm install
```

5. Start development server:
```bash
npm run dev
```

## Features

- Ticket management system
- QR code generation and scanning
- Real-time reporting
- Dashboard analytics
- Responsive UI for mobile and desktop

## License

All rights reserved.
