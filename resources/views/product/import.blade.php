@extends('layouts.app') {{-- Change this to your actual layout name --}}

@section('content')
<div class="container-fluid mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-file-excel"></i> នាំចូលផលិតផលពី Excel (Import Products)</h5>
                    <a href="{{ route('product.index') }}" class="btn btn-sm btn-light">ត្រឡប់ក្រោយ</a>
                </div>
                
                <div class="card-body">
                  <div class="alert alert-warning mb-4">
    <h6><i class="fas fa-info-circle"></i> ណែនាំ (Instructions):</h6>
    <p class="small mb-2">សូមរៀបចំឯកសារ Excel តាមលំដាប់លំដោយ និងចំណងជើងជួរឈរដូចខាងក្រោម៖</p>
    
    <div class="table-responsive">
        <table class="table table-sm table-bordered bg-white mb-3">
            <thead class="bg-light">
                <tr>
                    <th>name</th>
                    <th>category_id</th>
                    <th>unit_id</th>
                    <th>cost</th>
                    <th>price</th>
                    <th>qty</th>
                    <th>active</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-muted small">ឈ្មោះទំនិញ</td>
                    <td class="text-muted small">ID ប្រភេទ (លេខ)</td>
                    <td class="text-muted small">ID ខ្នាត (លេខ)</td>
                    <td class="text-muted small">តម្លៃដើម</td>
                    <td class="text-muted small">តម្លៃលក់</td>
                    <td class="text-muted small">ចំនួនស្តុក</td>
                    <td class="text-muted small">១=បើក, ០=បិទ</td>
                </tr>
            </tbody>
        </table>
    </div>

    <a href="{{ route('product.sample') }}" class="btn btn-sm btn-primary">
        <i class="fas fa-file-download"></i> ទាញយកគំរូឯកសារ (Download Sample)
    </a>
</div>

<div class="row">
    <div class="col-md-6">
        <h6><i class="fas fa-list"></i> លេខសម្គាល់ប្រភេទ (Category IDs)</h6>
        <div style="max-height: 150px; overflow-y: auto;">
            <table class="table table-sm table-striped border">
                <thead><tr><th>ID</th><th>ឈ្មោះប្រភេទ</th></tr></thead>
                <tbody>
                    @foreach($categories as $cat)
                        <tr><td>{{ $cat->id }}</td><td>{{ $cat->name }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-md-6">
        <h6><i class="fas fa-balance-scale"></i> លេខសម្គាល់ខ្នាត (Unit IDs)</h6>
        <div style="max-height: 150px; overflow-y: auto;">
            <table class="table table-sm table-striped border">
                <thead><tr><th>ID</th><th>ឈ្មោះខ្នាត</th></tr></thead>
                <tbody>
                    @foreach($units as $unit)
                        <tr><td>{{ $unit->id }}</td><td>{{ $unit->name }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

                    <form id="importForm" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-4">
                            <label for="file" class="form-label font-weight-bold">ជ្រើសរើសឯកសារ Excel</label>
                            <input type="file" name="file" id="fileInput" class="form-control form-control-lg" accept=".xlsx, .xls, .csv" required>
                            <div class="form-text">គាំទ្រតែប្រភេទឯកសារ .xlsx, .xls ឬ .csv ប៉ុណ្ណោះ។</div>
                        </div>

                        <div class="progress mb-3 d-none" id="importProgress">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%"></div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" id="btnSubmit" class="btn btn-primary btn-lg">
                                <i class="fas fa-upload"></i> ចាប់ផ្ដើមនាំចូល (Start Import)
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div id="importStatus" class="mt-3 d-none">
                <div class="alert" role="alert"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('#importForm').on('submit', function(e) {
        e.preventDefault();

        let formData = new FormData(this);
        let btn = $('#btnSubmit');
        let progress = $('#importProgress');
        let statusDiv = $('#importStatus');

        // UI Reset
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> កំពុងដំណើរការ...');
        progress.removeClass('d-none').find('.progress-bar').css('width', '50%');
        statusDiv.addClass('d-none');

        $.ajax({
            url: "{{ route('product.import') }}",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                progress.find('.progress-bar').css('width', '100%').addClass('bg-success');
                
                statusDiv.removeClass('d-none')
                    .find('.alert')
                    .addClass('alert-success')
                    .removeClass('alert-danger')
                    .html('<i class="fas fa-check-circle"></i> ' + response.success);
                
                $('#importForm')[0].reset();
            },
            error: function(xhr) {
                progress.addClass('d-none');
                let errorMsg = xhr.responseJSON?.error || 'មានបញ្ហាក្នុងការនាំចូល! សូមពិនិត្យមើលទិន្នន័យឡើងវិញ។';
                
                statusDiv.removeClass('d-none')
                    .find('.alert')
                    .addClass('alert-danger')
                    .removeClass('alert-success')
                    .html('<i class="fas fa-exclamation-triangle"></i> Error: ' + errorMsg);
            },
            complete: function() {
                btn.prop('disabled', false).html('<i class="fas fa-upload"></i> ចាប់ផ្ដើមនាំចូល (Start Import)');
            }
        });
    });
});
</script>
@endpush