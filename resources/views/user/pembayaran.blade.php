<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>Pembayaran | LapakTernak.Id</title>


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

background:white;


padding:0 70px;


display:flex;

justify-content:space-between;

align-items:center;


box-shadow:

0 10px 30px
rgba(0,100,0,.15);


animation:

down .8s ease;

}



@keyframes down{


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


font-size:26px;

font-weight:800;

color:#08751d;


}



.back{


padding:12px 28px;


background:#08751d;

color:white;


border-radius:18px;


text-decoration:none;


font-weight:700;


}








/* CONTENT */


.checkout-page{


margin-top:50px;


}



.box{


background:white;


padding:30px;


border-radius:30px;


box-shadow:

0 15px 40px
rgba(0,100,0,.13);


animation:

up .8s ease;


}



@keyframes up{


from{

opacity:0;

transform:translateY(50px);

}


to{

opacity:1;

transform:translateY(0);

}


}





.title{


font-weight:800;


color:#08751d;


margin-bottom:25px;


}






/* PRODUK */


.product{


display:flex;

gap:20px;

align-items:center;


}



.product img{


width:160px;

height:140px;


border-radius:25px;


object-fit:cover;


}



.product h4{


font-weight:800;


}





.price{


font-size:26px;


font-weight:800;


color:#0ba62f;


}









/* FORM */


.form-control,
.form-select{


height:55px;


border-radius:18px;


margin-bottom:18px;


border:2px solid #d8eedd;


transition:.3s;


}




.form-control:hover,
.form-select:hover{


border-color:#34c759;


box-shadow:

0 0 20px
rgba(0,150,0,.15);


}



.form-control:focus{


box-shadow:

0 0 20px
rgba(0,150,0,.25);


border-color:#08751d;


}









/* BUTTON */


.btn-bayar{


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


font-weight:800;


font-size:18px;


transition:.4s;


}




.btn-bayar:hover{


transform:

translateY(-5px)
scale(1.03);



box-shadow:

0 15px 35px
rgba(0,150,0,.3);


}



</style>


</head>





<body>





<!-- NAVBAR -->


<div class="navbar-custom">


<div class="logo">


LapakTernak.Id


</div>



<a href="/ternak/{{ $ternak->id }}" class="back">

← Kembali

</a>



</div>









<div class="container checkout-page">



<form method="POST" action="/checkout">


@csrf




<input 
type="hidden"
name="ternak_id"
value="{{ $ternak->id }}">



<input
type="hidden"
name="total"
value="{{ $ternak->harga }}">





<div class="row g-4">








<!-- DETAIL PESANAN -->


<div class="col-md-5">



<div class="box">



<h3 class="title">

Pesanan Anda

</h3>




<div class="product">



<img src="/img/{{ $ternak->gambar }}">



<div>



<h4>

{{ $ternak->nama }}

</h4>



<p>

{{ $ternak->kategori }}

</p>



<div class="price">


Rp{{ number_format($ternak->harga,0,',','.') }}


</div>



</div>




</div>



</div>




</div>









<!-- FORM -->


<div class="col-md-7">



<div class="box">



<h3 class="title">

Data Pembayaran

</h3>




<input 
class="form-control"
name="nama_pembeli"
placeholder="Nama Lengkap"
required>





<input 
class="form-control"
name="no_hp"
placeholder="Nomor HP"
required>





<textarea

class="form-control"

style="height:120px"

name="alamat"

placeholder="Alamat Lengkap"

required></textarea>






<select

class="form-select"

name="metode"

required>



<option value="">

Pilih Metode Pembayaran

</option>



<option>

Transfer Bank

</option>



<option>

COD

</option>



<option>

E-Wallet

</option>




</select>







<button class="btn-bayar">


Bayar Sekarang


</button>





</div>




</div>






</div>



</form>




</div>





</body>


</html>