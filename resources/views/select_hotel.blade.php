@extends('admin.layout')

@section('content')
<div class="container mt-5">
    <h4 class="mb-4">🏨 होटल जानकारी देखें</h4>

    {{-- Select Hotel Dropdown --}}
    <div class="row mb-3">
        <div class="col-md-6">
            <label for="hotelSelect" class="form-label">होटल चुनें</label>
            <select id="hotelSelect" class="form-select">
                <option value="all">-- सभी होटल --</option>
                @foreach($hotels as $hotel)
                    <option value="{{ $hotel->id }}">{{ $hotel->hotel_name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Action Button --}}
    <div class="mb-4 d-flex gap-3">
        <button id="checkButton" class="btn btn-primary">
            <i class="bi bi-search"></i> जानकारी प्राप्त करें
        </button>
    </div>

    {{-- Single Hotel Details --}}
    <div id="hotelDetails" class="card shadow p-4 mb-4" style="display: none;">
        <h5 class="mb-3">होटल विवरण</h5>
        <div class="row">
            <div class="col-md-6"><strong>होटल ID:</strong> <span id="hotelId"></span></div>
            <div class="col-md-6"><strong>होटल नाम:</strong> <span id="hotelName"></span></div>
            <div class="col-md-6"><strong>प्रभारी नाम:</strong> <span id="inchargeName"></span></div>
            <div class="col-md-6"><strong>संपर्क नंबर:</strong> <span id="contactNumber"></span></div>
            <div class="col-md-6"><strong>कुल कमरे:</strong> <span id="totalRooms"></span></div>
            <div class="col-md-6"><strong>कॉमन बाथ:</strong> <span id="commonBath"></span></div>
            <div class="col-md-6"><strong>लिफ्ट:</strong> <span id="lift"></span></div>
            <div class="col-md-6"><strong>जनरेटर:</strong> <span id="generator"></span></div>
            <div class="col-12"><strong>पता:</strong> <span id="address"></span></div>
        </div>
    </div>

    {{-- All Hotels in Tabs --}}
    <div id="allHotelDetails" class="card shadow p-4" style="display: none;">
        <h5 class="mb-3">सभी होटलों की जानकारी</h5>
        <ul class="nav nav-tabs mb-3" id="hotelTabs" role="tablist"></ul>
        <div class="tab-content" id="hotelTabContent"></div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('checkButton').addEventListener('click', function () {
        const hotelId = document.getElementById('hotelSelect').value;

        // Hide both sections
        document.getElementById('hotelDetails').style.display = 'none';
        document.getElementById('allHotelDetails').style.display = 'none';

        if (!hotelId) {
            alert('कृपया पहले होटल चुनें।');
            return;
        }

        if (hotelId === 'all') {
            fetch('/get-all-hotels')
                .then(response => response.json())
                .then(data => {
                    const tabList = document.getElementById('hotelTabs');
                    const tabContent = document.getElementById('hotelTabContent');
                    tabList.innerHTML = '';
                    tabContent.innerHTML = '';

                    data.forEach((hotel, index) => {
                        const tabId = `hotelTab${index}`;

                        // Tabs header
                        tabList.innerHTML += `
                            <li class="nav-item" role="presentation">
                                <button class="nav-link ${index === 0 ? 'active' : ''}" id="${tabId}-tab" data-bs-toggle="tab" data-bs-target="#${tabId}" type="button" role="tab" aria-controls="${tabId}" aria-selected="${index === 0 ? 'true' : 'false'}">
                                    ${hotel.hotel_name}
                                </button>
                            </li>
                        `;

                        // Tab content
                        tabContent.innerHTML += `
                            <div class="tab-pane fade ${index === 0 ? 'show active' : ''}" id="${tabId}" role="tabpanel" aria-labelledby="${tabId}-tab">
                                <div class="p-3 border rounded">
                                    <p><strong>प्रभारी:</strong> ${hotel.incharge_name}</p>
                                    <p><strong>संपर्क:</strong> ${hotel.contact_number}</p>
                                    <p><strong>कुल कमरे:</strong> ${hotel.total_rooms}</p>
                                    <p><strong>कॉमन बाथ:</strong> ${hotel.common_bath}</p>
                                    <p><strong>लिफ्ट:</strong> ${hotel.lift}</p>
                                    <p><strong>जनरेटर:</strong> ${hotel.generator}</p>
                                    <p><strong>पता:</strong> ${hotel.address}</p>
                                </div>
                            </div>
                        `;
                    });

                    document.getElementById('allHotelDetails').style.display = 'block';
                });
        } else {
            fetch(`/get-hotel-details/${hotelId}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('hotelDetails').style.display = 'block';
                    document.getElementById('hotelId').textContent = data.id ?? '';
                    document.getElementById('hotelName').textContent = data.hotel_name ?? '';
                    document.getElementById('inchargeName').textContent = data.incharge_name ?? '';
                    document.getElementById('contactNumber').textContent = data.contact_number ?? '';
                    document.getElementById('totalRooms').textContent = data.total_rooms ?? '';
                    document.getElementById('commonBath').textContent = data.common_bath ?? '';
                    document.getElementById('lift').textContent = data.lift ?? '';
                    document.getElementById('generator').textContent = data.generator ?? '';
                    document.getElementById('address').textContent = data.address ?? '';
                });
        }
    });
});
</script>
@endsection
