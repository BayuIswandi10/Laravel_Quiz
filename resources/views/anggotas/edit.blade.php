@extends('layouts.app')

@section('title','Tambah Student')

@section('contents')

<main id="main" class="main">
    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <form method="post" action="{{ route('anggotas.update', $anggotas->id) }}" enctype="multipart/form-data">
                        @method('PUT')
                        @csrf
                        <div class="card mt-5">
                            <div class="card-header">
                                <h3>Edit Product</h3>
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
                                    <label class="form-label">Name</label>
                                    <input type="text" class="form-control" name="nama" value="{{ $anggotas->nama }}" readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">jenis kelamin</label>
                                    <input type="text" class="form-control" name="jeniskelamin" value="{{ $anggotas->jeniskelamin }}" readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">usia</label>
                                    <input type="number" class="form-control" name="usia" value="{{ $anggotas->usia }}" readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Tempat lahir</label>
                                    <input type="text" class="form-control" name="ttl" value="{{ $anggotas->ttl }}" readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Tanggal Lahir</label>
                                    <input type="date" class="form-control" name="tgl" value="{{ $anggotas->tgl }}" readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Alamat</label>
                                    <input type="text" class="form-control" name="alamat" value="{{ $anggotas->alamat }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Pekerjaan</label>
                                    <input type="text" class="form-control" name="pekerjaan" value="{{ $anggotas->pekerjaan }}" readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">no hp</label>
                                    <input type="number" class="form-control" name="nohp" value="{{ $anggotas->nohp }}" readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Teacher</label>
                                    <select name="pendidikan_id" class="form-control" readonly>
                                        <option value="{{ $anggotas->pendidikan_id }}" selected>{{ $pendidikans[$anggotas->pendidikan_id]
                                            }}</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Keahlian</label>
                                    @php
                                    $selectedKeahlianIDs = $anggotas->keahlian->pluck('id')->toArray();
                                    @endphp
                                    @foreach ($keahlians as $keahlianID => $kualifikasi)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="keahlian_ids[]"
                                            value="{{ $keahlianID }}" @if(in_array($keahlianID, $selectedKeahlianIDs)) checked
                                            @endif>
                                        <label class="form-check-label">
                                            {{ $kualifikasi }}
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                                <div class="mb-3">
                                    <label for="formFile" class="form-label">Pas Foto</label><br>
                                    <label for="formFile" class="form-label"><img src="{{ asset('storage/' . $anggotas->image) }}"
                                            class="img-thumbnail" style="width:200px" /></label>
                                    <input class="form-control" type="file" name="image" id="image">
                                </div>
                                    </div>
                                    <div class="card-footer">
                                        <button class="btn btn-primary" type="submit">Edit</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main><!-- End #main -->
@endsection
