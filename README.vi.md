# HiTechCloud Software Licenses cho Laravel

[English](README.md)

Gói tích hợp Laravel cho [SDK PHP HiTechCloud Software Licenses](https://github.com/hitechcloudvn/hitechcloud-software-licenses-sdk) (`hitechcloud/software-licenses-sdk`), xây trên [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core).

Yêu cầu: PHP 8.2+, Laravel 10, 11 hoặc 12 (khuyên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép).

## Cài đặt

Khi gói chưa lên Packagist, thêm repositories vào `composer.json` của ứng dụng:

```json
"repositories": [
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-software-licenses-laravel"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-software-licenses-sdk"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-laravel-core"}
]
```

```bash
composer require hitechcloud/software-licenses-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-software-licenses-config
```

Service provider và facade `HiTechCloudSoftwareLicenses` được đăng ký tự động.

## Cấu hình

| Biến | Ý nghĩa |
| --- | --- |
| `HITECHCLOUD_API_URL` | Địa chỉ API (mặc định `https://api.hitechcloud.vn/api`) |
| `HITECHCLOUD_TOKEN` | Khoá API |
| `HITECHCLOUD_TIMEOUT`, `HITECHCLOUD_MAX_RETRIES` | Thời gian chờ (30 giây) và số lần thử lại (3) |

## Sử dụng

```php
use HiTechCloud\Laravel\SoftwareLicenses\Facades\SoftwareLicenses;

$result = SoftwareLicenses::client()->services->service();
```

Lỗi là lớp con của `HiTechCloud\SoftwareLicenses\Exception\ApiError` (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Lệnh Artisan

```bash
php artisan hitechcloud:software-licenses:ping        # kiểm tra cấu hình và kết nối
php artisan hitechcloud:software-licenses:endpoints   # liệt kê 13 endpoint
php artisan hitechcloud:about
```

## Kiểm thử

```bash
composer install
vendor/bin/phpunit
```

## Giấy phép

MIT, xem [LICENSE](LICENSE).
