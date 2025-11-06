<?php

namespace App\Livewire\User;

use App\Models\User;
use Livewire\Component;

class UserEdit extends Component
{
     public $userId;
    public $name;
    public $email;
    public $password;

    public function mount($id)
    {
        $this->userId = $id;
        $user = User::find($this->userId);

        if ($user) {
            $this->name = $user->name;
            $this->email = $user->email;
        }

        $user->name = $this->name;
        $user->email = $this->email;

        $user->save();

        session()->flash('sucess', 'Atualizado');
    }

    public function render()
    {
        return view('livewire.user.user-edit');
    }
}
