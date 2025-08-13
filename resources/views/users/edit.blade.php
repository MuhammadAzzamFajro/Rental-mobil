<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        @if ($editPage)
            <div class="col-sm-12 col-x10 offset-x1-1">
                <div class="bg-light rounded h-100 p-4 shadow-sm">
                    <h6 class="mb-4">Edit User</h6>
                    <form wire:submit.prevent="store">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" class="form-control" wire:model="nama" id="nama"
                                value="{{ old('nama') }}">
                            @error('nama')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email address</label>
                            <input type="email" class="form-control" wire:model="email" id="email"
                                value="{{ old('email') }}">
                            @error('email')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" wire:model="password" id="password">
                            @error('password')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="role" class="form-label">Role</label>
                            <select id="role" class="form-select" wire:model="role">
                                <option value="">Pilih...</option>
                                <option value="admin">Admin</option>
                                <option value="pemilik">Pemilik</option>
                            </select>
                            @error('role')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="button" wire:click="update" class="btn btn-primary">Update</button>
                        <button type="button" wire:click="$set('editPage', false)"
                            class="btn btn-secondary">Batal</button>
                    </form>
                </div>
            </div>
        @endif
