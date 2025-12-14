# BIR Simulator - Complete Setup Guide

## Quick Start (5 Minutes)

### Step 1: Database Setup

**Option A: Using phpMyAdmin**
1. Open http://localhost/phpmyadmin in your browser
2. Click "New" to create a new database
3. Name it: `bir_simulator`
4. Click "Create"
5. Select the `bir_simulator` database
6. Go to the "SQL" tab
7. Copy and paste the SQL from `database_setup.sql`
8. Click "Execute"

**Option B: Using MySQL Command Line**
```bash
mysql -u root -p < database_setup.sql
```

### Step 2: Verify Installation

1. Open http://localhost/bir-simulator in your browser
2. You should see the home page
3. Click "Login" button

### Step 3: Default Login

- **Username**: `admin`
- **Password**: `admin123`

## File Structure

```
bir-simulator/
│
├── index.php                    # Home page
├── login.php                    # Login & Register
├── README.md                    # Main documentation
├── SETUP.md                     # This file
├── database_setup.sql           # Database SQL
├── test-api.bat                 # Windows API test script
├── test-api.sh                  # Linux/Mac API test script
│
├── config/
│   └── config.php              # App configuration
│
├── includes/
│   ├── db.php                  # Database connection
│   └── Auth.php                # Authentication class
│
├── api/
│   └── receive_invoice.php     # API endpoint (POST)
│
└── admin/
    ├── dashboard.php           # Users management
    ├── invoices.php            # Invoices list
    └── logout.php              # Logout handler
```

## Features Overview

### 🔐 Authentication System
- User registration
- Secure login with password hashing (BCrypt)
- Session management
- Admin role assignment

### 📊 Admin Dashboard
- **Users Management**: View, create, and delete users
- **Invoices Management**: Track invoice status (pending/approved/rejected)
- **Statistics**: View total invoices, amounts, and VAT

### 🔌 API Endpoint
- **URL**: `/api/receive_invoice.php`
- **Method**: POST
- **Content-Type**: application/json
- **Response**: JSON with status and invoice ID

### 📝 Invoice Management
- Submit invoices via API
- View invoice history
- Change invoice status
- Track VAT and amounts
- View buyer/seller information

## API Documentation

### Send Invoice

**Endpoint**: `POST /api/receive_invoice.php`

**Headers**:
```
Content-Type: application/json
```

**Request Body** (JSON):
```json
{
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
    "RegNm": "Company Name",
    "BusinessNm": "Business Name",
    "Email": "company@example.com",
    "RegAddr": "Address"
  },
  "BuyerInfo": {
    "Tin": "987654321098",
    "BranchCd": "000001",
    "RegNm": "Buyer Name",
    "BusinessNm": "Buyer Business",
    "Email": "buyer@example.com",
    "RegAddr": "Buyer Address"
  },
  "ItemList": [
    {
      "Nm": "ITEM001",
      "Desc": "Item Description",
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
}
```

**Success Response** (201):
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

**Error Response** (400/409/500):
```json
{
  "status": "error",
  "message": "Error description"
}
```

## Testing the API

### Windows Users

Run the provided batch file:
```bash
test-api.bat
```

### Linux/Mac Users

Run the provided shell script:
```bash
bash test-api.sh
```

### Manual Testing with cURL

```bash
curl -X POST http://localhost/bir-simulator/api/receive_invoice.php \
  -H "Content-Type: application/json" \
  -d @invoice.json
```

### Manual Testing with PowerShell

```powershell
$body = Get-Content invoice.json -Raw
Invoke-WebRequest -Uri "http://localhost/bir-simulator/api/receive_invoice.php" `
  -Method POST `
  -ContentType "application/json" `
  -Body $body
```

## Database Schema

### Users Table
```sql
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### Invoices Table
```sql
CREATE TABLE invoices (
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
```

## User Roles

### Admin
- Access to admin dashboard
- View all users
- Delete users
- View all invoices
- Change invoice status
- Manage system

### User
- Register and login
- Submit invoices (via API)
- View own invoices (future feature)

## Configuration

Edit `config/config.php` to change settings:

```php
define('DB_HOST', 'localhost');      // Database host
define('DB_USER', 'root');           // Database user
define('DB_PASS', '');               // Database password
define('DB_NAME', 'bir_simulator');  // Database name
define('APP_NAME', 'BIR Simulator');
define('APP_URL', 'http://localhost/bir-simulator');
define('SESSION_TIMEOUT', 3600);     // Session timeout (seconds)
```

## Troubleshooting

### Database Connection Error
- Check if MySQL is running
- Verify credentials in `config/config.php`
- Ensure database `bir_simulator` exists

### Login Not Working
- Clear browser cookies
- Check if user exists in database
- Verify password is correct

### API Returns 500 Error
- Check PHP error logs
- Ensure JSON is valid
- Verify all required fields are present
- Check database connection

### Files Not Found
- Verify file paths are correct
- Check file permissions
- Ensure `.php` files are in correct directories

## Security Recommendations

⚠️ **This is a development/demo system. For production:**

1. **Change Admin Password**
   - Login as admin
   - Change default password immediately

2. **Use HTTPS**
   - Install SSL certificate
   - Update `APP_URL` to https://

3. **Add API Authentication**
   - Implement API key system
   - Add bearer token validation
   - Rate limiting

4. **Database Security**
   - Use strong password for MySQL
   - Restrict MySQL access
   - Regular backups

5. **Input Validation**
   - Validate all JSON inputs
   - Sanitize all outputs
   - Add CSRF protection

6. **Logging**
   - Log all API requests
   - Log user actions
   - Monitor for suspicious activity

7. **Permissions**
   - Set proper file permissions (644 for files, 755 for directories)
   - Restrict admin access by IP
   - Use VPN for production access

## Useful Commands

### Create Database from SQL File
```bash
mysql -u root bir_simulator < database_setup.sql
```

### Backup Database
```bash
mysqldump -u root bir_simulator > backup.sql
```

### Restore Database
```bash
mysql -u root bir_simulator < backup.sql
```

### Change Directory Permissions
```bash
chmod -R 755 /path/to/bir-simulator
```

## Support & Updates

- Check `README.md` for API documentation
- Review `database_setup.sql` for database structure
- Run test scripts for API validation
- Check error logs in `/admin/` pages

## Next Steps

1. ✅ Install and setup database
2. ✅ Login with admin credentials
3. ✅ Create test users
4. ✅ Test API endpoint
5. ✅ Verify invoice submission
6. ✅ Check invoice list in admin
7. ⚙️ Customize for your needs
8. 🔒 Implement security measures
9. 📦 Deploy to production

---

**Last Updated**: December 2024
**Version**: 1.0
