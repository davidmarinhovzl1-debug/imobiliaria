<?php

namespace App\Http\Controllers;

use App\Models\Imovel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactoController extends Controller
{
    public function index(Request $request): View
    {
        $id = $request->integer('imovel');
        $imovel = $id > 0 ? Imovel::find($id) : null;

        return view('contactos.index', compact('imovel'));
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'imovel' => ['nullable', 'integer', 'exists:imoveis,id'],
            'nome' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:254'],
            'mensagem' => ['required', 'string', 'max:2000'],
        ], [
            'nome.required' => 'Indique o seu nome.',
            'nome.max' => 'O nome não pode exceder 100 caracteres.',
            'email.required' => 'Indique um endereço de email.',
            'email.email' => 'Indique um endereço de email válido.',
            'email.max' => 'O email não pode exceder 254 caracteres.',
            'mensagem.required' => 'Escreva uma mensagem.',
            'mensagem.max' => 'A mensagem não pode exceder 2000 caracteres.',
            'imovel.integer' => 'A referência do imóvel é inválida.',
            'imovel.exists' => 'O imóvel selecionado não existe.',
        ]);

        return redirect()->route('contactos.index', array_filter([
            'imovel' => $dados['imovel'] ?? null,
        ]))->with('contacto_estado', 'Simulação concluída. A mensagem não foi enviada nem guardada permanentemente.');
    }
}
