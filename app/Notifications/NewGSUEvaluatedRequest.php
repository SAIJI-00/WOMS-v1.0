<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewGSUEvaluatedRequest extends Notification
{
    use Queueable;

    protected $adminRequestAssessment;

    /**
     * Create a new notification instance.
     */
    public function __construct($adminRequestAssessment)
    {
        $this->adminRequestAssessment = $adminRequestAssessment;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via($notifiable)
    {
        return ['database', 'mail'];
    }


    public function toDatabase($notifiable)
    {
        $urls = [
            'admin' => url('task'),
            'staff' => url('adminoic'),
        ];
    
        // Get the appropriate URL based on the user type
        $url = $urls[$notifiable->user_type] ?? url('/');
        return [
            'araID' => $this->adminRequestAssessment->id,
            'title' => 'New GSU Evaluated Request',
            'message' => "A new GSU evaluated request with control number <b>{$this->adminRequestAssessment->serviceRequest->control_num}</b>.",
            'url' => $url,
        ];
    }
    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $control_num = $this->adminRequestAssessment->serviceRequest->control_num;
        return (new MailMessage)
            ->Subject('New GSU Evaluated Request.')
            ->greeting('Hello User,')
            ->line("A new GSU evaluated request with control number **{$control_num}**.")
            ->action('Proceed to DNSC WOMS', url('/task'))
            ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
