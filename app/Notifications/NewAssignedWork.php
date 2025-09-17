<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewAssignedWork extends Notification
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
            'admin' => url('approved-requests'),
            'staff' => url('approved-requests'),
            'personnel' => url('task'),
            'requester' => url('approved-requests'),
        ];
    
        // Get the appropriate URL based on the user type
        $url = $urls[$notifiable->user_type] ?? url('/');
    
        return [
            'araID' => $this->adminRequestAssessment->id,
            'title' => 'New Assigned Work',
            'message' => "A new service request has been assigned by <b>{$this->adminRequestAssessment->user->profile->fname} {$this->adminRequestAssessment->user->profile->lname}</b> with control number <b>{$this->adminRequestAssessment->serviceRequest->control_num}</b>.",
            'url' => $url, // Store the user-specific URL
        ];
    }

    public function toMail($notifiable)
    {
        $urls = [
            'admin' => url('approved-requests'),
            'staff' => url('approved-requests'),
            'personnel' => url('task'),
            'requester' => url('approved-requests'),
        ];
    
        // Get the appropriate URL based on the user type
        $url = $urls[$notifiable->user_type] ?? url('/');
        return (new MailMessage)
            ->subject('New Assigned Work')
            ->greeting('Hello,')
            ->line("A new service request has been assigned by <b>{$this->adminRequestAssessment->user->profile->fname} {$this->adminRequestAssessment->user->profile->lname}</b> with control number <b>{$this->adminRequestAssessment->serviceRequest->control_num}</b>.")
            ->action('Proceed to the DNSC WOMS', url($url))
            ->line('Thank you for using our application!');
    }
}
