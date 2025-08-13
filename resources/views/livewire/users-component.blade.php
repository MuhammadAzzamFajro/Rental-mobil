<div class="container-fluid pt-4 px-4">
<div class="row g-4">
<div class="col-sm-12 col-xl0 offset-x1-1">
    <div class="bg-light rounded h-100 p-4">
        @if (session()->has('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif
        <h6 class="mb-4">Data User</h6>

        <table class="table">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama</th>
                    <th scope="col">E-mail</th>
                    <th scope="col">Role</th>
                    <th>proses</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $data)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>{{ $data->name }}</td>
                        <td>{{ $data->email }}</td>
                        <td>{{ $data->role }}</td>
                        <td>
                            <button class ="btn btn-info" wire:click="edit ({{$data->id}})" >Edit</button>
                            <button class="btn btn-danger"wire:click="destroy({{$data->id}})">Hapus</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{ $users->links() }}
        <button wire:click="create" class="btn btn-primary">Tambah</button>
    </div>
</div>
</div>
  @if ($addPage)
        @include('users.create')
    @endif
    @if ($editPage)
        @include('users.edit')
    @endif
</div>
