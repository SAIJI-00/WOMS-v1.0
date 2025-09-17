<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewWorkStatus extends Notification
{
    use Queueable;

    protected $personnelRequestAssessment;

    /**
     * Constructor to initialize PersonnelRequestAssessment
     */
    public function __construct($personnelRequestAssessment)
    {
        if (!($personnelRequestAssessment instanceof \App\Models\PersonnelRequestAssessment)) {
            throw new \InvalidArgumentException('Invalid PersonnelRequestAssessment instance.');
        }

        $this->personnelRequestAssessment = $personnelRequestAssessment->load([
            'adminRequestAssessment.user.profile',
            'adminRequestAssessment.serviceRequest',
        ]);
    }

    /**
     * Notification channels (database and mail)
     */
    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    /**
     * Helper to get the notification URL based on user type
     */
    protected function getNotificationUrl($notifiable)
    {
        $specifyURLs = in_array($this->personnelRequestAssessment->status, ['closedwork', 'majorwork']) 
            ? url('workstatus') 
            : url('task');

        $urls = [
            'admin' => url('approved-requests'),
            'staff' => url('approved-requests'),
            'personnel' => $specifyURLs,
            'requester' => url('approved-requests'),
        ];

        return $urls[$notifiable->user_type] ?? url('/');
    }

    /**
     * Helper to get the assigned personnel's full name
     */
    protected function getAssignedPersonnelFullName()
    {
        $profile = optional($this->personnelRequestAssessment->adminRequestAssessment->user->profile);

        return trim(
            ($profile->lname ?? '') . ', ' .
            ($profile->fname ?? '') . ' ' .
            ($profile->midname ? substr($profile->midname, 0, 1) . '.' : '')
        ) ?: 'Unknown';
    }

    /**
     * Helper to get the status label
     */
    protected function getStatusLabel()
    {
        return [
            'inprogresswork' => 'In Progress Work',
            'pendingwork' => 'Pending Work',
            'closedwork' => 'Closed Work',
            'majorwork' => 'Major/Repair Work',
        ][$this->personnelRequestAssessment->status] ?? 'Unknown';
    }

    /**
     * Notification content for database storage
     */
    public function toDatabase($notifiable)
    {
        $controlNum = optional(optional($this->personnelRequestAssessment->adminRequestAssessment)->serviceRequest)->control_num ?? 'Unknown';

        return [
            'praID' => $this->personnelRequestAssessment->id,
            'title' => "New {$this->getStatusLabel()}",
            'message' => "A request has been marked as <b>{$this->getStatusLabel()}</b> by <b>{$this->getAssignedPersonnelFullName()}</b> with control number <b>{$controlNum}</b>.",
            'url' => $this->getNotificationUrl($notifiable),
        ];
    }

    /**
     * Notification content for mail delivery
     */
    public function toMail($notifiable)
    {
        $controlNum = optional(optional($this->personnelRequestAssessment->adminRequestAssessment)->serviceRequest)->control_num ?? 'Unknown';

        return (new MailMessage)
            ->subject('New Evaluated Request')
            ->greeting('Hello User,')
            ->line("A request has been marked as **{$this->getStatusLabel()}** by **{$this->getAssignedPersonnelFullName()}** with control number **{$controlNum}**.")
            ->action('View Request Details', $this->getNotificationUrl($notifiable))
            ->line('Thank you for using our application!');
    }
}
