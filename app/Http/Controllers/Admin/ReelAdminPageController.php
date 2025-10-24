<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reel;

class ReelAdminPageController extends Controller
{
    public function preview($id)
    {
        $reel = Reel::with(['product.currency'])->findOrFail($id);
        return view('admin.reel-preview', compact('reel'));
    }
}
