<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\Contact;
use App\Models\Hero;
use App\Models\HomeSeo;
use App\Models\Price;
use App\Models\PriceItems;
use App\Models\Services;
use App\Models\Works;
use Illuminate\Http\Request;

class PageController extends Controller
{
    function home(){
        $hero = Hero::first();
        $contact = Contact::first();
        $about = About::first();
        $seo = HomeSeo::first();
        $works = Works::all();
        $services = Services::first();
        $price = Price::first();
        $pricing = PriceItems::all();
        return view('app.home', compact('hero', 'contact', 'about', 'seo', 'works', 'services', 'price', 'pricing'));
    }
}
