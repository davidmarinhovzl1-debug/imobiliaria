<?php

namespace App\Http\Controllers;

use App\Models\Imovel;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ImovelController extends Controller
{
    public function index(Request $request): View
    {
        $finalidade = $request->query('finalidade');

        $imoveis = Imovel::with('concelho')
            ->when($finalidade, fn ($query) => $query->where('finalidade', $finalidade))
            ->orderByDesc('data_publicacao')
            ->get();

        return view('imoveis.index', compact('imoveis', 'finalidade'));
    }

    public function show(Imovel $imovel): View
    {
        $imovel->load('concelho');

        return view('imoveis.show', compact('imovel'));
    }
}
