<x-layout>
    <x-slot:title>
        Users
    </x-slot:title>

    <div class="container">
        <div class="d-flex justify-content-between mb-2">
            <div class="me-1">
                <a href="/users/create" class="btn btn-dark">Tambah</a>
            </div>
            <form class="d-flex gap-2" method="get" autocomplete="off">
                <input type="text" class="form-control w-auto" placeholder="Cari user" name="search"
                    value="{{ request()->search }}">
                <button type="submit" class="btn btn-dark">Cari</button>
            </form>
        </div>
        <div class="card overflow-hidden">
            <table class="table m-0">
                <thead>
                    <tr>
                        <th scope="col">Nama</th>
                        <th scope="col">Email</th>
                        <th></th>
                    </tr>
                </thead>
                @foreach ($users as $user)
                    <tbody>
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td class="d-flex justify-content-end">
                                <a href="{{ route('users.edit', ['user' => $user->id]) }}"
                                    class="btn btn-sm btn-primary me-2">Edit</a>
                                <form action="{{ route('users.destroy', ['user' => $user->id]) }}" method="post">
                                    @csrf
                                    @method('delete')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                    </tbody>
                @endforeach
            </table>
        </div>
    </div>
</x-layout>
