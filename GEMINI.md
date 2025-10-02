# GEMINI.md

## Project Overview

This is a new Laravel project for a hotel booking application. It is built with the following technologies:

*   **Backend:** PHP, Laravel
*   **Frontend:** JavaScript, Vite, Tailwind CSS
*   **Database:** SQLite (by default)

The project is in its initial state and does not yet contain any specific hotel booking functionality.

## Building and Running

### Prerequisites

*   PHP >= 8.2
*   Composer
*   Node.js & npm

### Installation

1.  Install PHP dependencies:
    ```bash
    composer install
    ```
2.  Install front-end dependencies:
    ```bash
    npm install
    ```
3.  Create a `.env` file by copying `.env.example`:
    ```bash
    cp .env.example .env
    ```
4.  Generate an application key:
    ```bash
    php artisan key:generate
    ```
5.  Create the database file:
    ```bash
    touch database/database.sqlite
    ```
6.  Run database migrations:
    ```bash
    php artisan migrate
    ```

### Development

To start the development server, which includes the PHP server, Vite, the queue listener, and pail, run:

```bash
npm run dev
```

Alternatively, you can use the `dev` script in `composer.json`:

```bash
composer dev
```

### Testing

To run the test suite, use the following command:

```bash
php artisan test
```

## Development Conventions

*   **Coding Style:** The project uses Laravel Pint for code styling. You can run it with `vendor/bin/pint`.
*   **Database Migrations:** Database schema changes should be done through migrations.
*   **Frontend Assets:** Frontend assets are managed with Vite and should be placed in the `resources/js` and `resources/css` directories.

## E-commerce Features for a Game Code Website

### User-facing Features

*   **User registration and login:** Standard user authentication.
*   **Product browsing and searching:** Users should be able to browse and search for game codes.
*   **Product details page:** A page showing details of the game code, including price, platform, region, and description.
*   **Shopping cart:** Users should be able to add products to a cart.
*   **Checkout and payment:** A secure checkout process with multiple payment options.
*   **Order history:** Users should be able to view their past orders.
*   **Code delivery:** A system to deliver the purchased game codes to the user, either on-site or via email.
*   **Review and rating system:** Users can leave reviews and ratings for products.

### Admin-facing Features

*   **Dashboard:** An overview of sales, orders, and users.
*   **Product management:** Admins should be able to add, edit, and delete game codes.
*   **Inventory management:** A system to manage the stock of game codes.
*   **Order management:** Admins should be able to view and manage orders.
*   **User management:** Admins should be able to manage users.
*   **Discount and promotion management:** A system to create and manage discounts and promotions.
*   **Content management:** A system to manage the content of the website, such as the homepage and blog.