@extends('layouts.app')

@section('title','Menu Anggota')

@section('contents')

<main id="main" class="main">

    <div class="pagetitle">
      <h1>Anggota</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item active">Anggota</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif
                        <h5 class="card-title">
                            <a class="btn btn-primary" href="{{ route('anggotas.create') }}">New Student</a>
                        </h5>
                        <table class="table table-striped" id="myTable">
                            <thead>
                                <tr>
                                    <th scope="col">No</th>
                                    <th scope="col">Nama</th>
                                    <th scope="col">jenis kelamin</th>
                                    <th scope="col">Usia</th>
                                    <th scope="col">Tempat Lahir</th>
                                    <th scope="col">Tanggal Lahir</th>
                                    <th scope="col">Alamat</th>
                                    <th scope="col">Pekerjaan</th>
                                    <th scope="col">Nohp</th>
                                    <th scope="col">Pendidikan</th>
                                    <th scope="col">Keahlian</th>
                                    <th scope="col">Foto</th>
                                    <th scope="">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                
                                @forelse ($anggotas as $anggota)
                                    <tr>
                                        <td>{{ $anggota->id }}</td>
                                        <td>{{ $anggota->nama }}</td>
                                        <td>{{ $anggota->jeniskelamin }}</td>
                                        <td>{{ $anggota->usia }}</td>
                                        <td>{{ $anggota->ttl }}</td>
                                        <td>{{ $anggota->tgl }}</td>
                                        <td>{{ $anggota->alamat }}</td>
                                        <td>{{ $anggota->pekerjaan }}</td>
                                        <td>{{ $anggota->nohp }}</td>
                                        <td>{{ ($anggota->pendidikan != null) ? $anggota->pendidikan->jurusan : '' }}</td>
                                        <!-- <td>{{ ($anggota->keahlians != null) ? $anggota->keahlians->kualifikasi : '' }}</td> -->
                                        <td>{{ implode(',', $anggota->keahlian->pluck('kualifikasi')->toArray()) }}</td>
                                        <td>
                                            @if ($anggota->image)
                                                <img src="{{ asset('storage/' . $anggota->image) }}" alt="{{ $anggota->nama }}" class="img-thumbnail" style="max-width: 100px; max-height: 100px;">
                                            @else
                                                No Image
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('anggotas.edit', ['id' => $anggota->id]) }}" class="btn btn-secondary btn-sm">edit</a>
                                            <a href="#" class="btn btn-sm btn-danger" onclick="
                                                event.preventDefault();
                                                if (confirm('Do you want to remove this?')) {
                                                    document.getElementById('delete-row-{{ $anggota->id }}').submit();
                                                }">
                                                delete
                                            </a>
                                            <form id="delete-row-{{ $anggota->id }}" action="{{ route('anggotas.destroy', ['id' => $anggota->id]) }}"
                                            method="POST">
                                                <input type="hidden" name="_method" value="DELETE">
                                                @csrf
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8">
                                            No record found!
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main><!-- End #main -->

<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.datatables.net/v/dt/dt-1.13.8/datatables.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#myTable').DataTable();
        });
</script>
@endsection


