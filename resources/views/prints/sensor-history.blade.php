<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Data Sensor</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .title {
            font-size: 18px;
            font-weight: bold;
        }

        .period {
            font-size: 14px;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .badge {
            padding: 3px 6px;
            border-radius: 3px;
            font-size: 12px;
        }

        .badge-normal {
            background-color: #d1fae5;
            color: #065f46;
        }

        .badge-warning {
            background-color: #fef3c7;
            color: #92400e;
        }

        .badge-danger {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 12px;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="title">LAPORAN DATA SENSOR</div>
        <div class="period">
            Periode: {{ $startDate ? date('d/m/Y', strtotime($startDate)) : 'Semua Data' }}
            - {{ $endDate ? date('d/m/Y', strtotime($endDate)) : 'Semua Data' }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Sensor</th>
                <th>Jenis Bak</th>
                <th>Waktu</th>
                <th>Nilai</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->sensor_name }}</td>
                    <td>{{ $item->bak }}</td>
                    <td>{{ date('d/m/Y H:i:s', strtotime($item->created_at)) }}</td>
                    <td>{{ $item->value }}</td>
                    <td>
                        @php
                            $statusClass = [
                                'normal' => 'badge-normal',
                                'warning' => 'badge-warning',
                                'danger' => 'badge-danger',
                            ][strtolower($item->status)] ?? 'badge-normal';
                        @endphp
                        <span class="badge {{ $statusClass }}">
                            {{ strtoupper($item->status) }}
                        </span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ date('d/m/Y H:i:s') }}
    </div>
</body>

</html>
