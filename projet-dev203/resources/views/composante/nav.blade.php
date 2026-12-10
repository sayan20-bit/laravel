<nav class="navbar navbar-expand-sm bg-dark navbar-dark">
    <div class="container-fluid">
        <ul class="navbar-nav">

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('home') ? ' active bg-success' : '' }}"
                    href="{{ route('home') }}">home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link{{ request()->routeIs('about') ? ' active bg-success' : '' }}"
                    href="{{ route('about') }}">about</a>
            </li>
                        <li class="nav-item">
                <a class="nav-link{{ request()->routeIs('products') ? ' active bg-success' : '' }}"
                    href="{{ route('products') }}">products</a>
            </li>
                                    <li class="nav-item">
                <a class="nav-link{{ request()->routeIs('list') ? ' active bg-success' : '' }}"
                    href="{{ route('list') }}">list USER</a>
            </li>

        </ul>
    </div>
</nav>
