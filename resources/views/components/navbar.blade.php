<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <!-- CSS -->
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">

  <title>Kantor BPN Kantah Tasikmalaya</title>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-custom shadow-sm sticky-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="/">
      <img src="{{ asset('img/p1.jpeg') }}" width="50" height="50" class="me-3 rounded-circle">
      <div class="d-flex flex-column fw-bold">
        <span>ATR/BPN KANTOR TASIKMALAYA</span>
        <small class="text-muted fw-normal">Kantor Pertanahan Tasikmalaya</small>
      </div>
    </a>

    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link active" href="/">Home</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
            Tentang Kami
          </a>
          <ul class="dropdown-menu shadow-sm">
            <li><a class="dropdown-item" href="{{ url('/sekilas') }}">Sekilas</a></li>
            <li><a class="dropdown-item" href="{{ url('/struktur') }}">Struktur Organisasi</a></li>
            <li><a class="dropdown-item" href="{{ url('/visi-misi') }}">Visi Misi</a></li>
          </ul>
        </li>
        <li class="nav-item"><a class="nav-link" href="/faq">F.A.Q</a></li>
      </ul>
    </div>
  </div>
</nav>
