# Order Management System (Laravel)

A simple Order Management System built with Laravel, featuring authentication, authorization, CRUD operations, and a RESTful API.

---

## 🚀 Features

- User authentication
- Role-based authorization (Admin / User)
- Customers CRUD
- Orders CRUD
- Order filtering
- REST API with JSON Resources
- Policy-based access control
- Tailwind CSS UI

---

## 🛠 Tech Stack

- PHP 8.x
- Composer
- MySQL

---

## 📦 Installation

### 1️⃣ Clone the repository

```bash
git clone https://git@github.com:Jonc1989/orders.git
```

### 2️⃣ Install dependencies

```bash
composer install
npm install
npm run build
```

### 3️⃣ Create environment file

```bash
cp .env.example .env
```

Update database credentials in `.env`:

```
DB_DATABASE
DB_USERNAME
DB_PASSWORD
```

### 4️⃣ Generate application key

```bash
php artisan key:generate
```

### 5️⃣ Run migrations

```bash
php artisan migrate
```

### 6️⃣ Start development server

```bash
php artisan serve
```

Open:

```
http://127.0.0.1:8000
```

## 📦 The system includes:

- User authentication (login/register)
- Role-based access control
- Request validation (to prevent invalid data)
- Protection against unauthorized actions

---

## 🌐 API Endpoints

### GET /api/customers
Returns all customers.

### GET /api/customers/{id}/orders
Returns all orders for a specific customer.

### POST /api/orders
Creates a new order.
