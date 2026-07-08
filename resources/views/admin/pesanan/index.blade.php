<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>
Data Pesanan | Admin
</title>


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

display:flex;

}



/* SIDEBAR */


.sidebar{

width:280px;

height:100vh;

background:white;

position:fixed;

padding:30px;


box-shadow:

10px 0 35px
rgba(0,100,0,.12);


animation:slide .8s ease;

}



@keyframes slide{


from{

opacity:0;

transform:translateX(-80px);

}


to{

opacity:1;

transform:translateX(0);

}

}





.logo{


display:flex;

align-items:center;

gap:12px;


font-size:22px;

font-weight:800;

color:#08751d;


margin-bottom:50px;

}



.logo img{

width:55px;

}







.menu a{


display:block;

padding:15px 20px;

margin-bottom:15px;


border-radius:18px;


text-decoration:none;


font-weight:700;


color:#08751d;


transition:.4s;


}





.menu a:hover,
.active{


background:

linear-gradient(
135deg,
#08751d,
#34c759
);


color:white;


transform:translateX(8px);

}










/* CONTENT */


.content{


margin-left:280px;


padding:40px;


width:100%;


}




.title{

font-size:36px;

font-weight:800;

color:#075c18;

}








.table-box{

background:white;

margin-top:35px;

padding:30px;


border-radius:30px;


box-shadow:

0 15px 40px
rgba(0,100,0,.12);


animation:up .8s ease;


overflow-x:auto;

}







@keyframes up{


from{

opacity:0;

transform:translateY(60px);

}


to{

opacity:1;

transform:translateY(0);

}


}






table{

width:100%;

}



th{


padding:18px!important;

white-space:nowrap;

}



td{


padding:18px!important;


vertical-align:middle;


}






.foto{

width:90px;

height:70px;


object-fit:cover;


border-radius:15px;

}








.status{


display:inline-flex;


justify-content:center;


align-items:center;



min-width:210px;


height:45px;



background:#d7ffd9;


color:#08751d;


border-radius:25px;



font-weight:800;



font-size:14px;



white-space:nowrap;


}








select{


width:230px!important;


height:45px;


border-radius:15px!important;


border:2px solid #cfcfcf!important;


font-weight:600;


}








.btn-update{


border:none;


width:130px;


height:45px;


border-radius:15px;



background:

linear-gradient(
135deg,
#08751d,
#34c759
);



color:white;


font-weight:800;


transition:.4s;

}





.btn-update:hover{

transform:scale(1.05);

}





</style>


</head>

<body>




<!-- SIDEBAR -->


<div class="sidebar">



<div class="logo">


<img src="/img/logo.png">


Admin


</div>







<div class="menu">



<a href="/admin">

📊 Dashboard

</a>





<a href="/admin/ternak">

🐄 Data Ternak

</a>






<a href="/admin/pesanan" class="active">

📦 Pesanan

</a>






<a href="/admin/user">

👤 User

</a>






<a href="/logout">

🚪 Logout

</a>





</div>


</div>












<!-- CONTENT -->


<div class="content">






<h1 class="title">


Data Pesanan


</h1>









<div class="table-box">





<table class="table align-middle">






<thead>


<tr>


<th>

Foto

</th>



<th>

Pembeli

</th>



<th>

Ternak

</th>



<th>

Total

</th>



<th>

Status

</th>



<th>

Update

</th>



</tr>


</thead>









<tbody>








@foreach($pesanans as $pesanan)







<tr>








<!-- FOTO -->


<td>



<img

src="/img/{{ $pesanan->ternak->gambar }}"


class="foto"

>



</td>









<!-- PEMBELI -->


<td>



{{ $pesanan->nama_pembeli }}



</td>









<!-- TERNAK -->


<td>



{{ $pesanan->ternak->nama }}



</td>










<!-- TOTAL -->


<td>



Rp{{ number_format($pesanan->total,0,',','.') }}



</td>











<!-- STATUS -->


<td>




<span class="status">



@if($pesanan->status == 'Pesanan Sedang Diproses')


⏳ Pesanan Sedang Diproses



@elseif($pesanan->status == 'Pesanan Sedang Dikirim')


🚚 Pesanan Sedang Dikirim




@elseif($pesanan->status == 'Pesanan Sampai Tujuan')



📦 Pesanan Sampai Tujuan




@elseif($pesanan->status == 'Selesai')



✅ Selesai




@else



❌ Pesanan Dibatalkan



@endif





</span>




</td>












<!-- UPDATE -->


<td>





<form

method="POST"


action="/admin/pesanan/status/{{ $pesanan->id }}"

>




@csrf









<select


name="status"


class="form-select mb-2"

>






<option

{{ $pesanan->status == 'Pesanan Sedang Diproses' ? 'selected' : '' }}

>


Pesanan Sedang Diproses


</option>









<option

{{ $pesanan->status == 'Pesanan Sedang Dikirim' ? 'selected' : '' }}

>


Pesanan Sedang Dikirim


</option>










<option

{{ $pesanan->status == 'Pesanan Sampai Tujuan' ? 'selected' : '' }}

>


Pesanan Sampai Tujuan


</option>









<option

{{ $pesanan->status == 'Selesai' ? 'selected' : '' }}

>


Selesai


</option>










<option

{{ $pesanan->status == 'Pesanan Dibatalkan' ? 'selected' : '' }}

>


Pesanan Dibatalkan


</option>







</select>









<button class="btn-update">


Update


</button>






</form>






</td>









</tr>








@endforeach







</tbody>







</table>







</div>







</div>









@if(session('success'))



<script>



Swal.fire({



icon:'success',



title:'Berhasil',



text:'{{ session("success") }}',



confirmButtonColor:'#08751d'



});



</script>



@endif







</body>


</html>