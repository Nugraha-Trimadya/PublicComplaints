<?php

namespace App\Charts;

use ArielMejiaDev\LarapexCharts\LarapexChart;

class MonthlyUsersChart
{
    protected $chart;

    public function __construct(LarapexChart $chart)
    {
        $this->chart = $chart;
    }

    public function build(): \ArielMejiaDev\LarapexCharts\BarChart
    {
        return $this->chart->barChart()
        ->setTitle('Jumlah Pengaduan per Bulan')
        ->addData('Complaints', [6, 9, 3, 4, 10, 8]) // Use actual data here
        ->setXAxis(['January', 'February', 'March', 'April', 'May', 'June']);
    }
}
