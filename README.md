# Camera Rental Management System

A complete Camera Rental Management System built with Laravel 11, Tailwind CSS, and MySQL following strict OOP principles.

## Features

- Authentication system with login/logout
- Dashboard with summary statistics
- Camera Management (CRUD operations)
- Customer Management (CRUD operations)
- Rental Transaction Management
- Automatic price calculation based on rental duration
- Automatic camera status updates
- Form Request Validation
- Eloquent Relationships
- Clean and modern UI with Tailwind CSS
- Session-based access control
- Password hashing with bcrypt

## Requirements

- PHP 8.2 or higher
- Composer
- MySQL 5.7 or higher
- Node.js and NPM

## Installation

### 1. Database Setup

Create a MySQL database:

```sql
CREATE DATABASE camera_rental;
```

### 2. Environment Configuration

The `.env` file is already configured. Update the database credentials if needed:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=camera_rental
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 3. Run Migrations

```bash
php artisan migrate
```

### 4. Seed Database (Optional)

```bash
php artisan db:seed
```

This will create sample cameras and customers.

### 5. Install NPM Dependencies and Build Assets

```bash
npm install
npm run build
```

### 6. Start Development Server

```bash
php artisan serve
```

Visit `http://localhost:8000` in your browser.

### 7. Login

Use the default credentials:
- Email: `admin@example.com`
- Password: `password`

## Database Schema

### Cameras Table
- id (Primary Key)
- name
- brand
- type
- price_per_day (Decimal)
- status (Enum: available, rented)
- timestamps

### Customers Table
- id (Primary Key)
- name
- phone
- address (Text)
- timestamps

### Rentals Table
- id (Primary Key)
- camera_id (Foreign Key)
- customer_id (Foreign Key)
- rental_date (Date)
- return_date (Date)
- total_price (Decimal)
- status (Enum: ongoing, completed)
- timestamps

## Relationships

- A Rental belongs to a Camera
- A Rental belongs to a Customer
- A Camera has many Rentals
- A Customer has many Rentals

## Business Logic

1. When a Rental is created:
   - Camera status changes to 'rented'
   - Total price is calculated automatically: (return_date - rental_date) * price_per_day
   - Prices displayed in IDR (Indonesian Rupiah)

2. When a Rental is marked as 'completed':
   - Camera status changes back to 'available'

3. When a Rental is deleted:
   - If status is 'ongoing', Camera status changes back to 'available'

## Routes

- `/` - Dashboard
- `/cameras` - Camera list
- `/cameras/create` - Create camera
- `/cameras/{id}` - View camera
- `/cameras/{id}/edit` - Edit camera
- `/customers` - Customer list
- `/customers/create` - Create customer
- `/customers/{id}` - View customer
- `/customers/{id}/edit` - Edit customer
- `/rentals` - Rental list
- `/rentals/create` - Create rental
- `/rentals/{id}` - View rental
- `/rentals/{id}/edit` - Complete rental

## Code Structure

### Controllers
- `DashboardController` - Dashboard statistics
- `CameraController` - Camera CRUD operations
- `CustomerController` - Customer CRUD operations
- `RentalController` - Rental operations with business logic

### Models
- `Camera` - Camera model with relationships
- `Customer` - Customer model with relationships
- `Rental` - Rental model with relationships

### Form Requests
- `StoreCameraRequest` - Camera creation validation
- `UpdateCameraRequest` - Camera update validation
- `StoreCustomerRequest` - Customer creation validation
- `UpdateCustomerRequest` - Customer update validation
- `StoreRentalRequest` - Rental creation validation
- `UpdateRentalRequest` - Rental update validation

### Views
- `layouts/app.blade.php` - Main layout
- `dashboard.blade.php` - Dashboard view
- `cameras/*` - Camera views
- `customers/*` - Customer views
- `rentals/*` - Rental views

## OOP Principles Applied

1. Type Hinting - All controller methods use type hints
2. Dependency Injection - Controllers use dependency injection
3. Single Responsibility - Each class has a single purpose
4. Eloquent Relationships - Proper use of ORM relationships
5. Form Request Validation - Separated validation logic
6. Resource Controllers - RESTful controller structure

## Technologies Used

- Laravel 11
- PHP 8.2+
- MySQL
- Tailwind CSS
- Blade Templates
- Eloquent ORM
