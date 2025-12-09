USE clothify;

INSERT INTO
    news (
        title,
        content,
        status,
        tag,
        admin_id,
        slug
    )
VALUES (
        'Summer Collection 2024 Launched',
        'Chúng tôi vui mừng công bố bộ sưu tập mùa hè 2024 với các thiết kế mới lạ và tươi trẻ.',
        'published',
        'fashion,summer',
        '550e8400-e29b-41d4-a716-446655440001',
        'summer-collection-2024'
    ),
    (
        'Fashion Trends This Season',
        'Cập nhật những xu hướng thời trang nổi bật trong mùa này.',
        'published',
        'trends,fashion',
        '550e8400-e29b-41d4-a716-446655440001',
        'fashion-trends-season'
    ),
    (
        'Care Tips for Your Clothes',
        'Hướng dẫn chăm sóc quần áo để kéo dài tuổi thọ.',
        'published',
        'tips,care',
        '550e8400-e29b-41d4-a716-446655440001',
        'care-tips-clothes'
    ),
    (
        'Sustainable Fashion Initiative',
        'Clothify cam kết sử dụng các vật liệu bền vững và thân thiện với môi trường.',
        'published',
        'sustainability,eco',
        '550e8400-e29b-41d4-a716-446655440001',
        'sustainable-fashion'
    );