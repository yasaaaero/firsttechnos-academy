<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'articleCount' => Article::count(),
            'productCount' => Product::count(),
            'galleryCount' => Gallery::count(),
            'profileCount' => CompanyProfile::count(),
        ]);
    }
}