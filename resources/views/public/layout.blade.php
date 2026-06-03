<!DOCTYPE html>
<html lang="en">
<head>
    <title>Event Management System</title>

    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">

    <style>
        body{
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 0;
        }

        /* NAVBAR ACCENT STYLES FROM COMPONENT HOOK */
        .navbar-custom{
            border: none;
            position: absolute;
            width:100%;
            z-index:1000;
        }

        /* HERO SECTION */
        .hero{
            height:100vh;
            background: url('{{ asset("images/event-bg.jpg") }}') center center/cover no-repeat;
            position:relative;
            color:white;
        }

        .hero::before{
            content:"";
            position:absolute;
            top:0;
            left:0;
            width:100%;
            height:100%;
            background:rgba(0,0,0,0.6);
        }

        .hero-content{
            position:relative;
            top:50%;
            transform:translateY(-50%);
            text-align:center;
        }

        .hero h1{
            font-size:55px;
            font-weight:bold;
        }

        .hero p{
            font-size:20px;
            margin-top:20px;
        }

        .btn-main{
            background:#ff4d4d;
            color:white;
            border:none;
            padding:12px 25px;
            margin-top:20px;
        }

        .btn-main:hover{
            background:#e60000;
            color:white;
        }
    </style>
</head>

<body>

    @include('layouts.navigation')

    @yield('content')


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('bootstrap/js/bootstrap.min.js') }}"></script>

</body>
</html>