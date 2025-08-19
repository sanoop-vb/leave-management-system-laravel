<?php

namespace App\Services;

use App\Jobs\SendEmailJob;
use App\Models\Leave;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class LeaveService
{
    // public function index()
    // {
    //     $requestedLeaves = Leave::with('user')->where('approval_status', 'pending')->get();

    //     return $requestedLeaves;
    // }

    public function store($request)
    {
        $requestedLeave = Leave::create(
            [
                'user_id' => Auth::user()->id,
                'type_of_leave' => $request->leaveType,
                'description' => $request->description,
                'from_date' => $request->fromDate,
                'to_date' => $request->toDate,

            ]
        );

        return $requestedLeave;
    }

    public function pendingLeaves()
    {
        $pendingLeaves = Leave::where([
            ['user_id', Auth::user()->id],
            ['approval_status', 'pending'],
        ])->get();

        return $pendingLeaves;
    }

    public function updatedLeaves()
    {
        $updatedLeaves = Leave::with('user')->whereIn('approval_status', ['approved', 'rejected'])->get();

        return $updatedLeaves;
    }

    public function leaveHistory()
    {
        $updatedLeaves = Leave::where('user_id', Auth::user()->id)->whereIn('approval_status', ['approved', 'rejected'])->get();

        return $updatedLeaves;
    }

    public function cancelLeaves($id)
    {
        $leave = Leave::findOrFail($id);

        if (Auth::user()->id === $leave->user_id && $leave->approval_status === 'pending') {
            $leave->delete();

            return ['success' => true];
        }

        return ['success' => false];
    }

    public function editLeave($request, $leaveId)
    {
        $leave = Leave::findOrFail($leaveId);

        if ($leave->user_id != Auth::user()->id || $leave->approval_status != 'pending') {
            return ['success' => false];
        }

        $editedLeave = $leave->update([
            'type_of_leave' => $request->leaveType,
            'description' => $request->description,
            'from_date' => $request->fromDate,
            'to_date' => $request->toDate,
        ]);

        return [
            'success' => true,
            'editedLeave' => $editedLeave,
        ];
    }

    public function updateLeaveStatus($request)
    {
        $leave = Leave::findOrFail($request->id);

        if ($leave->approval_status != 'pending') {

            return ['status' => 'invalid_leave'];
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:approved,rejected',
        ]);

        if ($validator->fails()) {
            return ['status' => 'validation_error'];
        }

        $leave->approval_status = $request->status;
        $leave->save();

        if ($request->status === 'rejected') {
            SendEmailJob::dispatch($leave);

            return ['status' => 'rejected'];
        }

        return ['status' => 'approved'];
    }
}
