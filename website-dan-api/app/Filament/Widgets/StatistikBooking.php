<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Filament\Widgets\ChartWidget;

class StatistikBooking extends ChartWidget
{
    protected static ?string $heading = 'Statistik Booking';

    protected int $maksBooking = 5;

    protected function getData(): array
    {
        $data = Booking::selectRaw("strftime('%m', created_at) as bulan, COUNT(*) as total")
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('total', 'bulan');

        $daftarBulan = [
            '01' => 'Jan',
            '02' => 'Feb',
            '03' => 'Mar',
            '04' => 'Apr',
            '05' => 'Mei',
            '06' => 'Jun',
            '07' => 'Jul',
            '08' => 'Agu',
            '09' => 'Sep',
            '10' => 'Okt',
            '11' => 'Nov',
            '12' => 'Des',
        ];

        $dataSet = [];

        foreach ($daftarBulan as $kode => $label) {
            $jumlah = $data[$kode] ?? $data[(int) $kode] ?? 0;
            $dataSet[] = (int) $jumlah;
        }

        $nilaiTertinggi = max($dataSet);
        if ($nilaiTertinggi > $this->maksBooking) {
            $this->maksBooking = $nilaiTertinggi;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Booking',
                    'data' => $dataSet,
                    'backgroundColor' => '#3b82f6',
                ],
            ],
            'labels' => array_values($daftarBulan),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'min' => 0,
                    'max' => $this->maksBooking,
                    'ticks' => [
                        'stepSize' => 1,
                        'precision' => 0,
                    ],
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
