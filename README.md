# Mobile Sell Purchase Management System

A comprehensive Laravel-based system for managing mobile phone purchases and sales with inventory tracking, reporting, and bill generation capabilities.

## Features

### 🔐 Authentication

-   Super Admin login system
-   Secure authentication middleware
-   Role-based access control

### 📊 Dashboard

-   Real-time statistics display
-   Total purchase and selling amounts
-   Stock status management
-   Interactive charts and visualizations
-   Mobile-responsive design

### 📱 Purchase Management

-   Add new mobile purchases
-   Customer information management
-   ID proof and document uploads
-   Auto-generated invoice numbers
-   Search and filter functionality
-   Edit and delete operations

### 💰 Sales Management

-   Create new sales records
-   Exchange details handling
-   Automatic bill generation
-   PDF invoice creation
-   WhatsApp integration ready

### 📈 Reports

-   Purchase reports with filtering
-   Sales reports with filtering
-   Date range selection
-   Customer and model search
-   PDF export functionality

### 🎨 User Interface

-   Bootstrap 5 responsive design
-   Mobile-first approach
-   Modern card-based layout
-   Interactive navigation
-   Professional styling

## Technology Stack

-   **Backend**: Laravel 10
-   **Database**: PostgreSQL
-   **Frontend**: Bootstrap 5, Chart.js
-   **PDF Generation**: DomPDF
-   **Authentication**: Laravel Sanctum + Spatie Permissions
-   **File Storage**: Laravel Storage System

## Requirements

-   PHP 8.1 or higher
-   PostgreSQL 12 or higher
-   Composer
-   Node.js & NPM (for frontend assets)

## Installation

### 1. Clone the Repository

```bash
git clone <repository-url>
cd mobile-sell-purchage
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Environment Configuration

```bash
cp .env.example .env
```

Update the `.env` file with your database credentials:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=mobile_sell_purchase
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Database Setup

```bash
# Create PostgreSQL database
createdb mobile_sell_purchase

# Run migrations
php artisan migrate

# Seed the database with super admin user
php artisan db:seed
```

### 6. Storage Setup

```bash
php artisan storage:link
```

### 7. Start the Application

```bash
php artisan serve
```

## Default Login Credentials

-   **Email**: admin@mobile.com
-   **Password**: admin123

## Usage

### Dashboard

-   View real-time statistics
-   Monitor stock levels
-   Access quick actions

### Purchases

1. Navigate to Purchases menu
2. Click "New Purchase" to add mobile purchases
3. Fill in customer details and mobile information
4. Upload required documents
5. Save the purchase

### Sales

1. Navigate to Sales menu
2. Click "New Sale" to create sales records
3. Enter customer and mobile details
4. Add exchange details if applicable
5. Generate and download bills

### Reports

1. Access Reports from the main menu
2. Select Purchase or Sales reports
3. Apply filters as needed
4. Download reports in PDF format

## File Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── PurchaseController.php
│   │   ├── SaleController.php
│   │   └── ReportController.php
│   └── Requests/
│       ├── LoginRequest.php
│       ├── PurchaseRequest.php
│       └── SaleRequest.php
├── Models/
│   ├── Purchase.php
│   ├── Sale.php
│   └── User.php
resources/
├── views/
│   ├── auth/
│   ├── dashboard/
│   ├── purchases/
│   ├── sales/
│   └── reports/
database/
├── migrations/
└── seeders/
```

## API Endpoints

### Authentication

-   `GET /login` - Login form
-   `POST /login` - Authenticate user
-   `POST /logout` - Logout user

### Dashboard

-   `GET /dashboard` - Dashboard view

### Purchases

-   `GET /purchases` - List purchases
-   `GET /purchases/create` - Create form
-   `POST /purchases` - Store purchase
-   `GET /purchases/{id}` - Show purchase
-   `GET /purchases/{id}/edit` - Edit form
-   `PUT /purchases/{id}` - Update purchase
-   `DELETE /purchases/{id}` - Delete purchase

### Sales

-   `GET /sales` - List sales
-   `GET /sales/create` - Create form
-   `POST /sales` - Store sale
-   `GET /sales/{id}` - Show sale
-   `GET /sales/{id}/edit` - Edit form
-   `PUT /sales/{id}` - Update sale
-   `DELETE /sales/{id}` - Delete sale
-   `GET /sales/{id}/bill` - Download bill

### Reports

-   `GET /reports/purchase` - Purchase report
-   `GET /reports/sales` - Sales report

## Customization

### Adding New Fields

1. Update the migration files
2. Modify the models
3. Update form requests
4. Modify controllers and views

### Styling

-   Customize Bootstrap variables in `resources/css/app.css`
-   Modify layout styles in `resources/views/layouts/app.blade.php`

### Business Logic

-   Add new methods to models
-   Extend controllers with additional functionality
-   Create new middleware for additional security

## Security Features

-   CSRF protection
-   Form request validation
-   Database transactions
-   File upload validation
-   Role-based access control
-   Secure authentication

## Performance Optimization

-   Database indexing on frequently searched columns
-   Pagination for large datasets
-   Efficient queries with proper relationships
-   File storage optimization

## Troubleshooting

### Common Issues

1. **Database Connection Error**

    - Verify PostgreSQL is running
    - Check database credentials in `.env`
    - Ensure database exists

2. **Permission Denied**

    - Check storage directory permissions
    - Run `php artisan storage:link`

3. **Migration Errors**
    - Verify database connection
    - Check PostgreSQL version compatibility

### Logs

-   Check `storage/logs/laravel.log` for detailed error information
-   Monitor application logs for debugging

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## License

This project is licensed under the MIT License.

## Support

For support and questions, please contact the development team or create an issue in the repository.

---

**Note**: This system is designed for production use with proper security measures. Always change default credentials and implement additional security measures as needed for your specific use case.
