<nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom border-2">
  <div class="container">
    <a class="navbar-brand fw-bolder" href="/blogs">MyBlog</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto gap-lg-2 align-items-lg-center">
            <li class="nav-item">
              <a class="nav-link {{ request()->is('users*') ? 'active fw-bolder text-primary-emphasis' : '' }}"
                @if(request()->is('users*')) aria-current="page" @endif href="/users">Users</a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ request()->is('blogs') || (request()->is('blogs/*') && ! request()->is('blogs/create')) ? 'active fw-bolder text-primary-emphasis' : '' }}"
                @if(request()->is('blogs') || (request()->is('blogs/*') && ! request()->is('blogs/create'))) aria-current="page" @endif href="/blogs">Blogs</a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ request()->is('blogs/create') ? 'active fw-bolder text-primary-emphasis' : '' }}"
                @if(request()->is('blogs/create')) aria-current="page" @endif href="/blogs/create">New Blog</a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ request()->is('trash*') ? 'active fw-bolder text-primary-emphasis' : '' }}"
                @if(request()->is('trash*')) aria-current="page" @endif href="/trash">Trash</a>
            </li>
        </ul>
    </div>
  </div>
</nav>
