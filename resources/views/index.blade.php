@extends('layout')
@section('content')
<h1>Data Karyawan</h1>
<p><a class="btn" href="{{ url('employees/create') }}">Tambah Data</a></p>
<div class="wrap">
<table>
  <tr><th>ID</th><th>Nama</th><th>Gaji</th><th>Umur</th><th>Aksi</th></tr>
  @forelse($rows as $row)
  <tr>
    <td>{{ $row['id'] }}</td><td>{{ $row['name'] }}</td><td>{{ $row['salary'] }}</td><td>{{ $row['age'] }}</td>
    <td>
      <a class="btn" href="{{ url('employees/'.$row['id']) }}">View</a>
      <a class="btn" href="{{ url('employees/'.$row['id'].'/edit') }}">Edit</a>
      <form class="inline" method="post" action="{{ url('employees/'.$row['id'].'/delete') }}"
            onsubmit="return confirm('Apakah yakin ingin menghapus data ini?')">
        <input type="hidden" name="_token" value="{{ $_SESSION['token'] }}">
        <button class="danger">Delete</button>
      </form>
    </td>
  </tr>
  @empty
  <tr><td colspan="5">Belum ada data.</td></tr>
  @endforelse
</table>
</div>
@endsection
