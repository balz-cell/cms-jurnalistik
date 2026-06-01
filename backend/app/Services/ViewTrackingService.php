<?php

namespace App\Services;

use App\Models\Content;
use App\Models\View;
use Illuminate\Http\Request;

class ViewTrackingService
{
    public function track(Content $content, Request $request): void
    {
        // Create view record
        View::create([
            'content_id' => $content->id,
            'user_id' => $request->user()?->id,
            'viewer_ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'viewed_at' => now(),
        ]);

        // Increment counter (bisa di-queue untuk performance)
        $content->incrementViewCount();
    }
}