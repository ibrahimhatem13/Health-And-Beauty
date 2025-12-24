<?php

namespace App\Helpers;


class VideoHelper
{
    /**
     * حساب مدة الفيديو بالثواني
     */
    public static function getVideoDuration($videoPath)
    {
        try {
            $getID3 = new \getID3();
            $file = $getID3->analyze($videoPath);
            
            if (isset($file['playtime_seconds'])) {
                return (int) $file['playtime_seconds'];
            }
            
            return 0;
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error getting video duration: ' . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * تحويل الثواني لصيغة مقروءة (مثلاً: 5:30 دقائق)
     */
    public static function formatDuration($seconds)
    {
        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $secs = $seconds % 60;
        
        if ($hours > 0) {
            return sprintf('%d:%02d:%02d', $hours, $minutes, $secs);
        }
        
        return sprintf('%d:%02d', $minutes, $secs);
    }
}