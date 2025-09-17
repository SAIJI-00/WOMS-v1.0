<?php

namespace App\Http\Controllers\Notification;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function markAllNotificationsAsRead()
    {
        // Ensure the user is authenticated
        if (Auth::check()) {
            // Mark all unread notifications as read for the authenticated user
            Auth::user()->unreadNotifications->markAsRead();

            // Redirect back with a success message
            return redirect()->back()->with('status', 'All notifications marked as read');
        } else {
            // Redirect to login if the user is not authenticated
            return redirect()->route('login')->with('error', 'You need to be logged in to mark notifications as read');
        }
    }
    public function markAsRead($id)
    {
        // Ensure the user is authenticated
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'You need to be logged in to mark notifications as read.');
        }

        // Retrieve the notification for the authenticated user
        $notification = Auth::user()->unreadNotifications->where('id', $id)->first();

        if ($notification) {
            $notification->markAsRead();
            return redirect()->back()->with('status', 'Notification marked as read');
        }

        return redirect()->back()->with('error', 'Notification not found');
    }

    public function redirectToNotification($id)
{
    // Ensure the user is authenticated
    if (Auth::check()) {
        // Find the notification by ID
        $notification = Auth::user()->notifications->find($id);

        if ($notification) {
            // Mark it as read
            $notification->markAsRead();

            // Redirect to the notification URL
            return redirect($notification->data['url']);
        } else {
            // Notification not found
            return redirect()->back()->with('error', 'Notification not found');
        }
    } else {
        // Redirect to login if the user is not authenticated
        return redirect()->route('login')->with('error', 'You need to be logged in to view notifications');
    }
}


}
