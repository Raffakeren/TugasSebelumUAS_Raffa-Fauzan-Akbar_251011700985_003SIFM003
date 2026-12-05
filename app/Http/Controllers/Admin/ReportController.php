<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ReportController extends Controller
{
    /**
     * Laporan Data Produk Thrift (PDF).
     *  - /admin/products/export-pdf             -> unduh file PDF
     *  - /admin/products/export-pdf?preview=1   -> tampil di tab browser
     *  - ?category=tas                          -> filter per kategori (opsional)
     */
    public function products(Request $request): Response
    {
        $category = $request->input('category');

        $products = Product::query()
            ->when($category && isset(Product::CATEGORIES[$category]), fn ($q) => $q->where('category', $category))
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        $pdf = Pdf::loadView('admin.reports.products', [
            'products'      => $products,
            'categoryLabel' => $category && isset(Product::CATEGORIES[$category]) ? Product::CATEGORIES[$category] : null,
            'printedAt'     => now(),
            'printedBy'     => $request->attributes->get('admin_user')?->name,
        ])->setPaper('a4', 'portrait');

        $filename = 'laporan-produk-raffa-thrift-' . now()->format('Ymd-His') . '.pdf';

        return $request->boolean('preview') ? $pdf->stream($filename) : $pdf->download($filename);
    }
}
