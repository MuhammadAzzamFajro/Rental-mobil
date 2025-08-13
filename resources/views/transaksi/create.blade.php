    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            @if ($addPage)
                <div class="col-sm-12 col-x10 offset-x1-1">
                    <div class="bg-light rounded h-100 p-4 shadow-sm">
                        <h6 class="mb-4">Add Transaksi</h6>
                        <form wire:submit.prevent="store">
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Pemesan</label>
                                <input type="text" class="form-control" wire:model="nama" id="nama"
                                    value="{{ old('nama') }}">
                                @error('nama')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="ponsel" class="form-label">Nomor Ponsel pemesan</label>
                                <input type="text" class="form-control" wire:model="ponsel" id="ponsel"
                                    value="{{ old('ponsel') }}">
                                @error('ponsel')
                                    <div class ="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                             <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat pemesan</label>
                                <input type="text" class="form-control" wire:model="alamat" id="alamat"
                                    value="{{ old('alamat') }}">
                                @error('alamat')
                                    <div class ="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="lama" class="form-label">Lama pemesanan</label>
                                <input type="number" class="form-control" wire:change="hitung" wire:model="lama" id="lama"
                                    value="{{ old('lama') }}">
                                @error('lama')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="tanggal" class="form-label">Tanggal Pesan</label>
                                <input type="date" class="form-control" wire:model="tanggal" id="tanggal">
                                @error('tanggal')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                Total   : {{ $total }}
                            </div>
                            <button type="button" wire:click="store" class="btn btn-primary">Simpan</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
