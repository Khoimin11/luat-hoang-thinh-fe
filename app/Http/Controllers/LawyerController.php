<?php

namespace App\Http\Controllers;

use App\Models\Lawyer;
use Illuminate\View\View;

class LawyerController extends Controller
{
    public function index(): View
    {
        $lawyers = Lawyer::where('is_active', true)
            ->orderBy('sort_order')->orderBy('id')->get();

        return view('pages.team', compact('lawyers'));
    }
}
