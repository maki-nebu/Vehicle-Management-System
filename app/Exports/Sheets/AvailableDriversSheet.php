<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithMapping;

class AvailableDriversSheet implements FromCollection, WithHeadings, WithTitle, ShouldAutoSize, WithMapping
{
    protected $drivers;

    public function __construct($drivers)
    {
        $this->drivers = $drivers;
    }

    public function collection()
    {
        return $this->drivers;
    }

    public function map($driver): array
    {
        return [
            $driver->name,
            $driver->phone_number,
            $driver->license_number ?? 'N/A',
            'Available'
        ];
    }

    public function headings(): array
    {
        return [
            'Driver Name',
            'Phone Number',
            'License Number',
            'Status'
        ];
    }

    public function title(): string
    {
        return 'Available Drivers';
    }
}
