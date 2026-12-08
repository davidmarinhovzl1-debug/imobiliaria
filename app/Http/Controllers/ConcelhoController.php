<?php

namespace App\Http\Controllers;

use App\Models\Concelho;
use Illuminate\View\View;

class ConcelhoController extends Controller
{
    public function index(): View
    {
        $concelhos = Concelho::withCount('imoveis')
            ->orderBy('nome')
            ->get();

        return view('concelhos.index', compact('concelhos'));
    }

    public function show(Concelho $concelho): View
    {
        $concelho->load('imoveis.concelho');

        return view('concelhos.show', compact('concelho'));
    }
}