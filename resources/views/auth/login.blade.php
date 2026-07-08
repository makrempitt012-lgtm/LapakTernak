<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login | LapakTernak.Id</title>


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




/* CONTAINER */


.container-login{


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








/* ===================
   FORM KIRI
=================== */


.left{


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








.login-box{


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

    slideForm .8s ease;



}




@keyframes slideForm{


from{


opacity:0;


transform:

translateX(-80px);



}



to{


opacity:1;


transform:

translateX(0);



}



}







.title{


    color:#08751d;


    font-size:42px;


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


    padding-left:20px;


    margin-bottom:20px;



    transition:.3s;


}





.form-control:hover{


    border-color:#28a745;



    box-shadow:


    0 0 20px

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


.btn-login{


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







.btn-login:hover{



    transform:


    translateY(-7px)

    scale(1.03);



    box-shadow:


    0 20px 40px

    rgba(0,120,0,.35);



}









.daftar{


    text-align:center;


    margin-top:30px;


}





.daftar a{


    color:#08751d;


    text-decoration:none;


    font-weight:700;


}









/* ===================
   GAMBAR KANAN
=================== */


.right{


    width:55%;


    position:relative;


    padding:70px;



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







.right h1{


    color:#006b1b;


    font-size:52px;


    font-weight:800;


    animation:

    slideTitle .8s;



}






.right p{


    width:420px;


    margin-top:20px;


    font-size:18px;



}








@keyframes slideTitle{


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











/* RESPONSIVE */


@media(max-width:900px){


.right{


display:none;


}



.left{


width:100%;


}




.login-box{


width:85%;


}



}




</style>



</head>






<body>




<div class="container-login">







<!-- FORM LOGIN KIRI -->


<div class="left">



<div class="login-box">





<h2 class="title">

Masuk

</h2>





<p class="subtitle">

Selamat datang kembali

</p>








<form method="POST" action="/login">


@csrf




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








<button class="btn-login">


Masuk Sekarang


</button>





</form>








<div class="daftar">



Belum punya akun?



<a href="/register">

Daftar


</a>





</div>







</div>



</div>










<!-- GAMBAR KANAN -->



<div class="right">



<h1>


LapakTernak.Id


</h1>





<p>


Masuk dan temukan hewan ternak terbaik,
aman, mudah, dan terpercaya.



</p>





</div>








</div>






</body>


</html>