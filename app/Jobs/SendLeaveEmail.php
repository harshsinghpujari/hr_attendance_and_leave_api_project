<?php

namespace App\Jobs;

use App\Models\Leave;
use App\Models\Employee;
use App\Mail\LeaveSubmitted;
use Illuminate\Support\Facades\Mail;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendLeaveEmail implements ShouldQueue
{
    use Queueable;

    public $leave;

    public function __construct(Leave $leave)
    {
        $this->leave = $leave;
    }
 
    //Execute the job.
    public function handle(): void
    {
        //1) find the admin
        $admin = Employee::where('role', 'admin')->first();

        //2) if admin exists, send email
        if($admin)
        {
            Mail::to($admin->email)->send(new LeaveSubmitted($this->leave));
        }
    }
}
