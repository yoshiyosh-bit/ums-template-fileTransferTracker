@extends('layouts.master')
@section('content')

<div class="container mt-4">

    <h4 class="mb-3">Ticket Requests</h4>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Requested At</th>
                <th>Request ID</th>
                <th>File Origin</th>
                <th>File Destination</th>
                <th>File Count</th>
                <th>File Description</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($requests as $request)
                <tr>
                    <td>{{ $request->created_at->format('Y-m-d') }}</td>
                    <td>{{ $request->request_ID }}</td>
                    <td>{{ $request->file_Origin }}</td>
                    <td>{{ $request->file_Destination }}</td>
                    <td>{{ $request->file_Count }}</td>
                    <td>{{ $request->file_Description }}</td>

                    <!-- Status Column -->
                    <td>
                        @php
                            $statusColors = [
                                'Pending' => 'warning',
                                'Approved' => 'success',
                                'Rejected' => 'danger',
                                'In Transit' => 'info',
                                'Completed' => 'secondary',
                            ];
                            $status = $request->file_Status;
                        @endphp

                        <div class="d-flex flex-column gap-2">

                            <!-- Badge -->
                            <span class="badge bg-{{ $statusColors[$status] ?? 'secondary' }}">
                                {{ $status }}
                            </span>

                            <!-- Dropdown -->
                            <form action="{{ route('requests.updateStatus', $request->request_ID) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <select name="file_Status"
                                        class="form-select form-select-sm"
                                        onchange="this.form.submit()">

                                    <option value="Pending" {{ $status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="Approved" {{ $status == 'Approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="Rejected" {{ $status == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                                    <option value="In Transit" {{ $status == 'In Transit' ? 'selected' : '' }}>In Transit</option>
                                    <option value="Completed" {{ $status == 'Completed' ? 'selected' : '' }}>Completed</option>

                                </select>
                            </form>

                        </div>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="7" class="text-center">
                        No requests found
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection