@extends('layout')
@section('content')
<h1>Login</h1>
<form method="post" action="{{ url('login') }}">
  <input type="hidden" name="_token" value="{{ $_SESSION['token'] }}">
  <label>Username <input name="username" required autofocus></label>
  <label>Password <input type="password" name="password" required></label>
  <button>Masuk</button>
</form>
@endsection
