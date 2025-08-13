<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Mobil;
use Livewire\WithFileUploads;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MobilComponent extends Component
{
    use WithPagination, WithoutUrlPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap';
    public $addPage, $editPage = false;
    public $nopolisi, $merk, $jenis, $kapasitas, $harga, $foto, $id;

    public function render()
    {
        $data['mobil'] = Mobil::paginate(10);
        return view('livewire.mobil-component', $data);
    }
    public function create(){
        $this->addPage = true;
    }
    public function store(){
        $this->validate([
            'nopolisi' => 'required',
            'merk' => 'required',
            'jenis' => 'required',
            'harga' => 'required|numeric',
            'foto' => 'required|image',
        ],[
            'nopolisi.required' => 'Nomor polisi harus diisi',
            'merk.required' => 'Merk mobil harus diisi',
            'jenis.required' => 'Jenis mobil harus diisi',
            'harga.required' => 'Harga mobil harus diisi',
            'harga.numeric' => 'Harga harus berupa angka',
            'foto.required' => 'Foto mobil harus diunggah',
            'foto.image' => 'File yang diunggah harus berupa gambar',
        ]);
         $this->foto->storeAs('public/mobil',$this->foto->hashName());
        Mobil::create([
            'user_id' => Auth::id(),
            'nopolisi' => $this->nopolisi,
            'merk' => $this->merk,
            'jenis' => $this->jenis,
            'kapasitas' => $this->kapasitas,
            'harga' => $this->harga,
            'foto' => $this->foto->hashName(),
        ]);
        session()->flash('success', 'Data mobil berhasil ditambahkan');
        $this->reset();
    }
    public function edit($id){
        $this->editPage = true;
        $this->id = $id;
        $mobil = Mobil::find($id);
        $this->nopolisi = $mobil->nopolisi;
        $this->merk = $mobil->merk;
        $this->jenis = $mobil->jenis;
        $this->harga = $mobil->harga;
        $this->foto = $mobil->foto;
        $this->foto = null; 
    }
    public function update(){
        $mobil = Mobil::find($this->id);
        if (empty($this->foto)){
             $mobil->update([
            'user_id' => Auth::id(),
            'nopolisi' => $this->nopolisi,
            'merk' => $this->merk,
            'jenis' => $this->jenis,
            'kapasitas' => $this->kapasitas,
            'harga' => $this->harga,
        ]);
        }
        else{
            $this->foto->storeAs('public/mobil', $this->foto->hashName());
            $mobil->update([
            'user_id' => Auth::id(),
            'nopolisi' => $this->nopolisi,
            'merk' => $this->merk,
            'jenis' => $this->jenis,
            'kapasitas' => $this->kapasitas,
            'harga' => $this->harga,
            'foto' => $this->foto->hashName(),
        ]); 
        }
        session()->flash('success', 'Data mobil berhasil diupdate');
        $this->reset();
    }
    public function destroy($id){
        $mobil = Mobil::find($id);
    if ($mobil) {
        $filePath = storage_path('app/public/mobil/' . $mobil->foto);
        if ($mobil->foto && file_exists($filePath)) {
            unlink($filePath);
        }
        $mobil->delete();
        session()->flash('success', 'Data mobil berhasil dihapus');
    } else {
        session()->flash('success', 'Data mobil tidak ditemukan');
    }
    $this->reset();
    }

}   