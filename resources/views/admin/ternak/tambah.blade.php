<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>
Tambah Ternak | Admin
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



/* NAV */


.navbar-admin{

height:85px;

padding:0 70px;


background:white;


display:flex;

align-items:center;

justify-content:space-between;


box-shadow:

0 10px 35px
rgba(0,100,0,.15);


animation:down .8s ease;

}



@keyframes down{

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

display:flex;

align-items:center;

gap:12px;


font-size:26px;

font-weight:800;

color:#08751d;

}


.logo img{

width:55px;

}




.back{

padding:12px 28px;

border-radius:18px;


background:#08751d;


color:white;

text-decoration:none;

font-weight:700;


transition:.4s;

}



.back:hover{

background:#34c759;

color:white;

transform:scale(1.05);

}









/* FORM */


.wrapper{

max-width:900px;

margin:50px auto;

}



.form-card{

background:white;


padding:40px;


border-radius:35px;


box-shadow:

0 20px 45px
rgba(0,100,0,.15);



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





.title{

font-size:35px;

font-weight:800;

color:#075c18;

margin-bottom:30px;

}





.form-control,
.form-select{


height:58px;


border-radius:18px;


border:2px solid #ddd;


margin-bottom:20px;


transition:.3s;


}




.form-control:hover,
.form-select:hover{


border-color:#34c759;


box-shadow:

0 0 15px
rgba(52,199,89,.25);


}




.form-control:focus{


transform:scale(1.02);


box-shadow:

0 0 20px
rgba(52,199,89,.3);


}








.btn-save{


width:100%;


height:60px;


border:none;


border-radius:20px;


background:

linear-gradient(
135deg,
#08751d,
#34c759
);



color:white;


font-size:18px;

font-weight:800;


transition:.4s;


}



.btn-save:hover{


transform:

translateY(-5px)
scale(1.03);



box-shadow:

0 15px 30px
rgba(0,120,0,.3);


}



</style>


</head>




<body>






<div class="navbar-admin">


<div class="logo">


<img src="/img/logo.png">

Tambah Ternak


</div>



<a href="/admin/ternak" class="back">

← Kembali

</a>



</div>







<div class="container wrapper">



<div class="form-card">




<h1 class="title">

Tambah Data Ternak

</h1>







<form

method="POST"

action="/admin/ternak"

enctype="multipart/form-data">



@csrf





<input

type="text"

name="nama"

class="form-control"

placeholder="Nama Hewan"

required>






<select

name="kategori"

class="form-select"

required>


<option value="">

Pilih Kategori

</option>



<option>Sapi</option>

<option>Kambing</option>

<option>Unggas</option>



</select>







<input

type="number"

name="harga"

class="form-control"

placeholder="Harga"

required>








<input

type="text"

name="berat"

class="form-control"

placeholder="Berat contoh: 500 Kg"

required>








<input

type="text"

name="umur"

class="form-control"

placeholder="Umur contoh: 2 Tahun"

required>








<input

type="text"

name="lokasi"

class="form-control"

placeholder="Lokasi"

required>









<input

type="file"

name="gambar"

class="form-control"

required>









<button class="btn-save">


Simpan Ternak


</button>






</form>



</div>



</div>




</body>


</html>