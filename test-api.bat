@echo off
REM BIR Simulator API Test Script for Windows

setlocal enabledelayedexpansion

set BASE_URL=http://localhost/bir-simulator

echo.
echo ======================================
echo  BIR Simulator API Test
echo ======================================
echo.

REM Create a temporary JSON file
set "json_file=%temp%\invoice_test.json"

(
echo {
echo   "CompInvoiceId": "INV-202312-001",
echo   "IssueDtm": "20231215",
echo   "EisUniqueId": "20231215000000010000001ABCDEfg",
echo   "CorrYN": "N",
echo   "TransClass": "01",
echo   "DocType": "01",
echo   "Rmk1": "Test Invoice",
echo   "SellerInfo": {
echo     "Tin": "123456789012",
echo     "BranchCd": "000001",
echo     "Type": "0",
echo     "RegNm": "Sample Company Inc",
echo     "BusinessNm": "Sample Business Operations",
echo     "Email": "sales@samplecompany.com",
echo     "RegAddr": "123 Main Street, Makati City"
echo   },
echo   "BuyerInfo": {
echo     "Tin": "987654321098",
echo     "BranchCd": "000001",
echo     "RegNm": "John Doe",
echo     "BusinessNm": "Doe Enterprises",
echo     "Email": "john@doeenterprises.com",
echo     "RegAddr": "456 Oak Street, Quezon City"
echo   },
echo   "ItemList": [
echo     {
echo       "Nm": "ITEM001",
echo       "Desc": "Laptop Computer",
echo       "Qty": 5,
echo       "Unit": "PC",
echo       "UnitCost": 50000,
echo       "SalesAmt": 250000,
echo       "RegDscntAmt": 0,
echo       "SpeDscntAmt": 0,
echo       "NetSales": 250000
echo     },
echo     {
echo       "Nm": "ITEM002",
echo       "Desc": "Office Supplies",
echo       "Qty": 100,
echo       "Unit": "BX",
echo       "UnitCost": 500,
echo       "SalesAmt": 50000,
echo       "RegDscntAmt": 5000,
echo       "SpeDscntAmt": 0,
echo       "NetSales": 45000
echo     }
echo   ],
echo   "TotNetItemSales": 295000,
echo   "Discount": {
echo     "ScAmt": 0,
echo     "PwdAmt": 0,
echo     "RegAmt": 0,
echo     "SpeAmt": 0
echo   },
echo   "OtherTaxRev": 0,
echo   "TotNetSalesAftDisct": 295000,
echo   "VATAmt": 35400,
echo   "WithholdIncome": 0,
echo   "WithholdBusVAT": 0,
echo   "WithholdBusPT": 0,
echo   "OtherNonTaxCharge": 0,
echo   "NetAmtPay": 330400,
echo   "PtuNum": 1
echo }
) > "%json_file%"

echo Sending invoice to API...
echo.

REM Use PowerShell to send the request
powershell -NoProfile -Command ^
  "$json = Get-Content '%json_file%' -Raw; $uri = '%BASE_URL%/api/receive_invoice.php'; $response = Invoke-WebRequest -Uri $uri -Method POST -ContentType 'application/json' -Body $json; Write-Host $response.Content"

echo.
echo.
echo ======================================
echo  Test Completed!
echo ======================================
echo.
echo Next Steps:
echo.
echo 1. Login to Admin:
echo    %BASE_URL%/login.php
echo    Username: admin
echo    Password: admin123
echo.
echo 2. View Invoices:
echo    %BASE_URL%/admin/invoices.php
echo.
echo 3. Manage Users:
echo    %BASE_URL%/admin/dashboard.php
echo.

REM Cleanup
del "%json_file%"

pause
