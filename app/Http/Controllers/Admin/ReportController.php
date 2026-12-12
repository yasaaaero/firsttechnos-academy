<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function products()
    {
        $products = Product::orderBy('category')
            ->orderBy('name')
            ->get();

        return Pdf::loadView(
            'admin.reports.products',
            compact('products')
        )
            ->setPaper('a4', 'portrait')
            ->download('laporan-produk-firsttechnos-academy.pdf');
    }
}