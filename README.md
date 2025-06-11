# Event Management System (EMS)

A comprehensive Laravel-based event management platform that allows users to create, manage, and sell tickets for events.

## Features

### 🔐 Authentication System

-   User registration and login
-   Email verification
-   Password reset functionality
-   Profile management

### 🎫 Event Management

-   Create and manage events
-   Event listings with search and filtering
-   Event details pages
-   Event capacity management
-   Image uploads for events

### 💳 Payment Integration

-   Stripe payment gateway integration
-   Secure ticket purchasing
-   Order management and tracking
-   Payment receipts and confirmations

### 📊 Analytics & Reporting

-   Event analytics dashboard
-   Attendee management
-   Sales reports
-   QR code generation for tickets

### 🌐 Social Features

-   Social media sharing
-   Email marketing integration
-   Event promotion tools

## Technology Stack

-   **Backend**: Laravel 12, PHP 8.2+
-   **Frontend**: Tailwind CSS v4, Blade Templates
-   **Database**: MySQL
-   **Payment**: Stripe (Laravel Cashier)
-   **Build Tool**: Vite
-   **Authentication**: Laravel UI

## Project Structure

```
app/
├── Http/Controllers/
│   ├── Auth/           # Authentication controllers
│   ├── EventController.php
│   ├── TicketController.php
│   └── OrderController.php
├── Models/
│   ├── User.php        # User model with Billable trait
│   ├── Event.php       # Event model
│   ├── Ticket.php      # Ticket model
│   └── Order.php       # Order model
database/
├── migrations/         # Database schema
└── seeders/           # Sample data
resources/
├── views/             # Blade templates
├── css/app.css        # Tailwind CSS
└── js/app.js         # JavaScript
```

## Installation & Setup

### Prerequisites

-   PHP 8.2 or higher
-   Composer
-   Node.js & npm
-   MySQL database

### Installation Steps

1. **Environment Configuration**

    - Database: `event_management_system`
    - Update `.env` with your database credentials (already configured)

2. **Stripe Configuration**

    - Get your Stripe keys from [Stripe Dashboard](https://dashboard.stripe.com/)
    - Update `.env` with your actual Stripe keys

3. **Build Assets**

    ```bash
    npm run dev
    # or for production
    npm run build
    ```

4. **Start Development Server**
    ```bash
    php artisan serve
    ```

## Development Workflow

### Running the Application

```bash
# Start all services (server, queue, logs, vite)
composer run dev

# Or run individually:
php artisan serve          # Laravel server
npm run dev                # Vite development server
php artisan queue:work     # Queue worker
```

### Testing

```bash
php artisan test           # Run all tests
composer run test         # Alternative test command
```

## Features Implementation Status

-   ✅ **Project Setup**: Laravel 12, Tailwind CSS v4, Stripe Cashier
-   ✅ **Database**: MySQL with migrations for users, events, tickets, orders
-   ✅ **Authentication**: Laravel UI scaffolding installed
-   🔄 **Next Steps**:
    -   Complete authentication views with Tailwind CSS
    -   Implement event CRUD operations
    -   Add Stripe payment integration
    -   Build frontend components

## 🛡️ Admin Functionality Overview

The Event Management System (EMS) includes a planned admin dashboard and management system for advanced control and oversight. Below is an overview of the intended admin features:

### Admin Dashboard

A centralized interface for administrators to manage the system. Key features include:

-   **Event Management:**
    -   View, edit, and delete events
    -   Approve or reject event submissions
    -   Manage event categories and tags
-   **User Management:**
    -   View, edit, and delete user accounts
    -   Manage user roles and permissions
        -   Assign granular permissions to roles (e.g., approve events, manage payments, view analytics)
    -   Reset user passwords
-   **Ticket Management:**
    -   View and manage ticket sales
    -   Generate reports on ticket sales and revenue
-   **Payment Management:**
    -   View and manage payment transactions
    -   Generate reports on payment transactions
-   **Reporting and Analytics:**
    -   Activity log and admin action tracking (implemented)
    -   Payment and ticket sales reports (basic listing and search implemented)
    -   Event attendance and revenue reports (planned/in progress)
    -   Analytics on user engagement and event performance (planned/in progress)

### Admin Roles and Permissions

The system will support the following admin roles:

-   **Super Admin:**
    -   Full access to all system features and functionality
    -   Ability to manage other admin accounts and roles
-   **Event Admin:**
    -   Manage events, tickets, and payments
    -   View reports on event attendance and revenue
-   **User Admin:**
    -   Manage user accounts and roles
    -   View reports on user activity and engagement
-   **User:**
    -   Create events and submit for admin approval (from the frontend)
    -   Update and delete their own events only
    -   Purchase tickets (from the frontend)
    -   View all their tickets, view single ticket, and download tickets
    -   Manage their orders (view all orders, view single order, cancel order)
    -   No access to admin panel features

### Admin Interface

The admin interface will be built using a combination of Laravel's built-in admin features and custom development. The interface will be designed to be user-friendly and intuitive, with clear navigation and minimal complexity.

### Security Measures

The admin interface will implement the following security measures:

-   **Authentication:** Admin users will be required to log in with a valid username and password.
-   **Authorization:** Admin users will be granted access to specific features and functionality based on their role and permissions.
-   **Data Encryption:** All data transmitted between the admin interface and the server will be encrypted using SSL/TLS.
-   **Access Logging:** All admin activity will be logged and tracked for security and auditing purposes.

---

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

-   **[Vehikl](https://vehikl.com)**
-   **[Tighten Co.](https://tighten.co)**
-   **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
-   **[64 Robots](https://64robots.com)**
-   **[Curotec](https://www.curotec.com/services/technologies/laravel)**
-   **[DevSquad](https://devsquad.com/hire-laravel-developers)**
-   **[Redberry](https://redberry.international/laravel-development)**
-   **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
