<?php

namespace App\Livewire\Produto;

use App\Models\Produto;
use Livewire\Component;

class ProdutoEdit extends Component
{
    public $produtoId;
    public $nome;
    public $quantidade;
    public $valor;

    public function mount($id)
    {
        $this->produtoId = $id;
        $produto = Produto::find($this->produtoId);

        if ($produto) {
            $this->nome = $produto->nome;
            $this->quantidade = $produto->quantidade;
            $this->valor = $produto->valor;
        }
    }



    public function update()
    {
        $produto = Produto::find($this->produtoId);

        $produto->nome = $this->nome;
        $produto->quantidade = $this->quantidade;
        $produto->valor = $this->valor;

        $produto->save();

        session()->regenerate();
        return redirect()->route('produto.index');

        session()->flash('success', 'Produto Atualizado');
    }

    public function render()
    {
        return view('livewire.produto.produto-edit');
    }
}
