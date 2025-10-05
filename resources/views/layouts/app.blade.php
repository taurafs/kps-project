<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Dashboard')</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    @php
    $step = $step ?? null;
    @endphp

  <style>
    body {
      background-color: #f8fafc;
    }
    .sidebar {
      width: 240px;
      min-height: 100vh;
      background-color: #f1f5f9;
      padding: 1rem 0;
      position: fixed;
      top: 0;
      left: 0;
    }
    .sidebar .nav-link {
      color: #334155;
      font-weight: 500;
      padding: .75rem 1.25rem;
      display: flex;
      align-items: center;
      gap: .5rem;
    }
    .sidebar .nav-link.active {
      background-color: #e2e8f0;
      border-left: 4px solid #0d6efd;
    }
    .main-content {
      margin-left: 240px;
      padding: 1.5rem;
    }

    /* ====================== STEP PROGRESS ====================== */
    .steps {
      position: relative;
      width: 100%;
      max-width: 600px;
      margin: 0 auto 2rem;
    }
    .steps::before {
      content: "";
      position: absolute;
      top: 14px;
      left: 0;
      width: 100%;
      height: 2px;
      background: #e2e8f0;
      z-index: 0;
    }
    .steps::after {
      content: "";
      position: absolute;
      top: 14px;
      left: 0;
      height: 2px;
      background: #0d6efd;
      z-index: 0;
      transition: width 0.3s ease;
      width:
      @if ($step == 1) 0%;
      @elseif ($step == 2) 50%;
      @elseif ($step == 3) 100%;
      @endif
      ;
    }
    .step-number {
      position: relative;
      z-index: 1;
      width: 28px;
      height: 28px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
      transition: all 0.3s ease;
    }

     /* AVATAR */
  .avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #ccc;
  }
  </style>


</head>
<body>

  {{-- Sidebar --}}
  <x-sidebar />

  {{-- Konten Halaman --}}
  <div class="main-content">

    {{-- Header --}}
    <header class="d-flex justify-content-between align-items-center py-3 bg-white border-bottom mb-4">
      <h4 class="mb-0 fw-bold">@yield('page_title', 'Dashboard')</h4>
      <div class="d-flex align-items-center gap-2">
        <span>Jane Doe</span>
        <div class="avatar"></div>
      </div>
    </header>

    
    @yield('content')
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  @stack('scripts')
</body>
</html>
