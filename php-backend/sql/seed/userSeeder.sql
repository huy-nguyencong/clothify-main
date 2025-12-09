USE clothify;

-- Insert Users (Admin & Customers)
INSERT INTO
    users (
        id,
        email,
        password,
        fullname,
        avatar,
        role
    )
VALUES (
        '550e8400-e29b-41d4-a716-446655440001',
        'admin@clothify.com',
        '$2y$10$YourHashedPasswordHere1',
        'Admin User',
        '/uploads/avatars/admin.jpg',
        'admin'
    ),
    (
        '550e8400-e29b-41d4-a716-446655440002',
        'john.doe@example.com',
        '$2y$10$YourHashedPasswordHere2',
        'John Doe',
        '/uploads/avatars/john.jpg',
        'customer'
    ),
    (
        '550e8400-e29b-41d4-a716-446655440003',
        'jane.smith@example.com',
        '$2y$10$YourHashedPasswordHere3',
        'Jane Smith',
        '/uploads/avatars/jane.jpg',
        'customer'
    ),
    (
        '550e8400-e29b-41d4-a716-446655440004',
        'mike.wilson@example.com',
        '$2y$10$YourHashedPasswordHere4',
        'Mike Wilson',
        '/uploads/avatars/mike.jpg',
        'customer'
    );

-- Insert Admins
INSERT INTO
    admins (user_id, phone, position)
VALUES (
        '550e8400-e29b-41d4-a716-446655440001',
        '+84123456789',
        'Store Manager'
    );

-- Insert Customers
INSERT INTO
    customers (user_id, phone, gender, age)
VALUES (
        '550e8400-e29b-41d4-a716-446655440002',
        '+84912345678',
        'male',
        28
    ),
    (
        '550e8400-e29b-41d4-a716-446655440003',
        '+84912345679',
        'female',
        25
    ),
    (
        '550e8400-e29b-41d4-a716-446655440004',
        '+84912345680',
        'male',
        32
    );