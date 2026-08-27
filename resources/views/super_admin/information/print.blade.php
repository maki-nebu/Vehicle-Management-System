<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $companyName }} - Bureau Information Report</title>
    <style>
        body { font-family: 'Arial', sans-serif; font-size: 12px; margin: 0; padding: 20px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #5D4037; padding-bottom: 10px; }
        .header h1 { color: #5D4037; margin: 0; font-size: 24px; text-transform: uppercase; }
        .header p { margin: 5px 0; color: #777; }
        
        .section { margin-bottom: 30px; page-break-inside: avoid; }
        .section h2 { background: #f0f0f0; padding: 10px; font-size: 16px; border-left: 5px solid #5D4037; color: #333; text-transform: uppercase; margin-bottom: 15px; }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f8f9fa; font-weight: bold; color: #5D4037; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        
        .no-data { text-align: center; color: #999; font-style: italic; padding: 10px; }
        .badge { padding: 3px 8px; border-radius: 4px; font-size: 10px; font-weight: bold; }
        .badge-success { background: #d4edda; color: #155724; }
        .badge-danger { background: #f8d7da; color: #721c24; }
        .badge-warning { background: #fff3cd; color: #856404; }

        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="margin-bottom: 20px; text-align: right;">
        <button onclick="window.close()" style="padding: 10px 20px; cursor: pointer; background: #6c757d; color: white; border: none; border-radius: 5px;">Close</button>
    </div>

    <div class="header">
        <h1>{{ $companyName }}</h1>
        <p>Bureau Information Report</p>
        <p>Generated on: {{ date('F d, Y') }}</p>
    </div>

    <div class="section">
        <h2>Department Heads ({{ $departmentHeads->count() }})</h2>
        @if($departmentHeads->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Department</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                @foreach($departmentHeads as $head)
                <tr>
                    <td>{{ $head->name }}</td>
                    <td>{{ $head->department }}</td>
                    <td>{{ $head->email }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="no-data">No Department Heads found</div>
        @endif
    </div>

    <div class="section">
        <h2>Directors ({{ $directors->count() }})</h2>
        @if($directors->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Role</th>
                    <th>Email</th>
                    <th>Vehicle</th>
                </tr>
            </thead>
            <tbody>
                @foreach($directors as $director)
                <tr>
                    <td>{{ $director->director_name }}</td>
                    <td>{{ $director->director_work }}</td>
                    <td>{{ $director->email }}</td>
                    <td>{{ $director->plate_number ? $director->car_name . ' (' . $director->plate_number . ')' : 'Not Assigned' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="no-data">No Directors found</div>
        @endif
    </div>

    <div class="section">
        <h2>Employees ({{ $employees->count() }})</h2>
        @if($employees->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Position</th>
                    <th>Department</th>
                    <th>Email</th>
                    <th>Phone</th>
                </tr>
            </thead>
            <tbody>
                @foreach($employees as $emp)
                <tr>
                    <td>{{ $emp->name }}</td>
                    <td>{{ $emp->position }}</td>
                    <td>{{ $emp->department }}</td>
                    <td>{{ $emp->email }}</td>
                    <td>{{ $emp->phone }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="no-data">No Employees found</div>
        @endif
    </div>

    <div class="section">
        <h2>Vehicles ({{ $cars->count() }})</h2>
        @if($cars->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Plate Number</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cars as $car)
                <tr>
                    <td>{{ $car->name }}</td>
                    <td>{{ $car->type }}</td>
                    <td>{{ $car->plate_number }}</td>
                    <td>
                        <span class="badge {{ $car->is_active ? 'badge-success' : 'badge-danger' }}">
                            {{ $car->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="no-data">No Vehicles found</div>
        @endif
    </div>

    <div class="section">
        <h2>Drivers ({{ $drivers->count() }})</h2>
        @if($drivers->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>License</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($drivers as $driver)
                <tr>
                    <td>{{ $driver->name }}</td>
                    <td>{{ $driver->license_number }}</td>
                    <td>{{ $driver->email }}</td>
                    <td>{{ $driver->phone }}</td>
                    <td>
                        <span class="badge {{ $driver->available ? 'badge-success' : 'badge-warning' }}">
                            {{ $driver->available ? 'Available' : 'Busy' }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="no-data">No Drivers found</div>
        @endif
    </div>

</body>
</html>
