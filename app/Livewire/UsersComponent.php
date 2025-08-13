<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Hash;
use Livewire\WithoutUrlPagination;

class UsersComponent extends Component
{
     use WithPagination,WithoutUrlPagination;
    protected $paginationTheme = 'bootstrap';
    public $addPage,$editPage = false;
    public $nama, $email, $password, $role, $id;
    public function render()
    {
        $data['users'] = User::paginate(5);
        return view("livewire.users-component",$data);
    }
    public function create(){
        $this->addPage = true;
    }
    public function store(){
        $this->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required'
        ],[
            'nama.required' => 'Nama harus diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Password minimal 6 karakter.',   
            'role.required' => 'Role harus dipilih.'
        ]);

        User::create([
            'name' => $this->nama,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => $this->role
        ]);

        session()->flash('success', 'User created successfully.');
        $this->reset();
    }
    public function destroy($id){
        $cari = User::find($id);
        $cari->delete();
        session()->flash('success', 'berhasil menghapus user.');
        $this->reset();
    }
    public function edit($id){
        $cari = User::find($id);
        $this->nama = $cari->name;
        $this->email = $cari->email;
        $this->role = $cari->role;
        $this->id = $cari->id;
        $this->editPage = true;
    }
    public function update(){
        $cari = User::find($this->id);
        if ($this->password == ""){
            $cari->update([
                'name' => $this->nama,
                'email' => $this->email,
                'role' => $this->role
            ]);
        } else {
            $cari->update([
                'name' => $this->nama,
                'email' => $this->email,
                'password' => Hash::make($this->password),
                'role' => $this->role
            ]);
        }
        session()->flash('success', 'User updated successfully.');
        $this->reset();
    }
}