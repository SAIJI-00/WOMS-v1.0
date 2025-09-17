<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewCompletedWork extends Notification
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
     * Get the assigned personnel's full name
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
     * Get the control number
     */
    protected function getControlNumber()
    {
        return optional(optional($this->personnelRequestAssessment->adminRequestAssessment)->serviceRequest)->control_num ?? 'Unknown';
    }

    /**
     * Notification content for database storage
     */
    public function toDatabase($notifiable)
    {
        $assignedPersonnelFullName = $this->getAssignedPersonnelFullName();
        $control_num = $this->getControlNumber();

        return [
            'praID' => $this->personnelRequestAssessment->id,
            'title' => "New Completed Work",
            'message' => "A new request has been marked as <b>Completed Work</b> by <b>{$assignedPersonnelFullName}</b> with control number <b>{$control_num}</b>.",
            'url' => url('/completedwork'),
        ];
    }

    /**
     * Notification content for mail delivery
     */
    public function toMail($notifiable)
    {
        $assignedPersonnelFullName = $this->getAssignedPersonnelFullName();
        $control_num = $this->getControlNumber();

        return (new MailMessage)
            ->subject('New Completed Work')
            ->greeting('Hello,')
            ->line("A new request has been marked as **Completed Work** by **{$assignedPersonnelFullName}** with control number **{$control_num}**.")
            ->action('Proceed to DNSC WOMS', url('/completedwork'))
            ->line('Thank you for using our application!');
    }
}
