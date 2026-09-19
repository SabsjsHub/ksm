<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>KSM 2025</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Amita&display=swap" rel="stylesheet">


  <style>
   body {
  font-family: 'Amita', cursive ;
  background-color: #FFFBF0;
  margin: 0;
  padding-top: 0;
}

.navbar-border-wrapper {
  border-top: 6px double #C28E3E;
  border-bottom: 6px double #C28E3E;
  box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.navbar {
  padding: 0 !important;
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  color: black;
  text-shadow: 1px 1px 2px #791d1dff;
}

.brand-logo {
  max-height: 70px; 
  height: auto;
}


.brand-text {
  font-weight: 600;
  color: rgba(174, 34, 32, 0.85);
  text-shadow: 1px 1px 2px #000;
  display: flex;
  flex-direction: column;
  line-height: 1.2;
text-align: center;
}

.brand-line-1 {
  font-size: 34px;
}

.brand-line-2 {
  font-size: 30px;
  display: block;
  margin-top: 5px;
}

.navbar-nav .nav-link {
  font-size: 16px;
  font-weight: 600;
  background-color: #4a3f2d;
  color: #fff !important;
  border-color: #3e2f1c;
  transition: 0.3s ease-in-out;
  text-align: center;
  padding: 8px 16px;
  min-width: 130px; 
  border-radius: 10px !important; 
  display: inline-block;
}


.navbar-nav .nav-link:hover {
  background-color: #2f2415 !important;
  color: #fff !important;
  transform: translateY(-1px);
}

/* ✅ Special Registration Button Styling */
.navbar-nav .nav-link-register {
  background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%) !important;
  color: #fff !important;
  font-weight: 700 !important;
  box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
  animation: pulse-glow 2s ease-in-out infinite;
  border: 2px solid rgba(255, 255, 255, 0.3) !important;
}

.navbar-nav .nav-link-register:hover {
  background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%) !important;
  transform: translateY(-2px) !important;
  box-shadow: 0 6px 20px rgba(59, 130, 246, 0.6) !important;
}

@keyframes pulse-glow {
  0%, 100% {
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
  }
  50% {
    box-shadow: 0 4px 20px rgba(59, 130, 246, 0.7);
  }
}

/* ✅ MOBILE VIEW (up to 767px) */
@media (max-width: 767px) {
  .brand-logo {
    max-height: 70px;
  }

  .brand-text {
    font-size: 18px;
  }

  .brand-line-1 {
    font-size: 23px;
  }

  .brand-line-2 {
    font-size: 21px;
  }

  .navbar-nav {
    text-align: center;
  }

  .navbar-nav .nav-link {
    margin: 5px 0;
    border-radius: 50rem !important; /* pill shape in mobile */
    padding: 8px 16px;
  }

  .top-header-wrapper {
    flex-direction: row;
    align-items: center;
    justify-content: space-between;
  }

  .logo-and-title {
    display: flex;
    align-items: center;
    gap: 10px;
  }
}

/* ✅ DESKTOP VIEW (768px and above) */
@media (min-width: 768px) {
  .brand-text {
    flex-direction: row;
    gap: 8px;
    align-items: center;
    justify-content: center;
  }

  .brand-line {
    display: inline;
  }

  .brand-line-2 {
    display: inline;
    margin-top: 0;
  }

  .navbar-nav .nav-link {
    min-width: 120px;
    padding: 8px 16px;
    border-radius: 8px !important; /* rectangular buttons */
  }
}

.poster-section {
  padding: 30px;
  text-align: center;
}

.poster-section img {
  max-width: 100%;
  height: auto;
  border-radius: 10px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}

  </style>
</head>
<body>

<!-- Header with Border -->
<div class="navbar-border-wrapper fixed-top">
  <nav class="navbar navbar-expand-lg" style="background-image: url({{ asset('images/header01.png') }});">
    <div class="container-fluid px-3">
     <div class="d-flex flex-wrap align-items-center justify-content-between w-100 top-header-wrapper">

  <!-- 🔹 Logo (left aligned) -->
  <div class="logo-wrapper">
    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="img-fluid brand-logo">
  </div>

  <!-- 🔹 Centered Heading -->
  <div class="flex-grow-1 text-center">
  <div class="brand-text mx-auto" style="font-family: 'Amita', cursive;">
   
      
       <span class="brand-line brand-line-1">कार्यसमिति बैठक -</span>
            <span class="brand-line brand-line-2">सत्र 2025-2027</span>
  </div>
</div>

   

  <!-- 🔹 Navbar toggler (right for mobile) -->
  <button class="navbar-toggler" type="button"
    data-bs-toggle="collapse"
    data-bs-target="#navbarNav"
    aria-controls="navbarNav"
    aria-expanded="false"
    aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

</div>


      <!-- Navigation Links -->
      <div class="collapse navbar-collapse justify-content-end mt-2 mt-lg-0" id="navbarNav">
        <ul class="navbar-nav ms-auto d-flex gap-2">
          <li class="nav-item">
            <a class="nav-link" href="{{ route('home') }}">🏠 Home</a>
          </li>
           <li class="nav-item">
            <a class="nav-link" href="{{ route('form') }}">📝 Form</a>
          </li>
                 
          <li class="nav-item">
            <a class="nav-link " href="{{ route('feedback.form') }}">📝 Feedback</a>
          </li>
      
        </ul>
      </div>
    </div>
  </nav>
</div>

<!-- Poster Section (Optional) -->
<style>
  .poster-section:empty {
    display: none !important;
    padding: 0 !important;
    margin: 0 !important;
  }
</style>
<div class="poster-section"></div>

<!-- Bootstrap JS -->

<!-- Auto-close navbar + dynamic body padding -->
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
    const navbarCollapse = document.querySelector('#navbarNav');
    const navbarWrapper = document.querySelector('.navbar-border-wrapper');

    // Set dynamic padding for fixed header
    if (navbarWrapper) {
      const navbarHeight = navbarWrapper.offsetHeight;
      document.body.style.paddingTop = navbarHeight + 'px';
    }

    // ✅ Close menu on nav-link click (mobile only)
    navLinks.forEach(link => {
      link.addEventListener('click', () => {
        const bsCollapse = bootstrap.Collapse.getInstance(navbarCollapse);
        if (bsCollapse) {
          bsCollapse.hide();
        }
      });
    });
  });
</script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>
