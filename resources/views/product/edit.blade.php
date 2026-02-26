@extends('layouts.app')
@section('title', 'កែប្រែផលិតផល')

@section('content')
    <div class="container-fluid px-4">
        <div class="card shadow-sm border-0 mt-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-primary">
                    <i class="bi bi-pencil-square me-2"></i> កែប្រែផលិតផល (Edit Product)
                </h5>
            </div>
            <div class="card-body">
                <form id="editProductForm" enctype="multipart/form-data">
                    @csrf
                    @method('PUT') {{-- Required for Laravel Update --}}

                    <div class="row">
                        <div class="col-md-8">
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label fw-bold">ឈ្មោះផលិតផល <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" value="{{ $product->name }}"
                                        required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">ប្រភេទ</label>
                                    <select name="category_id" class="form-select">
                                        <option value="">-- ជ្រើសរើសប្រភេទ --</option>
                                        @foreach ($categories as $cat)
                                            <option value="{{ $cat->id }}"
                                                {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                                                {{ $cat->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">ឯកតា</label>
                                    <select name="unit_id" class="form-select">
                                        <option value="">-- ជ្រើសរើសឯកតា --</option>
                                        @foreach ($units as $unit)
                                            <option value="{{ $unit->id }}"
                                                {{ $product->unit_id == $unit->id ? 'selected' : '' }}>
                                                {{ $unit->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">តម្លៃដើម ($)</label>
                                    <input type="number" step="0.01" name="cost" class="form-control"
                                        value="{{ $product->cost }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">តម្លៃលក់ ($)</label>
                                    <input type="number" step="0.01" name="price" class="form-control"
                                        value="{{ $product->price }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">បរិមាណស្តុក</label>
                                    <input type="number" name="qty" class="form-control" value="{{ $product->qty }}">
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-bold">ពិពណ៌នា</label>
                                    <textarea name="desc" class="form-control" rows="3">{{ $product->desc }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 text-center border-start">
                            <label class="form-label fw-bold d-block">រូបភាពបច្ចុប្បន្ន</label>
                            <div class="mb-3">
                                @php
                                    // Logic to check if image exists in public/uploads/products
                                    $imagePath =
                                        $product->image && file_exists(public_path($product->image))
                                            ? asset($product->image)
                                            : asset('imaga/image-no.jpg');
                                @endphp
                                <img src="{{ $imagePath }}" id="preview-image" class="img-thumbnail shadow-sm"
                                    style="width: 200px; height: 200px; object-fit: cover;">
                            </div>
                            <input type="file" name="image" id="image-input" class="form-control form-control-sm"
                                accept="image/*">
                            <small class="text-muted">ជ្រើសរើសរូបភាពថ្មីដើម្បីផ្លាស់ប្តូរ</small>

                            <div class="form-check form-switch d-flex justify-content-center mt-4">
                                <input class="form-check-input me-2" type="checkbox" name="active" value="1"
                                    id="activeStatus" {{ $product->active ? 'checked' : '' }}>
                                <label class="form-check-label" for="activeStatus">ផលិតផលសកម្ម (Active)</label>
                            </div>
                        </div>
                    </div>

                    <hr class="mt-4">
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('product.index') }}" class="btn btn-light px-4 border">ត្រឡប់ក្រោយ</a>
                        <button type="submit" class="btn btn-info px-4 shadow-sm text-white" id="btnUpdate">
                            <i class="bi bi-check-circle me-1"></i> បច្ចុប្បន្នភាព
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            // Live Image Preview
            $('#image-input').change(function() {
                let reader = new FileReader();
                reader.onload = (e) => {
                    $('#preview-image').attr('src', e.target.result);
                }
                reader.readAsDataURL(this.files[0]);
            });

            // AJAX Update Submission
            $('#editProductForm').submit(function(e) {
                e.preventDefault();

                let formData = new FormData(this);
                // Note: We use POST + _method: PUT because browsers don't support native PUT for file uploads via FormData easily
                formData.append('_method', 'PUT');

                $.ajax({
                    url: "{{ route('product.update', $product->id) }}",
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        $('#btnUpdate').prop('disabled', true).html(
                            '<span class="spinner-border spinner-border-sm"></span> កំពុងរក្សាទុក...'
                        );
                    },
                    success: function(response) {
                        if (response.status === 200) {
                            Swal.fire({
                                icon: 'success',
                                title: 'ជោគជ័យ',
                                text: response.success,
                                timer: 2000,
                                showConfirmButton: false
                            });
                            setTimeout(() => {
                                window.location.href = "{{ route('product.index') }}";
                            }, 2000);
                        }
                    },
                    error: function(xhr) {
                        $('#btnUpdate').prop('disabled', false).html(
                            '<i class="bi bi-check-circle me-1"></i> បច្ចុប្បន្នភាព');
                        let errors = xhr.responseJSON.errors;
                        let errorMsg = '';
                        $.each(errors, function(key, value) {
                            errorMsg += value[0] + '<br>';
                        });
                        Swal.fire({
                            icon: 'error',
                            title: 'កំហុសទិន្នន័យ',
                            html: errorMsg
                        });
                    }
                });
            });
        });
    </script>
@endsection
