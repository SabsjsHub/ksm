@extends('admin.layout')

@section('content')
<div class="container py-5">
    <h2 class="mb-4 fw-bold text-primary">🗂 रिपोर्ट्स</h2>
    <p class="text-muted mb-4">यहाँ से आप सभी प्रकार की रिपोर्ट्स देख सकते हैं।</p>

    <div class="row g-4">     

        <!-- फीडबैक रिपोर्ट -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-warning text-dark fw-bold">💬 फीडबैक</div>
                <div class="card-body">
                    <p>प्राप्त सभी फीडबैक्स देखने के लिए नीचे क्लिक करें।</p>
                    <a href="{{ route('admin.feedback.index') }}" class="btn btn-sm btn-outline-warning">➡️ देखें</a>
                </div>
            </div>
        </div>

        <!-- होटल जानकारी देखें -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-secondary text-white fw-bold">ℹ️ होटल जानकारी</div>
                <div class="card-body">
                    <p>सभी होटलों की विस्तृत जानकारी देखें।</p>
                    <a href="{{ route('select.hotel') }}" class="btn btn-sm btn-outline-secondary">➡️ देखें</a>
                </div>
            </div>
        </div>

        <!-- Download Excel Report -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-dark text-white fw-bold">📥 डाउनलोड एक्सेल</div>
                <div class="card-body">
                    <p>सभी होटलों की availability Excel रिपोर्ट डाउनलोड करें।</p>
                    <a href="{{ route('rooms.export.all') }}" class="btn btn-sm btn-outline-dark">⬇️ Download</a>
                </div>
            </div>
        </div>

        <!-- कमरे की सुविधाएं रिपोर्ट -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-primary text-white fw-bold">🛏️ कमरे की सुविधाएं</div>
                <div class="card-body">
                    <p>होटल के कमरों की सुविधाएं देखने के लिए क्लिक करें।</p>
                    <a href="{{ url('/admin/room-features-page') }}" class="btn btn-sm btn-outline-primary">➡️ देखें</a>
                </div>
            </div>
        </div>

        <!-- रूम रिपोर्ट -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-success text-white fw-bold">📋 रूम रिपोर्ट</div>
                <div class="card-body">
                    <p>बुक किए गए कमरों की रिपोर्ट देखने के लिए क्लिक करें।</p>
                    <a href="{{ route('admin.room.report') }}" class="btn btn-sm btn-outline-success">➡️ रिपोर्ट देखें</a>
                </div>
            </div>
        </div>

       
    </div>
</div>
@endsection

@push('styles')
<style>
    h2 {
        background: linear-gradient(90deg, #00c6ff, #0072ff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
</style>
@endpush
