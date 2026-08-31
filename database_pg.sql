-- SmartBooks - Billing & Invoice Management System
-- PostgreSQL schema
-- last updated: aug 2026

CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    role VARCHAR(20) DEFAULT 'staff' CHECK (role IN ('admin', 'staff')),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE customers (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    address TEXT,
    city VARCHAR(50),
    state VARCHAR(50) DEFAULT 'Maharashtra',
    gstin VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    unit VARCHAR(20) DEFAULT 'piece',
    stock INTEGER DEFAULT 0,
    hsn_code VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE invoices (
    id SERIAL PRIMARY KEY,
    invoice_number VARCHAR(20) UNIQUE NOT NULL,
    customer_id INTEGER NOT NULL REFERENCES customers(id),
    user_id INTEGER NOT NULL REFERENCES users(id),
    invoice_date DATE NOT NULL,
    due_date DATE,
    subtotal DECIMAL(10,2) NOT NULL,
    tax_rate DECIMAL(5,2) DEFAULT 18.00,
    tax_amount DECIMAL(10,2) NOT NULL,
    discount DECIMAL(10,2) DEFAULT 0,
    total DECIMAL(10,2) NOT NULL,
    status VARCHAR(20) DEFAULT 'pending' CHECK (status IN ('paid', 'pending', 'overdue')),
    notes TEXT,
    category VARCHAR(50) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE invoice_items (
    id SERIAL PRIMARY KEY,
    invoice_id INTEGER NOT NULL REFERENCES invoices(id) ON DELETE CASCADE,
    product_id INTEGER NOT NULL REFERENCES products(id),
    description VARCHAR(200),
    quantity INTEGER NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    total DECIMAL(10,2) NOT NULL
);

CREATE TABLE payments (
    id SERIAL PRIMARY KEY,
    invoice_id INTEGER NOT NULL REFERENCES invoices(id),
    amount DECIMAL(10,2) NOT NULL,
    payment_date DATE NOT NULL,
    payment_method VARCHAR(20) DEFAULT 'cash' CHECK (payment_method IN ('cash', 'bank_transfer', 'cheque', 'upi', 'online')),
    reference_number VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE expenses (
    id SERIAL PRIMARY KEY,
    description VARCHAR(255) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    category VARCHAR(50),
    expense_date DATE NOT NULL,
    auto_categorized BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default admin user (password: admin123)
INSERT INTO users (username, password, full_name, email, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Priya Sharma', 'priya.smartbooks@gmail.com', 'admin'),
('staff1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Rahul Verma', 'rahul.smartbooks@gmail.com', 'staff');

INSERT INTO customers (name, email, phone, address, city, state, gstin) VALUES
('Rajesh Traders', 'rajesh.r@rediffmail.com', '9876543210', '123 FC Road, Near MIT College', 'Pune', 'Maharashtra', '27AABCR1234M1Z5'),
('Sharma Electronics', 'sharma.elec@gmail.com', '9876543211', '456 Laxmi Road, Opp ICICI Bank', 'Pune', 'Maharashtra', '27BBCSH5678N2A3'),
('Patil Enterprises', 'patil.ent@outlook.com', '9876543212', '789 Station Road, Near Railway Station', 'Solapur', 'Maharashtra', '27CCCPA9012P3B7'),
('Gupta & Sons', 'gupta.sons@yahoo.com', '9876543213', '23 Nehru Nagar, Behind Bus Stand', 'Nashik', 'Maharashtra', '27DDDGU3456Q4C1'),
('Joshi Medical Store', 'joshi.medical@gmail.com', '9876543214', '56 Market Yard, Gate No. 3', 'Ahmednagar', 'Maharashtra', '27EEEJO7890R5D5'),
('Khan Auto Parts', 'khan.auto@gmail.com', '9876543215', '89 MG Road, Near Petrol Pump', 'Mumbai', 'Maharashtra', '27FFFKH1234S6E9'),
('Desai Coaching Classes', 'desai.coaching@gmail.com', '9876543216', '34 Tilak Road, Opp Sarasbaug', 'Pune', 'Maharashtra', '27GGGDE5678T7F3'),
('Mehta Garments', 'mehta.garments@gmail.com', '9876543217', '67 Gandhi Market, Near Dagdusheth', 'Pune', 'Maharashtra', '27HHHME9012U8G7');

INSERT INTO products (name, description, price, unit, stock, hsn_code) VALUES
('Dell Inspiron 15 Laptop', 'Intel i5, 8GB RAM, 512GB SSD', 45000.00, 'piece', 50, '8471'),
('Logitech Wireless Mouse', 'M350 Silent Click, 2yr battery', 800.00, 'piece', 200, '8471'),
('Cosmic Byte Mechanical Keyboard', 'RGB, Blue switches, USB-C', 2500.00, 'piece', 100, '8471'),
('LG 24 inch LED Monitor', 'Full IPS Panel, 75Hz', 12000.00, 'piece', 30, '8528'),
('HP LaserJet Printer', 'Pro M404dn, Auto Duplex', 18000.00, 'piece', 20, '8443'),
('A4 Paper Ream', 'JK Copier 500 sheets', 350.00, 'ream', 150, '4819'),
('Canon Ink Cartridge', 'PG-745 Black', 650.00, 'piece', 80, '8443'),
('Logitech Webcam C920', '1080p, Auto Focus', 4500.00, 'piece', 25, '8525'),
('Boat Rockerz 450 Headphones', 'Bluetooth, 15hr battery', 1500.00, 'piece', 60, '8518'),
('TP-Link WiFi Router', 'Archer C6, Dual Band', 2200.00, 'piece', 40, '8517');

INSERT INTO expenses (description, amount, category, expense_date, auto_categorized) VALUES
('Office rent for August', 25000.00, 'Rent & Utilities', '2026-08-01', FALSE),
('Electricity bill', 3500.00, 'Rent & Utilities', '2026-08-05', TRUE),
('Staff salary - Priya', 18000.00, 'Salaries', '2026-08-01', FALSE),
('Staff salary - Rahul', 15000.00, 'Salaries', '2026-08-01', FALSE),
('Tea and snacks for clients', 450.00, 'Office Expenses', '2026-08-10', TRUE),
('Petrol for delivery', 800.00, 'Travel', '2026-08-12', TRUE),
('Google Ads - August', 5000.00, 'Marketing', '2026-08-15', TRUE),
('Printer paper', 350.00, 'Office Expenses', '2026-08-18', TRUE),
('Internet bill - Airtel', 1200.00, 'Rent & Utilities', '2026-08-20', TRUE),
('Client meeting lunch', 650.00, 'Office Expenses', '2026-08-22', TRUE);
