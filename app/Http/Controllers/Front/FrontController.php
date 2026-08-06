<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Guide;
use App\Models\Package;

class FrontController extends Controller
{
    public function index()
    {
        $destinations = Destination::all();

        return view('front.home.index', compact('destinations'));
    }

    public function destinations()
    {
        $destinations = Destination::take(4)->get();
        return view('front.destinations.index', compact('destinations'));
    }

    public function about()
    {
        $guides = Guide::take(3)->get();
        return view('front.about.index', compact('guides'));
    }

    public function internationaltours()
    {
        $destinations = Destination::where('type','international')->take(12)->get();
        return view('front.internationaltours.index', compact('destinations'));
    }

    public function localtours()
    {
        $destinations = Destination::where('type','local')->take(12)->get();
        return view('front.localtours.index', compact('destinations'));
    }

    public function packages()
    {
        $packages = Package::take(8)->get();
        return view('front.packages.index',compact('packages'));
    }

    public function packagesdetail()
    {
        return view('front.packagesdetail.index');
    }

    public function hotels()
    {
        return view('front.hotels.index');
    }

    public function hoteldetails()
    {
        return view('front.hoteldetails.index');
    }

    public function team()
    {
        $guides = Guide::take(9)->get();
        return view('front.team.index', compact('guides'));
    }

    public function teamdetail($id)
    {
    $guide =Guide::findOrfail($id);
        return view('front.teamdetail.index', compact('guide'));
    }


    public function faq()
    {
        return view('front.faq.index');
    }

    public function contact()
    {
        return view('front.contact.index');
    }

    public function allhotels()
    {
        return view('front.allhotels.index');
    }

    public function tourdetail($id)
    {
        $destination = Destination::findOrfail($id);
        return view('front.tourdetail.index', compact('destination'));
    }
}
