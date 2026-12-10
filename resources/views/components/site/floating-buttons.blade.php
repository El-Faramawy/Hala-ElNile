<!-- ==========================================================================
     Floating Quick CTA Button (Above Back-To-Top) & Back To Top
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
  <div class="side-cta-wrapper" id="sideCtaWrapper">
    <div class="quick-cta-menu shadow-lg" id="sideQuickCtaMenu" aria-hidden="true">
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

    <button type="button" class="side-cta-btn shadow-lg border-0" id="sideQuickCtaToggle" title="تواصل معنا سريعاً (مصر / إيطاليا)" aria-label="تواصل معنا سريعاً">
      <i class="fa-solid fa-headset"></i>
      <span class="side-cta-label">تواصل سريع</span>
    </button>
  </div>

  <style>
    .side-cta-wrapper {
      position: fixed;
      bottom: 88px;
      right: 28px;
      z-index: 1050;
    }
    .side-cta-btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      height: 52px;
      padding: 0 18px;
      border-radius: 50px;
      background: linear-gradient(135deg, #1ebe5b 0%, #128c7e 100%);
      color: #ffffff;
      font-size: 14px;
      font-weight: 700;
      cursor: pointer;
      box-shadow: 0 8px 24px rgba(18, 140, 126, 0.35);
      transition: transform 0.25s ease, box-shadow 0.25s ease;
      animation: sideCtaBounce 3.4s ease-in-out infinite;
    }
    .side-cta-btn i {
      font-size: 20px;
    }
    .side-cta-btn:hover,
    .side-cta-wrapper.is-menu-open .side-cta-btn {
      animation: none;
      transform: translateY(-3px);
      box-shadow: 0 12px 28px rgba(18, 140, 126, 0.48);
    }
    @keyframes sideCtaBounce {
      0%, 62%, 100% {
        transform: translateY(0);
        box-shadow: 0 8px 24px rgba(18, 140, 126, 0.35), 0 0 0 0 rgba(30, 190, 91, 0.45);
      }
      72% {
        transform: translateY(-12px);
        box-shadow: 0 16px 28px rgba(18, 140, 126, 0.45), 0 0 0 10px rgba(30, 190, 91, 0);
      }
      80% {
        transform: translateY(0);
      }
      86% {
        transform: translateY(-5px);
      }
      92% {
        transform: translateY(0);
      }
    }
    @media (prefers-reduced-motion: reduce) {
      .side-cta-btn {
        animation: none;
      }
    }
    .quick-cta-menu {
      position: absolute;
      bottom: 64px;
      right: 0;
      width: 280px;
      background: #ffffff;
      border-radius: 14px;
      padding: 14px;
      border: 1px solid rgba(11, 34, 61, 0.12);
      display: none;
      text-align: right;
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
      padding: 8px 10px;
      border-radius: 8px;
      font-size: 13px;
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
    .quick-cta-wa i { color: #16a34a; font-size: 16px; }
    .quick-cta-phone i { color: #0284c7; font-size: 14px; }
    .quick-cta-email i { color: #dc2626; font-size: 14px; }
    @media (max-width: 767.98px) {
      .side-cta-wrapper {
        bottom: 74px;
        right: 20px;
      }
      .side-cta-btn {
        height: 48px;
        padding: 0 14px;
        font-size: 13px;
      }
      .side-cta-btn i {
        font-size: 18px;
      }
    }
    @keyframes quickCtaFadeIn {
      from { opacity: 0; transform: translateY(8px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var toggleBtn = document.getElementById('sideQuickCtaToggle');
      var menu = document.getElementById('sideQuickCtaMenu');
      var wrapper = document.getElementById('sideCtaWrapper');
      if (!toggleBtn || !menu || !wrapper) return;

      toggleBtn.addEventListener('click', function (event) {
        event.stopPropagation();
        var isOpen = menu.classList.toggle('is-open');
        wrapper.classList.toggle('is-menu-open', isOpen);
        menu.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
      });

      document.addEventListener('click', function (event) {
        if (!wrapper.contains(event.target)) {
          menu.classList.remove('is-open');
          wrapper.classList.remove('is-menu-open');
          menu.setAttribute('aria-hidden', 'true');
        }
      });
    });
  </script>
@endif

<a href="#" class="back-to-top" id="backToTop" title="العودة لأعلى الصفحة" aria-label="العودة لأعلى الصفحة">
  <i class="fa-solid fa-arrow-up"></i>
</a>
