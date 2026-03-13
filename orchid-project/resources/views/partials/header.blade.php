<header class="header -dark -sticky-dark js-header-dark js-header">
  <div class="header__bar">
    <div class="header__logo js-header-logo">
      @if(@isset($contact->logo_light))
      <a data-barba href="home-1.html">
        <img
          class="header__logo__light js-lazy"
          src="#"
          data-src="{{image_url($contact->logo_light)}}"
          alt="Logo" />
      </a>
      @endif
      @if(@isset($contact->logo_dark))
      <a data-barba href="home-1.html">
        <img
          class="header__logo__dark js-lazy"
          src="#"
          data-src="{{image_url($contact->logo_dark)}}"
          alt="Logo" />
      </a>
      @endif
    </div>

    <div class="header__menu js-header-menu">
      <button type="button" class="nav-button-open js-nav-open">
        <i class="icon" data-feather="menu"></i>
        <span></span>
        <span></span>
      </button>
    </div>
  </div>

  <nav class="nav js-nav">
    <div class="nav__inner js-nav-inner">
      <div class="nav__bg js-nav-bg"></div>

      <div class="nav__container">
        <div class="nav__header">
          <button type="button" class="nav-button-back js-nav-back">
            <i class="icon" data-feather="arrow-left-circle"></i>
          </button>

          <button
            type="button"
            class="nav-btn-close js-nav-close pointer-events-none">
            <i class="icon" data-feather="x"></i>
          </button>
        </div>

        <div class="nav__content">
          <div class="nav__content__left">
            <div class="navList__wrap">
              <ul class="navList js-navList">
                <li>
                  <a data-barba href="#main"> Home </a>
                </li>
                <li>
                  <a data-barba href="#services"> Services </a>
                </li>
                <li>
                  <a data-barba href="#pricing"> Pricing </a>
                </li>
                <li>
                  <a data-barba href="#contact"> Contact </a>
                </li>
              </ul>
            </div>
          </div>

          <div class="nav__content__right">
            <div class="nav__info">
              @if(@isset($contact->address))
              <div class="nav__info__item js-navInfo-item">
                <h5 class="text-sm tracking-none fw-500">Address</h5>

                <div
                  class="nav__info__content text-lg text-white mt-16">
                  <p>
                    {{ $contact->address }}
                  </p>
                </div>
              </div>
              @endif
              @if(@isset($contact->email))
              <div class="nav__info__item js-navInfo-item">
                <h5 class="text-sm tracking-none fw-500">Contact Us</h5>

                <div
                  class="nav__info__content text-lg text-white mt-16">
                  <a href="mailto:{{$contact->email}}">{{$contact->email}}</a>
                </div>
              </div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </nav>
</header>