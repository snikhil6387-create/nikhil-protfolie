<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Education;
use App\Models\Setting;

class HomeController extends Controller
{
    public function index()
    {
        $projects = Project::where('status', 'published')
            ->where('featured', true)
            ->orderBy('order')
            ->limit(6)
            ->get();

        $skills = Skill::orderBy('category')->orderBy('order')->get();
        
        $experiences = Experience::orderBy('order')->orderBy('start_date', 'desc')->get();
        
        $education = Education::orderBy('order')->orderBy('start_date', 'desc')->get();

        $name = Setting::getValue('name', config('app.name'));
        $aboutMe = Setting::getValue('about_me', '');
        $bio = Setting::getValue('bio', '');
        $profileImage = Setting::getValue('profile_image', '');
        $email = Setting::getValue('email', '');
        $phone = Setting::getValue('phone', '');
        $location = Setting::getValue('location', '');
        $socialLinks = json_decode(Setting::getValue('social_links', '{}'), true);

        $headerName = $name; // For header in layout
        
        return view('frontend.home', compact(
            'name',
            'headerName',
            'projects',
            'skills',
            'experiences',
            'education',
            'aboutMe',
            'bio',
            'profileImage',
            'email',
            'phone',
            'location',
            'socialLinks'
        ));
    }

    public function about()
    {
        $skills = Skill::orderBy('category')->orderBy('order')->get();
        
        $experiences = Experience::orderBy('order')->orderBy('start_date', 'desc')->get();
        
        $education = Education::orderBy('order')->orderBy('start_date', 'desc')->get();

        $name = Setting::getValue('name', config('app.name'));
        $aboutMe = Setting::getValue('about_me', '');
        $bio = Setting::getValue('bio', '');
        $profileImage = Setting::getValue('profile_image', '');
        $headerName = $name; // For header in layout

        return view('frontend.about', compact(
            'name',
            'headerName',
            'skills',
            'experiences',
            'education',
            'aboutMe',
            'bio',
            'profileImage'
        ));
    }
}

