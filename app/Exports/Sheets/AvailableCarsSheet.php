<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithMapping;

class AvailableCarsSheet implements FromCollection, WithHeadings, WithTitle, ShouldAutoSize, WithMapping
{
    protected $cars;

    public function __construct($cars)
    {
        $this->cars = $cars;
    }

    public function collection()
    {
        return $this->cars;
    }

    public function map($car): array
    {
        return [
            $car->name,
            $car->plate_number,
            $car->type ?? 'N/A',
            $car->capacity ?? 'N/A',
            $car->fuel_type ?? 'N/A',
            'Available'
        ];
    }

    public function headings(): array
    {
        return [
            'Car Name',
            'Plate Number',
            'Type',
            'Capacity',
            'Fuel Type',
            'Status'
        ];
    }

    public function title(): string
    {
        return 'Available Vehicles';
    }
}
