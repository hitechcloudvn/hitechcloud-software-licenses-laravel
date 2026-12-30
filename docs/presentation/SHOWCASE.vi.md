<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud Software Licenses cho Laravel"></p>

# Showcase: HiTechCloud Software Licenses cho Laravel

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Trạng thái, chi tiết và khoá bản quyền trong trang quản trị hosting Laravel.

Tải về: [PowerPoint](hitechcloud-software-licenses-laravel-vi.pptx) · [PDF](hitechcloud-software-licenses-laravel-vi.pdf)

## Bớt nối dây, vẫn client đó

| Trước đây | Với dự án này |
| --- | --- |
| Nhân viên hỗ trợ phải mở cổng khác để xem khoá | Trang quản trị của bạn hiện trạng thái và khoá từ API |
| Nơi nào cần là lại tự khởi tạo client PHP | Một singleton dùng qua dependency injection, facade hoặc container |
| Không biết cấu hình trên máy chủ mới đã đúng chưa | hitechcloud:software-licenses:ping kiểm tra cấu hình và kết nối |

## Gói thêm gì vào Laravel

<img src="images/features-vi.png" alt="Trạng thái; Chi tiết; Client lấy từ container; Một tệp cấu hình; Ngoại lệ có kiểu; Lệnh Artisan">

## Từ Composer đến lời gọi đầu tiên

<img src="images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Xử lý lỗi">

## Các gói và tệp liên quan

| Thành phần | Nhiệm vụ |
| --- | --- |
| hitechcloud/software-licenses-laravel | Gói này: provider, facade, tệp cấu hình và lệnh |
| hitechcloud/software-licenses-sdk | Client PHP với 13 endpoint, cài kèm theo dạng phụ thuộc |
| hitechcloud/laravel-core | Phần nền chung của các gói Laravel HiTechCloud |
| config/hitechcloud-software-licenses.php | Tệp cấu hình đã publish, mọi giá trị lấy được từ .env |
| tests/PackageTest.php | Kiểm thử gói, chạy CI trên PHP 8.2 đến 8.4 với Laravel 10 đến 12 |

## Cài đặt và kiểm tra

1. Cài gói bằng Composer rồi publish tệp cấu hình
2. Thêm khoá vào .env
3. Chạy lệnh ping
4. Inject client vào nơi cần dùng

```bash
composer require hitechcloud/software-licenses-laravel:^0.1
php artisan vendor:publish \
  --tag=hitechcloud-software-licenses-config

# .env
HITECHCLOUD_TOKEN=...
HITECHCLOUD_API_URL=ote      # sandbox, remove for production

php artisan hitechcloud:software-licenses:ping
php artisan hitechcloud:software-licenses:endpoints
```

## Cần lưu ý

- **Không dùng cho phần mềm của bạn.** Muốn cấp bản quyền phần mềm tự viết, hãy dùng SDK HiTechCloud Licensing
- **Coi khoá là bí mật.** Không ghi khoá bản quyền vào log hay kết quả build
- **Nên dùng Laravel 12.** Laravel 10 và 11 đã hết hỗ trợ: Composer chặn vì cảnh báo bảo mật, trừ khi bạn cho phép

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-software-licenses-laravel-vi.pdf)
