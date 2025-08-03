@extends('layouts.app')

@section('title','Tambah Anggota')

@section('contents')

<main id="main" class="main">
    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <form method="post" action="{{ route('anggotas.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="card mt-5">
                            <div class="card-header">
                                <h3>Tambah Anggota</h3>
                            </div>
                            <div class="card-body">
                                @if ($errors->any())
                                <div class="alert alert-danger">
                                    <div class="alert-title"><h4>Whoops!</h4></div>
                                        There are some problems with your input.
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                </div>
                                @endif

                                @if (session('success'))
                                    <div class="alert alert-success">{{ session('success') }}</div>
                                @endif

                                @if (session('error'))
                                    <div class="alert alert-danger">{{ session('error') }}</div>
                                @endif
                                <div class="mb-3">
                                    <label class="form-label">ID</label>
                                    <input type="number" class="form-control" name="id" value="{{ old('id') }}" placeholder="id ">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Name</label>
                                    <input type="text" class="form-control" name="nama" value="{{ old('nama') }}" placeholder="nama">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">jenis kelamin</label>
                                    <input type="text" class="form-control" name="jeniskelamin" value="{{ old('jeniskelamin') }}" placeholder="jeniskelamin">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">usia</label>
                                    <input type="number" class="form-control" name="usia" value="{{ old('usia') }}" placeholder="usia">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">tempat lahir</label>
                                    <input type="text" class="form-control" name="ttl" value="{{ old('ttl') }}" placeholder="ttl">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">tanggal lahir</label>
                                    <input type="date" class="form-control" name="tgl" value="{{ old('tgl') }}" placeholder="tgl">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Alamat</label>
                                    <input type="text" class="form-control" name="alamat" value="{{ old('alamat') }}" placeholder="alamat">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">pekerjaan</label>
                                    <input type="text" class="form-control" name="pekerjaan" value="{{ old('pekerjaan') }}" placeholder="pekerjaan">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">no hp</label>
                                    <input type="number" class="form-control" name="nohp" value="{{ old('nohp') }}" placeholder="nohp">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Pendidikan</label>
                                    <select name="pendidikan_id" class="form-control" >
                                        <option value="">-- Pendidikan --</option>
                                        @foreach ($pendidikan as $teacherID => $name)
                                            <option value="{{ $teacherID }}" @selected(old('teacher_id') == $teacherID)>
                                                {{ $name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Keahlian</label>
                                    @foreach ($keahlian as $KeahlianID => $KeahlianKualifikasi)
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="keahlian_ids[]" value="{{ $KeahlianID }}">
                                            <label class="form-check-label">
                                                {{ $KeahlianKualifikasi }}
                                            </label>
                                        </div>
                                    @endforeach    
                                </div>

                                <div class="mb-3">
                                    <label for="pas_foto">Image</label>
                                    <input type="file" id="image" class="form-control"name="image">
                                </div>
                            </div>
                            <div class="card-footer">
                                <button class="btn btn-primary" type="submit">Create</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main><!-- End #main -->
@endsection