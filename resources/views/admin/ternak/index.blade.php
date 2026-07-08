<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>
Data Ternak | Admin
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

10px 0 35px
rgba(0,100,0,.12);


animation:left .8s ease;

}



@keyframes left{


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


border-radius:18px;


margin-bottom:15px;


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


color:white;


transform:translateX(8px);


}









/* CONTENT */


.content{

margin-left:280px;

padding:40px;

width:100%;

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





.btn-add{


background:

linear-gradient(
135deg,
#08751d,
#34c759
);


color:white;


padding:14px 30px;


border-radius:18px;


text-decoration:none;


font-weight:800;


transition:.4s;

}




.btn-add:hover{


color:white;


transform:scale(1.05);


}









/* TABLE */


.table-box{


background:white;


margin-top:40px;


padding:30px;


border-radius:30px;



box-shadow:

0 15px 40px
rgba(0,100,0,.12);


animation:up .8s ease;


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


vertical-align:middle!important;

}




.foto{


width:90px;

height:70px;


object-fit:cover;


border-radius:15px;

}




.badge-status{


background:#d7ffd9;


color:#08751d;


padding:8px 18px;


border-radius:20px;


font-weight:700;


}




.btn-edit{


background:#fff3cd;

color:#856404;


}



.btn-delete{


background:#ffe1e1;

color:red;


}




.action-btn{


padding:9px 18px;


border-radius:14px;


text-decoration:none;


font-weight:700;


margin-right:5px;


transition:.3s;


}



.action-btn:hover{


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



<a href="/admin/ternak" class="active">

🐄 Data Ternak

</a>



<a href="/admin/pesanan">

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




<div class="header">


<h1>

Data Ternak

</h1>




<a href="/admin/ternak/tambah" class="btn-add">

+ Tambah Ternak

</a>



</div>









<div class="table-box">



<table class="table">


<thead>


<tr>


<th>Foto</th>

<th>Nama</th>

<th>Kategori</th>

<th>Harga</th>

<th>Status</th>

<th>Aksi</th>


</tr>


</thead>





<tbody>



@foreach($ternaks as $ternak)



<tr>


<td>

<img 
src="/img/{{ $ternak->gambar }}"
class="foto">

</td>




<td>

{{ $ternak->nama }}

</td>




<td>

{{ $ternak->kategori }}

</td>





<td>

Rp{{ number_format($ternak->harga,0,',','.') }}

</td>





<td>


<span class="badge-status">


{{ $ternak->status }}


</span>


</td>





<td>



<a 
href="/admin/ternak/edit/{{ $ternak->id }}"
class="action-btn btn-edit">

Edit

</a>





<a 
href="/admin/ternak/delete/{{ $ternak->id }}"
onclick="return confirm('Hapus data ternak?')"
class="action-btn btn-delete">

Hapus

</a>



</td>




</tr>




@endforeach



</tbody>



</table>



</div>




</div>





</body>

</html>