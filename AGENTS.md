# Hướng dẫn dự án hiện tại

Đọc và áp dụng bộ quy tắc chung tại:
`D:/0_iShenSeo/pcnishenseo/app/public/wp-content/themes/Phongcachnhat/AGENTS.md`

Đọc thêm các tài liệu chuyên biệt liên quan theo bảng chỉ dẫn trong file nguồn trước khi sửa. Đường dẫn tài liệu tham chiếu tính từ thư mục nguồn PCN; đường dẫn mã nguồn và nơi thực hiện thay đổi thuộc dự án hiện tại. Không sửa PCN nếu người dùng chưa yêu cầu.

- Khi thêm hoặc sửa quy tắc trong chính file này, đọc và tuân thủ mục **Cập nhật bộ quy tắc** trong `AGENTS.md` gốc PCN.

## Quy tắc bổ sung và ngoại lệ của dự án

### Trình duyệt kiểm tra

- Mở và kiểm tra dự án trong Google Chrome bằng tài khoản `quyenlevan97@gmail.com` theo yêu cầu người dùng. Xác minh tài khoản đang dùng trước khi thao tác trên trình duyệt.

### Trang chủ

- Giao diện dựng lại theo trang gốc `https://cozywoodlab.com/` do người dùng yêu cầu.
- Các Section slide trong slider hero dùng padding `0`, cao `760px` trên desktop. Dưới `850px`, ảnh và hộp chữ là hai khối riêng theo lựa chọn của người dùng: ảnh hiển thị trọn ở trên, chữ và nút ở dưới. Ảnh mobile tạm dùng cùng file với desktop cho tới khi người dùng gửi ảnh mobile riêng.
- Các section nội dung còn lại theo nhịp mặc định PCN: desktop `24px 0 12px`, mobile `16px 0 8px`.

### Trang tĩnh

- About, Contact, Store Policies dựng lại theo trang gốc tương ứng trên `https://cozywoodlab.com/`; mỗi trang chọn bộ giao diện riêng (`about`, `contact`, `store-policies`).
- Hai banner có hộp chữ của About: desktop hộp chữ đè lên ảnh (banner 1 nằm giữa mép trên ảnh từ `1200px`); dưới `850px` ảnh và hộp chữ là hai khối riêng theo lựa chọn của người dùng. Ảnh mobile tạm dùng cùng file với desktop.

### Shop, danh mục và trang sản phẩm

- Dựng lại theo trang Shop, danh mục và chi tiết sản phẩm của `https://cozywoodlab.com/`.
- Ngoại lệ breadcrumb: Shop và danh mục sản phẩm đặt H1 và breadcrumb căn giữa trong banner ảnh nền, không dùng dải breadcrumb chung; nội dung breadcrumb vẫn lấy từ bộ render dùng chung. Banner chữ đè lên ảnh ở mọi kích thước theo lựa chọn của người dùng; ảnh mobile tạm dùng cùng file với desktop.
- Shop và danh mục không có ô sắp xếp và số kết quả; lưới 4 cột (dưới `850px` 2 cột), 16 sản phẩm mỗi trang, mặc định mới nhất trước.
- Thẻ sản phẩm dùng chung một bộ CSS cho Shop, danh mục, trang chủ và sản phẩm liên quan. Sản phẩm có biến thể hiển thị giá biến thể rẻ nhất kèm giá gốc gạch ngang thay cho khoảng giá.

### Blog, danh mục và chi tiết bài viết

- Dựng lại theo trang Blog (`/tin-tuc`), danh mục bài viết và chi tiết bài viết của `https://cozywoodlab.com/`.
- Ngoại lệ breadcrumb giống Shop: H1 và breadcrumb `Home / Blog / <danh mục>` căn giữa trong banner ảnh nền, dùng chung template và CSS banner với Shop.
- 5 bài mỗi trang, phân trang cùng kiểu Shop; sidebar tìm kiếm, danh mục, bài viết mới nằm bên phải từ `1200px`, dưới `1200px` xuống dưới danh sách bài.
- Danh mục bài viết dùng URL phẳng `/<slug>/` như web gốc (trừ danh mục mặc định); URL cũ `/category/<slug>/` chuyển hướng 301. Rank Math chưa kích hoạt bản quyền trên local nên tùy chọn bỏ tiền tố của Rank Math không chạy; xử lý trong `inc/rewrite/flat-categories.php`.
- Chi tiết bài viết dùng dải breadcrumb chung; ảnh đại diện có hộp danh mục, H1 và ngày đăng đè mép dưới ảnh; cuối bài là thanh Previous/Next; sidebar dùng chung với Blog, nằm bên phải từ `850px`. Không có hộp tác giả, bài liên quan, chia sẻ hay thu gọn nội dung như trang gốc.

### Giỏ hàng và thanh toán

- Dựng lại theo trang Cart và Checkout của `https://cozywoodlab.com/`. Ngoại lệ breadcrumb giống Shop: thay dải bước của Flatsome bằng banner H1 + breadcrumb `Home / Cart` hoặc `Home / Checkout`, dùng chung template và CSS banner.
- Giỏ hàng: bảng và hộp "Cart Total" chia 2:1 từ `850px`, 3:1 từ `1200px`; dưới `850px` mỗi sản phẩm là một thẻ có nhãn từng dòng. Chỉ hiện dòng Total, nút "Check Out" màu xanh; giỏ tự cập nhật khi đổi số lượng, không có nút Update cart, Continue shopping hay ô mã giảm giá.
- Thanh toán: hai hộp nền xám chia đôi từ `850px`. Trường theo web gốc: Full name, Country, Street address, Town/City, State, ZIP, Phone, Email không bắt buộc; không có ghi chú đơn, giao tới địa chỉ khác hay nhắc đăng nhập.
- Thanh toán dùng hai phương thức thủ công PayPal và Cryptocurrency (`inc/woocommerce/payment-gateways.php`) như web gốc: đơn chờ thanh toán (On hold); trang đặt hàng xong hiện Order ID có nút sao chép, hướng dẫn thanh toán và lời cảm ơn của web gốc.
