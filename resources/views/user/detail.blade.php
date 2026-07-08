<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>
Detail Ternak | LapakTernak.Id
</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
rel="stylesheet">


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

background:#e8f8e9;

}



/* NAVBAR */


.navbar-custom{

height:80px;

padding:0 60px;

background:white;


display:flex;

justify-content:space-between;

align-items:center;


box-shadow:

0 10px 30px
rgba(0,100,0,.15);


animation:

navbarDrop .8s ease;

}



@keyframes navbarDrop{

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

gap:12px;


font-size:24px;

font-weight:800;

color:#08751d;


cursor:pointer;

transition:.4s;

}



.logo img{

width:44px;

transition:.5s;

}



.logo:hover{

transform:scale(1.05);

}


.logo:hover img{

transform:

rotate(-12deg)
scale(1.2);

}






.back{

padding:10px 24px;

background:#08751d;

border-radius:16px;

color:white;


font-weight:700;

text-decoration:none;

transition:.4s;

}



.back:hover{


background:#34c759;

color:white;


transform:

translateY(-5px)
scale(1.05);


}









/* HALAMAN */


.detail-page{

max-width:1180px;

margin:40px auto 60px;

}




.stack{

display:flex;

flex-direction:column;

gap:20px;


animation:

fadeRight .8s ease;

}



@keyframes fadeRight{

from{

opacity:0;

transform:translateX(70px);

}

to{

opacity:1;

transform:translateX(0);

}

}










/* FOTO */


.image-box{


height:100%;

min-height:420px;


border-radius:28px;


overflow:hidden;


background:white;


box-shadow:

0 16px 40px
rgba(0,80,0,.18);



animation:

fadeLeft .8s ease;

}



@keyframes fadeLeft{


from{

opacity:0;

transform:translateX(-70px);

}


to{

opacity:1;

transform:translateX(0);

}

}



.image-box img{


width:100%;

height:100%;


object-fit:cover;


transition:.6s;


}



.image-box:hover img{


transform:

scale(1.08);


}









/* DETAIL */


.title{


font-size:30px;

font-weight:800;

color:#075c18;


animation:titleShow .8s ease;


}




@keyframes titleShow{


from{

opacity:0;

letter-spacing:8px;

}


to{

opacity:1;

letter-spacing:0;

}


}





.status{


display:inline-block;


margin-top:10px;


padding:6px 18px;


background:#d7ffd9;


border-radius:20px;


color:#08751d;


font-weight:700;


animation:

pulse 2s infinite;

}




@keyframes pulse{


0%{

box-shadow:

0 0 0 0
rgba(52,199,89,.5);

}



70%{


box-shadow:

0 0 0 12px
rgba(52,199,89,0);

}


100%{


box-shadow:

0 0 0 0
rgba(52,199,89,0);

}

}






.harga{


margin-top:16px;


font-size:28px;

font-weight:800;


color:#06a72d;


}









/* CARD */


.box{


background:white;


padding:22px 24px;


border-radius:22px;



box-shadow:

0 12px 30px
rgba(0,100,0,.10);



transition:.4s;


animation:

fadeUp .8s ease;


}



@keyframes fadeUp{


from{

opacity:0;

transform:translateY(50px);

}


to{

opacity:1;

transform:translateY(0);

}

}




.box:hover{


transform:

translateY(-8px)
scale(1.02);



box-shadow:

0 20px 45px
rgba(0,120,0,.18);


}






.box-title{


font-size:16px;

font-weight:800;

color:#08751d;

margin-bottom:14px;

}









/* INFO */


.info-grid{


display:grid;


grid-template-columns:1fr 1fr;


gap:14px;


}



.info-item{


background:#effff1;


border-radius:16px;


padding:14px 16px;


font-weight:700;


transition:.4s;


}



.info-item:hover{


background:#d7ffd9;


transform:

translateY(-5px)
scale(1.05);


}




.info-item span{


font-size:13px;

color:#555;


}




.deskripsi-text{


font-size:14px;


line-height:1.7;


color:#444;


}

/* PENJUAL */


.seller{

flex:1;

display:flex;

gap:16px;

align-items:center;

}



.avatar{

width:64px;

height:64px;

flex-shrink:0;

border-radius:50%;


background:

linear-gradient(
135deg,
#08751d,
#34c759
);


display:flex;

justify-content:center;

align-items:center;


font-size:28px;


transition:.5s;

}



.avatar:hover{


transform:

rotate(-10deg)
scale(1.15);

}



.seller-info b{

font-size:15px;

}



.seller-info div{

font-size:13px;

color:#555;

margin-top:5px;

line-height:1.6;

}






/* HEALTH */


.health-list{

display:flex;

flex-direction:column;

gap:10px;

}



.health-item{

font-size:14px;

font-weight:600;

}








/* CHECKOUT */


.checkout{


background:white;


margin-top:20px;


padding:16px;


border-radius:22px;


display:flex;

gap:14px;



box-shadow:

0 12px 30px
rgba(0,100,0,.15);



animation:

checkoutUp 1s ease;

}



@keyframes checkoutUp{


from{

opacity:0;

transform:translateY(60px);

}


to{

opacity:1;

transform:translateY(0);

}


}








.btn-small{


flex:0 0 130px;


height:52px;


border:none;


border-radius:16px;


background:#effff1;


font-weight:700;


transition:.4s;

}




.btn-small:hover{


background:#d7ffd9;


transform:

translateY(-5px);


}






.btn-beli{


flex:1;


border:none;


border-radius:16px;



background:

linear-gradient(
135deg,
#08751d,
#34c759
);



color:white;


font-weight:800;


font-size:16px;


transition:.4s;


}






.btn-beli:hover{


transform:

translateY(-5px)
scale(1.03);



box-shadow:

0 15px 35px
rgba(0,150,50,.35);


}








@media(max-width:900px){



.navbar-custom{

padding:0 24px;

}



.image-box{

min-height:280px;

}



.title{

margin-top:20px;

}



.btn-small{

flex:0 0 100px;

}



}



</style>


</head>







<body>





<!-- NAVBAR -->


<div class="navbar-custom">


<div class="logo">


<img src="/img/logo.png">


LapakTernak.Id


</div>



<a href="/home" class="back">

← Kembali

</a>



</div>










<div class="container detail-page">





<div class="row g-4 align-items-stretch">






<!-- FOTO -->


<div class="col-md-5">


<div class="image-box">


<img src="/img/{{ $ternak->gambar }}">


</div>


</div>








<!-- DETAIL -->


<div class="col-md-7">



<div class="stack">



<div>


<h1 class="title">

{{ $ternak->nama }}

</h1>



<span class="status">

🟢 {{ $ternak->status }}

</span>




<div class="harga">


Rp{{ number_format($ternak->harga,0,',','.') }}


</div>



</div>








<!-- INFO -->


<div class="box">


<div class="box-title">

Informasi Utama

</div>




<div class="info-grid">



<div class="info-item">


<span>🐄 Jenis</span>


{{ $ternak->kategori }}


</div>





<div class="info-item">


<span>⚖ Berat</span>


{{ $ternak->berat }}


</div>






<div class="info-item">


<span>📅 Umur</span>


{{ $ternak->umur }}


</div>





<div class="info-item">


<span>🐂 Ras</span>


Limosin


</div>





</div>


</div>









<!-- DESKRIPSI -->


<div class="box">


<div class="box-title">

Deskripsi

</div>



<p class="deskripsi-text">


Hewan ternak berkualitas, sehat, terawat dengan baik,
sudah melalui pemeriksaan kesehatan dan siap untuk
kebutuhan usaha maupun peternakan.


</p>


</div>





</div>


</div>



</div>









<!-- PENJUAL + KESEHATAN -->


<div class="row g-4 mt-4">





<div class="col-md-6">


<div class="box">



<div class="box-title">

Lokasi & Penjual

</div>




<div class="seller">


<div class="avatar">

👨‍🌾

</div>



<div class="seller-info">


<b>

Budi Santoso

</b>



<div>


📍 {{ $ternak->lokasi }}

<br>


⭐ 4.8 Penjual terpercaya


</div>



</div>


</div>



</div>


</div>








<div class="col-md-6">


<div class="box">


<div class="box-title">

Riwayat Kesehatan

</div>



<div class="health-list">


<div class="health-item">

✅ Vaksin Lengkap

</div>


<div class="health-item">

✅ Bebas Penyakit

</div>


<div class="health-item">

✅ Pemeriksaan Rutin

</div>



</div>



</div>


</div>





</div>









<!-- BUTTON -->


<div class="checkout">


<button class="btn-small">

💬 Chat

</button>



<button class="btn-small">

♡ Favorit

</button>




<a 
href="/checkout/{{ $ternak->id }}"
class="btn-beli"
style="
display:flex;
justify-content:center;
align-items:center;
text-decoration:none;
">

🛒 Beli Sekarang

</a>




</div>





</div>





</body>


</html>