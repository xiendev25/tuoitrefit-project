<div align="center">

<img src="https://upload.wikimedia.org/wikipedia/commons/9/9a/Laravel.svg" alt="Tuoitre FIT Logo" width="180"/>

# 🌟 Tuoitre FIT — Hệ thống Quản lý Hoạt động & Điểm danh Sinh viên

**Đồ án / Dự án thực tế | Khoa Công nghệ Thông tin**  
**Trường Cao đẳng Công Thương TP. Hồ Chí Minh**

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?logo=laravel)](https://laravel.com/)
[![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?logo=php)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8.x-4479A1?logo=mysql)](https://www.mysql.com/)
[![Vite](https://img.shields.io/badge/Vite-7.x-646CFF?logo=vite)](https://vitejs.dev/)
[![Composer](https://img.shields.io/badge/Composer-2.x-885630?logo=composer)](https://getcomposer.org/)

🌐 **Website:** [tuoitrefit.io.vn](https://tuoitrefit.io.vn)  
📌 **Mục tiêu:** Quản lý hoạt động, điểm danh, tra cứu sinh viên và vận hành nội dung công khai.

</div>

---

Đây là hệ thống web xây dựng bằng Laravel để quản lý hoạt động, điểm danh, tra cứu sinh viên và hỗ trợ vận hành nội dung cho website [tuoitrefit.io.vn](https://tuoitrefit.io.vn).

## Tổng quan

Dự án này cung cấp một nền tảng quản trị toàn diện cho các hoạt động nội bộ của sinh viên, bao gồm:

- trang công khai hiển thị thông báo và hoạt động nổi bật;
- chức năng tra cứu thông tin sinh viên theo mã số;
- chức năng điểm danh hoạt động bằng dữ liệu vị trí, khoảng cách và thiết bị;
- hệ thống quản trị cho sinh viên, hoạt động, điểm danh, thông báo, liên hệ, menu, vai trò và cài đặt chung;
- các công cụ nhập/xuất dữ liệu, sao lưu và khôi phục.

---

## 🎯 Mục tiêu hệ thống

| # | Mục tiêu |
|---|---|
| **01** | **Số hóa hồ sơ toàn diện:** Tập trung dữ liệu sinh viên, hoạt động, điểm danh và nội dung quản trị trên một nền tảng thống nhất, giảm thiểu sai sót và phụ thuộc vào thủ công. |
| **02** | **Liên thông dữ liệu hiệu quả:** Dễ dàng tra cứu và quản lý thông tin sinh viên, hoạt động và lịch sử điểm danh trong toàn bộ hệ thống. |
| **03** | **Tối ưu quy trình vận hành:** Tự động hóa các bước quản lý hoạt động, duyệt điểm danh và xử lý nội dung thông báo, giúp giảm thời gian xử lý. |
| **04** | **Nâng cao trải nghiệm người dùng:** Cung cấp giao diện công khai dễ sử dụng cho việc tra cứu, điểm danh và liên hệ với ban quản trị. |

---

## 🏗️ Kiến trúc hệ thống

```text
┌──────────────────────────────────────────────────────────────────────────┐
│                          CLIENT LAYER                                    │
│                                                                          │
│   ┌──────────────────┐  ┌──────────────────┐                             │
│   │  Website Admin   │  │  Website Public  │                             │
│   │  (Laravel Blade) │  │  (Laravel Blade) │                             │
│   └────────┬─────────┘  └────────┬─────────┘                             │
└────────────┼────────────────────┼──────────────────────────────────────┘
             │               HTTP / Route                                    │
┌────────────▼────────────────────▼──────────────────────────────────────┐
│                       BACKEND LAYER (Laravel)                           │
│                                                                          │
│   ┌──────────┐  ┌──────────┐  ┌──────────┐  ┌──────────┐  ┌─────────┐  │
│   │  Auth /  │  │ Business │  │  Routing │  │  Files   │  │  Tools  │  │
│   │  Security│  │  Logic   │  │  / API   │  │  Upload  │  │  Export │  │
│   └──────────┘  └──────────┘  └──────────┘  └──────────┘  └─────────┘  │
└─────────────────────────────────┬────────────────────────────────────────┘
                                  │
┌─────────────────────────────────▼────────────────────────────────────────┐
│                     DATA & SERVICES LAYER                                 │
│                                                                          │
│   ┌──────────────┐  ┌──────────────┐  ┌──────────────────────────────┐   │
│   │  MySQL       │  │  File Storage│  │  Google Sheet / Backup /     │   │
│   │  Database    │  │  (Public)    │  │  Restore / Import Export    │   │
│   └──────────────┘  └──────────────┘  └──────────────────────────────┘   │
└──────────────────────────────────────────────────────────────────────────┘
```

Hệ thống sử dụng kiến trúc **Laravel Monolithic**, tập trung toàn bộ logic vào một nền tảng thống nhất với route, controller, model và view được tổ chức rõ ràng.

---

## 🛠️ Công nghệ sử dụng

### Backend
| Thành phần | Công nghệ | Phiên bản |
|---|---|---|
| Framework | Laravel | 12.x |
| Ngôn ngữ | PHP | 8.2 |
| ORM | Eloquent | - |
| Bảo mật | Laravel Auth / Middleware | - |
| Template | Blade | - |
| Import/Export | PhpSpreadsheet | - |
| Test | Pest | - |
| Build Tool | Composer + Vite | - |

### Frontend
| Thành phần | Công nghệ | Phiên bản |
|---|---|---|
| Build Tool | Vite | 7.x |
| Styling | TailwindCSS | 4.x |
| HTTP Client | Axios | 1.11.x |

### Cơ sở dữ liệu & Hạ tầng
| Thành phần | Công nghệ |
|---|---|
| Database | MySQL |
| Storage | Public filesystem / uploads |
| Queue | Laravel Queue |
| Backup | Database backup / restore tools |

---

## 📁 Cấu trúc dự án

```text
 tuoitrefit.io.vn/
├── app/                              # Logic ứng dụng Laravel
│   ├── Http/Controllers/            # Controller cho admin và client
│   ├── Models/                      # Model Eloquent
│   └── Providers/                   # Service provider
├── bootstrap/                       # Bootstrap ứng dụng
├── config/                          # Cấu hình hệ thống
├── database/                        # Migration, factory, seeder
├── public/                          # Public assets và upload
├── resources/                       # Views Blade, CSS, JS
├── routes/                          # Route web
├── storage/                         # File tạm, logs, cache
├── tests/                           # Test cases
├── composer.json                    # Dependency PHP
├── package.json                     # Dependency frontend
└── README.md                        # Tài liệu dự án
```

---

## 👥 Đối tượng người dùng & Phân quyền

Hệ thống chủ yếu phục vụ các nhóm người dùng sau:

### 🏛️ Quản trị viên
- Quản lý sinh viên, hoạt động, thông báo và nội dung hệ thống.
- Xử lý điểm danh, nhập/xuất dữ liệu và cấu hình chung.
- Quản lý vai trò và quyền hạn truy cập.

### 📋 Người dùng công khai
- Tra cứu thông tin sinh viên.
- Thực hiện điểm danh hoạt động.
- Gửi liên hệ và xem thông báo.

---

## ✨ Tính năng chính

### 🌐 Giao diện công khai

| Module | Tính năng |
|---|---|
| **Trang chủ** | Hiển thị thông báo và hoạt động nổi bật |
| **Tra cứu sinh viên** | Tìm kiếm thông tin theo mã số sinh viên |
| **Điểm danh** | Ghi nhận tham gia hoạt động bằng dữ liệu vị trí và thiết bị |
| **Liên hệ** | Gửi thông tin phản hồi hoặc câu hỏi |

### 🛠️ Quản trị nội dung

| Module | Tính năng |
|---|---|
| **Sinh viên** | Quản lý hồ sơ, import/export, soft delete |
| **Điểm danh** | Theo dõi và duyệt trạng thái điểm danh |
| **Hoạt động** | Tạo, sửa, kích hoạt/khóa hoạt động |
| **Thông báo** | Quản lý nội dung thông báo cho người dùng |
| **Menu & Social** | Quản lý cấu trúc nội dung và liên kết mạng xã hội |
| **Cài đặt** | Cấu hình chung hệ thống |
| **Công cụ vận hành** | Backup/restore, export/import dữ liệu |

---

## 🔗 Tích hợp bên ngoài

| Dịch vụ | Mục đích |
|---|---|
| **Google Sheet** | Đồng bộ dữ liệu LLCT |
| **Import/Export file** | Quản lý dữ liệu bằng Excel/CSV |
| **Storage public** | Lưu trữ tài nguyên upload |

---

## 🗄️ Cơ sở dữ liệu

Hệ thống sử dụng MySQL với các nhóm dữ liệu chính như:

| Nhóm | Bảng chính | Mô tả |
|---|---|---|
| **Sinh viên** | students, student_roles | Hồ sơ sinh viên và vai trò |
| **Hoạt động** | activities | Quản lý hoạt động |
| **Điểm danh** | attendances | Ghi nhận và duyệt điểm danh |
| **Thông báo** | notifications | Nội dung thông báo |
| **Liên hệ** | contacts | Yêu cầu liên hệ từ người dùng |
| **Cấu hình** | config | Thiết lập hệ thống |

---

## Yêu cầu hệ thống

- PHP >= 8.2
- Composer
- Node.js và npm
- MySQL

## Cài đặt

1. Clone dự án:
   ```bash
   git clone <repo-url>
   cd tuoitrefit.io.vn
   ```

2. Cài đặt dependency PHP:
   ```bash
   composer install
   ```

3. Cài đặt dependency frontend:
   ```bash
   npm install
   ```

4. Tạo file môi trường:
   ```bash
   cp .env.example .env
   ```

5. Cấu hình kết nối database trong file .env.

6. Tạo key ứng dụng:
   ```bash
   php artisan key:generate
   ```

7. Chạy migration:
   ```bash
   php artisan migrate
   ```

8. Build assets frontend:
   ```bash
   npm run build
   ```

## Chạy dự án

### Chế độ phát triển
```bash
composer run dev
```

Lệnh này sẽ chạy đồng thời:
- máy chủ Laravel;
- queue worker;
- Vite dev server.

### Chế độ production
```bash
php artisan serve
```

## Đăng nhập admin

Sau khi thiết lập dữ liệu ban đầu, truy cập:

- /admin/login

Tài khoản quản trị cần được tạo hoặc seed từ dữ liệu hệ thống.

## Test

Chạy bộ test:
```bash
composer test
```

## Giấy phép

Dự án này được phân phối theo giấy phép MIT.
