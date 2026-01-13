<x-layout>
    <x-slot:title>Edit Category</x-slot:title>

    <div class="container">
        <div class="row">
            <div class="col-4">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('categories.update', ['category' => $category->id]) }}" method="post"
                            autocomplete="off">
                            @csrf
                            @method('put')
                            <x-text-input label="Nama" name="name" placeholder="Masukkan nama category"
                                value="{{ old('name', $category->name) }}"></x-text-input>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="active"
                                    @checked((!old() && $category->active) || old('active') == 'on') name="active">
                                <label class="form-check-label" for="active">Aktif</label>
                            </div>
                            <div class="d-flex justify-content-between mt-3">
                                <a href="{{ route('categories.index') }}" class="btn btn-danger">Batal</a>
                                <button class="btn btn-dark">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
