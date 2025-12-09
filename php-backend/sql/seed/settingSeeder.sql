USE clothify;

INSERT INTO
    settings (
        name,
        description,
        address,
        phone,
        email,
        logo,
        terms,
        privacy
    )
VALUES (
        'Clothify Store',
        'Cửa hàng thời trang trực tuyến hàng đầu',
        '123 Fashion Street, District 1, Ho Chi Minh City',
        '+84-28-3333-3333',
        'info@clothify.com',
        '/uploads/logo/clothify-logo.png',
        'Terms and conditions content here...',
        'Privacy policy content here...'
    );

-- Insert About Us Contents
INSERT INTO
    about_us_contents (
        slogan,
        journey,
        mission,
        vision,
        setting_id
    )
VALUES (
        'Style Your Life',
        'Clothify được thành lập vào năm 2020 với mục tiêu mang đến những bộ quần áo chất lượng cao cho mọi người.',
        'Cung cấp các sản phẩm thời trang chất lượng với giá cả hợp lý và dịch vụ khách hàng tuyệt vời.',
        'Trở thành thương hiệu thời trang hàng đầu tại Việt Nam.',
        1
    );

-- Insert Social Networks
INSERT INTO
    social_networks (name, url, icon, setting_id)
VALUES (
        'Facebook',
        'https://facebook.com/clothify',
        'fab fa-facebook',
        1
    ),
    (
        'Instagram',
        'https://instagram.com/clothify',
        'fab fa-instagram',
        1
    ),
    (
        'Twitter',
        'https://twitter.com/clothify',
        'fab fa-twitter',
        1
    ),
    (
        'TikTok',
        'https://tiktok.com/@clothify',
        'fab fa-tiktok',
        1
    );