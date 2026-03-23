<?php

namespace App\Http\Controllers\Project;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('project.home');
    }
    public function contact()
    {
        return view('project.contact');
    }
}
