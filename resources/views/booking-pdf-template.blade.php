<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            padding: 15px;
            margin: 0;
        }

        .container {
            border: 1px solid #000;
            padding: 20px;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .logo {
            width: 120px;
        }

        .title {
            font-size: 22px;
            font-weight: bold;
            color: #b30000;
            text-align: center;
            flex-grow: 1;
            margin-left: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        th, td {
            padding: 6px 8px;
            vertical-align: top;
        }

        .table-header {
            background-color: #f0f0f0;
            font-weight: bold;
        }

        .footer {
            font-style: italic;
            text-align: center;
            margin-top: 14px;
            font-size: 10px;
            border-top: 1px dashed #000;
            padding-top: 6px;
        }

        a {
            color: #0000EE;
            text-decoration: underline;
            word-break: break-all; /* ✅ ensures long link wraps */
        }
    </style>
</head>
<body>
<div class="container">

    <!-- ✅ Header -->
    <div class="header">
<img src="{{ public_path('images/logo.png') }}" class="logo">
        <div class="title">
                KSM <br>Room Booking Confirmation
        </div>
    </div>

    <!-- ✅ Personal Details -->
    <table border="1">
        <tr class="table-header">
            <td>Name</td>
            <td>Booking ID</td>
        </tr>
        <tr>
            <td>{{ $name }}</td>
            <td>{{ $booking_id }}</td>
        </tr>
        <tr class="table-header">
            <td colspan="2">Mobile</td>
        </tr>
        <tr>
            <td colspan="2">{{ $mobile }}</td>
        </tr>
    </table>

    <!-- ✅ Member & Date Info -->
    <table border="1">
        <tr class="table-header">
            <td>Total Members</td>
            <td>Check-In Date / Time</td>
        </tr>
        <tr>
            <td>{{ $total_members }}</td>
            <td>{{ $check_in }}</td>
        </tr>
        <tr class="table-header">
            <td>Male</td>
            <td>Check-Out Date / Time</td>
        </tr>
        <tr>
            <td>{{ $male }}</td>
            <td>{{ $check_out }}</td>
        </tr>
        <tr class="table-header">
            <td colspan="2">Female</td>
        </tr>
        <tr>
            <td colspan="2">{{ $female }}</td>
        </tr>
    </table>

    <!-- ✅ Hotel Info -->
    <table border="1">
        <tr class="table-header">
            <td>Hotel Info</td>
        </tr>
        <tr>
            <td>
                <strong>{{ $hotel_name }}</strong> - Room No. {{ $room_number }}<br>
                <strong>Address:</strong> {{ $hotel_address }}<br>
                <strong>Contact:</strong> {{ $contact_person }}
            </td>
        </tr>
    </table>

    <!-- ✅ Google Maps Location Link -->
    <table border="1">
        <tr class="table-header">
            <td>Location on Map</td>
        </tr>
        <tr>
            <td>
                @if(!empty($google_maps_link))
                      <a href="{{ $google_maps_link }}" target="_blank">
                    Click Here
                </a>
                @else
                    Not Provided
                @endif
            </td>
        </tr>
    </table>

    <!-- ✅ Footer -->
    <div class="footer">
        This is computer generated and does not require signature.
    </div>
</div>
</body>
</html>
