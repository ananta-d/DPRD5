<!DOCTYPE html>
<html>
<head>
    <title>Pilih Login</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body style="text-align:center; padding-top:100px;">

    <h2>Pilih Login Sesuai Peran</h2>

    <br>

    <a href="{{ route('masyarakat.login') }}">
        <button>Login Masyarakat</button>
    </a>

    <br><br>

    <a href="{{ route('petugas.login', ['role' => 'petugas']) }}">
        <button>Login Petugas</button>
    </a>

    <br><br>

    <a href="{{ route('petugas.login', ['role'=> 'admin']) }}">
        <button>Login Admin</button>
    </a>

</body>
</html>
