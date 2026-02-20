<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<nav class="navbar navbar-expand-lg navbar-light position-relative py-2 shadow-sm bg-white">
  <div class="container-fluid">
    
    <!-- Brand -->
    <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
        <img src="https://capstone.propsure.rocks/assets/direct_assets/images/capstone_dark.png" height="50" width="100" alt="Logo">
    </a>

    <!-- Toggler for mobile -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
      aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarContent">
      
      <!-- Centered Search -->
      <form class="d-flex position-absolute start-50 translate-middle-x" style="width: 400px;">
        <input class="form-control rounded-pill me-2 shadow-sm border-0" type="search" placeholder="Search..."
          aria-label="Search">
      </form>

      <!-- Right Buttons -->
      <div class="d-flex ms-auto gap-2 align-items-center">               

        @auth

            <!-- ✅ Chat Button -->
            <a href="{{ route('chat.index') }}" class="btn chat-btn position-relative">
                <i class="bi bi-chat-dots-fill"></i> Chat
            </a>

            <!-- User Name -->
            <button class="btn profile-btn">
                {{ Auth::user()->name }}  
            </button>

            <!-- Logout -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf 
                <button type="submit" class="btn logout-btn">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>

        @else
            <a href="{{ route('login') }}" class="btn profile-btn">Login</a>
            <a href="{{ route('register') }}" class="btn logout-btn">Register</a>
        @endauth

      </div>
    </div>
  </div>
</nav>

<style>
.profile-btn, 
.logout-btn,
.chat-btn {      
    background-color: #69B5F3;
    color: #fff; 
    border: none;
    font-weight: 600;
    padding: 0.5rem 1.5rem;
    border-radius: 50px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.profile-btn:hover,
.logout-btn:hover,
.chat-btn:hover {
    background-color: #57a0d9;
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(0,0,0,0.15);
    opacity: 0.95;
}
</style>
