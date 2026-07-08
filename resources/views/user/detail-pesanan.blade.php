<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>

Detail Pesanan | LapakTernak.Id

</title>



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

background:#e8f8e9;

}



/* NAVBAR */


.navbar-custom{


height:85px;

padding:0 70px;


background:white;


display:flex;


justify-content:space-between;


align-items:center;


box-shadow:

0 12px 35px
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


padding:12px 28px;


border-radius:18px;


text-decoration:none;


font-weight:700;


transition:.4s;


}




.back:hover{


background:#34c759;


color:white;


}










.wrapper{


max-width:1100px;


margin:50px auto;


}





.title{


font-size:38px;


font-weight:800;


color:#075c18;


}









.detail-card{


background:white;


border-radius:35px;


padding:35px;


margin-top:30px;


box-shadow:

0 20px 45px
rgba(0,100,0,.15);



animation:

fadeUp .8s ease;


}





@keyframes fadeUp{


from{

opacity:0;

transform:translateY(70px);

}



to{

opacity:1;

transform:translateY(0);

}

}










.ternak-img{


width:100%;


height:330px;


object-fit:cover;


border-radius:30px;


}





.nama{


font-size:34px;


font-weight:800;


color:#075c18;


}




.harga{


font-size:30px;


font-weight:800;


color:#0aa832;


margin:15px 0;


}










.info-box{


background:#effff1;


padding:18px 22px;


border-radius:20px;


margin-bottom:15px;


font-weight:700;


}




.info-box span{


display:block;


font-size:14px;


font-weight:500;


color:#555;


margin-bottom:5px;


}










.status{


display:inline-block;


padding:12px 25px;


border-radius:25px;


font-weight:800;


margin-top:15px;


}




.green{


background:#d7ffd9;


color:#08751d;


}





.red{


background:#ffe1e1;


color:red;


}










.progress-line{


width:100%;


height:14px;


background:#d7ffd9;


border-radius:20px;


overflow:hidden;


margin-top:25px;


}




.progress-active{


height:100%;


background:

linear-gradient(
135deg,
#08751d,
#34c759
);


animation:

jalan 1.5s ease;


}





@keyframes jalan{


from{

width:0;

}


}










.seller{


margin-top:30px;


background:white;


border-radius:30px;


padding:25px;


box-shadow:

0 15px 35px
rgba(0,100,0,.12);


}




.seller h4{


font-weight:800;


color:#08751d;


}







</style>


</head>






<body>





<!-- NAVBAR -->


<div class="navbar-custom">


<div class="logo">

🐄 LapakTernak.Id

</div>




<a href="/pesanan" class="back">

← Kembali

</a>



</div>










<div class="container wrapper">






<h1 class="title">


Detail Pesanan


</h1>








<div class="detail-card">






<div class="row g-5">







<div class="col-md-5">



<img 

src="/img/{{ $pesanan->ternak->gambar }}"

class="ternak-img">



</div>









<div class="col-md-7">







<h2 class="nama">


{{ $pesanan->ternak->nama }}


</h2>







<div class="harga">



Rp{{ number_format($pesanan->total,0,',','.') }}



</div>










<div class="info-box">


<span>

Metode Pembayaran

</span>


💳 {{ $pesanan->metode }}


</div>









<div class="info-box">


<span>

Nomor Pesanan

</span>


📦 #{{ $pesanan->id }}


</div>










<div class="info-box">


<span>

Tanggal Pesanan

</span>


📅 {{ $pesanan->created_at->format('d M Y') }}


</div>









<div class="progress-line">


<div 

class="progress-active"

style="


width:


@if($pesanan->status == 'Pesanan Sedang Diproses')

25%


@elseif($pesanan->status == 'Pesanan Sedang Dikirim')

60%


@elseif($pesanan->status == 'Pesanan Sampai Tujuan')

90%


@else

100%

@endif


"

>

</div>


</div>









@if($pesanan->status == 'Pesanan Dibatalkan')


<span class="status red">


❌ Pesanan Dibatalkan


</span>



@else



<span class="status green">


🚚 {{ $pesanan->status }}


</span>



@endif







</div>






</div>





</div>









<div class="seller">



<h4>


Informasi Penjual


</h4>





<p>


👨‍🌾 Budi Santoso


<br>


📍 {{ $pesanan->ternak->lokasi }}


<br>


⭐ Penjual Terpercaya


</p>




</div>








</div>







</body>


</html>