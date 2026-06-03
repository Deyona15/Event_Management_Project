<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>EventMS Login</title>

<link href="{{ asset('bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">

<style>

body{
    background:#eef2f7;
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:'Segoe UI',sans-serif;
    padding: 20px;
}


.auth-card{
    width:420px;
    background:#fff;
    border-radius:15px;
    padding:40px;
    box-shadow:0 10px 30px rgba(0,0,0,0.1);
}


.logo-section{
    text-align:center;
}

.logo-section img{
    width:70px;
    margin-bottom:8px;
}

.logo-section h3{
    color:#1e3c72;
    font-weight:600;
}
.login-actions{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-top:18px;
}


.form-label{
    display:block;
    font-weight:600;
    margin-bottom:8px;
}


.form-control{
    width:100%;
    border-radius:8px;
    padding:10px 12px;
    border:1px solid #ccc;
}


.form-group{
    margin-bottom:28px;
}


.btn-login{
    background:linear-gradient(90deg,#1e3c72,#7b2ff7);
    border:none;
    color:white;
    border-radius:20px;
    padding:7px 24px;
    font-size:14px;
}

.btn-login:hover{
    opacity:0.9;
}


.auth-link{
    font-size:14px;
    text-decoration:none;
    color:#7b2ff7;
}

.auth-link:hover{
    text-decoration:underline;
}

</style>
</head>

<body>

<div class="auth-card">
    @yield('content')
</div>

<script src="{{ asset('bootstrap/js/bootstrap.min.js') }}"></script>

</body>
</html>