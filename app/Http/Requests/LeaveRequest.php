<?php

namespace App\Http\Requests;

use App\Models\Leave;
use Illuminate\Contracts\Validation\Validator as ValidationValidator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Validator;

class LeaveRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
            'leaveType' => 'required|in:Casual leave,Sick leave,Maternity leave,Paternity leave,Unpaid leave',
            'description' => 'required',
            'fromDate' => 'required|date',
            'toDate' => 'required|date|after_or_equal:fromDate',

        ];
    }

    public function withValidator(Validator $validator)
    {
        $validator->after(function ($validator) {
            $userId = Auth::id();
            $fromDate = $this->fromDate;
            $toDate = $this->toDate;
            $leaveId = $this->route('leaf');

            if (!$fromDate || !$toDate) {
                return;
            }

            $leaveQuery = Leave::where('user_id', $userId)
                ->where('approval_status', '!=', 'rejected')
                ->where(function ($query) use ($fromDate, $toDate) {
                    $query->whereBetween('from_date', [$fromDate, $toDate])
                        ->orWhereBetween('to_date', [$fromDate, $toDate])
                        ->orWhere(function ($query) use ($fromDate, $toDate) {
                            $query->where('from_date', '<=', $fromDate)
                                ->where('to_date', '>=', $toDate);
                        });
                });

            if (!empty($leaveId)) {
                $leaveQuery->where('id', '!=', $leaveId);
            }
            if ($leaveQuery->exists()) {
                $validator->errors()->add('fromDate', 'A leave request already exists for the selected dates.');
            }
        });
    }

    public function failedValidation(ValidationValidator $validator)
    {
        if ($this->expectsJson()) {
            throw new HttpResponseException(response()->json([
                'message' => 'validation error occured',
                'errors' => $validator->errors(),
            ], 400));
        }
        parent::failedValidation($validator);
    }
}
