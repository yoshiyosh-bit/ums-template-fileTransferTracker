@extends('layouts.master')

@section('content')
<div class="col-12">

    @if(session('message'))
    <script>
        Swal.fire({
            toast: true,
            position: 'top-end', 
            icon: 'success',
            title: '{{ session('message') }}',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            width: '400px',
        });
    </script>
    @endif

    <h3 class="mt-4 fw-bold mb-4">Subject Management</h3>

    <div class="card shadow-sm mb-4">
        <div class="card-header fw-bold"><i class="fa fa-info-circle"></i> Filter Options: </div>
        <div class="card-body">
            <form method="GET" action="{{ route('enrollment.subjectmanager.index') }}">

                <div class="row g-2 align-items-center mt-1">
                    <div class="col-12 col-md-2">
                        <label class="form-label fw-semibold">Academic Group</label>
                    </div>
                    <div class="col-12 col-md-10">
                        <select class="form-select" id="academicgroup" name="academicgroup" required>
                            @if($academicgroup->count() > 1)
                                <option value="">-- Select Academic Group --</option>
                            @endif
                            @foreach($academicgroup as $acad)
                                <option value="{{ $acad->id }}" {{ request('academicgroup') == $acad->id ? 'selected' : '' }}>
                                    {{ $acad->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="text-center mt-3">
                    <button type="submit" class="btn btn-success fw-bold">Manage Subject</button>
                </div>
            </form>
        </div>
    </div>

    @if(request()->filled('academicgroup'))
    <div class="card shadow-sm">
        <div class="card-header fw-bold">
            <i class="fa fa-folder-open"></i>
            @if(request('academicgroup')) {{ $academicgroup->firstWhere('id', request('academicgroup'))->code ?? '' }} @endif

            <div class="btn-group float-end" role="group">
                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addSubjectModal"><i class="bi bi-plus-lg"></i> Add New Subject</button>
                @include('Enrollment.SubjectManager.add') 
            </div>
        </div>

        <div class="card-body table-responsive">

            <!-- Search Bar -->
            <form method="GET" action="{{ route('enrollment.subjectmanager.index') }}" class="d-flex mb-3">
                <input type="text" name="search" value="{{ request('search') }}" 
                    class="form-control me-2"
                    placeholder="{{ request('academicgroup') == 6 ? 'Search subject by subject type or name' : 'Search subject by code or name' }}">
                <input type="hidden" name="academicgroup" value="{{ request('academicgroup') }}">
                <button type="submit" class="btn btn-custom">Search</button>
            </form>

            <div class="shadow-sm mb-4">
                @if(isset($subjects) && $subjects->count() > 0)
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr class="text-center align-middle">
                            <th width="20%">{{ $subjectColumn }}</th>
                            <th>Description</th>
                            <th width="5%">Units</th>
                            <th width="7%">Clock Hours</th>
                            <th width="5%">Laboratory</th>
                            <th width="5%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($subjects as $subj)
                        <tr class="align-middle">
                            <td>{{ $subj->display_subject }}</td>
                            <td>{{ $subj->name }}</td>
                            <td class="text-center">{{ $subj->units ?? 0 }}</td>
                            <td class="text-center">{{ $subj->clock_hours ?? 0 }}</td>
                            <td class="text-center">{{ $subj->is_lab == 1 ? 'Yes' : 'No' }}</td>
                            <td>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#editSubjectModal-{{ $subj->id }}">Edit</button>
                                    @include('Enrollment.SubjectManager.edit')
                                    <button type="button" class="btn btn-danger btn-sm w-100" data-bs-toggle="modal" data-bs-target="#deleteSubjectModal-{{ $subj->id }}">Delete</button>
                                    @include('Enrollment.SubjectManager.delete') 
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                    <div class="alert alert-warning text-center mb-0">
                        No subject found.
                    </div>
                @endif
            </div>

            <!-- Per page control -->
            <form method="GET" action="{{ route('enrollment.subjectmanager.index') }}" class="mb-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    
                    <div class="d-flex align-items-center mb-2">
                        <label for="per_page" class="me-2 fw-semibold text-custom">Show</label>
                        <select name="per_page" id="per_page" class="form-select form-select-custom w-auto" onchange="this.form.submit()">
                            <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                            <option value="15" {{ request('per_page') == 15 ? 'selected' : '' }}>15</option>
                            <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20</option>
                        </select>
                        <span class="ms-2 text-custom">
                            entries of <strong>{{ $subjects->total() ?? $subjects->count() }} subjects</strong>
                        </span>
                    </div>

                    <div class="pagination-custom">
                        {{ $subjects->onEachSide(1)->links('pagination::bootstrap-5') }}
                    </div>
                </div>

                <input type="hidden" name="search" value="{{ request('search') }}">
                <input type="hidden" name="academicgroup" value="{{ request('academicgroup') }}">
            </form>

        </div>
    </div>
    @endif
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    $('#dept').on('change', function() {
        var deptId = $(this).val();
        var programSelect = $('#prog');

        programSelect.html('<option value="">Loading...</option>');

        if(deptId) {
            $.ajax({
                url: '{{ route("enrollment.subjectmanager.getPrograms", "") }}/' + deptId,
                type: 'GET',
                success: function(data) {
                    programSelect.empty();
                    programSelect.append('<option value="">-- Select Program --</option>');

                    $.each(data, function(index, program) {
                        programSelect.append('<option value="' + program.id + '">' + program.name + '</option>');
                    });

                    var selectedProgram = '{{ request("program_id") }}';
                    if(selectedProgram) {
                        programSelect.val(selectedProgram);
                    }
                },
                error: function() {
                    programSelect.html('<option value="">-- No Programs Found --</option>');
                }
            });
        } else {
            programSelect.html('<option value="">-- Select Program --</option>');
        }
    });

    if($('#dept').val()) {
        $('#dept').trigger('change');
    }
});
</script>
@endsection