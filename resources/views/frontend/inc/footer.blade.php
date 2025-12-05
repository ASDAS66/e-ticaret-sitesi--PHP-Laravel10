<footer class="site-footer border-top">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 mb-5 mb-lg-6">
          <div class="row">
            <div class="col-md-12">
              <h3 class="footer-heading mb-4">Menü</h3>
            </div>
            <div class="col-md-6 col-lg-4">
              <ul class="list-unstyled">
                <li><a  href="{{route('anasayfa')}}">Ana Sayfa</a></li>
                <li>
                    <a href="{{route("Hakkimizda")}}">Hakkımızda</a>
                </li>
                <li><a href="{{route("urunler")}}">Urunler</a></li>
                <li><a href="{{route('iletisim')}}">İletişim</a></li>
              </ul>
            </div>
          </div>
        </div>
        <div class="block-5 mb-5">
            <h3 class="footer-heading mb-4">İletişim</h3>
            <ul class="list-unstyled">
                <li class="address">{{ $settings['adres'] ?? 'Adres bilgisi mevcut değil' }}</li>
                <li class="phone">
                    <a href="tel:{{ str_replace(' ', '', $settings['phone'] ?? '') }}">
                        {{ $settings['phone'] ?? 'Telefon bilgisi mevcut değil' }}
                    </a>
                </li>
                <li class="email">{{ $settings['mail'] ?? 'Email bilgisi mevcut değil' }}</li>
            </ul>
        </div>


        </div>
      </div>
    </div>
  </footer>
