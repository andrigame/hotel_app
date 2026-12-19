<x-filament-widgets::widget>
    <div class="havenly-hero">
        <div class="havenly-hero__content">
            <span class="havenly-pill"><i></i> Selamat Datang</span>
            <h1>Dashboard</h1>
            <p>Kelola hotel dengan lebih mudah dan efisien.</p>
            <span class="havenly-date">
                {{ now('Asia/Jakarta')->locale('id')->translatedFormat('l, j F Y') }}
            </span>
        </div>
    </div>
</x-filament-widgets::widget>
