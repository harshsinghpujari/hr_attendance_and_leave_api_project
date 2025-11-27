<?php

namespace App\Mail;

use App\Models\Leave;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LeaveSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public $leave;

    public function __construct(Leave $leave)
    {
        $this->leave = $leave;
    }

    //Email subject
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Leave Request Application',
        );
    }

   //Email Body
    public function content(): Content
    {
        return new Content(
            htmlString: '
                <h1>New Leave Request</h1>
                <p><strong>Employee ID:</strong> ' . $this->leave->employee_id . '</p>
                <p><strong>Type:</strong> ' . $this->leave->type . '</p>
                <p><strong>Dates:</strong> ' . $this->leave->start_date . ' to ' . $this->leave->end_date . '</p>
                <p><strong>Reason:</strong> ' . $this->leave->reason . '</p>
            '
        );
    }
}
