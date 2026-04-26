<x-navbar />
<!-- CAROUSEL -->
<div id="carouselExampleInterval" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">

    <div class="carousel-item active position-relative">
      <img src="{{ asset('img/resized_2048x1151.jpg') }}" class="d-block w-100">
      <div class="overlay-text">
        <h3 class="small-text">Selamat Datang</h3>
        <h1 class="big-text">DI KANTOR ATR/BPN</h1>
        <h1 class="big-text">KOTA TASIKMALAYA</h1>
        <p class="sub-text">Melayani, Profesional, Terpercaya</p>
      </div>
    </div>

    <div class="carousel-item">
      <img src="{{ asset('img/3.jpg') }}" class="d-block w-100">
    </div>

    <div class="carousel-item">
      <img src="{{ asset('img/4.jpg') }}" class="d-block w-100">
    </div>

  </div>
</div>

<div class="container my-5">
  <div class="row text-center g-4">

    <div class="col-md-3 d-flex">
      <div class="card icon-card-official p-4 h-100 w-100">
        <i class="bi bi-award icon-box-official"></i>
        <h5>Sertifikat Terbit</h5>
        <p>Penerbitan sertifikat tanah resmi.</p>
      </div>
    </div>

    <div class="col-md-3 d-flex">
      <div class="card icon-card-official p-4 h-100 w-100">
        <i class="bi bi-people-fill icon-box-official"></i>
        <h5>Masyarakat Dilayani</h5>
        <p>Pelayanan profesional.</p>
      </div>
    </div>

    <div class="col-md-3 d-flex">
      <div class="card icon-card-official p-4 h-100 w-100">
        <i class="bi bi-building icon-box-official"></i>
        <h5>Kecamatan</h5>
        <p>Seluruh wilayah terlayani.</p>
      </div>
    </div>

    <div class="col-md-3 d-flex">
      <div class="card icon-card-official p-4 h-100 w-100">
        <i class="bi bi-emoji-smile icon-box-official"></i>
        <h5>Kepuasan</h5>
        <p>Kepuasan masyarakat prioritas.</p>
      </div>
    </div>

  </div>
</div>

<!-- LAYANAN DETAIL -->
<div class="container my-5">
  <div class="text-center mb-4">
    <span class="section-badge">Layanan Kami</span>
  </div>

  <h1 class="text-center fw-bold">Pelayanan Pertanahan Terpadu dan Profesional</h1>
  <p class="text-center text-muted col-md-8 mx-auto">Kantor Pertanahan Kota Tasikmalaya berkomitmen memberikan pelayanan pertanahan yang transparan, cepat, dan terpercaya guna mendukung kepastian hukum serta kemudahan akses bagi seluruh masyarakat.</p>
  <div class="row g-4 mt-4">

    <div class="col-md-3">
      <div class="card icon-card-white p-4 text-center">
        <i class="bi bi-pencil-square icon-box-official"></i>
        <h5 class="fw-bold">Pendaftaran Tanah</h5>
        <p class="text-muted">Layanan pendaftaran tanah pertama kali untuk mendapatkan sertifikat hak atas tanah yang sah dan berkekuatan hukum.</p>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card icon-card-white p-4 text-center">
        <i class="bi bi-file-earmark-text icon-box-official"></i>
        <h5 class="fw-bold">Sertifikat</h5>
        <p class="text-muted">Penerbitan sertifikat hak atas tanah sebagai bukti kepemilikan yang kuat dan terjamin secara hukum.</P>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card icon-card-white p-4 text-center">
        <i class="bi bi-rulers icon-box-official"></i>
        <h5 class="fw-bold">Pengukuran</h5>
        <p class="text-muted">Layanan pengukuran dan pemetaan bidang tanah dengan teknologi modern untuk akurasi data pertanahan.</p>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card icon-card-white p-4 text-center">
        <i class="bi bi-arrow-left-right icon-box-official"></i>
        <h5 class="fw-bold">Peralihan Hak</h5>
        <p class="text-muted">Proses balik nama sertifikat karena jual beli, hibah, waris, atau peralihan hak lainnya.</p>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card icon-card-white p-4 text-center">
        <i class="bi bi-info-circle icon-box-official"></i>
       <h5 class="fw-bold">Informasi Pertanahan</h5>
          <p>Layanan informasi data pertanahan, pengecekan sertifikat, dan konsultasi masalah pertanahan.</p>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card icon-card-white p-4 text-center">
        <i class="bi bi-people icon-box-official"></i>
       <h5 class="fw-bold">Penyelesaian Sengketa</h5>
         <p>Mediasi dan penyelesaian konflik pertanahan untuk mewujudkan keadilan bagi semua pihak.</p>
      </div>
    </div>

  </div>
</div>

<!-- BERITA -->
<div class="container my-5">
  <div class="text-center mb-4">
    <span class="section-badge">Berita & Informasi</span>
  </div>
  <p class="text-center text-muted col-md-8 mx-auto">Informasi terbaru seputar kegiatan dan program kerja kantor pertanahan kota Tasikmalaya.</p>

  <div class="row g-4">

    <div class="col-md-4">
      <div class="card">
        <img src="{{ asset('img/berita1.jpg') }}" class="card-img-top">
        <div class="card-body">
          <p class="card-text">Kantor Pertanahan Kota Tasikmalaya mendapatkan Penghargaan dari Ombudsman Republik Indonesia, dengan predikat sangat baik..</p>
          <a href="/berita1" class="btn btn-warning">Lihat selengkapnya</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card">
        <img src="{{ asset('img/berita2.jpg') }}" class="card-img-top">
        <div class="card-body">
          <p class="card-text">Kantor Pertanahan Kota Tasikmalaya mendapatkan Penghargaan dari Ombudsman Republik Indonesia, dengan predikat sangat baik..</p>
          <a href="/berita2" class="btn btn-warning">Lihat selengkapnya</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card">
        <img src="{{ asset('img/berita3.jpg') }}" class="card-img-top">
        <div class="card-body">
          <p class="card-text">Kantor Pertanahan Kota Tasikmalaya mendapatkan Penghargaan dari Ombudsman Republik Indonesia, dengan predikat sangat baik..</p>
          <a href="/berita3" class="btn btn-warning">Lihat selengkapnya</a>
        </div>
      </div>
    </div>

  </div>
</div>

<x-footer />

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>