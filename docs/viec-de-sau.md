# Việc để sau

Các việc đã thống nhất làm sau khi xong phần cơ bản (giao diện, chuyển dữ liệu sản phẩm). Ghi ngày 06/12/2026.

## Cần thêm plugin hoặc cấu hình

- **Lưu tin nhắn khách liên hệ:** Contact Form 7 chỉ gửi email, không lưu lại. Để có mục "KH liên hệ" như admin cũ, cài Flamingo (miễn phí, cùng tác giả CF7).
- **Thanh toán PayPal và Crypto:** đã làm hai phương thức thủ công giống web gốc (khách tự chuyển tiền, ghi mã đơn làm nội dung; đơn ở trạng thái On hold tới khi cửa hàng xác nhận). Admin cũ không lưu tài khoản PayPal hay địa chỉ ví; cần bổ sung vào ô "Hướng dẫn" của từng phương thức trong WooCommerce > Settings > Payments để khách biết chuyển tới đâu. Nếu muốn nhận PayPal tự động thì cài plugin PayPal chính thức của WooCommerce.
- **Email nhận đơn hàng:** admin cũ có ô "Email nhận đơn hàng"; đặt lại địa chỉ nhận email "New order" trong WooCommerce > Settings > Emails trước khi lên site thật.
- **Số lượt xem bài viết:** web gốc hiện số lượt xem cạnh ngày đăng ở đầu bài; WordPress không có sẵn bộ đếm. Cần chọn plugin đếm lượt xem hoặc tự viết bộ đếm (lưu post meta, tránh đếm bot và lượt tải lại), rồi hiển thị cạnh ngày đăng.
- **Link Telegram ở nút liên hệ nổi:** admin cũ không có ô Telegram, chờ người dùng gửi link.

## Cần quyết trước khi lên site thật

- **Đường dẫn (URL) khác web cũ:** web cũ dùng `/driftwood-layout/<sản-phẩm>` và `/driftwood-layout`, WordPress đang dùng `/product/<sản-phẩm>/` và `/product-category/driftwood-layout/`. Chọn giữ cấu trúc cũ hoặc đặt chuyển hướng 301 từ URL cũ sang URL mới để không mất thứ hạng Google.
- Danh mục gốc "Shop" (sản phẩm) và "Blog" (bài viết) của web cũ không tạo lại vì trang Shop và trang Blog của WordPress đã đảm nhận vai trò này; xác nhận lại nếu cần URL riêng cho chúng.
- **Ảnh trong nội dung bài viết:** 274 ảnh nằm trên kho ảnh ngoài `pub-e37b75aef94347f7aa99f39029e87ada.r2.dev` (Cloudflare R2), chưa tải về. Nếu kho này thuộc web cũ và sẽ bị tắt, cần tải về Media Library và thay link trước khi bỏ web cũ.

## Cần lưu ý khi bàn giao

- Admin WordPress có nhiều menu và tùy chọn hơn admin cũ; người quản lý cần được hướng dẫn làm quen.
- Phải cập nhật WordPress, theme và plugin định kỳ, đồng thời sao lưu và bảo mật (web cũ do nhà phát triển lo).
- 11 đơn hàng cũ đã chuyển sang WooCommerce (đơn khách vãng lai, giữ ngày, trạng thái, tổng tiền và log xử lý trong ghi chú đơn). Đơn 1–3 mua sản phẩm "Floating Shelf and bedroom shelves" không còn trên web cũ nên dòng hàng chỉ giữ tên và giá, không liên kết sản phẩm. Phương thức "PayPal" và "Crypto" trên 11 đơn cũ là nhãn từ web cũ, không gắn với hai phương thức thanh toán mới.
- Trang "Neon Sign" trong admin cũ chưa xuất bản; hỏi lại có cần dựng không.
