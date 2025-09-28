<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Voucher;


class HomeController extends Controller
{
    public function index()
    {
        // Fetch trending courses
       
        $meta_title = "Designer Portal - Learn & Grow";
        $meta_description = "Join Designer Portal to access top trending courses, vouchers, and more. Start your learning journey today.";
        $meta_keywords = "designer portal, online courses, vouchers, learning platform, trending courses";

        return view('frontend.home.index', compact('meta_title', 'meta_description', 'meta_keywords'));
    }

}

