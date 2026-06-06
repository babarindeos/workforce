<?php
namespace App\Http\Classes;

use App\Http\Interfaces\AnnouncementInterface;

use App\Models\Announcement;

class AnnouncementClass implements AnnouncementInterface
{
    public static function delete_uploaded_file(Announcement $announcement)
    {
        try
        {
            if ($announcement->file)
            {
                $file_path = public_path('storage/' . $announcement->file);
                if (file_exists($file_path))
                {
                    unlink($file_path);
                }

                $announcement->file = null;
                $announcement->save();  
            }
        }
        catch(\Exception $e)
        {

        }
    }
}