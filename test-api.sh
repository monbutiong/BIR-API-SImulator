#!/bin/bash

# BIR Simulator API Test Script

BASE_URL="http://localhost/bir-simulator"

echo "=== BIR Simulator API Test ==="
echo ""

# Test 1: Send Invoice via API
echo "Test 1: Sending Invoice..."
echo ""

curl -X POST $BASE_URL/api/receive_invoice.php \
  -H "Content-Type: application/json" \
  -d '{
    "CompInvoiceId": "INV-202312-001",
    "IssueDtm": "20231215",
    "EisUniqueId": "20231215000000010000001ABCDEfg",
    "CorrYN": "N",
    "TransClass": "01",
    "DocType": "01",
    "Rmk1": "Test Invoice",
    "SellerInfo": {
      "Tin": "123456789012",
      "BranchCd": "000001",
      "Type": "0",
      "RegNm": "Sample Company Inc",
      "BusinessNm": "Sample Business Operations",
      "Email": "sales@samplecompany.com",
      "RegAddr": "123 Main Street, Makati City"
    },
    "BuyerInfo": {
      "Tin": "987654321098",
      "BranchCd": "000001",
      "RegNm": "John Doe",
      "BusinessNm": "Doe Enterprises",
      "Email": "john@doeenterprises.com",
      "RegAddr": "456 Oak Street, Quezon City"
    },
    "ItemList": [
      {
        "Nm": "ITEM001",
        "Desc": "Laptop Computer",
        "Qty": 5,
        "Unit": "PC",
        "UnitCost": 50000,
        "SalesAmt": 250000,
        "RegDscntAmt": 0,
        "SpeDscntAmt": 0,
        "NetSales": 250000
      },
      {
        "Nm": "ITEM002",
        "Desc": "Office Supplies",
        "Qty": 100,
        "Unit": "BX",
        "UnitCost": 500,
        "SalesAmt": 50000,
        "RegDscntAmt": 5000,
        "SpeDscntAmt": 0,
        "NetSales": 45000
      }
    ],
    "TotNetItemSales": 295000,
    "Discount": {
      "ScAmt": 0,
      "PwdAmt": 0,
      "RegAmt": 0,
      "SpeAmt": 0
    },
    "OtherTaxRev": 0,
    "TotNetSalesAftDisct": 295000,
    "VATAmt": 35400,
    "WithholdIncome": 0,
    "WithholdBusVAT": 0,
    "WithholdBusPT": 0,
    "OtherNonTaxCharge": 0,
    "NetAmtPay": 330400,
    "PtuNum": 1
  }'

echo ""
echo ""
echo "Test completed!"
echo ""
echo "=== Next Steps ==="
echo "1. Login to Admin: $BASE_URL/login.php"
echo "   Username: admin"
echo "   Password: admin123"
echo ""
echo "2. View Invoices: $BASE_URL/admin/invoices.php"
echo "3. Manage Users: $BASE_URL/admin/dashboard.php"
