@extends('adminpage.layouts.main')
@section('container')
    <div class="container mt-5">
        <div class="card mt-4">
            <div class="card-body">
                <h4 class="card-title">Tambah Data Tas</h4>
                <form action="/data-tas" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <div class="form-group">
                            <label for="exampleSelectGender" class="mb-1">Kategori</label>
                            <select class="form-control text-dark" name="kategori_id" required>
                                <option value="">Pilih Kategori Tas</option>
                                @foreach ($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                    </div>
                    <div class="mb-3">
                        <label for="nama_tas" class="form-label">Nama Tas</label>
                        <input required type="text" class="form-control" id="nama_tas" name="nama">
                    </div>
                    <div class="mb-3">
                        <label for="harga" class="form-label">Harga</label>
                        <div class="input-group">
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    Rp.
                                </span>
                            </div>
                            <input required type="number" min="0" class="form-control" id="harga" name="harga">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="stock" class="form-label">Stok</label>
                        <input required type="number" min="0" class="form-control" id="stock" name="stock">
                    </div>
                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto</label>
                        <input required type="file" class="form-control" id="foto" name="foto">
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" required id="deskripsi" name="deskripsi" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
@endsection
