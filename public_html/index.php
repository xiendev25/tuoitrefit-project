<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__ . '/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__ . '/../vendor/autoload.php';

// Bootstrap Laravel...
/** @var Application $app */
$app = require_once __DIR__ . '/../bootstrap/app.php';

/*
|--------------------------------------------------------------------------
| Capture Request
|--------------------------------------------------------------------------
*/

$request = Request::capture();

/*
|--------------------------------------------------------------------------
| Kiểm tra route không hiển thị modal
|--------------------------------------------------------------------------
| Các route dưới đây sẽ chạy Laravel bình thường và KHÔNG hiện modal:
| /admin
| /admin/login
| /admin/dashboard
| /admin/...
*/

$requestPath = $request->getPathInfo();
$requestPath = '/' . trim($requestPath, '/');
$requestPath = $requestPath === '/' ? '/' : rtrim($requestPath, '/');

$excludedPrefixes = [
    '/admin',
];

$isExcludedRoute = false;

foreach ($excludedPrefixes as $prefix) {
    $prefix = '/' . trim($prefix, '/');
    $prefix = rtrim($prefix, '/');

    $lowerRequestPath = strtolower($requestPath);
    $lowerPrefix = strtolower($prefix);

    if (
        $lowerRequestPath === $lowerPrefix ||
        strpos($lowerRequestPath, $lowerPrefix . '/') === 0
    ) {
        $isExcludedRoute = true;
        break;
    }
}

/*
|--------------------------------------------------------------------------
| HTML/CSS/JS Modal thông báo
|--------------------------------------------------------------------------
*/

$shutdownModal = <<<'HTML'
<style id="shutdown-notice-style">
    .shutdown-notice-overlay {
        position: fixed !important;
        inset: 0 !important;
        z-index: 2147483647 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 24px !important;
        background:
            radial-gradient(circle at top left, rgba(37, 99, 235, 0.24), transparent 34%),
            radial-gradient(circle at bottom right, rgba(239, 68, 68, 0.18), transparent 34%),
            rgba(15, 23, 42, 0.68) !important;
        backdrop-filter: blur(10px) !important;
        -webkit-backdrop-filter: blur(10px) !important;
        font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif !important;
    }

    .shutdown-notice-overlay.is-hidden {
        display: none !important;
    }

    .shutdown-notice-modal {
        position: relative !important;
        width: 100% !important;
        max-width: 880px !important;
        max-height: calc(100vh - 48px) !important;
        overflow-y: auto !important;
        background: rgba(255, 255, 255, 0.97) !important;
        color: #1f2937 !important;
        border-radius: 30px !important;
        border: 1px solid rgba(229, 231, 235, 0.9) !important;
        box-shadow:
            0 30px 80px rgba(15, 23, 42, 0.34),
            0 12px 32px rgba(15, 23, 42, 0.16) !important;
        padding: 38px !important;
        animation: shutdownModalIn 0.45s ease !important;
    }

    @keyframes shutdownModalIn {
        from {
            opacity: 0;
            transform: translateY(18px) scale(0.98);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .shutdown-notice-close {
        position: sticky !important;
        top: 0 !important;
        float: right !important;
        width: 42px !important;
        height: 42px !important;
        margin: -18px -18px 10px 18px !important;
        border: 0 !important;
        border-radius: 999px !important;
        background: #f3f4f6 !important;
        color: #374151 !important;
        cursor: pointer !important;
        font-size: 24px !important;
        line-height: 1 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        transition: 0.22s ease !important;
    }

    .shutdown-notice-close:hover {
        background: #fee2e2 !important;
        color: #b91c1c !important;
        transform: rotate(90deg) !important;
    }

    .shutdown-notice-badge {
        display: inline-flex !important;
        align-items: center !important;
        gap: 10px !important;
        padding: 8px 15px !important;
        border-radius: 999px !important;
        background: #fee2e2 !important;
        color: #b91c1c !important;
        font-size: 14px !important;
        font-weight: 800 !important;
        margin-bottom: 20px !important;
    }

    .shutdown-notice-dot {
        width: 9px !important;
        height: 9px !important;
        border-radius: 999px !important;
        background: #ef4444 !important;
        box-shadow: 0 0 0 6px rgba(239, 68, 68, 0.16) !important;
    }

    .shutdown-notice-title {
        margin: 0 0 18px !important;
        font-size: clamp(30px, 5vw, 46px) !important;
        line-height: 1.12 !important;
        letter-spacing: -0.045em !important;
        color: #0f172a !important;
        font-weight: 850 !important;
    }

    .shutdown-notice-subtitle {
        margin: 0 0 30px !important;
        color: #6b7280 !important;
        font-size: 17px !important;
        line-height: 1.7 !important;
    }

    .shutdown-notice-content {
        clear: both !important;
        font-size: 16px !important;
        line-height: 1.85 !important;
        color: #1f2937 !important;
    }

    .shutdown-notice-content p {
        margin: 0 0 16px !important;
    }

    .shutdown-notice-content strong {
        color: #111827 !important;
        font-weight: 800 !important;
    }

    .shutdown-notice-highlight {
        padding: 18px 20px !important;
        margin: 24px 0 !important;
        border-radius: 20px !important;
        background: #eff6ff !important;
        border: 1px solid rgba(37, 99, 235, 0.18) !important;
        color: #1e3a8a !important;
        font-weight: 700 !important;
    }

    .shutdown-notice-links {
        display: grid !important;
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 14px !important;
        margin: 28px 0 !important;
    }

    .shutdown-notice-link {
        text-decoration: none !important;
        padding: 18px !important;
        border-radius: 20px !important;
        border: 1px solid #e5e7eb !important;
        background: #f9fafb !important;
        transition: 0.25s ease !important;
    }

    .shutdown-notice-link:hover {
        transform: translateY(-2px) !important;
        border-color: rgba(37, 99, 235, 0.45) !important;
        background: #eff6ff !important;
        box-shadow: 0 12px 28px rgba(37, 99, 235, 0.12) !important;
    }

    .shutdown-notice-link span {
        display: block !important;
        color: #2563eb !important;
        font-weight: 800 !important;
        margin-bottom: 6px !important;
        font-size: 16px !important;
    }

    .shutdown-notice-link small {
        display: block !important;
        color: #6b7280 !important;
        word-break: break-word !important;
        line-height: 1.5 !important;
    }

    .shutdown-notice-signature {
        margin-top: 30px !important;
        padding-top: 24px !important;
        border-top: 1px solid #e5e7eb !important;
        display: flex !important;
        justify-content: space-between !important;
        gap: 20px !important;
        align-items: flex-end !important;
        flex-wrap: wrap !important;
    }

    .shutdown-notice-signature strong {
        display: block !important;
        font-size: 18px !important;
        color: #111827 !important;
        margin-bottom: 4px !important;
        font-weight: 800 !important;
    }

    .shutdown-notice-signature span {
        color: #6b7280 !important;
        font-size: 15px !important;
    }

    .shutdown-notice-actions {
        margin-top: 28px !important;
        display: flex !important;
        justify-content: flex-end !important;
    }

    .shutdown-notice-button {
        border: 0 !important;
        border-radius: 999px !important;
        padding: 13px 22px !important;
        background: #2563eb !important;
        color: #ffffff !important;
        font-size: 15px !important;
        font-weight: 800 !important;
        cursor: pointer !important;
        box-shadow: 0 14px 28px rgba(37, 99, 235, 0.22) !important;
        transition: 0.22s ease !important;
    }

    .shutdown-notice-button:hover {
        background: #1d4ed8 !important;
        transform: translateY(-1px) !important;
    }

    @media (max-width: 640px) {
        .shutdown-notice-overlay {
            padding: 14px !important;
            align-items: flex-start !important;
        }

        .shutdown-notice-modal {
            max-height: calc(100vh - 28px) !important;
            border-radius: 22px !important;
            padding: 24px 20px !important;
        }

        .shutdown-notice-close {
            width: 38px !important;
            height: 38px !important;
            margin: -8px -8px 10px 14px !important;
        }

        .shutdown-notice-badge {
            font-size: 13px !important;
        }

        .shutdown-notice-subtitle {
            font-size: 15px !important;
            margin-bottom: 24px !important;
        }

        .shutdown-notice-content {
            font-size: 15px !important;
            line-height: 1.8 !important;
        }

        .shutdown-notice-links {
            grid-template-columns: 1fr !important;
        }

        .shutdown-notice-actions {
            justify-content: stretch !important;
        }

        .shutdown-notice-button {
            width: 100% !important;
        }

        .shutdown-notice-signature {
            display: block !important;
        }

        .shutdown-notice-signature div + div {
            margin-top: 16px !important;
        }
    }
</style>

<div class="shutdown-notice-overlay" id="shutdownNoticeOverlay" role="dialog" aria-modal="true" aria-labelledby="shutdownNoticeTitle">
    <section class="shutdown-notice-modal">
        <button class="shutdown-notice-close" type="button" aria-label="Đóng thông báo">
            &times;
        </button>

        <div class="shutdown-notice-badge">
            <span class="shutdown-notice-dot"></span>
            Thông báo chính thức
        </div>

        <h2 class="shutdown-notice-title" id="shutdownNoticeTitle">
            Website này chính thức dừng hoạt động
        </h2>

        <p class="shutdown-notice-subtitle">
            Thông báo gửi đến các bạn đoàn viên, hội viên Khoa Công nghệ Thông tin,
            Trường Cao đẳng Công Thương TP. Hồ Chí Minh.
        </p>

        <div class="shutdown-notice-content">
            <p>
                Xin chào tất cả các bạn đoàn viên, hội viên Khoa Công nghệ Thông tin
                Trường Cao đẳng Công Thương TP. Hồ Chí Minh.
            </p>

            <p>
                Mình là <strong>Lê Trần Chính Nguyên</strong>, nguyên Phó Bí thư Liên Chi đoàn
                Khoa Công nghệ Thông tin và Liên Chi hội trưởng Liên Chi hội Sinh viên
                Khoa Công nghệ Thông tin trong nhiệm kỳ Đoàn 2025 - 2030, nhiệm kỳ Hội
                2025 - 2028, phụ trách trong năm học 2025 - 2026.
            </p>

            <p>
                Website này được mình xây dựng nhằm hỗ trợ các bạn đoàn viên, hội viên
                Khoa Công nghệ Thông tin trong việc tra cứu thông tin và điểm danh khi
                tham gia các hoạt động. Trong suốt thời gian qua, mình rất trân trọng
                và biết ơn sự đồng hành, tham gia cũng như hỗ trợ của các bạn.
            </p>

            <p>
                Chính sự nhiệt tình của các bạn đã góp phần giúp công tác Đoàn - Hội
                của Khoa Công nghệ Thông tin trong năm học vừa qua được triển khai hiệu quả hơn.
                Thay mặt Ban Chấp hành Đoàn Khoa Công nghệ Thông tin, mình xin gửi lời
                cảm ơn chân thành nhất đến tất cả các bạn.
            </p>

            <p>
                Hiện tại, mình đã kết thúc nhiệm kỳ phụ trách và cũng đang chuẩn bị tốt nghiệp
                tại trường. Vì vậy, mình sẽ không còn đủ điều kiện để tiếp tục cập nhật,
                bổ sung và quản lý dữ liệu trên website này. Các dữ liệu hiện có cũng đã được
                mình bàn giao lại cho Ban Chấp hành nhiệm kỳ sau.
            </p>

            <div class="shutdown-notice-highlight">
                Kể từ hôm nay, website này chính thức dừng hoạt động.
                Một lần nữa, mình xin chân thành cảm ơn các bạn đã đồng hành
                trong suốt thời gian vừa qua.
            </div>

            <p>
                Các bạn có thể tham khảo các hệ thống mới của Đoàn - Hội tại:
            </p>

            <div class="shutdown-notice-links">
                <a class="shutdown-notice-link" href="https://dtnhsvhitc.id.vn/diemdanh" target="_blank" rel="noopener noreferrer">
                    <span>Điểm danh</span>
                    <small>https://dtnhsvhitc.id.vn/diemdanh</small>
                </a>

                <a class="shutdown-notice-link" href="https://dtnhsvhitc.id.vn/kiemtrathongtin" target="_blank" rel="noopener noreferrer">
                    <span>Tra cứu thông tin</span>
                    <small>https://dtnhsvhitc.id.vn/kiemtrathongtin</small>
                </a>
            </div>

            <p>
                Cảm ơn và tạm biệt các bạn.
            </p>
        </div>

        <div class="shutdown-notice-signature">
            <div>
                <strong>Lê Trần Chính Nguyên</strong>
                <span>Ký tên</span>
            </div>

            <div>
                <strong>01/05/2026</strong>
                <span>Ngày thông báo</span>
            </div>
        </div>

        <div class="shutdown-notice-actions">
            <button class="shutdown-notice-button" type="button">
                Tôi đã hiểu
            </button>
        </div>
    </section>
</div>

<script id="shutdown-notice-script">
    (function () {
        function closeShutdownNotice() {
            var overlay = document.getElementById('shutdownNoticeOverlay');

            if (overlay) {
                overlay.classList.add('is-hidden');
            }
        }

        function initShutdownNotice() {
            var overlay = document.getElementById('shutdownNoticeOverlay');

            if (!overlay) {
                return;
            }

            var closeButtons = overlay.querySelectorAll('.shutdown-notice-close, .shutdown-notice-button');

            closeButtons.forEach(function (button) {
                button.addEventListener('click', function () {
                    closeShutdownNotice();
                });
            });

            overlay.addEventListener('click', function (event) {
                if (event.target === overlay) {
                    closeShutdownNotice();
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeShutdownNotice();
                }
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initShutdownNotice);
        } else {
            initShutdownNotice();
        }
    })();
</script>
HTML;

/*
|--------------------------------------------------------------------------
| Handle Request
|--------------------------------------------------------------------------
*/

$kernel = $app->make(Kernel::class);

$response = $kernel->handle($request);

/*
|--------------------------------------------------------------------------
| Chèn modal vào response HTML
|--------------------------------------------------------------------------
| Chỉ chèn khi:
| - Không phải route admin
| - Response là HTML
| - Không phải file download / streamed response
*/

if (! $isExcludedRoute) {
    $statusCode = $response->getStatusCode();
    $contentType = $response->headers->get('Content-Type', '');

    $isSuccessfulHtmlResponse =
        $statusCode >= 200 &&
        $statusCode < 300 &&
        (
            $contentType === '' ||
            stripos($contentType, 'text/html') !== false
        );

    $canModifyContent =
        ! $response instanceof BinaryFileResponse &&
        ! $response instanceof StreamedResponse &&
        method_exists($response, 'getContent') &&
        method_exists($response, 'setContent');

    if ($isSuccessfulHtmlResponse && $canModifyContent) {
        $content = $response->getContent();

        if (is_string($content) && trim($content) !== '') {
            if (stripos($content, 'shutdownNoticeOverlay') === false) {
                if (stripos($content, '</body>') !== false) {
                    $content = preg_replace('/<\/body\s*>/i', $shutdownModal . "\n</body>", $content, 1);
                } else {
                    $content .= $shutdownModal;
                }

                $response->headers->remove('Content-Length');
                $response->setContent($content);
            }
        }
    }
}

/*
|--------------------------------------------------------------------------
| Send Response
|--------------------------------------------------------------------------
*/

$response->send();

$kernel->terminate($request, $response);