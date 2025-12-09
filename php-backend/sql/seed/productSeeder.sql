USE clothify;

INSERT INTO
    products (
        name,
        description,
        price,
        stock,
        category_id,
        slug,
        admin_id
    )
VALUES (
        'Classic White T-Shirt',
        'Áo thun trắng cổ điển, chất cotton 100%',
        199000,
        50,
        1,
        'classic-white-tshirt',
        '550e8400-e29b-41d4-a716-446655440001'
    ),
    (
        'Blue Denim Jeans',
        'Quần jean xanh dương màu đậm, bền bỉ',
        599000,
        30,
        2,
        'blue-denim-jeans',
        '550e8400-e29b-41d4-a716-446655440001'
    ),
    (
        'Summer Floral Dress',
        'Váy hoa mùa hè, nhẹ và thoáng mát',
        799000,
        25,
        3,
        'summer-floral-dress',
        '550e8400-e29b-41d4-a716-446655440001'
    ),
    (
        'Black Leather Jacket',
        'Áo khoác da đen cao cấp',
        1299000,
        15,
        4,
        'black-leather-jacket',
        '550e8400-e29b-41d4-a716-446655440001'
    ),
    (
        'Casual Sneakers',
        'Giày sneaker trắng casual',
        899000,
        40,
        5,
        'casual-sneakers',
        '550e8400-e29b-41d4-a716-446655440001'
    ),
    (
        'Wool Beanie',
        'Mũ len ấm áp mùa đông',
        149000,
        60,
        6,
        'wool-beanie',
        '550e8400-e29b-41d4-a716-446655440001'
    );

-- Insert Product Images
INSERT INTO
    product_images (product_id, image)
VALUES (
        1,
        '/uploads/products/tshirt-1.jpg'
    ),
    (
        1,
        '/uploads/products/tshirt-2.jpg'
    ),
    (
        2,
        '/uploads/products/jeans-1.jpg'
    ),
    (
        3,
        '/uploads/products/dress-1.jpg'
    ),
    (
        4,
        '/uploads/products/jacket-1.jpg'
    ),
    (
        5,
        '/uploads/products/shoes-1.jpg'
    ),
    (
        6,
        '/uploads/products/beanie-1.jpg'
    );

-- Insert Product Sizes
INSERT INTO
    product_sizes (product_id, size_name)
VALUES (1, 'XS'),
    (1, 'S'),
    (1, 'M'),
    (1, 'L'),
    (1, 'XL'),
    (1, 'XXL'),
    (2, '28'),
    (2, '30'),
    (2, '32'),
    (2, '34'),
    (2, '36'),
    (3, 'XS'),
    (3, 'S'),
    (3, 'M'),
    (3, 'L'),
    (4, 'S'),
    (4, 'M'),
    (4, 'L'),
    (4, 'XL'),
    (5, '36'),
    (5, '37'),
    (5, '38'),
    (5, '39'),
    (5, '40'),
    (5, '41'),
    (5, '42'),
    (6, 'One Size');

-- Insert Product Colors
INSERT INTO
    product_colors (product_id, color_name)
VALUES (1, 'White'),
    (1, 'Black'),
    (1, 'Gray'),
    (1, 'Navy Blue'),
    (2, 'Dark Blue'),
    (2, 'Light Blue'),
    (2, 'Black'),
    (3, 'Floral Mix'),
    (3, 'Pink'),
    (3, 'Blue'),
    (4, 'Black'),
    (4, 'Brown'),
    (5, 'White'),
    (5, 'Black'),
    (5, 'Gray'),
    (6, 'Black'),
    (6, 'Gray'),
    (6, 'Navy Blue');