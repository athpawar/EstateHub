# EstateHub - Modern Real Estate Platform

A comprehensive real estate platform built with PHP, featuring property listings, token-based reservations, complete purchase workflow, and advanced admin management system.

## 🏠 Overview

EstateHub is a full-featured real estate platform that enables users to browse properties, make token payments for reservations, and complete full property purchases. The platform includes separate interfaces for customers and administrators, with robust security features and modern UI/UX design.

## ✨ Key Features

### 🌟 Public Features
- **Modern Homepage**: Hero section with villa imagery, statistics, customer testimonials
- **Advanced Property Search**: Filter by city, type, price range with pagination
- **Property Details**: Comprehensive property information with image galleries
- **Token Reservation System**: Secure property reservation with token payments
- **Complete Purchase Workflow**: Full property purchase after token payment
- **Contact System**: Contact form with admin management
- **About & Contact Pages**: Professional company information

### 👥 User Management
- **Customer Registration/Login**: Secure authentication with role-based access
- **User Dashboard**: Profile management, payment history, owned properties
- **Property Ownership Tracking**: View purchased properties and transaction history

### 🔧 Admin Panel
- **Comprehensive Dashboard**: Statistics overview with real-time data
- **Advanced Property Management**: Add, edit, delete properties with sophisticated multi-image system
- **Professional Photo Management**: Dedicated photo gallery system with comprehensive image controls
  - **Multi-Image Upload**: Drag-and-drop interface with batch upload capabilities
  - **Smart Main Image Management**: Automatic fallback when main image is deleted
  - **Gallery Operations**: Individual photo delete, bulk delete, and set-as-main functionality
  - **Image Quality Controls**: Format validation, size limits, and optimization
  - **Broken Link Detection**: Automatic cleanup of invalid image references
- **Token Payment Management**: View and update payment statuses with complete workflow tracking
- **Contact Message Management**: Handle customer inquiries with status tracking and response workflow
- **Token Settings Configuration**: Flexible token amount calculation (fixed or percentage-based)
- **Purchase Management**: Track completed property purchases with full audit trail

### 💳 Payment & Purchase System
- **Token Payment Simulation**: Realistic payment forms with Card/UPI options and validation
- **Complete Purchase Workflow**: Full property purchase process after token payment
- **Automatic Status Management**: Properties automatically marked as sold and removed from listings
- **Transaction History**: Complete audit trail with payment references and purchase records
- **User Dashboard Integration**: Customers can track payments and complete purchases from dashboard

## 🛠 Technology Stack

### Backend
- **PHP 8+** with MySQLi for database operations
- **Secure Authentication** with password hashing and session management
- **CSRF Protection** on all forms
- **Prepared Statements** for SQL injection prevention
- **File Upload Security** with validation and sanitization

### Frontend
- **Tailwind CSS** for modern, responsive design
- **Vanilla JavaScript** for interactive elements
- **Progressive Enhancement** for accessibility
- **Mobile-First Design** approach

### Database
- **MySQL 8+** with optimized schema design
- **Foreign Key Constraints** for data integrity
- **Indexed Columns** for performance
- **Transaction Support** for data consistency

## 📊 Database Schema

### Core Tables
```sql
users                 # Customer and admin accounts
properties           # Property listings with details
property_images      # Multiple images per property
property_purchases   # Completed property purchases
token_payments       # Token payment transactions
token_settings       # Token calculation configuration
contact_messages     # Customer contact inquiries
```

### Key Relationships
- Users → Token Payments (1:N)
- Properties → Property Images (1:N)
- Properties → Token Payments (1:N)
- Token Payments → Property Purchases (1:1)

## 🚀 Installation & Setup

### Prerequisites
- **XAMPP/WAMP** or similar local server environment
- **PHP 8.0+**
- **MySQL 8.0+**
- **Web browser** with JavaScript enabled

### Quick Setup
1. **Clone/Download** the project to your web server directory:
   ```
   htdocs/EstateHub/
   ```

2. **Database Setup** (Choose one method):
   
   **Method A - Automatic Setup:**
   ```
   Visit: http://localhost/EstateHub/setup-database.php
   ```
   
   **Method B - Manual Import:**
   ```sql
   Import database.sql into MySQL
   ```

3. **Configure Database** (if needed):
   ```php
   // Edit includes/config.php
   $DB_HOST = 'localhost';
   $DB_USER = 'root';
   $DB_PASS = '';
   $DB_NAME = 'estatehub';
   ```

4. **Set Permissions**:
   ```
   Ensure uploads/ directory is writable
   ```

5. **Access Application**:
   ```
   http://localhost/EstateHub/
   ```

### Default Admin Account
- **Email**: `admin@estate.com`
- **Password**: `Admin@12345`

## 📁 Project Structure

```
EstateHub/
├── admin/                    # Admin panel pages
│   ├── index.php            # Admin dashboard
│   ├── properties.php       # Property management
│   ├── property-add.php     # Add new property
│   ├── property-edit.php    # Edit property
│   ├── property-photos.php  # Comprehensive photo management system
│   ├── token-payments.php   # Payment management
│   ├── token-settings.php   # Token configuration
│   ├── contact-messages.php # Contact management
│   └── login.php           # Admin login
├── assets/                  # Static assets
│   ├── js/app.js           # JavaScript functionality
│   └── ladera-villa-ubud.jpg # Hero image
├── includes/               # Shared PHP components
│   ├── config.php         # Database & core functions
│   ├── auth.php           # Authentication functions
│   ├── header.php         # Common header
│   └── footer.php         # Common footer
├── uploads/               # User uploaded files
│   ├── properties/        # Property images
│   └── images/           # Other images
├── user/                 # Customer dashboard
│   └── dashboard.php     # User dashboard
├── index.php            # Homepage
├── properties.php       # Property listings
├── property.php         # Property details
├── payment.php          # Token payment
├── payment-success.php  # Payment confirmation
├── purchase-property.php # Complete purchase
├── purchase-success.php # Purchase confirmation
├── contact.php          # Contact form
├── about.php           # About page
├── login.php           # User login
├── register.php        # User registration
├── logout.php          # Logout handler
├── database.sql        # Database schema
├── setup-database.php  # Automatic setup
└── README.md          # This file
```

## 🔐 Security Features

### Authentication & Authorization
- **Secure Password Hashing** using PHP's `password_hash()`
- **Role-Based Access Control** (Customer/Admin)
- **Session Management** with secure logout
- **CSRF Token Protection** on all forms

### Data Security
- **SQL Injection Prevention** with prepared statements
- **XSS Protection** with output escaping
- **File Upload Validation** (type, size, extension)
- **Input Sanitization** and validation

### Privacy & Compliance
- **Price Visibility Control** (login required)
- **Secure File Storage** outside web root
- **Error Handling** without information disclosure

## 🎯 User Workflows

### Customer Journey
1. **Browse Properties** → Filter and search listings
2. **View Details** → Login to see pricing
3. **Pay Token** → Reserve property with token payment
4. **Complete Purchase** → Full property purchase
5. **Manage Properties** → View owned properties in dashboard

### Admin Workflow
1. **Dashboard Overview** → Monitor platform statistics
2. **Manage Properties** → Add, edit, delete listings
3. **Handle Payments** → Process token payments and purchases
4. **Customer Support** → Manage contact inquiries
5. **System Configuration** → Adjust token settings

## 📈 Platform Statistics

- **100+ Premium Properties** across 6+ cities
- **200+ Happy Customers** with 4.9/5 rating
- **98% Satisfaction Rate** with comprehensive support
- **Advanced Search** with multiple filter options
- **Secure Payment Processing** with multiple methods

## 🌟 Advanced Features

### Property Management
- **Professional Photo System**: Comprehensive image management with advanced controls
  - **Dedicated Photo Management Page**: Full-featured admin interface (`admin/property-photos.php`)
  - **Current Main Image Section**: Visual main image display with replace/delete/clear options
  - **Multi-Image Upload**: Batch upload with format validation and 5MB size limits
  - **Interactive Gallery**: Grid layout with hover effects and individual action buttons
  - **Smart Main Image Logic**: Automatic selection when current main is deleted
  - **Bulk Operations**: Delete all photos with automatic main image cleanup
  - **Image Status Indicators**: Clear visual badges for main image designation
  - **Broken Link Handling**: Detection and cleanup of invalid image references
  - **Upload Controls**: Replace main image or upload new main when none exists
- **Multi-Image Upload** with drag-and-drop interface and live preview
- **Smart Image Management**: Automatic main image fallback and broken link detection
- **Property Status Tracking** (for_sale, sold, blocked) with automatic workflow management
- **Comprehensive Property Details** (bedrooms, bathrooms, area, pricing, etc.)
- **Location-Based Search** with advanced filtering and pagination

### Payment System
- **Flexible Token Calculation** (fixed amount or percentage-based with admin configuration)
- **Multiple Payment Methods** (Card/UPI simulation with realistic forms and validation)
- **Complete Purchase Workflow** (token → reservation → full purchase → ownership)
- **Transaction History** with unique reference numbers and status tracking
- **Automatic Status Updates** throughout entire purchase process

### User Experience
- **Interactive Image Galleries** with modal viewers and smooth animations
- **Responsive Design** optimized for all devices and screen sizes
- **Progressive Enhancement** ensuring accessibility and performance
- **Professional UI/UX** with hover effects, transitions, and micro-interactions
- **Fast Loading** with optimized assets and efficient database queries

## 🚀 Getting Started

1. **Setup Environment**: Install XAMPP and start Apache/MySQL
2. **Deploy Code**: Extract to htdocs/EstateHub/
3. **Initialize Database**: Run setup-database.php or import database.sql
4. **Access Platform**: Visit http://localhost/EstateHub/
5. **Admin Access**: Login with admin@estate.com / Admin@12345
6. **Test Features**: Create customer account and test property workflow

## 📞 Support & Documentation

For detailed technical documentation, see `codereview.md` which includes:
- Complete architecture analysis
- Frontend implementation details
- Backend security review
- Database design evaluation
- Performance optimization recommendations

## 🔄 Version Information

- **Version**: 1.0.0
- **PHP Version**: 8.0+
- **MySQL Version**: 8.0+
- **Last Updated**: December 2024

---

**EstateHub** - Your trusted partner in real estate technology.