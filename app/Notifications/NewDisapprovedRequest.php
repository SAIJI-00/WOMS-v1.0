<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewDisapprovedRequest extends Notification
{
    use Queueable;

    protected $adminRequestAssessment;

    public function __construct($adminRequestAssessment)
    {
        $this->adminRequestAssessment = $adminRequestAssessment;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toDatabase($notifiable)
    {
        $urls = [
            'admin' => url('disapproved-requests'),
            'staff' => url('disapproved-requests'),
            'requester' => url('disapproved-requests'),
        ];
    
        // Get the appropriate URL based on the user type
        $url = $urls[$notifiable->user_type] ?? url('/');
    
        return [
            'araID' => $this->adminRequestAssessment->id,
            'title' => 'Disapproved Request',
            'message' => "A new disapproved request, with control number <b>{$this->adminRequestAssessment->serviceRequest->control_num}</b>.",
            'url' => $url, // Store the user-specific URL
        ];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Disapproved Request')
            ->greeting('Hello,')
            ->line("A new disapproved request, with control number <b>{$this->adminRequestAssessment->serviceRequest->control_num}</b>.")
            ->line("Remarks: {$this->adminRequestAssessment->remarks}")
            ->action('Proceed to the DNSC WOMS', url('disapproved-requests'))
            ->line('Thank you for using our application!');
    }
}

