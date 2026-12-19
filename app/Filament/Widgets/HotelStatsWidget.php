<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class HotelStatsWidget extends StatsOverviewWidget
{
    protected static ?int $sort = -1;

    protected int|string|array $columnSpan = 'full';

    protected ?string $pollingInterval = null;

    protected function getStats(): array
    {
        $totalKamar = Room::count();

        $tersedia = Room::where('status', 'tersedia')
            ->whereDoesntHave('bookings', fn ($q) => $q->where('status', 'check_in'))
            ->count();

        $perawatan = Room::where('status', 'perawatan')->count();

        $reservasiAktif = Booking::whereIn('status', ['menunggu_bayar', 'dikonfirmasi', 'check_in'])->count();

        return [
            Stat::make('Total Kamar', $totalKamar)
                ->description(RoomType::count().' tipe kamar')
                ->descriptionIcon(Heroicon::OutlinedTag),
            Stat::make('Kamar Tersedia', $tersedia)
                ->description('Siap dipesan hari ini')
                ->descriptionIcon(Heroicon::OutlinedCheckCircle)
                ->color('success'),
            Stat::make('Kamar Perawatan', $perawatan)
                ->description('Sedang tidak dapat dipesan')
                ->descriptionIcon(Heroicon::OutlinedWrenchScrewdriver)
                ->color('warning'),
            Stat::make('Total Reservasi', Booking::count())
                ->description($reservasiAktif.' reservasi aktif')
                ->descriptionIcon(Heroicon::OutlinedCalendarDays),
        ];
    }
}
