<?php

namespace App\Http\Controllers;

use App\Models\Imovel;
use App\Models\Concelho;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ImovelController extends Controller
{
    public function index(Request $request): View
    {
        $finalidade = $request->query('finalidade');
        $concelho = $request->integer('concelho');

        $concelhos = Concelho::orderBy('nome')->get();

        $imoveis = Imovel::with('concelho')
            ->when($finalidade, fn ($query) => $query->where('finalidade', $finalidade))
            ->when($concelho, fn ($query) => $query->where('concelho_id', $concelho))
            ->orderByDesc('data_publicacao')
            ->get();

        return view('imoveis.index', compact('imoveis', 'finalidade', 'concelhos', 'concelho'));
    }

    public function show(Imovel $imovel): View
    {
        $imovel->load('concelho');

        return view('imoveis.show', compact('imovel'));
    }
}
