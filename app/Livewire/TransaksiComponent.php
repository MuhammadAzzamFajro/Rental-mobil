<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use App\Models\Mobil;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;

class TransaksiComponent extends Component
{
    use WithPagination,WithoutUrlPagination;
    protected $paginationTheme = 'bootstrap';
    public $addPage, $lihatPage= false;
    public $nama, $ponsel, $alamat, $lama, $tanggal, $mobil_id, $harga,$total;
    public $dataTransaksi=array();
    public function render()
    {   
        $data['mobil'] = Mobil::paginate(10);
        return view('livewire.transaksi-component',$data);
    }
    public function create($id, $harga){
        $this->mobil_id = $id;
        $this->harga = $harga;
        $this->addPage = true;
    }
    public function hitung(){
        $lama = $this->lama;
        $harga = $this->harga;
        $this->total= $lama * $harga;
    }
    public function store(){
        $this->validate([
            'nama' => 'required',
            'ponsel' => 'required',
            'alamat' => 'required',
            'lama' => 'required',
            'tanggal' => 'required',
        ],[
            'nama.required' => 'Nama pemesan harus diisi',
            'ponsel.required' => 'Nomor ponsel harus diisi',
            'alamat.required' => 'Alamat harus diisi',
            'lama.required' => 'Lama pemesanan harus diisi',
            'tanggal.required' => 'Tanggal pemesanan harus diisi',
        ]);
        $cari = Transaksi::where('mobil_id', $this->mobil_id)
            ->where('tgl_pesan',$this->tanggal)
            ->where('status','!=','SELESAI')->count(); 
        if($cari == 1){
            session()->flash('error', 'Mobil sudah dipesan.');
            return;
        }else{
            Transaksi::create([
            'user_id' =>Auth::user()->id,
            'mobil_id' => $this->mobil_id,
            'nama' => $this->nama,
            'ponsel' => $this->ponsel,
            'alamat' => $this->alamat,
            'lama' => $this->lama,
            'tgl_pesan' => $this->tanggal,
            'harga' => $this->harga,
            'total' => $this->total,
            'status' => 'WAIT',
        ]);
        session()->flash('success', 'Transaksi berhasil dibuat.');
        $this->dispatch('lihat-transaksi');
        $this->reset();
        }
        
    }
    public function lihat(){
        $data['transaksi'] = Transaksi::paginate(10);

    }
}
