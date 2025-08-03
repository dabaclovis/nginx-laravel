<?php 

namespace App\Enums;

enum PhoneType: string 
{
    case Home = "home";
    case Work = "work";
    case Fix = "fix phone";
    case Cell = "cell";
}