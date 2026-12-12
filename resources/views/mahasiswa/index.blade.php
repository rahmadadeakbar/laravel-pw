@extends('layouts.app')

@section('title', 'Data Mahasiswa')

@section('content')
    <main class="container">
        <div class="page-heading">
            <div>
                <h1>Data Mahasiswa</h1>
                <p class="subtitle">Kelola data mahasiswa yang tersimpan di Supabase.</p>
            </div>
            <a class="button" href="{{ route('mahasiswa.create') }}">Tambah mahasiswa</a>
        </div>

        <section class="card table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Jurusan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($mahasiswa as $student)
                        <tr>
                            <td>{{ $student['nim'] }}</td>
                            <td>{{ $student['nama'] }}</td>
                            <td>{{ $student['email'] }}</td>
                            <td>{{ $student['jurusan'] }}</td>
                            <td>
                                <div class="actions">
                                    <a class="button button-secondary" href="{{ route('mahasiswa.edit', $student['id']) }}">Ubah</a>
                                    <form class="inline-form" method="POST" action="{{ route('mahasiswa.destroy', $student['id']) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="button button-danger" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty-state" colspan="5">Belum ada data mahasiswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </main>
@endsection
