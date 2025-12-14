# 🚀 BIR Simulator - Quick Start Guide

## ⚡ 30-Second Setup

1. **Create Database**
   - Open phpMyAdmin: http://localhost/phpmyadmin
   - Create new database: `bir_simulator`
   - Import `database_setup.sql`

2. **Access Application**
   - Home: http://localhost/bir-simulator
   - Login: http://localhost/bir-simulator/login.php

3. **Login**
   - Username: `admin`
   - Password: `admin123`

## 📍 Quick Navigation

| What | URL |
|------|-----|
| Home | http://localhost/bir-simulator/ |
| Login | http://localhost/bir-simulator/login.php |
| Admin Users | http://localhost/bir-simulator/admin/dashboard.php |
| Admin Invoices | http://localhost/bir-simulator/admin/invoices.php |
| API Endpoint | http://localhost/bir-simulator/api/receive_invoice.php |

## 🔑 Default Login

```
Username: admin
Password: admin123
```

## 🔌 API Quick Test

### Windows Users
```bash
test-api.bat
```

### Linux/Mac Users
```bash
bash test-api.sh
```

### Manual cURL
```bash
curl -X POST http://localhost/bir-simulator/api/receive_invoice.php \
  -H "Content-Type: application/json" \
  -d @invoice.json
```

## 📦 What's Included

✅ User Registration & Login  
✅ Admin Dashboard  
✅ Users Management  
✅ Invoice Management  
✅ REST API Endpoint  
✅ Database (MySQL)  
✅ Authentication  
✅ Beautiful UI  

## 📝 Database Info

```
Host: localhost
User: root
Password: (empty)
Database: bir_simulator
```

## 📋 Files Created

```
index.php                    - Home page
login.php                    - Login/Register
database_setup.sql          - Database script
config/config.php           - Configuration
includes/db.php             - Database connection
includes/Auth.php           - Authentication
api/receive_invoice.php     - API endpoint
admin/dashboard.php         - Users management
admin/invoices.php          - Invoices list
admin/logout.php            - Logout
test-api.bat                - Windows test
test-api.sh                 - Linux/Mac test
README.md                   - Documentation
SETUP.md                    - Setup guide
SYSTEM_SUMMARY.md           - System overview
```

## ✨ Key Features

### Login System
- User registration
- Secure login
- Admin authentication
- Session management

### Admin Dashboard
- View all users
- Delete users
- Manage invoices
- Track status
- View statistics

### Invoice Management
- Submit via API
- View history
- Change status
- Track amounts
- Delete records

### REST API
- JSON endpoint
- Error handling
- Data validation
- Auto-save to DB

## 🛠️ Customization

Edit `config/config.php` to change:
- Database host
- Database user
- Database password
- App URL
- Session timeout

## 🔒 Security

⚠️ **Development Only!**

For production:
1. Change admin password
2. Use HTTPS
3. Add API authentication
4. Enable logging
5. Set file permissions
6. Add rate limiting
7. Implement CSRF protection

## 📖 Documentation

- **README.md** - Complete API documentation
- **SETUP.md** - Detailed setup guide
- **SYSTEM_SUMMARY.md** - System overview

## 🎯 Common Tasks

### Register New User
1. Go to login.php
2. Click "Register" tab
3. Enter credentials
4. Click "Register"

### Submit Invoice
1. POST JSON to `/api/receive_invoice.php`
2. Get invoice_id in response
3. Check admin/invoices.php

### Change Invoice Status
1. Login as admin
2. Go to admin/invoices.php
3. Use dropdown to change status
4. Click to apply

### Delete User
1. Login as admin
2. Go to admin/dashboard.php
3. Click "Delete" button
4. Confirm deletion

## ❓ Troubleshooting

### Database Error
- Check MySQL is running
- Verify database created
- Check credentials

### Login Fails
- Clear cookies
- Check username/password
- Verify user exists

### API 500 Error
- Check JSON format
- Verify required fields
- Check MySQL connection

### Pages Not Found
- Verify file paths
- Check Apache running
- Check file permissions

## 🚀 Next Steps

1. ✅ Create database
2. ✅ Login to admin
3. ✅ Register test user
4. ✅ Test API endpoint
5. ✅ Check invoices list
6. 🔒 Change admin password
7. 🛡️ Implement security
8. 📦 Deploy to production

## 📞 Support

Check these files for help:
- **README.md** - API examples
- **SETUP.md** - Detailed setup
- **SYSTEM_SUMMARY.md** - Full overview

## 📊 Sample Invoice JSON

```json
{
  "CompInvoiceId": "INV-001",
  "IssueDtm": "20231215",
  "EisUniqueId": "20231215000000010000001ABC",
  "CorrYN": "N",
  "TransClass": "01",
  "DocType": "01",
  "Rmk1": "Test Invoice",
  "SellerInfo": {
    "Tin": "123456789012",
    "BranchCd": "000001",
    "Type": "0",
    "RegNm": "Company Name",
    "BusinessNm": "Business Name",
    "Email": "company@example.com",
    "RegAddr": "123 Main St"
  },
  "BuyerInfo": {
    "Tin": "987654321098",
    "BranchCd": "000001",
    "RegNm": "Buyer Name",
    "BusinessNm": "Buyer Business",
    "Email": "buyer@example.com",
    "RegAddr": "456 Oak St"
  },
  "ItemList": [
    {
      "Nm": "ITEM001",
      "Desc": "Product",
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
  "Discount": {"ScAmt": 0, "PwdAmt": 0, "RegAmt": 0, "SpeAmt": 0},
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

---

**Version**: 1.0  
**Created**: December 2024  
**Framework**: PHP  
**Database**: MySQL  
**Status**: Ready to Use
