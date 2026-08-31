# SmartBooks - Billing & Invoice Management System

hey! so this is my PHP/MySQL project for billing and invoicing. I built this while learning PHP backend development. It's not perfect but it works for small businesses.

## what it does

- login system with admin/staff roles
- add and manage customers (with GSTIN support for Indian businesses)
- product catalog with HSN codes
- create invoices with automatic GST calculation (CGST/SGST/IGST)
- track payments (cash, UPI, bank transfer, cheque)
- expense tracking with AI auto-categorization
- PDF invoice generation for printing
- dashboard with revenue summary

### AI Features (the cool part)

I added some smart features using rule-based AI (not machine learning, just clever PHP):

1. **Smart Category Suggestion** - type "office rent" and it auto-categorizes as "Rent & Utilities". works by keyword matching against a predefined list
2. **Anomaly Detection** - flags expenses that are way higher than your average using z-score (statistics stuff)
3. **Revenue Forecasting** - predicts next month's revenue using weighted moving average
4. **Spending Trend Analysis** - tells you if your spending is going up, down, or staying flat
5. **Sentiment Analysis** - analyzes invoice notes for positive/negative keywords

## tech stack

- PHP 8 (vanilla, no frameworks - wanted to learn the basics first)
- MySQL database
- HTML/CSS/JS
- Bootstrap-ish CSS (wrote most of it myself, not gonna lie some styles are from StackOverflow)

## setup

1. make sure you have XAMPP or WAMP installed (I used XAMPP on Windows)
2. start Apache and MySQL
3. open phpMyAdmin and import `database.sql`
4. edit `config.php` if your MySQL password is different (default is empty for XAMPP)
5. put the project folder in `htdocs` (XAMPP) or `www` (WAMP)
6. go to `http://localhost/billing-invoice-system`
7. login with: admin / admin123

## database tables

- `users` - login credentials
- `customers` - customer details with GSTIN
- `products` - product catalog with HSN codes
- `invoices` - invoice headers
- `invoice_items` - line items for each invoice
- `payments` - payment records
- `expenses` - expense tracking (new)

## known issues / TODO

- [ ] the PDF generation is basic, need to make it look more professional
- [ ] should add date range filtering for reports
- [ ] the expense categories are hardcoded, should make them dynamic
- [ ] need to add user registration (currently only admin can add users)
- [ ] the AI forecast needs more data to be accurate (like 6+ months)
- [ ] should probably sanitize inputs better in some places
- [ ] the CSS is a mess in some files, needs cleanup

## author

Aditya Shirsatrao
built as a learning project - if you find bugs, please let me know!
