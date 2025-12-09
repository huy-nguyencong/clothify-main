USE clothify;

INSERT INTO
    faq_categories (name)
VALUES ('Shipping & Delivery'),
    ('Returns & Exchanges'),
    ('Payment'),
    ('Account & Orders'),
    ('Products');

INSERT INTO
    faqs (question, answer, category_id)
VALUES (
        'Bao lâu hàng sẽ giao đến tôi?',
        'Thông thường, đơn hàng được giao trong vòng 3-5 ngày làm việc tại khu vực nội thành. Các khu vực khác có thể mất 7-10 ngày.',
        1
    ),
    (
        'Bạn giao hàng đến địa chỉ nào?',
        'Chúng tôi giao hàng đến toàn bộ các tỉnh thành tại Việt Nam.',
        1
    ),
    (
        'Tôi có thể hoàn trả sản phẩm không?',
        'Có, bạn có thể hoàn trả sản phẩm trong vòng 30 ngày kể từ ngày mua nếu sản phẩm chưa qua sử dụng.',
        2
    ),
    (
        'Chi phí hoàn trả bao nhiêu?',
        'Chúng tôi sẽ hoàn lại phí vận chuyển cho những đơn hoàn trả hợp lệ.',
        2
    ),
    (
        'Bạn chấp nhận những phương thức thanh toán nào?',
        'Chúng tôi chấp nhận thanh toán qua thẻ tín dụng, chuyển khoản ngân hàng, ví điện tử và thanh toán khi nhận hàng.',
        3
    ),
    (
        'Đơn hàng của tôi có được bảo mật không?',
        'Có, tất cả các giao dịch của bạn được mã hóa và bảo mật 100%.',
        3
    ),
    (
        'Tôi quên mật khẩu, làm sao?',
        'Bạn có thể nhấp vào nút "Quên mật khẩu" trên trang đăng nhập để đặt lại mật khẩu.',
        4
    ),
    (
        'Tôi có thể hủy đơn hàng không?',
        'Có thể hủy đơn hàng nếu nó chưa được xử lý. Vui lòng liên hệ với chúng tôi ngay.',
        4
    ),
    (
        'Quần áo của bạn có tính năng gì đặc biệt?',
        'Các sản phẩm của chúng tôi được làm từ các chất liệu cao cấp, thoáng mát và bền bỉ.',
        5
    ),
    (
        'Kích cỡ của quần áo như thế nào?',
        'Bảng kích cỡ chi tiết có sẵn trên trang sản phẩm. Chúng tôi khuyên bạn nên kiểm tra trước khi mua.',
        5
    );