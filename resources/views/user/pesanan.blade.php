<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Pesanan Saya | LapakTernak.Id</title>


<link 
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">


<link 
href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
rel="stylesheet">


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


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
0 12px 35px rgba(0,100,0,.15);


animation:navDown .8s ease;

}



@keyframes navDown{


from{

opacity:0;

transform:translateY(-70px);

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


font-size:28px;

font-weight:800;

color:#08751d;

}




.logo img{

width:55px;

}



.back{

background:#08751d;

color:white;

padding:12px 28px;

border-radius:18px;

font-weight:700;

text-decoration:none;

transition:.4s;

}



.back:hover{

background:#34c759;

color:white;

transform:scale(1.05);

}






/* CONTENT */


.wrapper{

max-width:1150px;

margin:50px auto;

}




.page-title{

font-size:40px;

font-weight:800;

color:#075c18;

}




.subtitle{

color:#555;

margin-bottom:35px;

}






/* CARD */


.order-card{

background:white;

border-radius:35px;

padding:35px;


display:grid;

grid-template-columns:240px 1fr;


gap:35px;


align-items:center;


margin-bottom:35px;



box-shadow:
0 20px 45px rgba(0,100,0,.15);



animation:fadeUp .8s ease;


transition:.4s;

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





.order-card:hover{

transform:translateY(-8px);

}



.order-img{

width:240px;

height:200px;

border-radius:25px;

object-fit:cover;

}





.order-info h2{

font-size:32px;

font-weight:800;

color:#075c18;

}




.harga{

font-size:32px;

font-weight:800;

color:#09a832;

}







.detail{

display:flex;

gap:20px;

margin-bottom:20px;

}





.detail span{

background:#effff1;

padding:12px 25px;

border-radius:18px;

font-weight:700;

}






.progress-line{

width:100%;

height:13px;

background:#d7ffd9;

border-radius:20px;

overflow:hidden;

margin-bottom:20px;

}



.progress-active{

height:100%;

border-radius:20px;


background:

linear-gradient(
135deg,
#08751d,
#34c759
);

}



.progress-batal{

background:red;

}




.badge-status{

display:inline-block;

background:#c8ffd0;

color:#08751d;

padding:12px 25px;

border-radius:25px;

font-weight:800;

}



.badge-batal{

background:#ffe1e1!important;

color:red!important;

}







.action{

margin-top:25px;

display:grid;

grid-template-columns:repeat(3,1fr);

gap:15px;

}



.btn-action{

width:100%;

height:55px;

border:none;

border-radius:18px;

font-weight:800;

transition:.4s;

}




.btn-detail{

background:#effff1;

color:#08751d;

}



.btn-chat{

background:linear-gradient(135deg,#08751d,#34c759);

color:white;

}



.btn-cancel{

background:#ffe1e1;

color:red;

}



.btn-action:hover{

transform:scale(1.05);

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








<div class="container wrapper">



<h1 class="page-title">

Pesanan Saya

</h1>



<p class="subtitle">

Pantau semua transaksi pembelian ternak anda

</p>









@foreach($pesanans as $pesanan)





<div class="order-card">





<img 
src="/img/{{ $pesanan->ternak->gambar }}"
class="order-img">







<div class="order-info">





<h2>

{{ $pesanan->ternak->nama }}

</h2>





<div class="harga">


Rp{{ number_format($pesanan->total,0,',','.') }}


</div>








<div class="detail">



<span>

💳 {{ $pesanan->metode }}

</span>



<span>

📦 ID #{{ $pesanan->id }}

</span>



</div>










<!-- PROGRESS -->


<div class="progress-line">



<div

class="progress-active

@if($pesanan->status == 'Pesanan Dibatalkan')

progress-batal

@endif
"


style="width:


@switch($pesanan->status)


@case('Pesanan Sedang Diproses')

25%

@break



@case('Pesanan Sedang Dikirim')

60%

@break



@case('Pesanan Sampai Tujuan')

85%

@break




@case('Selesai')

100%

@break





@case('Pesanan Dibatalkan')

100%

@break




@default

25%



@endswitch

"

>


</div>



</div>









<!-- STATUS -->


<span

class="badge-status

@if($pesanan->status == 'Pesanan Dibatalkan')

badge-batal

@endif

"

>





@if($pesanan->status == 'Pesanan Dibatalkan')


❌ Pesanan Dibatalkan




@elseif($pesanan->status == 'Selesai')



✅ Pesanan Selesai




@else



🚚 {{ $pesanan->status }}




@endif





</span>










<!-- BUTTON -->


<div class="action">







<a href="/pesanan/{{ $pesanan->id }}">


<button class="btn-action btn-detail">


Detail Pesanan


</button>


</a>








<a 

href="https://wa.me/6283140422794?text=Halo saya ingin bertanya tentang pesanan {{ $pesanan->ternak->nama }}"


target="_blank"

>


<button class="btn-action btn-chat">


💬 Hubungi Penjual


</button>



</a>









@if($pesanan->status == 'Pesanan Sedang Diproses')



<form 

method="POST"

action="/pesanan/batal/{{ $pesanan->id }}"

>



@csrf




<button

type="button"

class="btn-action btn-cancel"

onclick="batalPesanan(this)"

>


Batalkan Pesanan


</button>





</form>



@endif







</div>







</div>






</div>







@endforeach








</div>









<!-- ALERT BERHASIL -->


@if(session('success'))



<script>


Swal.fire({


icon:'success',


title:'Berhasil',


text:'{{ session("success") }}',


confirmButtonColor:'#08751d',


confirmButtonText:'Oke'


});



</script>



@endif







<!-- ALERT BATAL -->


<script>



function batalPesanan(button){



Swal.fire({



title:'Batalkan Pesanan?',



text:'Pesanan yang dibatalkan tidak bisa dikembalikan',



icon:'warning',



showCancelButton:true,



confirmButtonColor:'#08751d',



cancelButtonColor:'#d33',



confirmButtonText:'Ya, Batalkan',



cancelButtonText:'Tidak'



}).then((result)=>{



if(result.isConfirmed){



button.closest('form').submit();



}



});



}



</script>








</body>


</html>