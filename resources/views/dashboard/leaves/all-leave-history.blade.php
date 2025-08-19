@extends('layouts.dashboard.master-layout')

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-3">
                    <label>Type of Leave</label>
                    <select id="leaveTypeFilter" class="form-control">
                        <option value="">All</option>
                        <option value="Sick leave">Sick leave</option>
                        <option value="Casual leave">casual leave</option>
                        <option value="Maternity leave">Maternity leave</option>
                        <option value="Paternity leave">Paternity leave</option>
                        <option value="Unpaid Leave">Unpaid Leave</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Approval Status</label>
                    <select id="statusFilter" class="form-control">
                        <option value="">All</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex flex-row">
                    <div>
                        <label>From Date</label>
                        <input type="date" id="startDateFilter" name="start_date">
                    </div>
                    <div>
                        <label>To Date</label>
                        <input type="date" id="endDateFilter" name="end_date">
                    </div>
                </div>


            </div>
            {{ $dataTable->table() }}
            @can('has-permission', 'download_leave_data')
                <button id="downloadLeaves" type="button" class="btn btn-outline-primary mt-2">Download</button>
            @endcan
        </div>
    @endsection
    @push('scripts')
        {{ $dataTable->scripts() }}
        <script>
            var downloadUrl = "{{ route('download.leaves') }}";
        </script>
        <script src="{{ asset('assets/js/datatable/leavehistory.js') }}"></script>
    @endpush
