# BIR Simulator - System Summary

## Project Overview

This is a complete **Invoice Management System** built with PHP and MySQL. It includes a login system, admin dashboard, and REST API for invoice submission.

## What Was Created

### 🎯 Core Components

#### 1. **Authentication System** (`includes/Auth.php`)
- User registration with email
- Secure login with BCrypt password hashing
- Session management
- Admin role verification
- Logout functionality

#### 2. **Database Layer**
- MySQL database: `bir_simulator`
- Users table (for authentication)
- Invoices table (for invoice storage)
- Foreign key relationships
- Default admin user

#### 3. **User Interfaces**

**Login Page** (`login.php`)
- Tabs for Login and Register
- Beautiful gradient design
- Form validation
- Error and success messages

**Home Page** (`index.php`)
- Welcome screen
- Features overview
- Quick navigation
- Responsive design

**Admin Dashboard** (`admin/dashboard.php`)
- Users management
- View all users
- Delete users
- Role assignment
- User statistics

**Invoices List** (`admin/invoices.php`)
- Invoice management
- Status tracking (pending/approved/rejected)
- Statistics dashboard
- Invoice deletion
- Quick status updates

#### 4. **API Endpoint** (`api/receive_invoice.php`)
- POST endpoint for invoice submission
- JSON request/response
- Input validation
- Error handling
- Database storage

#### 5. **Configuration**
- Centralized settings in `config/config.php`
- Database connection in `includes/db.php`
- Easy customization

## Database Structure

### Users Table
```
id (INT) - Primary Key
username (VARCHAR) - Unique username
password (VARCHAR) - Hashed password
email (VARCHAR)
role (ENUM) - 'admin' or 'user'
created_at (TIMESTAMP)
updated_at (TIMESTAMP)
```

### Invoices Table
```
id (INT) - Primary Key
user_id (INT) - Foreign Key to users
invoice_number (VARCHAR) - Unique invoice ID
invoice_json (LONGTEXT) - Full JSON data
company_invoice_id (VARCHAR)
eis_unique_id (VARCHAR)
seller_tin (VARCHAR)
buyer_tin (VARCHAR)
buyer_name (VARCHAR)
total_amount (DECIMAL)
vat_amount (DECIMAL)
status (ENUM) - 'pending', 'approved', 'rejected'
created_at (TIMESTAMP)
updated_at (TIMESTAMP)
```

## Setup Instructions

### 1. Create Database
Run the SQL from `database_setup.sql` in phpMyAdmin or MySQL command line:
```sql
CREATE DATABASE bir_simulator;
CREATE TABLE users (...);
CREATE TABLE invoices (...);
INSERT INTO users (...) VALUES (...);
```

### 2. Access the Application
- **Home**: http://localhost/bir-simulator/
- **Login**: http://localhost/bir-simulator/login.php
- **Admin**: http://localhost/bir-simulator/admin/dashboard.php

### 3. Default Credentials
- Username: `admin`
- Password: `admin123`

## File Structure

```
bir-simulator/
├── index.php                    # Home page
├── login.php                    # Login & Register
├── README.md                    # API Documentation
├── SETUP.md                     # Setup Guide
├── database_setup.sql           # Database SQL
├── test-api.bat                 # Windows test script
├── test-api.sh                  # Linux/Mac test script
├── config/
│   └── config.php              # Configuration
├── includes/
│   ├── db.php                  # DB connection
│   └── Auth.php                # Auth class
├── api/
│   └── receive_invoice.php     # API endpoint
└── admin/
    ├── dashboard.php           # Users management
    ├── invoices.php            # Invoices list
    └── logout.php              # Logout handler
```

## Key Features

✅ **User Authentication**
- Secure registration
- Login with session
- Password hashing
- Logout

✅ **Admin Panel**
- Dashboard with statistics
- User management (view, delete)
- Invoice management (view, update, delete)
- Status tracking

✅ **REST API**
- POST endpoint for invoice submission
- JSON request/response
- Error handling
- Database persistence

✅ **Security**
- BCrypt password hashing
- Session management
- Input validation
- SQL prepared statements

✅ **UI/UX**
- Responsive design
- Modern styling
- Easy navigation
- Clean interface

## API Usage

### Submit Invoice

**Endpoint**: `POST http://localhost/bir-simulator/api/receive_invoice.php`

**Headers**:
```
Content-Type: application/json
```

**Request**:
```json
{
  "CompInvoiceId": "INV-001",
  "IssueDtm": "20231215",
  "EisUniqueId": "20231215...",
  "SellerInfo": {...},
  "BuyerInfo": {...},
  "ItemList": [...],
  "TotNetItemSales": 1000,
  "VATAmt": 120,
  "NetAmtPay": 1120,
  ...
}
```

**Success Response**:
```json
{
  "status": "success",
  "message": "Invoice saved successfully",
  "data": {
    "invoice_id": 1,
    "invoice_number": "INV-001",
    "eis_unique_id": "..."
  }
}
```

**Error Response**:
```json
{
  "status": "error",
  "message": "Error description"
}
```

## Usage Scenarios

### Scenario 1: Register New User
1. Go to `/login.php`
2. Click "Register" tab
3. Enter username, email, password
4. Click "Register"
5. Login with new credentials

### Scenario 2: Submit Invoice via API
1. Prepare JSON invoice data
2. POST to `/api/receive_invoice.php`
3. Receive invoice_id in response
4. Check admin panel for invoice

### Scenario 3: Manage Invoices
1. Login as admin
2. Go to `/admin/invoices.php`
3. View invoices and statistics
4. Change status: pending → approved/rejected
5. Delete invoices if needed

### Scenario 4: Manage Users
1. Login as admin
2. Go to `/admin/dashboard.php`
3. View all registered users
4. Delete users (except yourself)
5. See user roles and dates

## Configuration Options

Edit `config/config.php`:

```php
define('DB_HOST', 'localhost');         // MySQL host
define('DB_USER', 'root');              // MySQL user
define('DB_PASS', '');                  // MySQL password
define('DB_NAME', 'bir_simulator');     // Database name
define('APP_NAME', 'BIR Simulator');    // App name
define('APP_URL', 'http://localhost/bir-simulator'); // App URL
define('SESSION_TIMEOUT', 3600);        // Session timeout (seconds)
```

## Database Credentials

```
Host: localhost
User: root
Password: (empty)
Database: bir_simulator
```

## Testing

### Test API with Windows
```bash
cd c:\xampp\htdocs\bir-simulator
test-api.bat
```

### Test API with Linux/Mac
```bash
cd /opt/lampp/htdocs/bir-simulator
bash test-api.sh
```

### Manual Test with cURL
```bash
curl -X POST http://localhost/bir-simulator/api/receive_invoice.php \
  -H "Content-Type: application/json" \
  -d '{"CompInvoiceId":"INV-001",...}'
```

## Future Enhancements

- [ ] Email notifications
- [ ] PDF export
- [ ] Invoice signatures
- [ ] Multiple API keys
- [ ] Rate limiting
- [ ] Activity logging
- [ ] Batch invoice upload
- [ ] Advanced reporting
- [ ] User permissions
- [ ] Mobile app

## Troubleshooting

### Login fails
- Check MySQL is running
- Verify database exists
- Check credentials in config.php

### API returns 500
- Check JSON format
- Verify required fields
- Check database connection
- Review PHP error logs

### Pages not found
- Check file paths
- Verify Apache is running
- Check file permissions

## Security Notes

⚠️ For development only. For production:
- Change admin password
- Use HTTPS
- Add API authentication
- Implement rate limiting
- Add CSRF protection
- Enable error logging
- Regular backups
- Security updates

## Support Resources

1. **README.md** - API documentation and examples
2. **SETUP.md** - Complete setup guide
3. **test-api.bat** - Windows test script
4. **test-api.sh** - Linux/Mac test script
5. **database_setup.sql** - Database structure

## Quick Reference

| Component | Path | Purpose |
|-----------|------|---------|
| Home | `/index.php` | Welcome page |
| Login | `/login.php` | Auth page |
| API | `/api/receive_invoice.php` | Invoice submission |
| Admin Users | `/admin/dashboard.php` | User management |
| Admin Invoices | `/admin/invoices.php` | Invoice management |
| Config | `/config/config.php` | Settings |
| Database | `database_setup.sql` | Schema |
| Auth | `/includes/Auth.php` | Authentication |
| DB Connection | `/includes/db.php` | Connection |

## Getting Started

1. ✅ Create database with SQL file
2. ✅ Access http://localhost/bir-simulator
3. ✅ Login with admin/admin123
4. ✅ Register new users
5. ✅ Test API endpoint
6. ✅ View invoices in admin
7. ✅ Manage users and invoices

---

**Created**: December 2024
**Version**: 1.0
**Database**: MySQL (localhost)
**Framework**: Vanilla PHP
