# LTW04 - Gợi ý kích cỡ

- Chạy `node --test tests/js/ltw04-size-guide.test.cjs` trong thư mục laravel nếu đã cài Node.js 18+.
- Bảng mẫu chia theo danh mục nam/nữ; size chữ cần chiều cao và cân nặng; size số của quần cần vòng eo. Bảng chỉ mang tính tham khảo, không phải số đo chính thức của nhà sản xuất. FreeSize không cần tư vấn.
- Tồn kho được lấy lại qua API biến thể khi bấm nút, xét đúng màu đang chọn. Không tự chọn size khác, không lưu số đo. Kiểm tra tồn kho cuối cùng vẫn do luồng đặt hàng hiện hữu thực hiện.
- Kiểm thử UI: áo hoodie 170 cm/60 kg -> M, 175 cm/70 kg -> L; bộ nữ 160 cm/52 kg -> M; jogger đang hết hàng -> thông báo hết hàng; jean vòng eo 76 cm -> 30; phụ kiện FreeSize -> không có khung; đổi màu -> xóa kết quả cũ; kiểm tra 360px.
- Không cần migration, seeder hay cập nhật .env. Không sửa API, đặt hàng, VNPay, hoặc luồng chọn biến thể gốc.
