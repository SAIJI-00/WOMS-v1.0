<?php
namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class NotificationIndicator extends Component
{
    public $titles; // Store the titles

    public function __construct($title)
    {
        // Convert string to an array if needed
        $this->titles = is_array($title) ? $title : explode(',', $title);
    }

    public function render(): View|Closure|string
    {
        // Check if the user is authenticated
        if (Auth::check()) {
            // Get unread notifications and filter by title
            $unreadNotifications = Auth::user()->unreadNotifications;

            // Count the unread notifications for each title
            $notificationCounts = [];

            // Loop through each title to filter and count notifications
            foreach ($this->titles as $title) {
                $notificationCounts[$title] = $unreadNotifications->filter(function ($notification) use ($title) {
                    return Str::contains($notification->data['title'], trim($title));
                })->count();
            }

            // Calculate the total unread notifications count
            $totalUnread = array_sum($notificationCounts);
        } else {
            // If user is not authenticated, set unreadNotifications as empty
            $totalUnread = 0;
        }

        // Return the view with the necessary data
        return view('components.notification-indicator', [
            'totalUnread' => $totalUnread,
            'unreadNotifications' => $unreadNotifications ?? collect(),
        ]);
    }
}

