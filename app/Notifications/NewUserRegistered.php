<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\DatabaseMessage;
use App\Models\User;

class NewUserRegistered extends Notification
{
    use Queueable;

    protected $user;

    /**
     * Create a new notification instance.
     */
    public function __construct($user)
    {
        $this->user = $user;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable): array
    {
        return ['database', 'mail']; // Notify via database and email
    }

    /**
     * Get the array representation of the notification for the database.
     */
    public function toDatabase($notifiable): array
    {
        $usertypes = [
            'staff' => 'Staff',
            'personnel' => 'Personnel',
            'requester' => 'Requester',
        ];
        $usertype = $usertypes[$this->user->user_type]?? 'Unknown';
        return [
            'userID' => $this->user->id,
            'title' => "New {$usertype} Account",
            'message' => "A new {$this->user->user_type} has registered: {$this->user->profile->lname}, {$this->user->profile->fname} ({$this->user->email}).",
            'url' => url('/accounts')
        ];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        $usertypes = [
            'staff' => 'Staff',
            'personnel' => 'Personnel',
            'requester' => 'Requester',
        ];
        $usertype = $usertypes[$this->user->user_type]?? 'Unknown';
        return (new MailMessage)
            ->subject("New {$usertype} Account")
            ->greeting('Hello,')
            ->line("A new user has just registered on the system:")
            ->line("**Name:** {$this->user->name}")
            ->line("**Email:** {$this->user->email}")
            ->action('View User Details', url('/accounts'))
            ->line('Thank you for using our application!');
    }

}

