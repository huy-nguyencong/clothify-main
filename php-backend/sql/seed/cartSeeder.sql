USE clothify;

-- Insert sample carts for customers
-- Note: These carts are linked to products via product_cart table

-- Cart for John Doe (customer_id: 550e8400-e29b-41d4-a716-446655440002)
INSERT INTO carts (customer_id, quantity, price, created_at)
VALUES 
    ('550e8400-e29b-41d4-a716-446655440002', 2, 199000, NOW() - INTERVAL 2 DAY),
    ('550e8400-e29b-41d4-a716-446655440002', 1, 599000, NOW() - INTERVAL 1 DAY);

-- Link products to John's carts
INSERT INTO product_cart (cart_id, product_id)
VALUES 
    (1, 1),  -- Classic White T-Shirt
    (2, 2);  -- Blue Denim Jeans

-- Cart for Jane Smith (customer_id: 550e8400-e29b-41d4-a716-446655440003)
INSERT INTO carts (customer_id, quantity, price, created_at)
VALUES 
    ('550e8400-e29b-41d4-a716-446655440003', 1, 799000, NOW() - INTERVAL 3 DAY),
    ('550e8400-e29b-41d4-a716-446655440003', 1, 899000, NOW() - INTERVAL 1 DAY),
    ('550e8400-e29b-41d4-a716-446655440003', 2, 149000, NOW());

-- Link products to Jane's carts
INSERT INTO product_cart (cart_id, product_id)
VALUES 
    (3, 3),  -- Summer Floral Dress
    (4, 5),  -- Casual Sneakers
    (5, 6);  -- Wool Beanie

-- Cart for Mike Wilson (customer_id: 550e8400-e29b-41d4-a716-446655440004)
INSERT INTO carts (customer_id, quantity, price, created_at)
VALUES 
    ('550e8400-e29b-41d4-a716-446655440004', 1, 1299000, NOW() - INTERVAL 5 DAY),
    ('550e8400-e29b-41d4-a716-446655440004', 1, 199000, NOW() - INTERVAL 2 DAY);

-- Link products to Mike's carts
INSERT INTO product_cart (cart_id, product_id)
VALUES 
    (6, 4),  -- Black Leather Jacket
    (7, 1);  -- Classic White T-Shirt

