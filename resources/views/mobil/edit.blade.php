    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            @if ($editPage)
                <div class="col-sm-12 col-x10 offset-x1-1">
                    <div class="bg-light rounded h-100 p-4 shadow-sm">
                        <h6 class="mb-4">Edit mobil</h6>
                        <form wire:submit.prevent="store">
                            <div class="mb-3">
                                <label for="nopolisi" class="form-label">Nomor polisi</label>
                                <input type="text" class="form-control" wire:model="nopolisi" id="nopolisi"
                                    value="{{ old('nopolisi') }}">
                                @error('nopolisi')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="merk" class="form-label">Merk</label>
                                <input type="text" class="form-control" wire:model="merk" id="merk"
                                    value="{{ old('merk') }}">
                                @error('merk')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="jenis" class="form-label">Jenis Mobil</label>
                                <select id="jenis" class="form-select" wire:model="jenis">
                                    <option value="">Pilih...</option>
                                    <option value="SUV">SUV</option>
                                    <option value="Sedan">Sedan</option>
                                    <option value="MPV">MPV</option>
                                </select>
                                @error('jenis')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="harga" class="form-label">Harga</label>
                                <input type="int" class="form-control" wire:model="harga" id="harga"
                                    value="{{ old('harga') }}">
                                @error('harga')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="foto" class="form-label">Foto</label>
                                <input type="file" class="form-control" wire:model="foto" id="foto">
                                @if ($foto && !is_object($foto))
                                    <img src="{{ asset('storage/mobil/' . $foto) }}" alt="Preview" style="width:150px">
                                @endif
                                @error('foto')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="button" wire:click="update()" class="btn btn-primary">Simpan</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
