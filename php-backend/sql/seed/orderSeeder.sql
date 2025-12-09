USE clothify;

-- Order 1: John Doe - Pending
INSERT INTO orders (orderCode, customerId, totalAmount, totalQuantity, discountAmount, status, createdAt)
VALUES ('ORD20241215001', '550e8400-e29b-41d4-a716-446655440002', 998000, 3, 0, 'pending', NOW() - INTERVAL 5 DAY);

-- Link products to order 1
INSERT INTO productOrder (orderCode, productId)
VALUES 
    ('ORD20241215001', 1),  -- Classic White T-Shirt
    ('ORD20241215001', 2);  -- Blue Denim Jeans

-- Order 2: Jane Smith - Paid
INSERT INTO orders (orderCode, customerId, totalAmount, totalQuantity, discountAmount, status, createdAt)
VALUES ('ORD20241216002', '550e8400-e29b-41d4-a716-446655440003', 1698000, 3, 100000, 'paid', NOW() - INTERVAL 4 DAY);

-- Link products to order 2
INSERT INTO productOrder (orderCode, productId)
VALUES 
    ('ORD20241216002', 3),  -- Summer Floral Dress
    ('ORD20241216002', 5);  -- Casual Sneakers

-- Order 3: Jane Smith - Shipped
INSERT INTO orders (orderCode, customerId, totalAmount, totalQuantity, discountAmount, status, createdAt)
VALUES ('ORD20241217003', '550e8400-e29b-41d4-a716-446655440003', 298000, 2, 0, 'shipped', NOW() - INTERVAL 3 DAY);

-- Link products to order 3
INSERT INTO productOrder (orderCode, productId)
VALUES 
    ('ORD20241217003', 6);  -- Wool Beanie

-- Order 4: Mike Wilson - Completed
INSERT INTO orders (orderCode, customerId, totalAmount, totalQuantity, discountAmount, status, created_at)
VALUES ('ORD20241218004', '550e8400-e29b-41d4-a716-446655440004', 1498000, 2, 50000, 'completed', NOW() - INTERVAL 2 DAY);

-- Link products to order 4
INSERT INTO productOrder (orderCode, productId)
VALUES 
    ('ORD20241218004', 4),  -- Black Leather Jacket
    ('ORD20241218004', 1);  -- Classic White T-Shirt

-- Order 5: John Doe - Cancelled
INSERT INTO orders (orderCode, customerId, totalAmount, totalQuantity, discountAmount, status, created_at)
VALUES ('ORD20241219005', '550e8400-e29b-41d4-a716-446655440002', 599000, 1, 0, 'cancelled', NOW() - INTERVAL 1 DAY);

-- Link products to order 5
INSERT INTO productOrder (orderCode, productId)
VALUES 
    ('ORD20241219005', 2);  -- Blue Denim Jeans

-- Order 6: Mike Wilson - Pending
INSERT INTO orders (orderCode, customerId, totalAmount, totalQuantity, discountAmount, status, created_at)
VALUES ('ORD20241220006', '550e8400-e29b-41d4-a716-446655440004', 799000, 1, 0, 'pending', NOW());

-- Link products to order 6
INSERT INTO productOrder (orderCode, productId)
VALUES 
    ('ORD20241220006', 3);  -- Summer Floral Dress

