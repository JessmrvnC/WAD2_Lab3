<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About · Jess Marvin Carbonel</title>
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
    .profile-img {
      border-radius: 50%;
      border: 5px solid #FF6D1F;
      max-width: 240px;
    }
    .skill-tag {
      background-color: #FFE5D9;
      border-radius: 50px;
      padding: 0.5rem 1.2rem;
      margin: 0.25rem;
      display: inline-block;
      font-weight: 500;
    }
    .section-title {
      position: relative;
      display: inline-block;
      margin-bottom: 1.5rem;
    }
    .section-title:after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 0;
      width: 60px;
      height: 4px;
      background: #FF6D1F;
      border-radius: 2px;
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
      <a class="navbar-brand fw-bold" href="index.html"><i class="bi bi-code-square"></i> Jess Marvin Carbonel</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="/home">Home</a></li>
          <li class="nav-item"><a class="nav-link active" href="/about">About</a></li>
          <li class="nav-item"><a class="nav-link" href="/hobbies">Hobbies</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Main content -->
  <section class="py-5">
    <div class="container">
      <div class="row align-items-center g-5">
        <!-- Profile image -->
        <div class="col-md-5 text-center">
          <img src="{{asset('images/jess.jpg')}}" alt="Jess portrait" class="profile-img img-fluid">
        </div>
        <!-- Intro text -->
        <div class="col-md-7">
          <h1 class="display-5 fw-bold">I'm Jess, nice to meet you 👋</h1>
          <p class="lead text-secondary">I started as a graphic designer, then fell into web development. Now I spend my days chasing that small, satisfying moment when a layout just works — clean in the code, and effortless to use.</p>
          <p>My approach: keep it accessible, make it responsive, and never forget the human using it.</p>
          <a href="hobbies.html" class="btn btn-primary mt-3"><i class="bi bi-emoji-smile"></i> see what I do for fun</a>
        </div>
      </div>

      <!-- Skills & background -->
      <div class="row mt-5 pt-4">
        <div class="col-12">
          <h3 class="section-title">⚙️ things I work with</h3>
        </div>
        <div class="col-md-6">
          <div class="bg-white p-4 rounded-4 shadow-sm">
            <h5><i class="bi bi-braces" style="color:#FF6D1F;"></i> development</h5>
            <div class="mt-3">
              <span class="skill-tag">HTML</span>
              <span class="skill-tag">CSS</span>
              <span class="skill-tag">Bootstrap</span>
              <span class="skill-tag">JavaScript (basics)</span>
              <span class="skill-tag">responsive design</span>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="bg-white p-4 rounded-4 shadow-sm">
            <h5><i class="bi bi-palette" style="color:#FF6D1F;"></i> design tools</h5>
            <div class="mt-3">
              <span class="skill-tag">Canva</span>
              <span class="skill-tag">Sketch</span>
              <span class="skill-tag">Illustrator</span>
              <span class="skill-tag">wireframing</span>
            </div>
          </div>
        </div>
      </div>

      <!-- short fun fact -->
      <div class="bg-light p-4 rounded-4 mt-5 text-center" style="background-color: #FFE5D9 !important;">
        <i class="bi bi-chat-quote fs-1" style="color:#FF6D1F;"></i>
        <p class="fs-5 fst-italic mt-2">"Jess doesn’t just build interfaces; he crafts experiences people actually enjoy."
— Jamie Lin, UX Director</p>
      </div>
    </div>
  </section>

  <!-- Footer – LOWER dark -->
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