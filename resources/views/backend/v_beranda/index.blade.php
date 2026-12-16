@extends('backend.v_layouts.kai')
@section('content')
<!-- contentAwal -->


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>percobaan</title>
  <style>
    .dashboard-greeting {
  background: #f1f8e9; /* Hijau muda */
  border-left: 5px solid #43a047; /* Garis samping hijau tua */
  padding: 20px 30px;
  border-radius: 10px; /* Lengkung sudut */
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Shadow */
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  color: #333;
}

.dashboard-greeting h2 {
  color: #2e7d32;
  font-weight: bold;
  font-size: 1.8rem;
}

.dashboard-greeting h2 span {
  color: #1b5e20; /* Hijau tua */
}

.dashboard-greeting p {
  font-size: 1rem;
  line-height: 1.5;
  color: #555;
}

.dashboard-greeting blockquote {
  margin: 10px 0 0;
  font-style: italic;
  color: #2e7d32;
  border-left: 4px solid #66bb6a;
  padding-left: 15px;
  font-size: 1rem;
}

hr {
  margin: 10px 0;
  border: 0;
  height: 1px;
  background: #ddd;
}
  </style>
</head>
<body>
  <div class="alert alert-success shadow-sm">
    <h4 class="alert-heading">Selamat Datang, <strong>{{ Auth::user()->nama}}</strong></h4>
    <p>
      Di Dashboard <b>Admin Rental Mobil</b>, Anda memiliki hak akses sebagai
      <b> @if (Auth::user()->role ==1)
        Super Admin
        @elseif(Auth::user()->role ==0)
        Admin
        @endif</b>. Ini adalah halaman utama Dashboard Admin Rental Mobil.
    </p>
    <hr />
    <p class="mb-0">
      <em>
        "Setiap perjalanan pelanggan adalah kepercayaan yang kami jaga. Mari melayani dengan sepenuh hati, karena kepuasan mereka adalah kesuksesan kita!"
      </em>
    </p>
  </div>
  
</body>
</html>





    <!-- contentAkhir -->
    @endsection