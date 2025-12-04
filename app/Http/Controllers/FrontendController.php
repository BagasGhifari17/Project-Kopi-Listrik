<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Location;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    /**
     * Tampilkan halaman Beranda.
     */
    public function home()
    {
        // Mengambil testimoni
$testimonials = Testimonial::latest()->get();
        
        // VARIABEL NEWS DIHAPUS
        
        return view('home', compact('testimonials')); 
    }

    /**
     * Tampilkan halaman Menu.
     */
    public function menu()
    {
        $menus = Menu::all();
        return view('menu', compact('menus'));
    }

    /**
     * Tampilkan halaman Tentang Kami.
     */
    public function about()
    {
        return view('about');
    }

    /**
     * Tampilkan halaman Lokasi.
     */
    public function location()
    {
        $locations = Location::all();
        return view('location', compact('locations'));
    }
}