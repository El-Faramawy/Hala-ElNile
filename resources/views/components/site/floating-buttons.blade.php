<!-- ==========================================================================
     Floating Quick CTA Menu (Left WhatsApp + Right Side Above Back-To-Top)
     ========================================================================== -->
@php
  $settings = $settings ?? setting();
  $egyptWa = !empty($settings?->whatsapp) ? ltrim(preg_replace('/[^0-9]/', '', $settings->whatsapp), '0') : '';
  $egyptPhone = !empty($settings?->phone) ? preg_replace('/\s+/', '', $settings->phone) : '';
  $egyptEmail = $settings?->email ?? '';

  $italyWa = !empty($settings?->italy_whatsapp) ? ltrim(preg_replace('/[^0-9]/', '', $settings->italy_whatsapp), '0') : '';
  $italyPhone = !empty($settings?->italy_phone) ? preg_replace('/\s+/', '', $settings->italy_phone) : '';
  $italyEmail = $settings?->italy_email ?? '';

  $hasAnyContact = $egyptWa || $egyptPhone || $egyptEmail || $italyWa || $italyPhone || $italyEmail;
@endphp

@if($hasAnyContact)
  <!-- Left Floating WhatsApp CTA -->
  <div class="quick-cta-wrapper" id="quickCtaWrapper">
    <div class="quick-cta-menu shadow-lg" id="quickCtaMenu" aria-hidden="true">
      @if($egyptWa || $egyptPhone || $egyptEmail)
        <div class="quick-cta-section">
          <div class="quick-cta-title">
            <i class="fa-solid fa-location-dot text-primary me-1"></i> فرع مصر (المقر الرئيسي)
          </div>
          @if($egyptWa)
            <a href="https://wa.me/{{ $egyptWa }}?text=السلام%20عليكم،%20أرغب%20في%20معرفة%20تفاصيل%20عقود%20العمل%20المتاحة%20بإيطاليا%20لدى%20شركة%20هلا%20النيل" target="_blank" rel="noopener noreferrer" class="quick-cta-item quick-cta-wa">
              <i class="fa-brands fa-whatsapp"></i>
              <span>واتساب مصر</span>
            </a>
          @endif
          @if($egyptPhone)
            <a href="tel:{{ $egyptPhone }}" class="quick-cta-item quick-cta-phone">
              <i class="fa-solid fa-phone"></i>
              <span class="dir-ltr">{{ $settings->phone }}</span>
            </a>
          @endif
          @if($egyptEmail)
            <a href="mailto:{{ $egyptEmail }}" class="quick-cta-item quick-cta-email">
              <i class="fa-solid fa-envelope"></i>
              <span class="dir-ltr">{{ $egyptEmail }}</span>
            </a>
          @endif
        </div>
      @endif

      @if($italyWa || $italyPhone || $italyEmail)
        <div class="quick-cta-section border-top pt-2 mt-2">
          <div class="quick-cta-title text-success">
            <i class="fa-solid fa-earth-europe me-1"></i> فرع إيطاليا
          </div>
          @if($italyWa)
            <a href="https://wa.me/{{ $italyWa }}?text=السلام%20عليكم،%20أود%20التواصل%20مع%20فرع%20إيطاليا%20بخصوص%20عقود%20العمل" target="_blank" rel="noopener noreferrer" class="quick-cta-item quick-cta-wa">
              <i class="fa-brands fa-whatsapp"></i>
              <span>واتساب إيطاليا</span>
            </a>
          @endif
          @if($italyPhone)
            <a href="tel:{{ $italyPhone }}" class="quick-cta-item quick-cta-phone">
              <i class="fa-solid fa-phone"></i>
              <span class="dir-ltr">{{ $settings->italy_phone }}</span>
            </a>
          @endif
          @if($italyEmail)
            <a href="mailto:{{ $italyEmail }}" class="quick-cta-item quick-cta-email">
              <i class="fa-solid fa-envelope"></i>
              <span class="dir-ltr">{{ $italyEmail }}</span>
            </a>
          @endif
        </div>
      @endif
    </div>

    <button type="button" class="floating-whatsapp shadow-lg border-0" id="quickCtaToggle" title="تواصل سريع (مصر / إيطاليا)" aria-label="قائمة التواصل السريع">
      <i class="fa-brands fa-whatsapp"></i>
      <span class="floating-whatsapp-badge">2</span>
    </button>
  </div>

  <!-- Right Side Quick CTA (Above Back-To-Top Button) -->
  <div class="side-cta-wrapper" id="sideCtaWrapper">
    <div class="quick-cta-menu side-cta-menu shadow-lg" id="sideQuickCtaMenu" aria-hidden="true">
      @if($egyptWa || $egyptPhone || $egyptEmail)
        <div class="quick-cta-section">
          <div class="quick-cta-title">
            <i class="fa-solid fa-location-dot text-primary me-1"></i> فرع مصر (المقر الرئيسي)
          </div>
          @if($egyptWa)
            <a href="https://wa.me/{{ $egyptWa }}?text=السلام%20عليكم،%20أرغب%20في%20معرفة%20تفاصيل%20عقود%20العمل%20المتاحة%20بإيطاليا%20لدى%20شركة%20هلا%20النيل" target="_blank" rel="noopener noreferrer" class="quick-cta-item quick-cta-wa">
              <i class="fa-brands fa-whatsapp"></i>
              <span>واتساب مصر</span>
            </a>
          @endif
          @if($egyptPhone)
            <a href="tel:{{ $egyptPhone }}" class="quick-cta-item quick-cta-phone">
              <i class="fa-solid fa-phone"></i>
              <span class="dir-ltr">{{ $settings->phone }}</span>
            </a>
          @endif
          @if($egyptEmail)
            <a href="mailto:{{ $egyptEmail }}" class="quick-cta-item quick-cta-email">
              <i class="fa-solid fa-envelope"></i>
              <span class="dir-ltr">{{ $egyptEmail }}</span>
            </a>
          @endif
        </div>
      @endif

      @if($italyWa || $italyPhone || $italyEmail)
        <div class="quick-cta-section border-top pt-2 mt-2">
          <div class="quick-cta-title text-success">
            <i class="fa-solid fa-earth-europe me-1"></i> فرع إيطاليا
          </div>
          @if($italyWa)
            <a href="https://wa.me/{{ $italyWa }}?text=السلام%20عليكم،%20أود%20التواصل%20مع%20فرع%20إيطاليا%20بخصوص%20عقود%20العمل" target="_blank" rel="noopener noreferrer" class="quick-cta-item quick-cta-wa">
              <i class="fa-brands fa-whatsapp"></i>
              <span>واتساب إيطاليا</span>
            </a>
          @endif
          @if($italyPhone)
            <a href="tel:{{ $italyPhone }}" class="quick-cta-item quick-cta-phone">
              <i class="fa-solid fa-phone"></i>
              <span class="dir-ltr">{{ $settings->italy_phone }}</span>
            </a>
          @endif
          @if($italyEmail)
            <a href="mailto:{{ $italyEmail }}" class="quick-cta-item quick-cta-email">
              <i class="fa-solid fa-envelope"></i>
              <span class="dir-ltr">{{ $italyEmail }}</span>
            </a>
          @endif
        </div>
      @endif
    </div>

    <button type="button" class="side-cta-btn shadow-lg border-0" id="sideQuickCtaToggle" title="تفاصيل التواصل السريع" aria-label="تفاصيل التواصل السريع">
      <i class="fa-solid fa-headset"></i>
    </button>
  </div>

  <style>
    .quick-cta-wrapper {
      position: fixed;
      bottom: 24px;
      left: 24px;
      z-index: 1050;
    }
    .quick-cta-wrapper .floating-whatsapp {
      position: relative;
      bottom: auto;
      left: auto;
      right: auto;
    }
    .side-cta-wrapper {
      position: fixed;
      bottom: 88px;
      right: 28px;
      z-index: 1050;
    }
    .side-cta-btn {
      width: 48px;
      height: 48px;
      border-radius: 50%;
      background: linear-gradient(145deg, #0b223d 0%, #163b66 100%);
      color: #ffffff;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      cursor: pointer;
      transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .side-cta-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 12px 24px rgba(11, 34, 61, 0.35);
    }
    .quick-cta-menu {
      position: absolute;
      bottom: 70px;
      left: 0;
      width: 270px;
      background: #ffffff;
      border-radius: 14px;
      padding: 12px;
      border: 1px solid rgba(11, 34, 61, 0.12);
      display: none;
      text-align: right;
    }
    .side-cta-menu {
      left: auto;
      right: 0;
      bottom: 60px;
    }
    .quick-cta-menu.is-open {
      display: block;
      animation: quickCtaFadeIn 0.2s ease;
    }
    .quick-cta-title {
      font-size: 12px;
      font-weight: 800;
      color: #0b223d;
      margin-bottom: 6px;
    }
    .quick-cta-item {
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 7px 10px;
      border-radius: 8px;
      font-size: 12.5px;
      font-weight: 600;
      text-decoration: none;
      color: #1f2937;
      transition: background 0.15s ease;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }
    .quick-cta-item:hover {
      background: #f3f4f6;
      color: #0b223d;
    }
    .quick-cta-wa i { color: #16a34a; font-size: 15px; }
    .quick-cta-phone i { color: #0284c7; font-size: 13px; }
    .quick-cta-email i { color: #dc2626; font-size: 13px; }
    @media (max-width: 767.98px) {
      .side-cta-wrapper {
        bottom: 74px;
        right: 20px;
      }
      .side-cta-btn {
        width: 44px;
        height: 44px;
        font-size: 16px;
      }
    }
    @keyframes quickCtaFadeIn {
      from { opacity: 0; transform: translateY(8px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      function bindCtaToggle(toggleId, menuId, wrapperId) {
        var toggleBtn = document.getElementById(toggleId);
        var menu = document.getElementById(menuId);
        var wrapper = document.getElementById(wrapperId);
        if (!toggleBtn || !menu || !wrapper) return;

        toggleBtn.addEventListener('click', function (event) {
          event.stopPropagation();
          var isOpen = menu.classList.toggle('is-open');
          menu.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
        });

        document.addEventListener('click', function (event) {
          if (!wrapper.contains(event.target)) {
            menu.classList.remove('is-open');
            menu.setAttribute('aria-hidden', 'true');
          }
        });
      }

      bindCtaToggle('quickCtaToggle', 'quickCtaMenu', 'quickCtaWrapper');
      bindCtaToggle('sideQuickCtaToggle', 'sideQuickCtaMenu', 'sideCtaWrapper');
    });
  </script>
@endif

<a href="#" class="back-to-top" id="backToTop" title="العودة لأعلى الصفحة" aria-label="العودة لأعلى الصفحة">
  <i class="fa-solid fa-arrow-up"></i>
</a>
