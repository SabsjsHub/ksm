@extends('admin.layout')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white fw-bold">
            📰 समाचार प्रबंधन
        </div>
        <div class="card-body">
            <!-- Tabs Navigation -->
            <ul class="nav nav-tabs mb-3" id="newsTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="add-tab" data-bs-toggle="tab" data-bs-target="#add-news" type="button" role="tab" aria-controls="add-news" aria-selected="true">
                        📝 नई समाचार जोड़ें
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="list-tab" data-bs-toggle="tab" data-bs-target="#list-news" type="button" role="tab" aria-controls="list-news" aria-selected="false">
                        📋 सभी समाचारें
                    </button>
                </li>
            </ul>

            <!-- Tabs Content -->
            <div class="tab-content" id="newsTabContent">

                <!-- Add News Tab -->
                <div class="tab-pane fade show active" id="add-news" role="tabpanel" aria-labelledby="add-tab">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form method="POST" action="{{ route('admin.news.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="title" class="form-label fw-semibold">शीर्षक <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" required value="{{ old('title') }}">
                        </div>

                        <div class="mb-3">
                            <label for="content" class="form-label fw-semibold">विवरण</label>
                            <textarea name="content" class="form-control" rows="5">{{ old('content') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label fw-semibold">तस्वीर (optional)</label>
                            <input type="file" name="image" class="form-control">
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                            <label class="form-check-label fw-semibold">
                                सक्रिय (Active)
                            </label>
                        </div>

                        <button type="submit" class="btn btn-success">🔸 समाचार सेव करें</button>
                    </form>
                </div>

                <!-- List News Tab -->
                <div class="tab-pane fade" id="list-news" role="tabpanel" aria-labelledby="list-tab">
                    <div class="mt-3">
                        @if($allNews->isEmpty())
                            <p class="text-muted">कोई समाचार नहीं मिला।</p>
                        @else
                            <table class="table table-bordered align-middle text-center">
                                <thead>
                                    <tr class="table-light">
                                        <th>शीर्षक</th>
                                        <th>तस्वीर</th>
                                        <th>स्थिति</th>
                                        <th>कार्रवाई</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($allNews as $news)
                                    <tr>
                                        <td>{{ $news->title }}</td>
                                        <td>
                                            @if($news->image)
                                                <img src="{{ asset('storage/' . $news->image) }}"
                                                     alt="image" class="img-thumbnail"
                                                     style="max-height: 80px;">
                                            @else
                                                <span class="text-muted fst-italic">कोई तस्वीर नहीं</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($news->is_active)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            <form action="{{ route('admin.news.toggle', $news->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="btn btn-sm {{ $news->is_active ? 'btn-danger' : 'btn-success' }}">
                                                    {{ $news->is_active ? 'Deactivate' : 'Activate' }}
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <!-- Pagination -->
                            <div class="d-flex justify-content-center mt-3">
                                {{ $allNews->links() }}
                            </div>
                        @endif
                    </div>
                </div>

            </div> <!-- End Tab Content -->
        </div>
    </div>
</div>
@endsection
