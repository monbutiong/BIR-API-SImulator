# BIR Simulator - Invoice Management System

A simple invoice management system with login, API endpoint, and admin dashboard.

## Setup Instructions

### 1. Database Setup

1. Open **phpMyAdmin** (http://localhost/phpmyadmin)
2. Create a new database named `bir_simulator`
3. Go to the **SQL** tab and paste the contents of `database_setup.sql`
4. Click **Execute**

Or run this SQL directly:
```sql
CREATE DATABASE IF NOT EXISTS bir_simulator;
USE bir_simulator;

CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS invoices (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    invoice_number VARCHAR(100) UNIQUE NOT NULL,
    invoice_json LONGTEXT NOT NULL,
    company_invoice_id VARCHAR(100),
    eis_unique_id VARCHAR(255),
    seller_tin VARCHAR(50),
    buyer_tin VARCHAR(50),
    buyer_name VARCHAR(255),
    total_amount DECIMAL(15, 2),
    vat_amount DECIMAL(15, 2),
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

INSERT INTO users (username, password, email, role) VALUES 
('admin', '$2y$10$qIhS8b5PU2qVfElKfJWmM.VcVHgPkPgMqXrx3a6MjPqI.xG0L8QFW', 'admin@bir.com', 'admin');
```

### 2. File Structure

```
bir-simulator/
├── index.php                    # Home page
├── login.php                    # Login/Register page
├── database_setup.sql           # Database setup script
├── config/
│   └── config.php              # Configuration file
├── includes/
│   ├── db.php                  # Database connection
│   └── Auth.php                # Authentication class
├── api/
│   └── receive_invoice.php     # API endpoint
└── admin/
    ├── dashboard.php           # Users management
    ├── invoices.php            # Invoices list
    └── logout.php              # Logout handler
```

## Usage

### 1. Login to Admin Dashboard

**URL:** `http://localhost/bir-simulator/login.php`

**Default Credentials:**
- Username: `admin`
- Password: `admin123`

### 2. Register New User

From the login page, click the **Register** tab and create a new account.

### 3. Send Invoice via API

**Endpoint:** `http://localhost/bir-simulator/api/receive_invoice.php`

**Method:** `POST`

**Content-Type:** `application/json`

**Example Request:**
```bash
curl -X POST http://localhost/bir-simulator/api/receive_invoice.php \
  -H "Content-Type: application/json" \
  -d '{
    "CompInvoiceId": "INV-001",
    "IssueDtm": "20231215",
    "EisUniqueId": "202312150000000100000001",
    "CorrYN": "N",
    "TransClass": "01",
    "DocType": "01",
    "Rmk1": "",
    "SellerInfo": {
      "Tin": "123456789012",
      "BranchCd": "000001",
      "Type": "0",
      "RegNm": "Sample Company",
      "BusinessNm": "Sample Business",
      "Email": "company@example.com",
      "RegAddr": "123 Main St"
    },
    "BuyerInfo": {
      "Tin": "987654321098",
      "BranchCd": "000001",
      "RegNm": "John Doe",
      "BusinessNm": "Doe Enterprises",
      "Email": "john@example.com",
      "RegAddr": "456 Oak St"
    },
    "ItemList": [
      {
        "Nm": "ITEM001",
        "Desc": "Product Description",
        "Qty": 10,
        "Unit": "PC",
        "UnitCost": 100,
        "SalesAmt": 1000,
        "RegDscntAmt": 0,
        "SpeDscntAmt": 0,
        "NetSales": 1000
      }
    ],
    "TotNetItemSales": 1000,
    "Discount": {
      "ScAmt": 0,
      "PwdAmt": 0,
      "RegAmt": 0,
      "SpeAmt": 0
    },
    "OtherTaxRev": 0,
    "TotNetSalesAftDisct": 1000,
    "VATAmt": 120,
    "WithholdIncome": 0,
    "WithholdBusVAT": 0,
    "WithholdBusPT": 0,
    "OtherNonTaxCharge": 0,
    "NetAmtPay": 1120,
    "PtuNum": 1
  }'
```

**Success Response:**
```json
{
  "status": "success",
  "message": "Invoice saved successfully",
  "data": {
    "invoice_id": 1,
    "invoice_number": "INV-001",
    "eis_unique_id": "202312150000000100000001"
  }
}
```

### 4. Admin Dashboard Features

#### Users Management (`/admin/dashboard.php`)
- View all registered users
- Delete users
- See user roles and registration dates

#### Invoices Management (`/admin/invoices.php`)
- View all submitted invoices
- See invoice statistics (total, pending, approved, rejected)
- Change invoice status (pending → approved → rejected)
- Delete invoices
- View invoice details and amounts

## Database Configuration

Located in `config/config.php`:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'bir_simulator');
```

## Security Notes

⚠️ **For Development Only** - This is a basic system for demonstration. For production:

1. Change default admin password
2. Add rate limiting to API endpoints
3. Implement API key authentication
4. Use HTTPS instead of HTTP
5. Add input validation and sanitization
6. Implement CSRF protection
7. Add activity logging
8. Implement proper error handling
9. Use environment variables for configuration

## Features

✅ User Registration & Login  
✅ Admin Dashboard  
✅ Users Management (CRUD)  
✅ API Endpoint for Invoice Submission  
✅ Invoice Management (CRUD)  
✅ Invoice Status Tracking  
✅ Statistics Dashboard  
✅ Session Management  
✅ Password Hashing (BCrypt)  

## Support

For issues or questions, please check the configuration and ensure:
- MySQL is running
- Database is created correctly
- Proper file permissions are set
- XAMPP Apache server is running
