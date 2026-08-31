-- SmartBooks demo data: invoices, items, payments
-- Adding realistic Indian business transactions

-- Invoices (15 total: 8 paid, 5 pending, 2 overdue)
INSERT INTO invoices (invoice_number, customer_id, user_id, invoice_date, due_date, subtotal, tax_rate, tax_amount, discount, total, status, notes, category) VALUES
('INV-202607-0001', 1, 1, '2026-07-03', '2026-07-17', 45000.00, 18.00, 8100.00, 0, 53100.00, 'paid', 'Dell laptop for new joiner', 'Equipment'),
('INV-202607-0002', 2, 1, '2026-07-08', '2026-07-22', 3300.00, 18.00, 594.00, 0, 3894.00, 'paid', 'Mouse + keyboard bulk order', 'Equipment'),
('INV-202607-0003', 3, 2, '2026-07-12', '2026-07-26', 12000.00, 18.00, 2160.00, 500, 13660.00, 'paid', 'Monitor for office', 'Equipment'),
('INV-202607-0004', 5, 1, '2026-07-18', '2026-08-01', 18000.00, 18.00, 3240.00, 0, 21240.00, 'paid', 'Printer for medical store', 'Equipment'),
('INV-202607-0005', 4, 2, '2026-07-22', '2026-08-05', 700.00, 18.00, 126.00, 0, 826.00, 'paid', 'Paper reams + pens', 'Office Expenses'),
('INV-202607-0006', 6, 1, '2026-07-28', '2026-08-11', 4500.00, 18.00, 810.00, 0, 5310.00, 'paid', 'Webcam for video calls', 'Equipment'),
('INV-202607-0007', 7, 2, '2026-07-30', '2026-08-13', 1500.00, 18.00, 270.00, 0, 1770.00, 'paid', 'Headphones for coaching classes', 'Equipment'),
('INV-202607-0008', 8, 1, '2026-08-01', '2026-08-15', 2200.00, 18.00, 396.00, 0, 2596.00, 'paid', 'WiFi router for new office', 'Equipment'),
('INV-202608-0009', 1, 1, '2026-08-05', '2026-08-19', 57000.00, 18.00, 10260.00, 1000, 66260.00, 'pending', 'Laptop + monitor combo deal', 'Equipment'),
('INV-202608-0010', 2, 2, '2026-08-10', '2026-08-24', 5000.00, 18.00, 900.00, 0, 5900.00, 'pending', 'Keyboard bulk order for office', 'Equipment'),
('INV-202608-0011', 3, 1, '2026-08-15', '2026-08-29', 16000.00, 18.00, 2880.00, 0, 18880.00, 'pending', 'Samsung phone for inventory', 'Equipment'),
('INV-202608-0012', 5, 2, '2026-08-18', '2026-09-01', 9500.00, 18.00, 1710.00, 0, 11210.00, 'pending', 'Printer cartridge + paper', 'Office Expenses'),
('INV-202608-0013', 4, 1, '2026-08-20', '2026-09-03', 350.00, 18.00, 63.00, 0, 413.00, 'pending', 'A4 paper ream', 'Office Expenses'),
('INV-202606-0014', 6, 1, '2026-06-15', '2026-06-29', 8000.00, 18.00, 1440.00, 0, 9440.00, 'overdue', 'Office chairs - payment pending since June', 'Equipment'),
('INV-202607-0015', 7, 2, '2026-07-05', '2026-07-19', 4000.00, 18.00, 720.00, 0, 4720.00, 'overdue', 'Bookshelf for coaching class - follow up needed', 'Equipment');

-- Invoice items
INSERT INTO invoice_items (invoice_id, product_id, description, quantity, unit_price, total) VALUES
(1, 1, 'Dell Inspiron 15 Laptop', 1, 45000.00, 45000.00),
(2, 2, 'Logitech Wireless Mouse', 2, 800.00, 1600.00),
(2, 3, 'Cosmic Byte Mechanical Keyboard', 1, 2500.00, 2500.00),
(3, 4, 'LG 24 inch LED Monitor', 1, 12000.00, 12000.00),
(4, 5, 'HP LaserJet Printer', 1, 18000.00, 18000.00),
(5, 6, 'A4 Paper Ream', 1, 350.00, 350.00),
(5, 7, 'Canon Ink Cartridge', 1, 650.00, 650.00),
(6, 8, 'Logitech Webcam C920', 1, 4500.00, 4500.00),
(7, 9, 'Boat Rockerz 450 Headphones', 1, 1500.00, 1500.00),
(8, 10, 'TP-Link WiFi Router', 1, 2200.00, 2200.00),
(9, 1, 'Dell Inspiron 15 Laptop', 1, 45000.00, 45000.00),
(9, 4, 'LG 24 inch LED Monitor', 1, 12000.00, 12000.00),
(10, 3, 'Cosmic Byte Mechanical Keyboard', 2, 2500.00, 5000.00),
(11, 10, 'Samsung Galaxy M34', 1, 16000.00, 16000.00),
(12, 5, 'HP LaserJet Printer', 1, 18000.00, 18000.00),
(12, 6, 'A4 Paper Ream', 5, 350.00, 1750.00),
(13, 6, 'A4 Paper Ream', 1, 350.00, 350.00),
(14, 2, 'Logitech Wireless Mouse', 10, 800.00, 8000.00),
(15, 7, 'Canon Ink Cartridge', 2, 650.00, 1300.00),
(15, 3, 'Cosmic Byte Mechanical Keyboard', 1, 2500.00, 2500.00);

-- Payments (for paid invoices)
INSERT INTO payments (invoice_id, amount, payment_date, payment_method, reference_number) VALUES
(1, 53100.00, '2026-07-03', 'bank_transfer', 'NEFT-20260703-001'),
(2, 3894.00, '2026-07-08', 'upi', 'UPI-GPAY-20260708'),
(3, 13660.00, '2026-07-12', 'bank_transfer', 'NEFT-20260712-003'),
(4, 21240.00, '2026-07-18', 'cheque', 'CHQ-004567'),
(5, 826.00, '2026-07-22', 'cash', 'CASH-001'),
(6, 5310.00, '2026-07-28', 'upi', 'UPI-PHPE-20260728'),
(7, 1770.00, '2026-07-30', 'cash', 'CASH-002'),
(8, 2596.00, '2026-08-01', 'bank_transfer', 'NEFT-20260801-008');
