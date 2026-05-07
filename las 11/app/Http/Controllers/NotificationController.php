<?php

namespace App\Http\Controllers;


class NotificationController extends Controller
{
  public function markAsRead($id)
{
    $user = auth()->user();

    if (!($user instanceof \App\Models\Student)) {
        return response()->json(['success' => false, 'message' => 'غير مصرح'], 403);
    }

    $notification = $user->notifications()->where('id', $id)->first();

    if ($notification) {
        $notification->markAsRead(); // هذا السطر يحدث عمود read_at
        return response()->json(['success' => true]);
    }

    return response()->json(['success' => false], 404);
}


}
