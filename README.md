<<<<<<< HEAD
# PTPM
=======
# Quản Lý Kho Thông Minh

Hệ thống quản lý kho hiện đại với các tính năng AI và tự động hóa.

## Tính Năng Chính

### 🏭 Quản Lý Cơ Bản
- Quản lý nguyên liệu, nhà cung cấp, cơ sở
- Phiếu nhập/xuất kho
- Thống kê và báo cáo

### 🤖 Tính Năng Thông Minh

#### 1. **Cảnh Báo Thông Minh**
- Tự động phát hiện nguyên liệu tồn kho thấp
- Cảnh báo nguyên liệu sắp hết hạn
- Gửi email cảnh báo cho admin

#### 2. **Dự Đoán Nhu Cầu**
- Phân tích dữ liệu lịch sử 12 tháng
- Dự đoán nhu cầu tháng tiếp theo
- Hỗ trợ ra quyết định đặt hàng

#### 3. **Phân Tích ABC**
- Phân loại nguyên liệu theo giá trị (A: 80%, B: 15%, C: 5%)
- Ưu tiên quản lý nguyên liệu quan trọng

#### 4. **Tự Động Hóa**
- Tự động đề xuất đặt hàng khi tồn kho thấp
- Tối ưu vị trí lưu trữ
- Gửi cảnh báo qua email

#### 5. **Dashboard Thông Minh**
- KPIs quan trọng (doanh thu, tỷ lệ quay vòng, tỷ lệ hết hàng)
- Biểu đồ xu hướng 6 tháng
- Phân tích hiệu suất nhà cung cấp

## Cách Sử Dung

### Chạy Tác Vụ Thông Minh
```bash
# Chạy tất cả tác vụ
php artisan smart:run

# Chạy từng tác vụ riêng lẻ
php artisan smart:run --task=forecast
php artisan smart:run --task=auto-order
php artisan smart:run --task=analysis
php artisan smart:run --task=alerts
```

### Lên Lịch Tự Động
Thêm vào `app/Console/Kernel.php`:
```php
protected function schedule(Schedule $schedule)
{
    $schedule->command('smart:run')->dailyAt('09:00');
}
```

## Cài Đặt

1. Clone repository
2. `composer install`
3. `npm install && npm run build`
4. `php artisan migrate`
5. `php artisan db:seed`
6. `php artisan serve`

## API Endpoints

### Smart Features
- `GET /smart/dashboard` - Dashboard thông minh
- `GET /smart/forecast` - Dự đoán nhu cầu
- `GET /smart/abc-analysis` - Phân tích ABC
- `GET /smart/supplier-analysis` - Phân tích nhà cung cấp
- `GET /smart/optimization` - Tối ưu hóa kho
- `POST /smart/run-tasks` - Chạy tác vụ thông minh

## Công Nghệ Sử Dung

- **Laravel 10** - Framework PHP
- **MySQL** - Cơ sở dữ liệu
- **Chart.js** - Biểu đồ
- **Bootstrap** - UI Framework

## Đóng Góp

Mọi đóng góp đều được chào đón! Hãy tạo issue hoặc pull request.

## Giấy Phép

MIT License>>>>>>> 802d180 (admin)
