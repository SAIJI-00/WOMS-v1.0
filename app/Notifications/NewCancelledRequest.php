<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;


class NewCancelledRequest extends Notification
{
    use Queueable;

    protected $serviceRequest;

    /**
     * Create a new notification instance.
     */
    public function __construct($serviceRequest)
    {
        $this->serviceRequest = $serviceRequest;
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
        return [
            'reqID' => $this->serviceRequest->id,
            'title' => 'Cancelled Service Request',
            'message' => "A service request with control number <b>{$this->serviceRequest->control_num}</b> has been cancelled by <b>{$this->serviceRequest->user->profile->fname}, {$this->serviceRequest->user->profile->lname}</b>.",
            'url' => url('approved-requests'),
        ];        
    }
    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {   
        $control_num = $this->serviceRequest->control_num;
        return (new MailMessage)
                    ->Subject('Cancelled Service Request.')
                    ->greeting('Hello User,')
                    ->line("A service request with control number **{$control_num}** has been **cancelled** by **{$this->serviceRequest->user->profile->fname}, {$this->serviceRequest->user->profile->lname}**.")
                    ->action('Proceed to DNSC WOMS', url('/archive'))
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
