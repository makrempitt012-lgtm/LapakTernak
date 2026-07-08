<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>LapakTernak.Id</title>


<link 
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">


<link 
href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
rel="stylesheet">


<style>


*{

margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;

}


body{

background:#e8f5e9;

}



/* NAVBAR */


.navbar-custom{

height:90px;

padding:0 70px;


background:white;


display:flex;

justify-content:space-between;

align-items:center;


position:sticky;

top:0;

z-index:999;


box-shadow:
0 12px 35px
rgba(0,80,20,.18);


animation:navbarDown .8s ease;

}



@keyframes navbarDown{


from{

opacity:0;

transform:translateY(-80px);

}


to{

opacity:1;

transform:translateY(0);

}


}



.logo{

display:flex;

align-items:center;

gap:15px;


color:#075c18;


font-size:32px;

font-weight:800;


}



.logo img{

width:65px;

height:65px;

object-fit:contain;

transition:.5s;

}



.logo:hover img{


transform:

rotate(-10deg)
scale(1.15);


}




.menu a{


margin-left:35px;

color:#075c18;

font-weight:700;

text-decoration:none;

position:relative;

}



.menu a::after{


content:"";

position:absolute;

left:0;

bottom:-8px;

width:0;

height:3px;

background:#16872c;

transition:.4s;


}



.menu a:hover::after{

width:100%;

}



.logout-btn{


background:

linear-gradient(
135deg,
#08751d,
#34c759
);


color:white!important;


padding:12px 28px;


border-radius:18px;


}




/* HERO */


.hero{

margin-top:35px;

height:390px;

padding:60px;

border-radius:35px;


background:

linear-gradient(

90deg,

rgba(0,90,20,.95),

rgba(0,160,50,.35)

),

url('/img/farm.png');



background-size:cover;

background-position:center;


color:white;


display:flex;

align-items:center;


animation:heroMove 15s infinite alternate;

}




@keyframes heroMove{


from{

background-position:left;

}


to{

background-position:right;

}


}




.hero h1{

font-size:50px;

font-weight:800;

}



.hero p{

width:450px;

}



.btn-jelajah{


display:inline-block;

padding:15px 40px;


background:white;

color:#08751d;


border-radius:18px;


font-weight:700;

text-decoration:none;

transition:.4s;

}



.btn-jelajah:hover{


transform:

translateY(-6px)
scale(1.05);


}

/* SEARCH */


.search-box{

margin-top:40px;

padding:20px;

background:white;

border-radius:25px;


box-shadow:

0 15px 30px
rgba(0,0,0,.08);

}



.search-box input{

height:55px;

border-radius:15px;

}






/* CATEGORY */


.category{


height:190px;


margin-top:20px;


border-radius:35px;


position:relative;


overflow:hidden;


background:

linear-gradient(
145deg,
#ffffff,
#e8f5e9
);



display:flex;

flex-direction:column;

justify-content:center;

align-items:center;



box-shadow:

0 15px 35px
rgba(0,100,0,.18);



transition:.5s;


cursor:pointer;

}




.category::before{


content:"";


position:absolute;


width:160px;

height:160px;


background:

linear-gradient(
135deg,
#0fa832,
#5cff7a
);



border-radius:50%;


top:-60px;

right:-50px;


transition:.5s;

}




.category:hover::before{


width:350px;

height:350px;


top:-100px;

right:-100px;

}





.icon-category{


width:85px;

height:85px;


object-fit:contain;


background:white;


padding:15px;


border-radius:25px;


box-shadow:

0 10px 25px
rgba(0,0,0,.15);



z-index:2;


transition:.5s;

}



.category:hover .icon-category{


transform:

scale(1.2)
rotate(8deg);

}




.category h5{


margin-top:15px;


font-size:22px;


font-weight:800;


color:#08751d;


z-index:2;


transition:.4s;

}




.category:hover h5{


color:white;

}



.category:hover{


transform:

translateY(-15px)
scale(1.03);


box-shadow:

0 25px 45px
rgba(0,120,0,.25);


}









/* PRODUK */


.card-ternak{


background:white;


margin-top:25px;


border-radius:30px;


overflow:hidden;



box-shadow:

0 15px 40px
rgba(0,0,0,.10);



transition:.5s;


}




.card-ternak:hover{


transform:

translateY(-15px);


box-shadow:

0 25px 50px
rgba(0,120,0,.25);


}





.img-box{


height:240px;


overflow:hidden;


position:relative;

}




.img-box img{


width:100%;

height:100%;


object-fit:cover;


transition:.6s;

}



.card-ternak:hover img{


transform:

scale(1.15);


}






.badge-floating{


position:absolute;


top:15px;

left:15px;



background:white;


color:#08751d;


font-weight:700;



padding:8px 18px;



border-radius:20px;


}







.love{


position:absolute;


right:15px;

top:15px;



width:45px;

height:45px;



background:white;



border-radius:50%;


display:flex;


justify-content:center;

align-items:center;



font-size:25px;


transition:.4s;


cursor:pointer;


}



.love:hover{


background:#ffe1e1;


transform:

scale(1.15);


}






.card-body{


padding:25px;

}




.card-body h4{


font-weight:800;


color:#075c18;

}





.lokasi{


color:#777;


}



.rating{


color:#ff9800;


font-weight:700;

}





.harga{


font-size:26px;


font-weight:800;


color:#08751d;


}







.btn-detail{


width:100%;


height:55px;


margin-top:20px;


border:none;


border-radius:18px;



background:

linear-gradient(
135deg,
#08751d,
#34c759
);



color:white;


font-weight:700;



transition:.4s;

}




.btn-detail:hover{


transform:

scale(1.05);



box-shadow:

0 15px 30px
rgba(0,120,0,.35);


}




</style>

</head>

<body>



<!-- NAVBAR -->

<div class="navbar-custom">


<div class="logo">

<img src="/img/logo.png">

<span>

LapakTernak.Id

</span>


</div>





<div class="menu">


<a href="/home">

Home

</a>



<a href="#produk">

Ternak

</a>



<a href="/pesanan">

Pesanan

</a>

<a href="/favorit">

Favorit

</a>



<a href="/logout" class="logout-btn">

Logout

</a>


</div>


</div>









<div class="container">






<!-- HERO -->


<section class="hero">


<div>


<h1>

Jual Beli Hewan <br>
Ternak Berkualitas

</h1>




<p>

Temukan hewan ternak terbaik langsung dari peternak terpercaya.

</p>




<a href="#produk" class="btn-jelajah">

Jelajahi Sekarang

</a>



</div>


</section>









<!-- SEARCH -->


<form

method="GET"

action="/home"

class="search-box"

>


<input

type="text"

name="search"

class="form-control"

placeholder="Cari sapi, kambing, ayam..."

value="{{ request('search') }}"

>


</form>










<!-- KATEGORI -->


<h3 class="mt-5 fw-bold">

Kategori Ternak

</h3>





<div class="row">







<!-- SAPI -->


<div class="col-md-3">


<a 
href="/home?kategori=Sapi"
class="text-decoration-none">


<div class="category">


<img

src="/img/icon/sapi.png"

class="icon-category"

>



<h5>

Sapi

</h5>


</div>


</a>


</div>










<!-- KAMBING -->


<div class="col-md-3">


<a 
href="/home?kategori=Kambing"
class="text-decoration-none">



<div class="category">



<img

src="/img/icon/kambing.png"

class="icon-category"

>



<h5>

Kambing

</h5>



</div>


</a>


</div>











<!-- UNGGAS -->


<div class="col-md-3">


<a 

href="/home?kategori=Unggas"

class="text-decoration-none"

>



<div class="category">


<img

src="/img/icon/unggas.png"

class="icon-category"

>



<h5>

Unggas

</h5>


</div>



</a>


</div>












<!-- PROMO -->


<div class="col-md-3">


<a 

href="/home?promo=true"

class="text-decoration-none"

>



<div class="category">



<img

src="/img/icon/promo.png"

class="icon-category"

>




<h5>

Promo

</h5>




</div>



</a>


</div>






</div>















<!-- PRODUK -->


<h3 

id="produk"

class="mt-5 fw-bold"

>

Ternak Pilihan

</h3>






<div class="row">





@foreach($ternaks as $ternak)






<div class="col-md-4">






<div class="card-ternak">









<div class="img-box">



<img 

src="/img/{{ $ternak->gambar }}"

>






<span class="badge-floating">


{{ $ternak->status }}


</span>







<a 
href="/favorit/{{ $ternak->id }}"
class="text-decoration-none">


<div class="love">


@if(in_array($ternak->id,$favoritIds))


❤️


@else


♡


@endif



</div>


</a>






</div>









<div class="card-body">







<h4>


{{ $ternak->nama }}


</h4>








<p class="lokasi">


📍 {{ $ternak->lokasi }}


</p>









<p class="rating">


⭐ 4.9 • {{ $ternak->berat }}


</p>










<div class="harga">



Rp{{ number_format($ternak->harga,0,',','.') }}



</div>









<a href="/ternak/{{ $ternak->id }}">



<button class="btn-detail">


Lihat Detail


</button>



</a>







</div>






</div>






</div>







@endforeach








</div>









<br><br>






</div>






</body>


</html>