<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>

Favorit Saya | LapakTernak.Id

</title>



<link 
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
rel="stylesheet">



<link 
href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" 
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


height:85px;


background:white;


padding:0 70px;


display:flex;


justify-content:space-between;


align-items:center;



box-shadow:

0 10px 30px
rgba(0,100,0,.15);



animation:

navDown .8s ease;


}




@keyframes navDown{


from{

opacity:0;

transform:translateY(-60px);

}



to{

opacity:1;

transform:translateY(0);

}


}





.logo{


font-size:28px;


font-weight:800;


color:#08751d;


}






.back{


background:#08751d;


color:white;


padding:12px 25px;


border-radius:18px;


text-decoration:none;


font-weight:700;


transition:.4s;


}




.back:hover{


background:#34c759;


color:white;


transform:scale(1.05);


}









.wrapper{


margin-top:50px;


}





.title{


font-size:38px;


font-weight:800;


color:#075c18;


}





.subtitle{


color:#555;


margin-bottom:30px;


}









/* CARD FAVORIT */



.card-fav{


background:white;


border-radius:30px;


overflow:hidden;


box-shadow:

0 15px 35px
rgba(0,100,0,.15);



transition:.5s;


margin-top:30px;



animation:

fadeUp .8s ease;


}






@keyframes fadeUp{


from{

opacity:0;

transform:translateY(60px);

}



to{

opacity:1;

transform:translateY(0);

}


}






.card-fav:hover{


transform:

translateY(-12px);



box-shadow:

0 25px 50px
rgba(0,120,0,.25);


}







.img-box{


height:230px;


overflow:hidden;


}




.img-box img{


width:100%;


height:100%;


object-fit:cover;


transition:.5s;


}






.card-fav:hover img{


transform:scale(1.15);


}









.content{


padding:25px;


}







.content h4{


font-weight:800;


color:#075c18;


}







.lokasi{


color:#666;


font-weight:500;


}









.harga{


font-size:25px;


font-weight:800;


color:#08751d;


margin-bottom:18px;


}










.btn-detail{


width:100%;


height:50px;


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


transform:scale(1.04);


}









.btn-hapus{


width:100%;


height:50px;


margin-top:12px;


border:none;


border-radius:18px;


background:#ffe1e1;


color:#d60000;


font-weight:700;


transition:.4s;


}






.btn-hapus:hover{


background:#ff3333;


color:white;


transform:scale(1.04);


}










.empty{


background:white;


padding:60px;


border-radius:30px;


text-align:center;


font-size:22px;


font-weight:700;


color:#08751d;


margin-top:40px;



box-shadow:

0 15px 35px
rgba(0,100,0,.15);


}





</style>


</head>







<body>







<!-- NAVBAR -->


<div class="navbar-custom">



<div class="logo">


❤️ Favorit Saya


</div>





<a href="/home" class="back">


← Kembali


</a>



</div>









<div class="container wrapper">





<h1 class="title">


Ternak Favorit


</h1>



<p class="subtitle">

Daftar hewan ternak yang anda simpan

</p>










@if($favorits->count()==0)



<div class="empty">


Belum ada ternak favorit ❤️


</div>



@endif











<div class="row">







@foreach($favorits as $favorit)








<div class="col-md-4">







<div class="card-fav">








<div class="img-box">


<img src="/img/{{ $favorit->ternak->gambar }}">


</div>










<div class="content">








<h4>


{{ $favorit->ternak->nama }}


</h4>









<p class="lokasi">


📍 {{ $favorit->ternak->lokasi }}


</p>









<div class="harga">



Rp{{ number_format($favorit->ternak->harga,0,',','.') }}



</div>









<a href="/ternak/{{ $favorit->ternak->id }}">



<button class="btn-detail">


Lihat Detail


</button>



</a>











<a href="/favorit/{{ $favorit->ternak->id }}">



<button class="btn-hapus">


Hapus Favorit


</button>



</a>










</div>







</div>








</div>









@endforeach







</div>








</div>









</body>


</html>