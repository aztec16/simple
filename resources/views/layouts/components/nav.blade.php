<header class="container d-flex align-items-center justify-content-between py-3">
    <div class="d-flex">
      <a href="/feed" class="m-2 text-light text-decoration-none">
        <h1 class="mb-0"><b>simple</b></h1>
      </a>
    </div>
    <form method="GET" action="{{ route('profile.search') }}">
      @csrf
      <input name="name" id="name" placeholder="search"></input>
    </form>
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <nav class="d-flex align-items-center justify-content-end">
        <a href="#" class="m-2 text-light text-decoration-none" aria-label="Сообщения">Сообщения</a>
        <div class="m-2 dropdown">
          <button class="btn btn-outline-light text-light dropdown-toggle" type="button"
                  data-bs-toggle="dropdown" aria-expanded="false" aria-label="Меню пользователя">
            {{ Auth::user()->name }}
          </button>
          <ul class="dropdown-menu bg-dark">
            <li><a href="{{route('profile.show')}}" class="dropdown-item bg-dark text-light" href="#">Профиль</a></li>
            <li><a href="{{route('profile.edit')}}" class="dropdown-item bg-dark text-light" href="#">Настройки</a></li>
            <li><hr class="dropdown-divider bg-light"></li>
            <li><button type="submit" class="dropdown-item bg-dark text-light">Выйти</button></li>
          </ul>
        </div>
      </nav>
    </form>
</header>