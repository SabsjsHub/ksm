@extends('admin.layout')
@section('page_title', 'Manage Posts')

@section('content')
<div class="container-fluid px-0">
    <div class="md-page-header">
        <div>
            <h2 class="md-page-title">Manage Sangh Posts (पद प्रबंधन)</h2>
            <p class="md-page-subtitle">Add, edit, reorder, or toggle active posts shown on Registration Form, Calling Desk, and Filters.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger shadow-sm">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Add New Post Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header text-white fw-bold py-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <i class="bi bi-plus-circle me-2"></i>Add New Post (नया पद जोड़ें)
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.posts.store') }}" method="POST">
                @csrf
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Display Name (फॉर्म पर दिखने वाला नाम) <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required
                               placeholder="e.g., अंचल संयोजक / विशेष सहयोगी"
                               value="{{ old('name') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Stored Value / Code <small class="text-muted">(Optional)</small></label>
                        <input type="text" name="value" class="form-control"
                               placeholder="Auto-generated if left blank"
                               value="{{ old('value') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Order</label>
                        <input type="number" name="sort_order" class="form-control" min="0" value="{{ old('sort_order', $nextOrder) }}">
                    </div>
                    <div class="col-md-2">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" id="new_post_active" name="is_active" value="1" checked>
                            <label class="form-check-label small fw-semibold" for="new_post_active">Active</label>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 fw-semibold">
                            <i class="bi bi-plus-lg me-1"></i> Add Post
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Posts List -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-3 py-3" style="width: 80px;">Order</th>
                            <th class="px-3 py-3">Display Name (Label)</th>
                            <th class="px-3 py-3">Stored Value (Code)</th>
                            <th class="px-3 py-3 text-center">Status</th>
                            <th class="px-3 py-3 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($posts as $post)
                            <tr>
                                <td class="px-3 py-3">
                                    <span class="badge bg-light text-dark border">#{{ $post->sort_order }}</span>
                                </td>
                                <td class="px-3 py-3 fw-semibold">{{ $post->name }}</td>
                                <td class="px-3 py-3"><code>{{ $post->value }}</code></td>
                                <td class="px-3 py-3 text-center">
                                    <form action="{{ route('admin.posts.toggle', $post->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm py-0 px-2 {{ $post->is_active ? 'btn-success' : 'btn-outline-secondary' }}">
                                            {{ $post->is_active ? 'Active' : 'Hidden' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-3 py-3 text-center">
                                    <div class="d-flex gap-2 justify-content-center">
                                        <button type="button"
                                                class="btn btn-sm btn-outline-primary edit-post-btn"
                                                data-id="{{ $post->id }}"
                                                data-name="{{ $post->name }}"
                                                data-value="{{ $post->value }}"
                                                data-order="{{ $post->sort_order }}"
                                                data-active="{{ $post->is_active ? '1' : '0' }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editPostModal">
                                            <i class="bi bi-pencil-square me-1"></i>Edit
                                        </button>
                                        <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Delete post {{ $post->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">No posts configured yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3 bg-light border-top small text-muted">
                <i class="bi bi-info-circle me-1"></i> Note: <strong>Other (अन्य)</strong> option is always automatically shown at the end of the registration form.
            </div>
        </div>
    </div>
</div>

<!-- Edit Post Modal -->
<div class="modal fade" id="editPostModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <form method="POST" id="editPostForm">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square text-primary me-2"></i>Edit Post</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Display Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="edit_post_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Stored Value / Code <span class="text-danger">*</span></label>
                        <input type="text" name="value" id="edit_post_value" class="form-control" required>
                    </div>
                    <div class="row g-3 align-items-center">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Sort Order</label>
                            <input type="number" name="sort_order" id="edit_post_order" class="form-control" min="0">
                        </div>
                        <div class="col-6 pt-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" id="edit_post_active" value="1">
                                <label class="form-check-label fw-semibold" for="edit_post_active">Active</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-semibold">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .modal { z-index: 9999 !important; }
    .modal-backdrop { z-index: 9998 !important; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const updateUrlTemplate = "{{ url('/admin/posts') }}/";
    document.querySelectorAll('.edit-post-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('editPostForm').action = updateUrlTemplate + this.dataset.id;
            document.getElementById('edit_post_name').value = this.dataset.name;
            document.getElementById('edit_post_value').value = this.dataset.value;
            document.getElementById('edit_post_order').value = this.dataset.order;
            document.getElementById('edit_post_active').checked = this.dataset.active === '1';
        });
    });
});
</script>
@endsection
