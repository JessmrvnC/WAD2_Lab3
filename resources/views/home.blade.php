<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jess Marvin Carbonel · Home</title>
  <!-- Bootstrap 5 + Icons + Google Fonts -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #FFFFFF;
      color: #222222;
    }
    /* UPPER: navbar & hero use #FF6D1F palette */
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
    .hero {
      background: linear-gradient(145deg, #FFE5D9 0%, #FFD3B5 100%);
      color: #222222;
      padding: 5rem 0;
    }
    .btn-primary {
      background-color: #FF6D1F;
      border: none;
      color: white;
      font-weight: 600;
      padding: 0.75rem 2rem;
      transition: 0.2s;
    }
    .btn-primary:hover {
      background-color: #E85C0F;
      transform: scale(1.02);
    }
    .card {
      border: none;
      border-radius: 1.25rem;
      background: white;
      box-shadow: 0 8px 20px rgba(0,0,0,0.02);
      transition: 0.2s;
    }
    .card:hover {
      box-shadow: 0 12px 28px rgba(0,0,0,0.06);
      transform: translateY(-4px);
    }
    .badge {
      background-color: #FFE5D9 !important;
      color: #222222;
      font-weight: 500;
    }
    /* LOWER: footer uses #222222 */
    footer { 
    position: fixed;
    bottom: 0;
    left: 0;
    width: 100%;
    background: #111;
    color: white;
    text-align: center;
    padding: 15px 0;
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
      <a class="navbar-brand fw-bold" href="index.html">
        <i class="bi bi-code-square"></i> Jess Marvin Carbonel
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link active" href="/home">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/about">About</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/hobbies">Hobbies</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero – UPPER orange tint -->
  <section class="hero text-center">
    <div class="container">
      <h1 class="display-3 fw-bold">Hi, I'm Jess</h1>
      <p class="lead fs-3">crafting simple, joyful web experiences</p>
      <a href="/about" class="btn btn-primary btn-lg px-5 mt-4">
        <i class="bi bi-arrow-right-circle"></i> meet me
      </a>
    </div>
  </section>

  <!-- Brief intro -->
  <section class="py-5">
    <div class="container text-center">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <h2 class="fw-semibold">✨ developer & creative thinker</h2>
          <p class="lead text-secondary">I turn ideas into clean, responsive websites. This portfolio is a little corner where I share my work and what I love.</p>
          <div class="d-flex justify-content-center gap-4 mt-4">
            <span class="badge p-3"><i class="bi bi-filetype-html me-2"></i>HTML</span>
            <span class="badge p-3"><i class="bi bi-filetype-css me-2"></i>CSS</span>
            <span class="badge p-3"><i class="bi bi-bootstrap-fill me-2"></i>Bootstrap</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer – LOWER dark #222222 -->
  <footer class="text-center py-4">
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