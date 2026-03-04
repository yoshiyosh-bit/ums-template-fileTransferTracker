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

                        <span class="badge bg-{{ $statusColors[$status] ?? 'secondary' }}">
                            {{ $status }}
                        </span>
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