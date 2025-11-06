<?php

namespace App\Livewire;

use App\Models\User;
use GuzzleHttp\Psr7\Message;
use Livewire\Component;

class UserCreate extends Component
{
    public $name;
    public $email;
    public $password;

    protected $rules = [
        'name' => 'required'
    ];

    protected $message = [
        'name.required' => 'nome obrigatorio'
    ];

    public function store(){
        $this->validate();

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password,
        ]);

        session()->flash('sucess , cadastrar');

    }
    public function render()
    {
        return view('livewire.user-create');
    }
}
