<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification; 

class NotificationController extends Controller
{
    public function getNotifications()
    {
        if (!auth()->check()) {
            return response()->json(['notifications' => []]);
        }
    
        $notifications = Notification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->latest()
            ->get();
    
        return response()->json(['notifications' => $notifications]);
    }
    
    
    public function markAsRead()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
       

        Notification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

            $newCount = Notification::where('user_id', $user->id)->where('is_read', false)->count();

        return response()->json(['success' => true,'remaining_unread' => $newCount]);
    }



    
    public function getNotificationCount()
    {
        $userId = Auth::id(); // Or use session('user_id') if you're not using Laravel auth
    
        $count = Notification::where('user_id', $userId)
                             ->where('is_read', false)
                             ->count();
    
        return response()->json(['count' => $count]);
    }
    public function getAllNotifications()
{
    $user = Auth::user();
    if (!$user) {
        return response()->json(['notifications' => []]);
    }

    $notifications = Notification::where('user_id', $user->id)
                                  ->latest()
                                  ->take(50) // Optional limit
                                  ->get();

    return response()->json(['notifications' => $notifications]);
}


}
