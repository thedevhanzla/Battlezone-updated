<?php

namespace App\Http\Controllers\UserSite;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(){
        return view('UserSite.index');
    }
    public function about(){
        return view('UserSite.about');
    }
    public function contact(){
        return view('UserSite.contact');
    }
     public function tournaments(){
        return view('UserSite.tournaments');
    }
 
    public function privacy(){
        return view('UserSite.privacy');
    }
     public function refund(){
        return view('UserSite.refund-policy');
    }
    public function responsiblegaming(){
        return view('UserSite.responsible-gaming');
    }
    public function termsservices(){
        return view('UserSite.terms-services');
    }
    public function matchslots(){
        return view('UserSite.match-slots');
    }



    // Authentication Pages showing functions
    public function userauthentication(){
        return view('UserSite.userauthentication');
    }   
     public function login(){
        return view('UserSite.login');
    }
}