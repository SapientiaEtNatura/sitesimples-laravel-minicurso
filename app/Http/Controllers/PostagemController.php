<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Postagem;

class PostagemController extends Controller
{
    public function index(){
        return view('index');    
    }

    public function create(){
        return view('pages.create');
    }

    public function store(Request $request){
        $request->validate(
            [
                'titulo' => 'required | string | max:255',
                'conteudo' => 'required | string',
                'autor' => 'required | string | max:255',
                'ativo' => 'required | boolean',
                'imagem' =>
                'nullable | image | mimes:jpeg,png,webp | max:2048',
            ] );
            
            $dados = $request->only(['titulo', 'conteudo', 'autor', 'ativo']);
            if($request->hasFile('imagem')){
                $dados['imagem'] = $request->file('imagem')->store('postagens', 'public');
            }

            Postagem::create($dados);

            return redirect() ->route('postagens.create') ->with('success','Postagem criada com sucesso!');
            }

        



}
