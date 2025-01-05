<?php

namespace App\Http\Interfaces;

use App\Models\CellUser;
use App\Models\User;

interface CircleInterface 
{
    public static function eligibility(CellUser $circle, User $user);
}