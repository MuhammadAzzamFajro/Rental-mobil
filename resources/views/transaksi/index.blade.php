@extends('layout.template')

@section('title', 'Transaksi-Rental mobil')

@section('content')
   @livewire('LihatTransaksi')
   @livewire('TransaksiComponent')
@endsection