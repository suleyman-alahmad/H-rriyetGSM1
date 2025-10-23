<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ThemeController extends Controller
{
    public function switchTheme($theme)
    {
        $allowedThemes = ['light', 'dark', 'blue', 'green'];
        
        if (in_array($theme, $allowedThemes)) {
            Session::put('theme', $theme);
        }
        
        return redirect()->back();
    }
    
    public function getCurrentTheme()
    {
        return Session::get('theme', 'light');
    }
}