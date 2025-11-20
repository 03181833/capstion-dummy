 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

 <nav class="navbar navbar-expand-lg navbar-light position-relative py-2">
  <div class="container-fluid">
    <!-- Brand -->
    <a class="navbar-brand fw-bold" href="/dashboard"><img src="https://capstone.propsure.rocks/assets/direct_assets/images/capstone_dark.png" height="50" width="100"></a>

    <!-- Toggler for mobile -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
      aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarContent">
      <!-- Left Links -->
      {{-- <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Link</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown"
            aria-expanded="false">
            Dropdown
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="#">Action</a></li>
            <li><a class="dropdown-item" href="#">Another action</a></li>
            <li>
              <hr class="dropdown-divider">
            </li>
            <li><a class="dropdown-item" href="#">Something else here</a></li>
          </ul>
        </li>
      </ul> --}}

    
      <form class="d-flex position-absolute start-50 translate-middle-x" style="width: 400px;">
        <input class="form-control rounded-pill me-2 shadow-sm border-0" type="search" placeholder="Search..."
          aria-label="Search">
      </form>


      <div class="d-flex ms-auto gap-2">
    <button class="btn profile-btn">Profile</button>
    <button class="btn logout-btn">
        <i class="bi bi-box-arrow-right"></i>
    </button>
</div>

    </div>
  </div>
</nav>

<!-- Custom Styles -->
<style>
  .profile-btn,
.logout-btn {
    background-color: #69B5F3;
    color: #fff;
    border: none;
}
  .profile-btn:hover,
.logout-btn:hover {
    background-color: #57a0d9;
}

.logout-btn {
    background: linear-gradient(135deg, #69B5F3, #4aa0e0); /* Gradient with your color */
    color: white;
    font-weight: 600;
    padding: 0.5rem 1.5rem;
    border-radius: 50px;
    border: none;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.logout-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(0,0,0,0.15);
    opacity: 0.95;
}

  }
</style>
