<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Data Karyawan</title>
<style>
body{font-family:system-ui,sans-serif;max-width:820px;margin:2rem auto;padding:0 1rem;background:#f6f8f7;color:#17231f}
table{width:100%;border-collapse:collapse;background:#fff}
th,td{padding:.6rem;border-bottom:1px solid #d5ddda;text-align:left}
.wrap{overflow-x:auto}
.btn,button{background:#176b52;color:#fff;border:0;border-radius:4px;padding:.4rem .7rem;text-decoration:none;cursor:pointer;font:inherit}
.danger{background:#b3261e}
input{display:block;width:100%;box-sizing:border-box;padding:.5rem;margin:.3rem 0 1rem}
.inline{display:inline}
.msg{padding:.7rem;background:#fff3cd;color:#4d3b00}
</style>
</head>
<body>
@if(!empty($_SESSION['user']))
<form method="post" action="{{ url('logout') }}" style="text-align:right">
  <input type="hidden" name="_token" value="{{ $_SESSION['token'] }}">
  {{ $_SESSION['user'] }} <button>Logout</button>
</form>
@endif
@if(!empty($_SESSION['flash']))
  <p class="msg">{{ $_SESSION['flash'] }}</p>
  @php unset($_SESSION['flash']); @endphp
@endif
@if(!empty($error)) <p class="msg">{{ $error }}</p> @endif
@yield('content')
</body>
</html>
