@extends('layouts.dashboard.master-layout')
@section('content')
    @if (session()->has('message'))
        <div class="alert alert-success" role="alert">
            {{ session()->get('message') }}
        </div>
    @endif
    @if (session()->has('failure'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show">
            <div class="alert alert-danger" role="alert">
                {{ session()->get('failure') }}
            </div>
        </div>
    @endif
    <div class="card">
        <div class="card-body">
            <div class="d-flex flex-column align-items-end">
                <a href="{{ route('leave.history') }}"><button type="button" class="btn btn-outline-primary mb-2 ">leave
                        history</button></a>
            </div>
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
        @endsection
        @push('scripts')
            {{ $dataTable->scripts() }}
        @endpush
