<div id="contact" class="border-top-light">
  <footer class="footer -type-1 bg-dark-1">
    <div class="container">
      <div class="footer__top">
        <div class="row y-gap-48 justify-content-between">
          @if(@isset($contact->logo_light))
          <div class="col-lg-auto col-sm-12">
            <a href="#main" class="footer__logo text-white">
              <img src="{{image_url($contact->logo_light)}}" />
            </a>
          </div>
          @endif
          @if(@isset($contact->about))
          <div class="col-lg-3 col-sm-4">
            <h4 class="text-xl fw-500 text-white">About</h4>
            <div
              class="footer__content text-base text-light mt-16 sm:mt-12">
              <p>
                {{ $contact->about }}
              </p>
            </div>
          </div>
          @endif
          <div class="col-lg-auto col-sm-4">
            <h4 class="text-xl fw-500 text-white">Links</h4>

            <div
              class="footer__content text-base text-light mt-16 sm:mt-12">
              <div>
                <a data-barba href="#main" class="button -underline">Home</a>
              </div>
              <div>
                <a
                  data-barba
                  href="#services"
                  class="button -underline mt-4">Services</a>
              </div>
              <div>
                <a
                  data-barba
                  href="#pricing"
                  class="button -underline mt-4">Pricing</a>
              </div>
              <div>
                <a
                  data-barba
                  href="#contact"
                  class="button -underline mt-4">Contact</a>
              </div>
            </div>
          </div>

          <div class="col-lg-3 col-sm-6">
            <h4 class="text-xl fw-500 text-white">Contact</h4>

            <div
              class="footer__content text-base text-light mt-16 sm:mt-12">
              @if(@isset($contact->address))
              <p>
               {{ $contact->address }}
              </p>
              @endif
              @if(@isset($contact->email))
              <p class="mt-8">
                <a href="mailto:{{$contact->email}}">{{$contact->email}}</a>
              </p>
              @endif
            </div>
          </div>
        </div>
      </div>
      @if(@isset($contact->rights))
      <div class="footer__bottom -light">
        <div class="row">
          <div class="col">
            <div class="footer__copyright">
              <p class="text-light">
                {{ $contact->rights }}
              </p>
            </div>
          </div>
        </div>
      </div>
      @endif
    </div>
  </footer>
</div>