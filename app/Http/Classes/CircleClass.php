<?php

namespace App\Http\Classes;

use App\Http\Interfaces\CircleInterface;

use App\Models\CellUser;
use App\Models\User;

class CircleClass implements CircleInterface
{
    public static function eligibility(CellUser $circle, User $user)
    {
       $eligibility =  CellUser::where('id', $circle->id)
                               ->where('user_id', $user->id)
                               ->exists();
    
       return $eligibility;
    }
}