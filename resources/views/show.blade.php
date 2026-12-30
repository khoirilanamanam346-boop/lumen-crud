@extends('layout')
@section('content')
<h1>Detail Karyawan</h1>
<p>ID: {{ $row['id'] }}</p>
<p>Nama: {{ $row['name'] }}</p>
<p>Gaji: {{ $row['salary'] }}</p>
<p>Umur: {{ $row['age'] }}</p>
<a class="btn" href="{{ url('/') }}">Kembali</a>
@endsection
