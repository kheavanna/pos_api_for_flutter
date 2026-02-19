<div class="container-fluid">
    <!--begin::Start Navbar Links-->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
          <i class="bi bi-list"></i>
        </a>
      </li>
    </ul>
    <ul class="navbar-nav ms-auto">
      <li class="nav-item dropdown">
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
          <a href="#" class="dropdown-item">
            <div class="d-flex">
              <div class="flex-shrink-0">
                <img
                  src="{{ asset('assets/img/user1-128x128.jpg') }}"
                  alt="User Avatar"
                  class="img-size-50 rounded-circle me-3"
                />
              </div>
            </div>
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <div class="d-flex">
              <div class="flex-shrink-0">
                <img
                  src="{{ asset('assets/img/user8-128x128.jpg') }}"
                  alt="User Avatar"
                  class="img-size-50 rounded-circle me-3"
                />
              </div>
              <div class="flex-grow-1">
                <h3 class="dropdown-item-title">
                  John Pierce
                  <span class="float-end fs-7 text-secondary">
                    <i class="bi bi-star-fill"></i>
                  </span>
                </h3>
                <p class="fs-7">I got your message bro</p>
                <p class="fs-7 text-secondary">
                  <i class="bi bi-clock-fill me-1"></i> 4 Hours Ago
                </p>
              </div>
            </div>
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <div class="d-flex">
              <div class="flex-shrink-0">
                <img
                  src="{{ asset('assets/img/user3-128x128.jpg') }}"
                  alt="User Avatar"
                  class="img-size-50 rounded-circle me-3"
                />
              </div>
              <div class="flex-grow-1">
                <h3 class="dropdown-item-title">
                  Nora Silvester
                  <span class="float-end fs-7 text-warning">
                    <i class="bi bi-star-fill"></i>
                  </span>
                </h3>
                <p class="fs-7">The subject goes here</p>
                <p class="fs-7 text-secondary">
                  <i class="bi bi-clock-fill me-1"></i> 4 Hours Ago
                </p>
              </div>
            </div>
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item dropdown-footer">See All Messages</a>
        </div>
      </li>
      <li class="nav-item">
            <a href="{{ route('pos.index') }}" class="nav-link {{ request()->routeIs('pos.index') ? 'active' : '' }}">
                <button style="background-color: #0fe719; color: white; border-radius: 50%; height:40px; margin-top: -25px;">POS</button>
            </a>
        </li>
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="languageDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <img style="width: 20px; height: 20px; margin-right: 5px;"
                     src="{{ app()->getLocale() === 'km' ? asset('imaga/khmer.jpg') : asset('imaga/english.jpg') }}"
                     alt="Language">
                <span>{{ __('Language') }} ({{ strtoupper(app()->getLocale()) }})</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="languageDropdown">
                <li>
                    <a class="dropdown-item d-flex align-items-center" href="{{ route('language.switch', 'km') }}">
                        <img style="width: 20px; height: 20px; margin-right: 5px;" src="{{ asset('imaga/khmer.jpg') }}" alt="">
                        {{ __('Khmer') }}
                    </a>
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center" href="{{ route('language.switch', 'en') }}">
                        <img style="width: 20px; height: 20px; margin-right: 5px;" src="{{ asset('imaga/english.jpg') }}" alt="">
                        {{ __('English') }}
                    </a>
                </li>
            </ul>
        </li>

      <li class="nav-item">
        <a class="nav-link" href="#" data-lte-toggle="fullscreen">
          <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
          <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none"></i>
        </a>
      </li>
      <li class="nav-item dropdown user-menu">
        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
          <img
            src="{{ asset('assets/img/male.png') }}"
            class="user-image rounded-circle shadow"
            alt="User Image"
          />
          <span class="d-none d-md-inline">{{ Auth::user()->name }}</span>
        </a>
        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
          <li class="user-header " style="background-color: black">
            <img
              src="{{ asset('assets/img/male.png') }}"
              class="rounded-circle shadow"
              alt="User Image"
            />
            <p style="color: white">
                {{ Auth::user()->name }}
            </p>
          </li>
          <li class="user-body">
          </li>
          <li class="user-footer" >
            <a href="#" class="btn btn-default btn-flat">Profile</a>
            <a href="{{ route('logout') }}" class="btn btn-default btn-flat float-end">Logout</a>
          </li>
        </ul>
      </li>
    </ul>
  </div>
