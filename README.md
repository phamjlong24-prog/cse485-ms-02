# MiniShop — Phiếu 02 (Buổi 2)

Bài tập môn Công nghệ Web — Cấu trúc điều khiển, Hàm & báo cáo kho.

## Cấu trúc

- `data.php` — dữ liệu 8 sản phẩm (copy nguyên từ Phiếu 01).
- `helpers.php` — chỉ chứa hàm, gồm 5 hàm bắt buộc (`lineTotal`,
  `inventoryValue`, `findProductBySku`, `countByCategory`, `stockLevel`)
  và 3 hàm mở rộng (`filterByCategory`, `rankInventory`, `renderProductRows`).
- `index.php` — nhúng data + helpers, lọc theo `$_GET['category_id']`,
  in bảng sản phẩm + bảng báo cáo theo danh mục.

## Kết quả kiểm tra


|
 Kiểm tra 
|
 Giá trị 
|
|
---
|
---
|
|
 Tong gia tri kho 
|
 41380000 
|
|
 Quy mo kho 
|
 Lon 
|
|
`?category_id=2`
|
 3 dòng (MS-01, MS-02, MS-03) 
|
|
 Báo cáo danh mục 
|
 Ban phim=3/17620000, Chuot=3/8860000, Man hinh=2/14900000 
|

## Cách chạy

```bash
php -S localhost:8000
```

## Vì sao tách `helpers.php`?

Tách các hàm tính toán (`lineTotal`, `inventoryValue`, `stockLevel`...) ra
file riêng thay vì viết trực tiếp trong `index.php` giúp:

1. **Tái sử dụng**: cùng 1 hàm `filterByCategory` được dùng lại cả cho
   việc lọc theo URL và cho việc tính báo cáo theo danh mục, thay vì
   viết lại logic 2 lần.
2. **Sửa 1 chỗ, ảnh hưởng đúng nơi cần**: nếu công thức `stockLevel`
   thay đổi, chỉ cần sửa trong `helpers.php`, không phải tìm sửa rải
   rác trong nhiều đoạn HTML.
3. **Tách trách nhiệm rõ ràng**: `helpers.php` lo tính toán/logic,
   `index.php` chỉ lo hiển thị (view) — dễ đọc, dễ bảo trì, và là bước
   đệm để chuyển các hàm này thành method của class ở Phiếu 03.

Một hàm khác lệnh viết thẳng trong `index.php` ở chỗ: hàm có thể được
**gọi lại nhiều lần ở nhiều nơi** với **input khác nhau** mà không cần
copy-paste code, còn lệnh viết thẳng thì gắn chết vào 1 chỗ, muốn dùng
lại phải chép nguyên đoạn code sang chỗ khác.