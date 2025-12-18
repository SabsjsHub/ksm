@extends('admin.layout')

@section('content')
<div class="container mt-5">
    <h4 class="mb-4">🏨 होटल के कमरे की सुविधाएं (Features only)</h4>

    {{-- Hotel Dropdown --}}
    <div class="mb-3">
        <label for="hotelSelect" class="form-label">होटल चुनें</label>
        <select class="form-select" id="hotelSelect">
            <option value="">-- होटल चुनें --</option>
            @foreach($hotels as $hotel)
                <option value="{{ $hotel->id }}">{{ $hotel->hotel_name }}</option>
            @endforeach
        </select>
    </div>

   {{-- Submit & Download Buttons --}}
<div class="mb-4 d-flex gap-3">
    <button id="loadFeaturesBtn" class="btn btn-primary">लोड करें</button>
    <a href="#" id="downloadLink" class="btn btn-success d-none">📥 एक्सेल डाउनलोड करें</a>
</div>


    {{-- Room Feature Display --}}
    <div id="featureDetails" class="row mt-4"></div>
</div>

{{-- Script --}}
<script>
    document.getElementById('loadFeaturesBtn').addEventListener('click', function () {
    const hotelId = document.getElementById('hotelSelect').value;
    const container = document.getElementById('featureDetails');
    const downloadBtn = document.getElementById('downloadLink');

    container.innerHTML = '';
    downloadBtn.classList.add('d-none');

    if (!hotelId) {
        container.innerHTML = '<div class="text-warning">कृपया पहले कोई होटल चुनें।</div>';
        return;
    }

    // Set download link
    downloadBtn.href = `/admin/export-room-features/${hotelId}`;
    downloadBtn.classList.remove('d-none');

    fetch(`/admin/room-features/${hotelId}`)
        .then(res => res.json())
        .then(data => {
            if (data.length === 0) {
                container.innerHTML = '<div class="text-muted">कोई फीचर नहीं मिला।</div>';
                return;
            }

            data.forEach(feature => {
                container.innerHTML += `
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm border">
                            <div class="card-body">
                                <h5 class="card-title">कमरा संख्या: ${feature.room_number}</h5>
                                <p><strong>AC:</strong> ${feature.ac == 1 ? 'नहीं' : 'हां'}</p>
                                <p><strong>अटैच बाथ:</strong> ${feature.attach_bath == 1 ? 'नहीं' : 'हां'}</p>
                                <p><strong>टॉयलेट टाइप:</strong> ${feature.toilet_type || 'N/A'}</p>
                            </div>
                        </div>
                    </div>
                `;
            });
        })
        .catch(error => {
            console.error(error);
            container.innerHTML = '<div class="text-danger">डेटा लोड करने में त्रुटि हुई।</div>';
        });
});

</script>
@endsection
