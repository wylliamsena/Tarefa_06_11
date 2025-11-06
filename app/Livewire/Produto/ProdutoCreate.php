<?php

namespace App\Livewire\Produto;

use App\Models\Produto;
use Livewire\Component;

class ProdutoCreate extends Component
{
    public $name;
    public $quantidade;
    public $valor;

    protected $rules= [
        'nome'=> 'required',
        'quantidade'=> 'required|integer',
        'valor' => 'required|decimal'
    ];

     protected $message = [
        'name.required' => 'nome obrigatorio',
        'quantidade.required' => 'quantidade obrigatorio',
        'quantidade.integer'=> 'quantidade inteira',
        'valor.required' => 'valor obrigatorio',
        'valor.decimal' => 'valor precisa ser decimal'
    ];

    
    public function store(){
        $this->validate();

        Produto::create([
            'nome' => $this->nome,
            'quantidade' => $this->quantidade,
            'valor' => $this->valor,
        ]);

        session()->regenerate();
        return redirect()->route('produto-index');
        session()->flash('secces', 'cadastrado');
    }


    public function render()
    {
        return view('livewire.produto.produto-create');
    }
}
