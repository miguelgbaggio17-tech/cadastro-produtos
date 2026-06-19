<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProdutoRequest;
use App\Models\Produto;
use Illuminate\Http\Request;

class ProdutosController extends Controller
{
    public function index()
    {
        $produtos = Produto::all();

        return view('produtos', [
            'produtos' => $produtos
        ]);
    }
    public function create()
    {
        return view('create');
    }
    public function store(Request $request)
    {
        $dados = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string|max:2055',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $dados['image'] = $request->file('image')->store('imagens', 'public');
        }

        Produto::create($dados);

        return redirect()->route('produtos')->with('mensagem', 'Produto criado com sucesso');
    }
    public function edit($id)
    {
        $produto = Produto::findOrFail($id);
        return view('edit', ['produto' => $produto]);
    }

    public function update(Request $request, $id)
    {
        $produto = Produto::findOrFail($id);

        $dados = $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'description' => 'required|string|max:2055',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $dados['image'] = $request->file('image')->store('imagens', 'public');
        }

        $produto->update($dados);

        return redirect()->route('produtos')->with('mensagem', 'Produto atualizado com sucesso');
    }

    public function destroy($id)
    {
        Produto::findOrFail($id)->delete();
        return redirect()->route('produtos')->with('mensagem', 'Produto excluído com sucesso');
    }
}