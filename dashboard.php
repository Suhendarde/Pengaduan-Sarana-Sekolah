<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaduan Sarana Sekolah</title>
    <!-- css -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <!-- Header -->
    <div class="b-example-divider"></div>
      <nav class="py-2 bg-body-tertiary border-bottom">
        <div class="container d-flex flex-wrap">
          <ul class="nav me-auto">
            <li class="nav-item">
              <a
                href="#"
                class="nav-link link-body-emphasis px-2 active"
                aria-current="page"
                >Home</a
              >
            </li>
            <li class="nav-item">
              <a href="#" class="nav-link link-body-emphasis px-2">Features</a>
            </li>
            <li class="nav-item">
              <a href="#" class="nav-link link-body-emphasis px-2">About</a>
            </li>
          </ul>
          <ul class="nav">
            <li class="nav-item">
              <a href="#" class="nav-link link-body-emphasis px-2">Login</a>
            </li>
            <li class="nav-item">
              <a href="#" class="nav-link link-body-emphasis px-2">Sign up</a>
            </li>
          </ul>
        </div>
      </nav>
      <header class="py-3 mb-4 border-bottom">
        <div class="container d-flex flex-wrap justify-content-center">
          <a
            href="/"
            class="d-flex align-items-center mb-3 mb-lg-0 me-lg-auto link-body-emphasis text-decoration-none"
          >
            <svg class="bi me-2" width="40" height="32" aria-hidden="true">
              <use xlink:href="#bootstrap"></use>
            </svg>
            <span class="fs-4">Dashboard Pengaduan</span>
          </a>
          <form class="col-12 col-lg-auto mb-3 mb-lg-0" role="search">
            <input
              type="search"
              class="form-control"
              placeholder="Search..."
              aria-label="Search"
            />
          </form>
        </div>
      </header>
    <!-- End Header -->

    <!-- card -->
    <div class="container ">
         <div class="row">
  <div class="col-sm-3 mb-3 mb-sm-0">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Jumlah Pengaduan</h5>
        <p class="card-text"><h2>230</h2></p>
        <a href="#" class="btn btn-dark">Lihat detail</a>
      </div>
    </div>
  </div>
  <div class="col-sm-3">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Aspirasi</h5>
        <p class="card-text"><h2>30</h2></p>
        <a href="#" class="btn btn-info">Lihat detail</a>
      </div>
    </div>
  </div>
  <div class="col-sm-3">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Terverifikasi</h5>
        <p class="card-text"><h2>299</h2></p>
        <a href="#" class="btn btn-warning">Lihat detail</a>
      </div>
    </div>
  </div>
  <div class="col-sm-3">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Selesai</h5>
        <p class="card-text"><h2>400</h2></p>
        <a href="#" class="btn btn-success">Lihat detail</a>
      </div>
    </div>
  </div>
</div>
<!-- end card -->

<!-- table -->
     <div class="card mt-4">
<div class="card-body">
  <h3>Daftar Pengaduan</h3>
  <hr>
  <table class="table ">
  <thead>
    <tr>
      <th scope="col">No</th>
      <th scope="col">Gambar</th>
      <th scope="col">Judul Pengaduan</th>
      <th scope="col">Tanggal Penngaduan</th>
      <th scope="col">Status</th>
      <th scope="col">Aksi</th>
    </tr>
  </thead>
  <tbody>
     
    <tr>
      <th scope="row">1</th>
      <td style="width:120px;" class="text-center">
        <img src="./asset/gambar.JPG" alt="gambar" class="img-fluid rounded"></td>
      <td>Plavon Roboh</td>
      <td>01 / 10 / 2026</td>
      <td><span class="badge rounded-pill text-bg-warning">Proses</span></td>
      <td><button type="button" class="btn btn-info">Detail</button></td>
    </tr>
    <tr>
      <th scope="row">2</th>
      <td style="width:120px;" class="text-center">
        <img src="./asset/gambar.JPG" alt="gambar" class="img-fluid rounded"></td>
      <td>Atap Bocor</td>
      <td>30 / 10 / 2026</td>
      <td><span class="badge rounded-pill text-bg-success">Selesai</span></td>
      <td><button type="button" class="btn btn-info">Detail</button></td>
    </tr>
    <tr>
      <th scope="row">3</th>
      <td style="width:120px;" class="text-center">
        <img src="./asset/gambar.JPG" alt="gambar" class="img-fluid rounded"></td>
      <td>Dinding Roboh</td>
      <td>19 / 10 / 2026</td>
      <td><span class="badge rounded-pill text-bg-warning">Proses</span></td>
      <td><button type="button" class="btn btn-info">Detail</button></td>
    </tr>
  </tbody>
</table>
</div>
     </div>
     <!-- table -->
    </div>
     

    

    <!-- js -->
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
