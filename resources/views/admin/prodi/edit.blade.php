@extends('layouts.admin')

@section('content')

<div class="min-height-200px">
    <!-- NOTIFIKASI SUKSES -->
	@if(session('success'))
		<div class="alert alert-success">
			{{ session('success') }}
		</div>
	@endif

	<!-- ERROR VALIDASI -->
	@if($errors->any())
		<div class="alert alert-danger">
			<ul>
				@foreach($errors->all() as $error)
					<li>{{ $error }}</li>
				@endforeach
			</ul>
		</div>
	@endif

    <!-- Page Header -->
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>Edit Prodi</h4>
                </div>
                <nav aria-label="breadcrumb" role="navigation">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('prodi.index') }}">Data Prodi</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Edit Prodi
                        </li>
                    </ol>
                </nav>
            </div>
            <div class="col-md-6 col-sm-12 text-right">
                <a class="btn btn-secondary" href="{{ route('prodi.index') }}">
                    KEMBALI
                </a>
            </div>
        </div>
    </div>

    <div class="card-box mb-30">
        <div class="pd-20">
            <h4 class="text-blue h4 mb-10">Form Edit Prodi</h4>
            <p class="text-muted mb-0">Ubah nama prodi dan jurusan lalu klik Simpan untuk menyimpan perubahan.</p>
        </div>

        <div class="pd-20 pt-0">
            <form action="{{ route('prodi.update', $prodi->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-row align-items-center mb-4">
                    <div class="col-md-2">
                        <label for="nama_prodi" class="font-weight-bold">Nama Prodi</label>
                    </div>
                    <div class="col-md-10">
                        <input id="nama_prodi" type="text" class="form-control" name="nama_prodi" value="{{ old('nama_prodi', $prodi->nama_prodi) }}" placeholder="Masukkan nama prodi">
                    </div>
                </div>

                <div class="form-row align-items-center mb-4">
                    <div class="col-md-2">
                        <label for="jurusan_id" class="font-weight-bold">Jurusan</label>
                    </div>
                    <div class="col-md-10">
                        <select id="jurusan_id" name="jurusan_id" class="form-control">
                            <option value="">-- Pilih Jurusan --</option>
                            @foreach ($jurusan as $item)
                                <option value="{{ $item->id }}" {{ old('jurusan_id', $prodi->jurusan_id) == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama_jurusan }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-row mt-4">
                    <div class="col-md-10 offset-md-2">
                        <button type="submit" class="btn btn-primary px-5 py-2">Simpan</button>
                    </div>
                </div>
        </div>
    </div>

</div>
@endsection
