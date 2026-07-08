<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>
Admin | LapakTernak.Id
</title>


<link 
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">


<link 
href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
rel="stylesheet">


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>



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

padding:30px;

position:fixed;


box-shadow:
10px 0 35px rgba(0,100,0,.12);


animation:slideLeft .8s ease;

}



@keyframes slideLeft{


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


color:#08751d;


font-weight:700;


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


color:white!important;


transform:translateX(10px);


}








/* CONTENT */


.content{

margin-left:280px;

width:100%;

padding:40px;

}



.header{

display:flex;

justify-content:space-between;

align-items:center;

}




.header h1{


font-size:35px;

font-weight:800;

color:#075c18;

}






/* CARD */


.stat-card{

height:170px;

border-radius:30px;

background:white;

padding:30px;


box-shadow:

0 15px 35px
rgba(0,100,0,.12);


transition:.4s;


animation:fadeUp .8s ease;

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




.stat-card:hover{

transform:translateY(-12px);

}



.icon{

font-size:40px;

}




.stat-card h2{

font-size:38px;

font-weight:800;

color:#08751d;

}



.stat-card p{

font-weight:600;

color:#555;

}








/* BOX */


.table-box{

margin-top:40px;

background:white;

padding:30px;

border-radius:30px;


box-shadow:

0 15px 35px
rgba(0,100,0,.12);


animation:fadeUp .9s ease;

}



.table-title{


font-size:24px;

font-weight:800;

color:#08751d;

margin-bottom:25px;

}



.chart-wrapper{

height:330px;

}




/* TABLE PESANAN */


.table-custom{

width:100%;

border-collapse:collapse;

}




.table-custom th{


background:#08751d;

color:white;

padding:15px;


}



.table-custom td{

padding:15px;

border-bottom:1px solid #eee;

font-weight:600;

}



.status{

background:#d7ffd9;

color:#08751d;

padding:8px 18px;

border-radius:20px;

font-weight:700;

}




.logout{

background:#ffecec!important;

color:red!important;

}



</style>


</head>

<body>



<!-- SIDEBAR -->

<div class="sidebar">


<div class="logo">

<img src="/img/logo.png">

Admin Panel

</div>





<div class="menu">


<a href="/admin" class="active">

📊 Dashboard

</a>



<a href="/admin/ternak">

🐄 Data Ternak

</a>



<a href="/admin/pesanan">

📦 Pesanan

</a>



<a href="/admin/user">

👤 User

</a>



<a href="/logout" class="logout">

🚪 Logout

</a>


</div>


</div>










<!-- CONTENT -->


<div class="content">






<div class="header">


<h1>

Dashboard Admin

</h1>



<b>

LapakTernak.Id

</b>


</div>










<!-- CARD STATISTIK -->


<div class="row mt-5 g-4">






<!-- TOTAL TERNAK -->

<div class="col-md-3">


<div class="stat-card">


<div class="icon">

🐄

</div>


<h2>

{{ $totalTernak }}

</h2>


<p>

Total Ternak

</p>


</div>


</div>








<!-- TOTAL PESANAN -->


<div class="col-md-3">


<div class="stat-card">


<div class="icon">

📦

</div>


<h2>

{{ $totalPesanan }}

</h2>


<p>

Total Pesanan

</p>


</div>


</div>








<!-- TOTAL USER -->


<div class="col-md-3">


<div class="stat-card">


<div class="icon">

👤

</div>


<h2>

{{ $totalUser }}

</h2>


<p>

Total User

</p>


</div>


</div>









<!-- PENDAPATAN -->


<div class="col-md-3">


<div class="stat-card">


<div class="icon">

💰

</div>



<h2 style="font-size:24px;">


Rp{{ number_format($totalTransaksi,0,',','.') }}


</h2>



<p>

Pendapatan

</p>


</div>


</div>






</div>












<!-- CHART -->


<div class="table-box">


<div class="table-title">

📈 Statistik Pesanan

</div>



<div class="chart-wrapper">


<canvas id="chartPesanan"></canvas>


</div>



</div>












<!-- PESANAN TERBARU -->


<div class="table-box">



<div class="table-title">


📋 Pesanan Terbaru


</div>






<table class="table-custom">



<thead>


<tr>


<th>

ID

</th>



<th>

Ternak

</th>



<th>

Metode

</th>



<th>

Status

</th>



<th>

Total

</th>



</tr>


</thead>






<tbody>



@foreach($pesananTerbaru as $p)




<tr>



<td>


#{{ $p->id }}


</td>





<td>


{{ $p->ternak->nama }}


</td>






<td>


{{ $p->metode }}


</td>







<td>


<span class="status">


{{ $p->status }}


</span>


</td>







<td>



Rp{{ number_format($p->total,0,',','.') }}



</td>





</tr>




@endforeach




</tbody>




</table>





</div>









</div>










<!-- SCRIPT CHART -->


<script>



const ctx = document.getElementById('chartPesanan');





new Chart(ctx,{



type:'bar',




data:{



labels:[

'Diproses',

'Dikirim',

'Selesai',

'Dibatalkan'

],






datasets:[{



label:'Jumlah Pesanan',



data:[



{{ $proses }},



{{ $kirim }},



{{ $selesai }},



{{ $batal }}



],



borderRadius:15



}]



},








options:{



responsive:true,



maintainAspectRatio:false,




animation:{


duration:1500


},






plugins:{


legend:{


display:false


}


},







scales:{



y:{


beginAtZero:true,


ticks:{


precision:0


}



}



}




}




});




</script>






</body>


</html>