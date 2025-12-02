<div id="sidebar" class="p-3">
    @foreach(getSidebarMenus() as $index => $main_menu)

        {{-- Main Menu --}}
        @php
            // Check if any submenu in this main menu is active
            $isMainActive = false;
            foreach ($main_menu['submenus'] as $sub_menu) {
                if (Route::has($sub_menu['route']) && request()->routeIs(str_replace('.', '*', $sub_menu['route']))) {
                    $isMainActive = true;
                    break;
                }
            }
        @endphp

        <a class="d-flex justify-content-between align-items-center text-dark text-decoration-none mb-2"
           data-bs-toggle="collapse"
           href="#submenu{{$index}}" 
           role="button"
           aria-expanded="{{ $isMainActive ? 'true' : 'false' }}"
           aria-controls="submenu{{$index}}">
            <span>
                <i class="bi {{$main_menu['icon']}} me-2"></i>
                {{$main_menu['title']}}
            </span>
            <i class="bi bi-chevron-down"></i>
        </a> 

        {{-- Submenu --}}
        <div class="collapse {{ $isMainActive ? 'show' : '' }}" id="submenu{{$index}}">
            <ul class="list-unstyled ms-4">

                @foreach($main_menu['submenus'] as $sub_menu)

                    @if(Route::has($sub_menu['route']))
                        @php
                            $isActive = request()->routeIs(str_replace('.', '*', $sub_menu['route']));
                        @endphp

                        <li class="mb-1">
                            <a href="{{ route($sub_menu['route']) }}"
                               class="d-block p-1 text-decoration-none rounded
                               {{ $isActive ? 'fw-bold text-primary bg-light' : 'text-dark' }}">
                                {{ $sub_menu['title'] }}
                            </a>
                        </li>
                    @endif

                @endforeach

            </ul>
        </div>

    @endforeach
</div>
