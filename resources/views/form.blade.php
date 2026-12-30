@extends('layout')
@section('content')
<h1>{{ isset($row['id']) || str_ends_with($action, 'update') ? 'Edit Data' : 'Tambah Data' }}</h1>
<form method="post" action="{{ url($action) }}">
  <input type="hidden" name="_token" value="{{ $_SESSION['token'] }}">
  <label>Nama <input name="name" value="{{ $row['name'] }}" required></label>
  <label>Gaji <input type="number" min="0" name="salary" value="{{ $row['salary'] }}" required></label>
  <label>Umur <input type="number" min="0" name="age" value="{{ $row['age'] }}" required></label>
  <button>{{ str_ends_with($action, 'update') ? 'Simpan Perubahan' : 'Submit' }}</button>
  <a href="{{ url('/') }}">Batal</a>
</form>
@endsection
