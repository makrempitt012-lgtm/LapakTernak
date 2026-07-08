<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register | LapakTernak.Id</title>


<!-- Bootstrap -->
<link 
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">


<!-- Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
rel="stylesheet">



<style>


*{

    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;

}



body{

    width:100%;
    height:100vh;

    overflow:hidden;

}



/* WRAPPER */


.container-register{


    width:100%;

    height:100vh;

    display:flex;

    animation:
    show .8s ease;


}


@keyframes show{


from{

opacity:0;

}


to{

opacity:1;

}

}





/* =================
   BAGIAN KIRI
================= */


.left{

    width:55%;

    padding:70px;

    position:relative;


    background:

    linear-gradient(
    rgba(255,255,255,.25),
    rgba(255,255,255,.15)
    ),

    url('/img/farm.png');


    background-size:cover;

    background-position:center;


    animation:
    moveFarm 15s infinite alternate;


}



@keyframes moveFarm{


from{

background-position:left;

}


to{

background-position:right;

}


}





.left h1{


    color:#006b1b;

    font-size:52px;

    font-weight:800;


    animation:
    turun .8s;


}



.left p{


    width:420px;

    font-size:18px;

    margin-top:20px;


}




@keyframes turun{


from{

opacity:0;

transform:
translateY(-40px);

}


to{

opacity:1;

transform:
translateY(0);

}


}






/* =================
   BAGIAN KANAN FORM
================= */



.right{


    width:45%;


    display:flex;

    align-items:center;

    justify-content:center;


    background:


    linear-gradient(
        rgba(255,255,255,.75),
        rgba(255,255,255,.75)
    ),


    url('/img/bg-register.png');



    background-size:cover;

    background-position:center;


}





.form-box{


    width:75%;


    padding:45px;


    border-radius:30px;



    background:
    rgba(255,255,255,.55);



    backdrop-filter:
    blur(15px);



    box-shadow:

    0 20px 50px
    rgba(0,0,0,.15);



    animation:
    naik .8s ease;



}



@keyframes naik{


from{


opacity:0;

transform:
translateY(50px);


}



to{


opacity:1;

transform:
translateY(0);


}



}






.title{


    color:#08751d;


    font-size:40px;


    font-weight:800;



}




.subtitle{


    color:#666;


    margin-bottom:35px;


}







/* INPUT */


.form-control{


    height:58px;


    border-radius:18px;


    border:2px solid #ddd;


    margin-bottom:20px;


    padding-left:20px;


    transition:.3s;


}




.form-control:hover{


    border-color:#28a745;



    box-shadow:
    0 0 18px
    rgba(40,167,69,.3);


}





.form-control:focus{


    border-color:#198754;


    transform:
    scale(1.03);


    box-shadow:

    0 0 25px
    rgba(25,135,84,.35);


}







/* BUTTON */


.btn-daftar{


    width:100%;

    height:60px;


    border:none;


    border-radius:18px;


    background:

    linear-gradient(
    135deg,
    #00751b,
    #31d158
    );



    color:white;


    font-size:18px;


    font-weight:700;



    transition:.4s;


}




.btn-daftar:hover{


    transform:
    translateY(-7px)
    scale(1.03);



    box-shadow:

    0 20px 40px
    rgba(0,120,0,.35);


}





.login-text{


    text-align:center;


    margin-top:30px;



}




.login-text a{


    color:#00751b;


    font-weight:700;


    text-decoration:none;


}





/* HP */


@media(max-width:900px){


.left{

display:none;

}


.right{

width:100%;

}


.form-box{

width:85%;

}



}


</style>



</head>






<body>



<div class="container-register">



<!-- GAMBAR KIRI -->


<div class="left">


<h1>

LapakTernak.Id

</h1>



<p>

Tempat terpercaya jual beli hewan ternak
dengan mudah, aman, dan berkualitas.

</p>


</div>









<!-- FORM KANAN -->



<div class="right">



<div class="form-box">



<h2 class="title">

Buat Akun Baru

</h2>



<p class="subtitle">

Gabung bersama LapakTernak.Id

</p>





<form method="POST" action="/register">


@csrf



<input

type="text"

name="name"

class="form-control"

placeholder="Nama Lengkap"

required
>





<input

type="email"

name="email"

class="form-control"

placeholder="Email"

required
>






<input

type="password"

name="password"

class="form-control"

placeholder="Password"

required
>






<button class="btn-daftar">


Daftar Sekarang


</button>




</form>





<div class="login-text">


Sudah punya akun?


<a href="/login">

Masuk

</a>



</div>




</div>


</div>




</div>




</body>


</html>