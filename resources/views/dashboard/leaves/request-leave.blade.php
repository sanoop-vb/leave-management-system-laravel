@extends('layouts.dashboard.master-layout')
@section('content')
    @if (session()->has('message'))
        <div class="alert alert-success" role="alert">
            {{ session()->get('message') }}
        </div>
    @endif
    <div class="card">
        <div class="card-body">
            <h3 class="panel-title" style="text-align:center;">Requesting for leave</h3>
            <br>

            <form action="{{ route('leaves.store') }}" method="POST">
                @csrf

                <div class="form-group row">
                    <label for="leaveType" class="col-sm-2 col-form-label">Type of Leave</label>
                    <div class="col-sm-8">
                        <select class="form-control" name="leaveType" id="leaveType" aria-label="Default select example">
                            <option selected disabled>Select a leave type</option>
                            <option value="Sick leave">Sick leave</option>
                            <option value="Casual leave">Casual leave</option>
                            <option value="Maternity leave">Maternity leave</option>
                            <option value="Paternity leave">Paternity leave</option>
                            <option value="Unpaid Leave">Unpaid Leave</option>

                        </select>
                        @error('leaveType')
                            <div class="invalid-feedback d-block" role="alert">
                                <strong>*{{ $message }}</strong>
                            </div>
                        @enderror
                    </div>
                </div>
                <div class="form-group row">
                    <label for="description" class="col-sm-2 col-form-label">Description</label>
                    <div class="col-sm-8">

                        <textarea class="form-control" name="description" id="description" placeholder="Enter the description">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback d-block" role="alert">
                                <strong>*{{ $message }}</strong>
                            </div>
                        @enderror
                    </div>
                </div>
                <div class="form-group row">
                    <label for="fromDate" class="col-sm-2 col-form-label">From date</label>
                    <div class="col-sm-4">
                        <input type="date" class="form-control" id="fromDate" name="fromDate"
                            value="{{ old('fromDate') }}">
                        @error('fromDate')
                            <div class="invalid-feedback d-block" role="alert">
                                <strong>*{{ $message }}</strong>
                            </div>
                        @enderror
                    </div>
                </div>
                <div class="form-group row">
                    <label for="toDate" class="col-sm-2 col-form-label">To date</label>
                    <div class="col-sm-4">
                        <input type="date" class="form-control" id="toDate" name="toDate"
                            value="{{ old('toDate') }}">
                        @error('toDate')
                            <div class="invalid-feedback d-block" role="alert">
                                <strong>*{{ $message }}</strong>
                            </div>
                        @enderror
                    </div>
                </div>
                <div class="form-group row">
                    <label style="visibility:hidden;" for="button" class="col-sm-2 col-form-label">button</label>
                    <div class="col-sm-8">
                        <input class="btn btn-primary col-md-2 col-sm-12" value="Submit" id="button" type="submit">
                    </div>
                </div>
            </form>
        </div>
    </div>
    <br>
@endsection
