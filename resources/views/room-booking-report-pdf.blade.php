<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Room Booking Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 12px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        .members td { background: #f5f5f5; }
    </style>
</head>
<body>
    <h2>Room Booking Report - {{ $hotelName }} ({{ \Carbon\Carbon::parse($checkInDate)->format('d M Y') }})</h2>

    <table>
        <thead>
            <tr>
                <th>Room No.</th>
                <th>Booking Type</th>
                <th>Booked By</th>
                <th>Mobile</th>
                <th>Aadhar</th>
                <th>Check-in</th>
                <th>Check-out</th>
            </tr>
        </thead>
        <tbody>
            @foreach($report as $row)
                <tr>
                    <td>{{ $row['room_number'] }}</td>
                    <td>{{ ucfirst($row['booking_type']) }}</td>
                    <td>{{ $row['booked_by']['name'] }}</td>
                    <td>{{ $row['booked_by']['mobile'] }}</td>
                    <td>{{ $row['booked_by']['aadhar'] }}</td>
                    <td>{{ $row['booked_by']['check_in'] }}</td>
                    <td>{{ $row['booked_by']['check_out'] }}</td>
                </tr>
                @if(!empty($row['members']))
                    <tr class="members">
                        <td colspan="7">
                            <strong>Members:</strong>
                            <ul>
                                @foreach($row['members'] as $mem)
                                    <li>{{ $mem['name'] }} ({{ $mem['mobile'] }}, {{ $mem['aadhar'] }})</li>
                                @endforeach
                            </ul>
                        </td>
                    </tr>
                @endif
            @endforeach
        </tbody>
    </table>
</body>
</html>
