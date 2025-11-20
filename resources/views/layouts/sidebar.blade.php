<div id="sidebar" class="p-3">
    @foreach(getSidebarMenus() as $index => $main_menu)

        {{-- Main Menu --}}
        <a class="d-flex justify-content-between align-items-center text-dark text-decoration-none mb-2"
           data-bs-toggle="collapse"
           href="#submenu{{$index}}" 
           role="button"
           aria-expanded="{{ request()->routeIs('projects.*') ? 'true' : 'false' }}"
           aria-controls="submenu{{$index}}">
            <span>
                <i class="bi {{$main_menu['icon']}} me-2"></i>
                {{$main_menu['title']}}
            </span>
            <i class="bi bi-chevron-down"></i>
        </a> 

        {{-- Submenu --}}
        <div class="collapse {{ request()->routeIs('projects.*') ? 'show' : '' }}" id="submenu{{$index}}">
            <ul class="list-unstyled ms-4">

                @foreach($main_menu['submenus'] as $sub_menu)

                    @php
                        // Check if this submenu is active based on route name
                        $isActive =
                            (request()->routeIs('projects.create') && $sub_menu['title'] === 'Add Project') ||
                            (request()->routeIs('projects.index') && $sub_menu['title'] === 'Project List');
                    @endphp

                    <li class="mb-1">
                        <a href="{{ route($sub_menu['route']) }}"
                             class="d-block p-1 text-decoration-none rounded
                             {{ $isActive ? 'fw-bold text-primary bg-light' : 'text-dark' }}">
                            {{ $sub_menu['title'] }}
                        </a>
                    </li>

                @endforeach

            </ul>
        </div>

    @endforeach
</div>
