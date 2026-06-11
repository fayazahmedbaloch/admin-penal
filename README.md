# Custom Airbrush Ordering System - Laravel Admin Panel

A complete, production-quality Laravel admin panel for managing custom airbrush orders, designed to work with your existing mobile app.

## 🚀 Features Implemented

### Core Features
- ✅ **Role-Based Access Control** with Spatie Laravel Permission
- ✅ **Order Management** - Complete CRUD with status tracking
- ✅ **Production Queue** - Clean interface for production staff
- ✅ **Design Sample Manager** - Manage customer-facing design samples
- ✅ **SMS Automation** - Twilio integration ready (with fallback logging)
- ✅ **Label Printing** - Thermal printer-friendly labels
- ✅ **Reports & Analytics** - Orders by day/month, popular products, designs, colors
- ✅ **User Management** - Create and assign users to roles
- ✅ **Dashboard** - Real-time statistics and charts
- ✅ **API Support** - REST APIs for mobile app integration
- ✅ **Professional UI** - Bootstrap 5 responsive design

### User Roles & Permissions
1. **Administrator** - Full access to all features
2. **Manager** - View dashboard, orders, reports, analytics
3. **Production Staff** - Manage order production queue, print labels
4. **Customer** - Mobile app users (API access)

## 🛠️ Technology Stack

- **Framework**: Laravel 12 LTS
- **Database**: MySQL
- **Authentication**: Laravel Breeze (includes login/register)
- **Permissions**: Spatie Laravel Permission
- **Frontend**: Bootstrap 5
- **Charts**: Chart.js
- **Storage**: Laravel Storage (public disk)

## 📦 Quick Start

### 1. Setup Database
```bash
# Create MySQL database
mysql -u root -e "CREATE DATABASE airbrush_admin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Configure .env
# Update DB_DATABASE, DB_USERNAME, DB_PASSWORD

# Run migrations
php artisan migrate

# Seed demo data
php artisan db:seed
```

### 2. Default Test Accounts
```
Admin:          admin@airbrush.test / password
Manager:        manager@airbrush.test / password
Production:     staff@airbrush.test / password
```

### 3. Start Server
```bash
php artisan serve
# Visit: http://localhost:8000/admin/dashboard
```

## 📊 Dashboard at a Glance

The admin dashboard provides:
- **Real-time Statistics**: Pending, In Production, Completed, Picked Up orders
- **Charts**: Status distribution, popular products, colors, designs
- **Recent Orders**: Quick access to latest orders
- **Average Completion Time**: Production metrics

## 🔄 Order Management

### Order Lifecycle
```
PENDING → IN_PRODUCTION → COMPLETED → PICKED_UP
```

### Key Features
- Auto-generated order numbers (AB1001, AB1002, etc.)
- Status tracking with timestamp history
- Automatic SMS notifications at each status change
- Print-friendly labels for production
- Search and filtering by order #, customer, phone, status, product, date

### Validation Rules
- Customer name and phone required
- Product type and size required
- Exactly 2 colors required (must be different)
- Design optional
- Special instructions optional

## 📦 Order Status Flow with SMS

1. **Order Created** (Pending)
   - SMS: "Hi {customer_name}, your custom airbrush order #{order_number} has been received..."

2. **Start Production** (In Production)
   - Timestamp saved: `started_at`
   - No SMS sent

3. **Mark Completed** (Completed)
   - Timestamp saved: `completed_at`
   - SMS: "Hi {customer_name}, your order #{order_number} is ready for pickup."

4. **Mark Picked Up** (Picked Up)
   - Timestamp saved: `picked_up_at`
   - SMS: "Thank you {customer_name} for your order #{order_number}. We appreciate your business!"

## 🎨 Design Manager

- Upload design images
- Categorize designs (Holiday, School, Event, General)
- Mark as featured for mobile app
- Schedule designs with start/end dates
- Assign to product types
- Control sort order
- Activate/deactivate designs

### Design API (Mobile App)
```
GET /api/designs                          # All active designs
GET /api/designs/featured                 # Featured designs only
GET /api/designs/product/{productType}    # By product type
GET /api/design-categories                # All categories with designs
```

## 📱 Mobile App API Endpoints

### Create Order
```
POST /api/orders/create
Content-Type: application/json

{
    "customer_name": "John Doe",
    "phone_number": "555-1234",
    "product_type": "Hat",
    "product_size": "L",
    "design_id": 1,
    "color_1": "Red",
    "color_2": "Blue",
    "name_on_product": "John",
    "special_instructions": "Rush order"
}

Response: {
    "success": true,
    "order_id": 1,
    "order_number": "AB1001",
    "message": "Order created successfully"
}
```

### Get Designs
```
GET /api/designs
GET /api/designs/featured
GET /api/designs/product/Hat
GET /api/design-categories
```

### Get Orders
```
GET /api/orders
GET /api/orders/{id}
```

## 📊 Reports & Analytics

Available reports:
- Orders by day (with date filtering)
- Orders by month (with date filtering)
- Most popular products
- Most popular colors
- Most popular designs
- Repeat customers
- Average completion time
- Order status distribution

## 🏷️ Label Printing

Features:
- Print-friendly layout
- Thermal printer compatible
- Shows all order details
- Colors displayed
- Easy print button
- Professional design

## 📧 SMS Configuration

### Default SMS Templates
1. **Order Received** (on order creation)
2. **Ready for Pickup** (on completion)
3. **Thank You** (on pickup)

### SMS Variables
- `{customer_name}` - Customer name
- `{order_number}` - Order number
- `{product_type}` - Product type
- `{status}` - Order status

### Twilio Setup (Optional)
```env
TWILIO_ACCOUNT_SID=your_sid
TWILIO_AUTH_TOKEN=your_token
TWILIO_PHONE_NUMBER=+1234567890
```

If Twilio not configured, SMS logs instead of failing.

## 👥 User Management

### Create Users
- Admin can create, edit, delete users
- Assign roles (Administrator, Manager, Production Staff)
- Manage permissions per role
- Prevent deletion of last admin

### Roles
- **Administrator**: Full access
- **Manager**: View-only access to orders, designs, reports
- **Production Staff**: Manage production queue, print labels
- **Customer**: Mobile app users (API only)

## 📈 Production Queue

Clean queue interface for production staff showing:
- Order number
- Customer name
- Product and size
- Design
- Colors
- Status badge
- Quick actions (Start, Complete, Pickup)

## 🗂️ Project Structure

```
app/
├── Http/Controllers/
│   ├── Admin/          # All admin panel controllers
│   └── Api/            # Mobile app API controllers
├── Models/             # Eloquent models with relationships
├── Services/           # Business logic
├── Policies/           # Authorization policies
└── Providers/
database/
├── migrations/         # All database tables
└── seeders/            # Demo data
resources/views/
├── layouts/            # Admin layout template
└── admin/              # Admin panel views
routes/
├── web.php             # Admin panel routes
└── api.php             # Mobile app routes
```

## 🔐 Security Features

- CSRF protection
- SQL injection prevention (Eloquent ORM)
- XSS protection (Blade templating)
- Authorization (Spatie Permission)
- Password hashing (bcrypt)
- Soft deletes (data integrity)
- Timestamps on all critical actions

## 🚀 Running in Production

```bash
# Optimize for production
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Set up storage links
php artisan storage:link

# Use appropriate database credentials
# Set APP_ENV=production
# Set APP_DEBUG=false
```

## 📝 Business Rules Implemented

✅ Exactly two colors required per order
✅ Color 1 and Color 2 must be different
✅ Order numbers auto-generated (AB format)
✅ Only active/scheduled designs in mobile API
✅ Production staff cannot delete orders
✅ Manager has view-only access
✅ SMS failures don't break order creation
✅ All status changes logged with timestamps
✅ Picked-up orders removed from queue
✅ Soft deletes for data integrity

## 📄 Database Tables

- `users` - System users
- `orders` - All customer orders
- `designs` - Available design samples
- `design_categories` - Design organization
- `sms_templates` - SMS message templates
- `sms_logs` - SMS send history
- `order_status_histories` - Status change logs
- `settings` - System configuration
- `roles` & `permissions` - (Spatie Permission)

## 🔧 Configuration

Key configuration files:
- `config/filesystems.php` - Storage configuration
- `config/services.php` - Twilio configuration
- `app/Providers/AppServiceProvider.php` - Policy registration

## 📞 Support & Documentation

- Laravel: https://laravel.com/docs
- Spatie Permission: https://spatie.be/docs/laravel-permission/v6/introduction
- Bootstrap 5: https://getbootstrap.com/docs

---

**Status**: ✅ Production Ready
**Version**: 1.0.0
**Last Updated**: 2024

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
