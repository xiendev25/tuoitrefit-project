<x-layout-app>
    <x-slot:title>Trang chủ</x-slot:title>

    @if (session('success'))
        <div class="container mx-auto px-4 mt-6">
            <x-alert type="success" title="Thành công" :message="session('success')" />
        </div>
    @endif

    {{-- Hero Section --}}
    <x-hero />

    {{-- Thông báo (Chuyển sang trang chi tiết) --}}
    <x-notification :notifications="$notifications" />

    {{-- Hoạt động --}}
    <x-activity :liveActivities="$liveActivities" :otherActivities="$otherActivities" />

    {{-- Liên hệ --}}
    <x-contact />
</x-layout-app>