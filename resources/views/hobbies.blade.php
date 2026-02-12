<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hobbies · Jess Marvin Carbonel</title>
  <!-- same CDNs -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #FFFFFF;
      color: #222222;
    }
    .navbar {
      background-color: #FF6D1F !important;
    }
    .navbar-brand, .nav-link {
      color: white !important;
    }
    .nav-link.active {
      color: #222222 !important;
      font-weight: 600;
    }
    .page-header {
      background: linear-gradient(145deg, #FFE5D9 0%, #FFD3B5 100%);
      padding: 3rem 0;
      margin-bottom: 2rem;
      border-radius: 0 0 3rem 3rem;
    }
    .card {
      border: none;
      border-radius: 1.75rem;
      background: white;
      box-shadow: 0 6px 16px rgba(0,0,0,0.02);
      transition: all 0.2s ease;
      padding: 1.5rem 0.5rem;
    }
    .card:hover {
      transform: translateY(-6px);
      box-shadow: 0 16px 30px rgba(0,0,0,0.04);
    }
    .hobby-icon {
      font-size: 3rem;
      color: #FF6D1F;
      margin-bottom: 1rem;
    }
    .btn-primary {
      background-color: #FF6D1F;
      border: none;
      color: white;
      font-weight: 600;
      padding: 0.75rem 2rem;
    }
    .btn-primary:hover {
      background-color: #E85C0F;
    }
    footer {
      background-color: #222222 !important;
      color: #F0F0F0;
    }
    footer a {
      color: #FFB082;
      text-decoration: none;
    }
    footer a:hover {
      color: #FF6D1F;
    }
  </style>
</head>
<body>

  <!-- Navigation – UPPER orange -->
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.html"><i class="bi bi-code-square"></i>Jess Marvin Carbonel</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="/home">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="/about">About</a></li>
          <li class="nav-item"><a class="nav-link active" href="/hobbies">Hobbies</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- decorative header – UPPER orange tint -->
  <div class="page-header text-center">
    <div class="container">
      <h1 class="display-5 fw-bold">✨ outside the editor</h1>
      <p class="lead text-secondary">six things that keep me inspired & balanced</p>
    </div>
  </div>

  <!-- Hobbies grid -->
  <section class="pb-5">
    <div class="container">
      <div class="row g-4">
        <!-- hobby 1 -->
        <div class="col-md-6 col-lg-4">
          <div class="card h-100 text-center">
            <i class="bi bi-book hobby-icon"></i>
            <h4>reading</h4>
            <p class="text-secondary px-3">Sci-fi, design books, and the occasional fantasy novel. Currently: <em>Project Hail Mary</em>.</p>
          </div>
        </div>
        <!-- hobby 2 -->
        <div class="col-md-6 col-lg-4">
          <div class="card h-100 text-center">
            <i class="bi bi-guitar hobby-icon"></i>
            <h4>guitar</h4>
            <p class="text-secondary px-3">Strumming indie folk covers. I own a Fender acoustic named "Maple".</p>
          </div>
        </div>
        <!-- hobby 3 -->
        <div class="col-md-6 col-lg-4">
          <div class="card h-100 text-center">
            <i class="bi bi-pencil hobby-icon"></i>
            <h4>sketching</h4>
            <p class="text-secondary px-3">Quick UI doodles, portraits, or just relaxing with a pencil.</p>
          </div>
        </div>
        <!-- hobby 4 -->
        <div class="col-md-6 col-lg-4">
          <div class="card h-100 text-center">
            <i class="bi bi-bicycle hobby-icon"></i>
            <h4>cycling</h4>
            <p class="text-secondary px-3">Weekend 30km rides along the lake. Clears my head.</p>
          </div>
        </div>
        <!-- hobby 5 -->
        <div class="col-md-6 col-lg-4">
          <div class="card h-100 text-center">
            <i class="bi bi-cup-straw hobby-icon"></i>
            <h4>coffee brewing</h4>
            <p class="text-secondary px-3">Pour-over obsessed. I’m slowly learning latte art (emphasis on slowly).</p>
          </div>
        </div>
        <!-- hobby 6 -->
        <div class="col-md-6 col-lg-4">
          <div class="card h-100 text-center">
            <i class="bi bi-joystick hobby-icon"></i>
            <h4>gaming</h4>
            <p class="text-secondary px-3">Strategy & adventure. Current: <em>Zelda: Tears of the Kingdom</em>.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- callout / connect -->
  <div class="container my-4">
    <div class="p-5 rounded-5 text-center" style="background-color: #FFE5D9;">
      <i class="bi bi-chat-heart fs-1" style="color:#FF6D1F;"></i>
      <h3 class="mt-3">want to chat about any of these?</h3>
      <p class="mb-3">I’m always happy to recommend a book or share a cycling route.</p>
      <a href="#" class="btn btn-primary px-5"><i class="bi bi-envelope"></i> say hello</a>
    </div>
  </div>

  <!-- Footer – LOWER dark -->
  <footer class="text-center py-4 mt-4">
    <div class="container">
      <p class="mb-1">© 2025 Jess Marvin Carbonel – built with <i class="bi bi-heart-fill" style="color: #FF6D1F;"></i> and Bootstrap</p>
      <p class="small">
        <a href="#" class="text-decoration-none mx-2"><i class="bi bi-github"></i></a>
        <a href="#" class="text-decoration-none mx-2"><i class="bi bi-linkedin"></i></a>
        <a href="#" class="text-decoration-none mx-2"><i class="bi bi-envelope"></i></a>
      </p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>