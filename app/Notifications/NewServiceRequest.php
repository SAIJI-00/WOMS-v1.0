<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class NewServiceRequest extends Notification
{
    use Queueable;

    protected $serviceRequest;

    public function __construct($serviceRequest)
    {
        $this->serviceRequest = $serviceRequest;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toDatabase($notifiable)
    {
        $urls = [
            'admin' => url('task'),
            'staff' => url('servicerequest'),
            'personnel' => url('task'),
            'requester' => url('task'),
        ];
    
        // Get the appropriate URL based on the user type
        $url = $urls[$notifiable->user_type] ?? url('/');
        return [
            'reqID' => $this->serviceRequest->id,
            'title' => 'New Service Request',
            'message' => "A new service request has been submitted by <b>{$this->serviceRequest->user->profile->fname} {$this->serviceRequest->user->profile->lname}</b> with control number <b>{$this->serviceRequest->control_num}</b>.",
            'url' => $url,
        ];        
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('New Service Request')
            ->greeting('Hello,')
            ->line('A new service request has been submitted:')
            ->line("Control Number: {$this->serviceRequest->control_num}")
            ->line("Description: {$this->serviceRequest->description}")
            ->line("Location: {$this->serviceRequest->location}")
            ->action('Proceed to Dnsc Woms', url("/task"))
            ->line('Thank you for using our application!');
    }
}
