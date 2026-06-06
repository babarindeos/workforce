<?php
namespace App\Http\Interfaces;
use App\Models\Announcement;

interface AnnouncementInterface
{
    public static function delete_uploaded_file(Announcement $announcement);
}