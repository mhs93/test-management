# Task Management System

A simple and clean task management system built with Laravel, Inertia.js and React.

## Features

- **User Authentication**: Secure login and registration.
- **Task Management**: Create, update, and delete tasks.
- **Status Tracking**: Track tasks through `Pending`, `In Progress`, and `Completed` statuses.
- **Responsive Design**: Clean UI built with Tailwind CSS.
- **Real-time Updates**: Smooth interactions.

## Technologies Used

- **Backend**: [Laravel 10]
- **Frontend**: [React] with [Inertia.js]
- **Styling**: [Tailwind CSS]
- **Database**: MySQL
- **Testing**: PHPUnit

## Setup Instructions

### Prerequisites

- PHP 8.1+
- Composer
- NPM
- MySQL

### Installation

1. **Clone the repository**:
   ```bash
   git clone <https://github.com/mhs93/test-management.git>
   cd task-management
   ```

2. **Install PHP dependencies**:
   ```bash
   composer install
   ```

3. **Install JS dependencies**:
   ```bash
   npm install
   ```

4. **Configure Environment**:
   - Copy `.env.example` to `.env`:
     ```bash
     cp .env.example .env
     ```
   - Update your database credentials in `.env`:
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=task_management
     DB_USERNAME=root
     DB_PASSWORD=
     ```

5. **Generate Application Key**:
   ```bash
   php artisan key:generate
   ```

6. **Run Migrations**:
   ```bash
   php artisan migrate
   ```

7. **Compile Assets**:
   ```bash
   npm run build
   # OR for development:
   npm run dev
   ```

8. **Start the Server**:
   ```bash
   php artisan serve
   ```

## Testing

Core functionalities are validated through feature tests.

To run the tests:
```bash
php artisan test
```

The tests cover:
- Task page accessibility.
- Task creation.
- Task updates (title, description, status).
- Task deletion.

## Design Decisions & Assumptions

- **Inertia.js**: Chosen for a seamless SPA-like experience while keeping the productivity of Laravel's server-side routing and controllers.
- **Tailwind CSS**: Used for rapid UI development and maintaining a modern, clean look.
- **Status Enum**: Task statuses are restricted to `pending`, `in_progress`, and `completed` at both the database and application levels for data integrity.
- **Authentication**: Laravel Breeze was used as a starting point to provide robust authentication and a consistent layout.
- **User Scope**: Currently, all tasks are visible to any logged-in user. In a real-world multi-tenant app, tasks would be scoped to the authenticated user. For this simple demo, I kept it straightforward.
