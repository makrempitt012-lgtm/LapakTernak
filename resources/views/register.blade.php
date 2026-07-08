<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar | LapakTernak.Id</title>

    <!-- Bootstrap -->
    <link 
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
    rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" 
    rel="stylesheet">


<style>

*{
    font-family: 'Poppins', sans-serif;
}

body{
    min-height:100vh;
    background:#F1F8E9;
}


.register-container{
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
}


.register-card{
    width:900px;
    background:white;
    border-radius:25px;
    overflow:hidden;
    box-shadow:0 15px 35px rgba(0,0,0,.1);
}


/* BAGIAN GAMBAR */

.left-box{

    background:linear-gradient(
        135deg,
        #2E7D32,
        #66BB6A
    );

    color:white;
    padding:40px;

    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
}


.left-box img{

    width:280px;
}


.left-box h2{

    font-weight:700;
    margin-top:20px;
}


.left-box p{

    text-align:center;
}



/* FORM */

.right-box{

    padding:45px;
}


.logo{

    color:#2E7D32;
    font-weight:700;
}


.form-control{

    height:50px;
    border-radius:15px;
}


.btn-register{

    height:50px;
    border-radius:15px;

    background:#2E7D32;
    color:white;

    font-weight:600;
}


.btn-register:hover{

    background:#1B5E20;
    color:white;
}


.social button{

    width:45px;
    height:45px;
    border-radius:50%;

    border:1px solid #ddd;
    background:white;
}


a{
    color:#2E7D32;
    text-decoration:none;
}



/* MOBILE */

@media(max-width:768px){


    .left-box{

        display:none;
    }


    .register-card{

        width:90%;
    }


}


</style>


</head>


<body>


<div class="container register-container">


<div class="row register-card">


<!-- GAMBAR KIRI -->

<div class="col-md-6 left-box">


<img src="{{ asset('img/farm.png') }}">


<h2>LapakTernak.Id</h2>


<p>
Tempat jual beli hewan ternak
aman dan terpercaya
</p>


</div>






<!-- FORM KANAN -->

<div class="col-md-6 right-box">



<h3 class="logo">
Daftar Akun
</h3>


<p class="text-muted">
Mulai bergabung bersama kami
</p>




<form method="POST" action="/register">

@csrf


<div class="mb-3">

<input 
type="text"
class="form-control"
name="name"
placeholder="Username">

</div>



<div class="mb-3">

<input 
type="email"
class="form-control"
name="email"
placeholder="Email">

</div>




<div class="mb-3">

<input 
type="password"
class="form-control"
name="password"
placeholder="Password">

</div>




<div class="mb-3">

<input 
type="password"
class="form-control"
name="password_confirmation"
placeholder="Konfirmasi Password">

</div>



<button 
class="btn btn-register w-100">

Daftar

</button>



</form>





<div class="text-center mt-4">


<p>atau daftar dengan</p>


<div class="social">

<button>
G
</button>

<button>
f
</button>

<button>
X
</button>


</div>


</div>



<p class="text-center mt-4">

Sudah punya akun?

<a href="/login">
Login
</a>


</p>



</div>



</div>


</div>




</body>
</html>