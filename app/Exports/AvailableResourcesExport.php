<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class AvailableResourcesExport implements WithMultipleSheets
{
    use Exportable;

    protected $cars;
    protected $drivers;

    public function __construct($cars, $drivers)
    {
        $this->cars = $cars;
        $this->drivers = $drivers;
    }

    /**
     * @return array
     */
    public function sheets(): array
    {
        $sheets = [];

        $sheets[] = new Sheets\AvailableCarsSheet($this->cars);
        $sheets[] = new Sheets\AvailableDriversSheet($this->drivers);

        return $sheets;
    }
}
