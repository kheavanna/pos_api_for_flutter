@extends('layouts.app')
@section('title', isset($product) ? 'Edit Product' : 'Create Product')
@section('content')
    <div class="container-fluid px-4">
        <div class="card shadow-sm border-0 mt-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-primary">
                    <i class="bi {{ isset($product) ? 'bi-pencil-square' : 'bi-plus-circle' }} me-2"></i>
                    {{ isset($product) ? 'កែប្រែផលិតផល' : 'បន្ថែមផលិតផលថ្មី' }}
                </h5>
            </div>
            <div class="card-body">
                <form id="productForm" enctype="multipart/form-data">
                    @csrf
                    @if (isset($product))
                        @method('PUT')
                    @endif
                    <div class="row">
                        <div class="col-md-8">
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label fw-bold">ឈ្មោះផលិតផល <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control"
                                        value="{{ $product->name ?? '' }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">ប្រភេទ</label>
                                    <select name="category_id" class="form-select">
                                        <option value="">-- ជ្រើសរើសប្រភេទ --</option>
                                        @foreach ($categories as $cat)
                                            <option value="{{ $cat->id }}"
                                                {{ isset($product) && $product->category_id == $cat->id ? 'selected' : '' }}>
                                                {{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">ឯកតា</label>
                                    <select name="unit_id" class="form-select">
                                        <option value="">-- ជ្រើសរើសឯកតា --</option>
                                        @foreach ($units as $unit)
                                            <option value="{{ $unit->id }}"
                                                {{ isset($product) && $product->unit_id == $unit->id ? 'selected' : '' }}>
                                                {{ $unit->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">តម្លៃលក់ ($)</label>
                                    <input type="number" step="0.01" name="price" class="form-control"
                                        value="{{ $product->price ?? '0.00' }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">តម្លៃដើម ($)</label>
                                    <input type="number" step="0.01" name="cost" class="form-control"
                                        value="{{ $product->cost ?? '0.00' }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">បរិមាណស្តុក</label>
                                    <input type="number" name="qty" class="form-control"
                                        value="{{ $product->qty ?? '0' }}">
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-bold">ពិពណ៌នា</label>
                                    <textarea name="desc" class="form-control" rows="3">{{ $product->desc ?? '' }}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-center border-start">
                            <label class="form-label fw-bold d-block">រូបភាពផលិតផល</label>
                            <div class="mb-3">
                                @php
                                    $displayImage =
                                        isset($product) && $product->image
                                            ? asset($product->image)
                                            : asset('imaga/image-no.jpg');
                                @endphp
                                <img src="{{ $displayImage }}" id="preview-image" class="img-thumbnail shadow-sm"
                                    style="width: 150px; height: 150px; object-fit: cover;">
                            </div>
                            <input type="file" name="image" id="image-input" class="form-control form-control-sm"
                                accept="image/*">
                            <div class="form-check form-switch d-flex justify-content-center mt-3">
                                <input class="form-check-input me-2" type="checkbox" name="active" value="1"
                                    id="activeStatus" {{ !isset($product) || $product->active ? 'checked' : '' }}>
                                <label class="form-check-label" for="activeStatus">Active Status</label>
                            </div>
                        </div>
                    </div>
                    <hr class="mt-4">
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('product.index') }}" class="btn btn-light px-4">បោះបង់</a>
                        <button type="submit" class="btn btn-primary px-4 shadow-sm" id="btnSave">
                            <i class="bi bi-save me-1"></i> រក្សាទុក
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
            $('#image-input').change(function() {
                let reader = new FileReader();
                reader.onload = (e) => {
                    $('#preview-image').attr('src', e.target.result);
                }
                reader.readAsDataURL(this.files[0]);
            });
            $('#productForm').submit(function(e) {
                e.preventDefault();
                let formData = new FormData(this);
                let url =
                    "{{ isset($product) ? route('product.update', $product->id) : route('product.store') }}";
                if ("{{ isset($product) }}") formData.append('_method', 'PUT');
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN' : $('mete[name="csrf-token"]').attr('content')
                    },
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        $('#btnSave').prop('disabled', true).text('Saving...');
                    },
                    success: function(response) {
                        Swal.fire('ជោគជ័យ', response.success, 'success').then(() => {
                            window.location.href = "{{ route('product.index') }}";
                        });
                    },
                    error: function(xhr) {
                        $('#btnSave').prop('disabled', false).text('រក្សាទុក');
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            let errorString = Object.values(errors).flat().join("<br>");
                            Swal.fire({
                                icon: 'error',
                                title: 'កំហុសទិន្នន័យ',
                                html: errorString 
                            });
                        } else {
                            Swal.fire('កំហុស', 'មានបញ្ហាបច្ចេកទេស', 'error');
                        }
                    }
                });
            });
        });
    </script>
@endsection
