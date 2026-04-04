<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>{{ $title ?? 'SmartEstate Portal' }}</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;}

body{
    font-family: system-ui, Arial;
    height:100vh;
    background:
        linear-gradient(rgba(255,255,255,.7),rgba(255,255,255,.7)),
        url("https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1600&q=80");
    background-size:cover;
    background-position:center;
}

/* NAVBAR */
.navbar{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    padding:18px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    background: rgba(255,255,255,.25);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(255,255,255,.35);
}

.logo{
    font-size:22px;
    font-weight:800;
    color:#0f172a;
    display:flex;
    align-items:center;
    gap:10px;
}

.logo-box{
    width:36px;
    height:36px;
    border-radius:10px;
    background: linear-gradient(135deg,#4f46e5,#06b6d4);
    color:white;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:900;
}

/* LINKS */
.nav-links{
    display:flex;
    gap:26px;
    align-items:center;
}

.nav-links a{
    text-decoration:none;
    color:#0f172a;
    font-weight:600;
    font-size:14px;
}

.nav-links a:hover{
    color:#2563eb;
}

/* CENTER */
.center{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding-top:60px;
}

/* CARD */
.card{
    width:400px;
    padding:30px;
    border-radius:18px;
    backdrop-filter: blur(20px);
    background: rgba(255,255,255,.35);
    border:1px solid rgba(255,255,255,.5);
    box-shadow:0 25px 60px rgba(0,0,0,.25);
}

/* FORM */
.card h2{
    text-align:center;
    margin-bottom:20px;
    color:#0f172a;
    font-size:22px;
}

.card p{
    text-align:center;
    color:#334155;
    margin-bottom:18px;
    font-size:14px;
}

.field{ margin-bottom:15px; }

label{
    display:block;
    font-size:13px;
    font-weight:700;
    color:#0f172a;
    margin-bottom:6px;
}

input, select{
    width:100%;
    padding:11px;
    border:none;
    border-bottom:2px solid #94a3b8;
    background:transparent;
    outline:none;
    font-size:14px;
}

input:focus, select:focus{
    border-color:#2563eb;
}

.btn{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:#0f172a;
    color:white;
    font-weight:800;
    cursor:pointer;
    margin-top:10px;
}

.btn:hover{
    background:#111827;
}

.link{
    text-align:center;
    margin-top:15px;
    font-size:14px;
    color:#0f172a;
}

.link a{
    color:#2563eb;
    text-decoration:none;
    font-weight:800;
}

.alert{
    background:#fecaca;
    padding:10px;
    border-radius:10px;
    margin-bottom:12px;
    color:#7f1d1d;
    font-size:13px;
}

.errors{
    background:#ffedd5;
    padding:10px;
    border-radius:10px;
    margin-bottom:12px;
    color:#9a3412;
    font-size:13px;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">
        <div class="logo-box">SE</div>
        <span>SmartEstate Portal</span>
    </div>

    <div class="nav-links">
        <a href="{{ route('login') }}">Login</a>
        <a href="{{ route('register') }}">Register</a>
    </div>
</div>

<!-- CENTER LOGIN CARD -->
<div class="center">
    <div class="card">
        @yield('content')
    </div>
</div>

</body>
</html>