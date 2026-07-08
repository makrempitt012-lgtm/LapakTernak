<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>
Kelola User | Admin
</title>


<link 
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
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

position:fixed;


background:white;


padding:30px;


box-shadow:

10px 0 35px
rgba(0,100,0,.12);


animation:

slide .8s ease;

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


font-weight:700;


color:#08751d;


text-decoration:none;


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


transform:translateX(10px);


}










/* CONTENT */


.content{


margin-left:280px;


width:100%;


padding:40px;


}




.title{


font-size:36px;


font-weight:800;


color:#075c18;


}





.subtitle{

color:#555;

margin-bottom:35px;

}










/* TABLE */


.table-box{


background:white;


padding:30px;


border-radius:30px;



box-shadow:

0 15px 40px
rgba(0,100,0,.12);



animation:

up .8s ease;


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






.avatar{


width:55px;

height:55px;


border-radius:50%;



background:

linear-gradient(
135deg,
#08751d,
#34c759
);


color:white;


display:flex;


justify-content:center;

align-items:center;


font-size:25px;


}





.role-admin{


background:#08751d;

color:white;


padding:8px 20px;


border-radius:20px;


font-weight:700;


}





.role-user{


background:#d7ffd9;


color:#08751d;


padding:8px 20px;


border-radius:20px;


font-weight:700;


}







.delete{


padding:10px 20px;


background:#ffe1e1;


color:red;


border-radius:15px;


font-weight:700;


text-decoration:none;


transition:.4s;


}




.delete:hover{


background:red;


color:white;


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




<a href="/admin/pesanan">

📦 Pesanan

</a>





<a href="/admin/user" class="active">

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

Kelola User

</h1>



<p class="subtitle">

Daftar pengguna yang terdaftar di LapakTernak.Id

</p>









<div class="table-box">



<table class="table align-middle">



<thead>


<tr>


<th>

User

</th>



<th>

Email

</th>



<th>

Role

</th>



<th>

Tanggal Daftar

</th>



<th>

Aksi

</th>



</tr>



</thead>








<tbody>





@foreach($users as $user)





<tr>





<td>


<div class="d-flex align-items-center gap-3">



<div class="avatar">


👤


</div>




<b>


{{ $user->name }}


</b>



</div>


</td>








<td>


{{ $user->email }}


</td>








<td>



@if($user->role == 'admin')


<span class="role-admin">

Admin

</span>


@else


<span class="role-user">

User

</span>


@endif




</td>









<td>



{{ $user->created_at->format('d M Y') }}



</td>










<td>



@if($user->role != 'admin')


<a 

href="/admin/user/delete/{{ $user->id }}"

onclick="return confirm('Hapus user ini?')"

class="delete">


Hapus


</a>



@else



-



@endif



</td>





</tr>






@endforeach








</tbody>






</table>



</div>






</div>








</body>


</html>