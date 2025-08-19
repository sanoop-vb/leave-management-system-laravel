<?php

namespace App\Http\Controllers;

use App\DataTables\LeaveHistoryDataTable;
use App\DataTables\PendingLeavesDataTable;
use App\DataTables\RequestedLeavesDataTable;
use App\DataTables\UpdatedLeaveDataTable;
use App\Http\Requests\LeaveRequest;
use App\Models\Leave;
use App\Services\LeaveService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Rap2hpoutre\FastExcel\FastExcel;

class LeaveController extends Controller
{
    //
    public function __construct(private LeaveService $leaveService)
    {
        $this->leaveService = $leaveService;
    }

    public function index(RequestedLeavesDataTable $dataTable)
    {
        authorizeAction('get_users_leaves');

        return $dataTable->render('dashboard.leaves.update-leaves');
    }

    public function create()
    {
        authorizeAction('request_leave');

        return view('dashboard.leaves.request-leave');
    }

    public function store(LeaveRequest $request)
    {

        try {

            $requestedLeave = $this->leaveService->store($request);

            return back()->with('message', 'Leave requested successfully');
        } catch (Exception $e) {
            return back()->with('failure', 'Something went wrong');
        }
    }

    public function edit($id)
    {
        authorizeAction('edit_leave');
        $leave = Leave::findOrFail($id);

        if (Auth::user()->id === $leave->user_id && $leave->approval_status === 'pending') {
            return view('dashboard.leaves.edit-leave', compact('leave'));
        }

        return back()->with('failure', 'You are not authorized to edit this leave');
    }

    public function update(LeaveRequest $request, $leaveId)
    {
        try {

            $response = $this->leaveService->editLeave($request, $leaveId);

            if (!$response['success']) {
                return back()->with('failure', 'unable to edit the leave');
            }

            return back()->with('message', 'Leave request edited successfully');
        } catch (Exception $e) {
            return back()->with('failure', 'Something went wrong');
        }
    }

    public function updateLeaveStatus(Request $request)
    {
        authorizeAction('update_leave_status');
        try {
            $response = $this->leaveService->updateLeaveStatus($request);

            if ($response['status'] === 'invalid_leave') {
                return back()->with('failure', 'This leave is already approved or rejected');
            }

            if ($response['status'] === 'validation_error') {
                return back()->with('failure', 'The selected status is invalid');
            }

            if ($response['status'] === 'rejected') {
                return back()->with('failure', 'Leave request rejected');
            }

            return back()->with('message', 'Leave request approved');
        } catch (Exception $e) {
            return back()->with('failure', 'Something went wrong');
        }
    }

    public function userPendingLeaves(PendingLeavesDataTable $dataTable)
    {
        authorizeAction('pending_leaves');

        return $dataTable->render('dashboard.leaves.pending-leaves');
    }

    public function destroy($id)
    {
        authorizeAction('delete_leave');

        try {
            $response = $this->leaveService->cancelLeaves($id);

            if (!$response['success']) {
                return back()->with('failure', 'unable to cancel this leave');
            }

            return back()->with('failure', 'Leave request cancelled');
        } catch (Exception $e) {
            return back()->with('failure', 'Something went wrong');
        }
    }

    public function leaveHistory(LeaveHistoryDataTable $dataTable)
    {
        authorizeAction('leave_history');

        return $dataTable->render('dashboard.leaves.user-leave-history');
    }

    public function updatedLeaves(UpdatedLeaveDataTable $dataTable)
    {
        authorizeAction('users_leave_history');

        return $dataTable->render('dashboard.leaves.all-leave-history');
    }

    public function downloadLeaveList(Request $request)
    {
        authorizeAction('download_leave_data');

        $leaves = Leave::with('user');

        if ($request->has('approval_status') && !empty($request->approval_status)) {
            $leaves->where('approval_status', $request->approval_status);
        }

        if ($request->has('type_of_leave') && !empty($request->type_of_leave)) {
            $leaves->where('type_of_leave', $request->type_of_leave);
        }

        if (request()->filled('start_date') && request()->filled('end_date')) {
            $leaves->whereBetween('from_date', [request('start_date'), request('end_date')]);
        }

        if (request()->filled('start_date')) {
            $leaves->whereDate('from_date', '>=', request('start_date'));
        }

        if (request()->filled('end_date')) {
            $leaves->whereDate('to_date', '<=', request('end_date'));
        }

        $downloadLeaves = $leaves->get();

        return (new FastExcel($downloadLeaves))->download('leave_list.xlsx', function ($downloadLeaves) {
            return [
                'User' => $downloadLeaves->user->name,
                'From Date' => $downloadLeaves->from_date,
                'To Date' => $downloadLeaves->to_date,
                'Leave Type' => $downloadLeaves->type_of_leave,
                'Description' => $downloadLeaves->description,
                'Date of request' => $downloadLeaves->date_of_request,
                'Status' => $downloadLeaves->approval_status,
            ];
        });
    }
}
