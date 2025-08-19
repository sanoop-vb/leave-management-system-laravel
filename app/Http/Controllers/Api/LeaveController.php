<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LeaveRequest;
use App\Models\Leave;
use App\Services\LeaveService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaveController extends Controller
{
    //
    public function __construct(private LeaveService $leaveService)
    {
        $this->leaveService = $leaveService;
    }

    public function index()
    {
        if (authorizeAction('get_users_leaves')) {

            return response()->json(['message' => 'You are not authorized to perform this action'], 403);
        }

        $requestedLeaves = Leave::with('user')->where('approval_status', 'pending')->get();

        return response()->json(['requested leaves' => $requestedLeaves], 200);
    }

    public function store(LeaveRequest $request)
    {
        if (authorizeAction('request_leave')) {
            return response()->json(['message' => 'You are not authorized to perform this action '], 403);
        }

        try {

            $requestedLeave = $this->leaveService->store($request);

            return response()->json([
                'message' => 'leave requested successfully',
                'leave' => $requestedLeave,
            ], 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'Something went wrong'], 500);
        }
    }

    public function pendingLeaves()
    {
        $pendingLeaves = $this->leaveService->pendingLeaves();

        return response()->json(['pending leaves' => $pendingLeaves]);
    }

    public function updatedLeaves()
    {
        if (authorizeAction('users_leave_history')) {
            return response()->json(['message' => 'You are not authorized to perform this action'], 403);
        }

        $updatedLeaves = $this->leaveService->updatedLeaves();

        return response()->json(['users updated leaves' => $updatedLeaves], 200);
    }

    public function leaveHistory()
    {
        if (authorizeAction('leave_history')) {
            return response()->json(['message' => 'You are not authorized to perform this action'], 403);
        }

        $updatedLeaves = $this->leaveService->leaveHistory();

        return response()->json(['updated leaves' => $updatedLeaves], 200);
    }

    public function cancelLeave($id)
    {
        if (authorizeAction('delete_leave')) {

            return response()->json(['message' => 'You are not authorized to  perform this action'], 403);
        }

        try {

            $response = $this->leaveService->cancelLeaves($id);

            if (!$response['success']) {

                return response()->json(['message' => 'failed to cancel this leave request'], 400);
            }

            return response()->json(['message' => 'leave request cancelled'], 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'Something went wrong'], 500);
        }
    }

    public function editLeave(LeaveRequest $request, $leaveId)
    {
        if (authorizeAction('edit_leave')) {
            return response()->json(['message' => 'You are not authorized to perform this action'], 403);
        }

        try {

            $response = $this->leaveService->editLeave($request, $leaveId);

            if (!$response['success']) {

                return response()->json(['message' => 'Unable to edit the leave'], 401);
            }

            return response()->json(['message' => 'Leave edited successfully'], 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'Something went wrong'], 500);
        }
    }

    public function updateLeaveStatus(Request $request)
    {
        if (authorizeAction('update_leave_status')) {

            return response()->json(['message' => 'You are not authorized to perform this action'], 403);
        }

        try {

            $response = $this->leaveService->updateLeaveStatus($request);

            if ($response['status'] === 'invalid_leave') {

                return response()->json(['message' => 'This leave is already Approved or Rejected'], 400);
            }

            if ($response['status'] === 'validation_error') {

                return response()->json(['message' => 'The selected status is invalid'], 400);
            }

            if ($response['status'] === 'rejected') {

                return response()->json(['message' => 'Leave request rejected'], 200);
            }

            return response()->json(['message' => 'Leave request approved'], 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'Something went wrong'], 500);
        }
    }

    public function showLeave(Request $request)
    {
        if (authorizeAction('show_leave')) {

            return response()->json(['message' => 'You are not authorized to perform this action'], 403);
        }

        $leave = Leave::findOrFail($request->id);

        if ($leave->user_id != Auth::id()) {
            return response()->json(['message' => "You don't have access to view this leave"], 403);
        }

        return response()->json(['leave' => $leave], 200);
    }
}
