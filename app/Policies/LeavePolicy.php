<?php

namespace App\Policies;

use App\Models\Employee;
use App\Models\Leave;

class LeavePolicy
{
    /**
     * Determine whether the user can update the model.
     */
    public function update(Employee $employee, Leave $leave): bool
    {
        //Allowed if : It;s Your leave and it is still 'pending'
        return $employee->id === $leave->employee_id && $leave->status === 'pending';
    }
    /**
     * Determine whether the user can approve/reject the leave.
     */
    public function approve(Employee $employee): bool {
        //Allowed if: User role is 'admin'
        return $employee->role === 'admin';
    }

}
