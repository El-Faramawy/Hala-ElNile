<!-- ==========================================================================
     Contact Us Section (Easy & Direct)
     ========================================================================== -->
<section class="py-5" id="contact">
  <div class="container py-lg-4">
    <div class="section-header text-center reveal-on-scroll">
      <span class="section-subtitle"><i class="fa-solid fa-headset me-1"></i> تواصل معنا</span>
      <h2 class="section-title">فريق مستشاري إيطاليا بانتظار تواصلك</h2>
      <p class="section-desc">
        يسعدنا استقبال استفساراتكم أو زيارتكم في مقرنا الرئيسي بالقاهرة. يمكنك أيضاً مراسلتنا مباشرة عبر واتساب للرد الفوري.
      </p>
    </div>

    <div class="row g-4 align-items-stretch">
      <!-- Contact Information Cards -->
      <div class="col-lg-5">
        <div class="h-100 d-flex flex-column justify-content-between">
          <!-- Info 1 -->
          <div class="contact-info-card reveal-on-scroll stagger-1">
            <div class="contact-icon">
              <i class="fa-solid fa-phone"></i>
            </div>
            <div>
              <h6 class="fw-bold text-dark mb-1">الاتصال الهاتفي والخط الساخن</h6>
              <p class="text-muted small mb-1">متاح طوال أيام الأسبوع عدا الجمعة</p>
              @if(!empty($settings?->phone))
                <a href="tel:{{ $settings->phone }}" class="fw-bold text-success font-monospace dir-ltr fs-6">{{ $settings->phone }}</a>
              @endif
            </div>
          </div>

          <!-- Info 2 -->
          <div class="contact-info-card reveal-on-scroll stagger-2">
            <div class="contact-icon bg-success-subtle text-success">
              <i class="fa-brands fa-whatsapp fs-3"></i>
            </div>
            <div>
              <h6 class="fw-bold text-dark mb-1">واتساب خدمة العملاء والتقديم</h6>
              <p class="text-muted small mb-1">إرسال السير الذاتية والاستفسارات الفورية</p>
              @if(!empty($settings?->whatsapp))
                @php
                  $waNum = preg_replace('/[^0-9]/', '', $settings->whatsapp);
                @endphp
                <a href="https://wa.me/{{ $waNum }}?text=السلام%20عليكم،%20أود%20الاستفسار%20عن%20عقود%20عمل%20إيطاليا" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-sm rounded-pill mt-1">
                  <i class="fa-brands fa-whatsapp me-1"></i> فتح محادثة واتساب فورية
                </a>
              @endif
            </div>
          </div>

          <!-- Info 3 -->
          <div class="contact-info-card reveal-on-scroll stagger-3">
            <div class="contact-icon bg-danger-subtle text-danger">
              <i class="fa-solid fa-map-location-dot"></i>
            </div>
            <div>
              <h6 class="fw-bold text-dark mb-1">المقر الرئيسي للشركة</h6>
              <p class="text-muted small mb-0">{{ $settings?->address ?? '' }}</p>
            </div>
          </div>

          <!-- Info 4 -->
          <div class="contact-info-card reveal-on-scroll stagger-4">
            <div class="contact-icon bg-info-subtle text-info">
              <i class="fa-solid fa-envelope"></i>
            </div>
            <div>
              <h6 class="fw-bold text-dark mb-1">البريد الإلكتروني الرسمي</h6>
              <p class="text-muted small mb-0">
                @if(!empty($settings?->email))
                  <a href="mailto:{{ $settings->email }}" class="text-muted">{{ $settings->email }}</a>
                @endif
              </p>
            </div>
          </div>

          @if(!empty($settings?->italy_phone) || !empty($settings?->italy_whatsapp) || !empty($settings?->italy_email))
            <!-- Info 5: Italy Branch -->
            <div class="contact-info-card reveal-on-scroll stagger-4 mt-3 border-success border-opacity-25">
              <div class="contact-icon bg-success-subtle text-success">
                <i class="fa-solid fa-earth-europe"></i>
              </div>
              <div class="w-100">
                <h6 class="fw-bold text-dark mb-1">فرع شركتنا في إيطاليا</h6>
                @if(!empty($settings?->italy_phone))
                  <div class="small mb-1">
                    <span class="text-muted">الهاتف: </span>
                    <a href="tel:{{ preg_replace('/\s+/', '', $settings->italy_phone) }}" class="fw-bold text-success font-monospace dir-ltr d-inline-block">{{ $settings->italy_phone }}</a>
                  </div>
                @endif
                @if(!empty($settings?->italy_email))
                  <div class="small mb-2">
                    <span class="text-muted">البريد: </span>
                    <a href="mailto:{{ $settings->italy_email }}" class="text-muted dir-ltr d-inline-block">{{ $settings->italy_email }}</a>
                  </div>
                @endif
                @if(!empty($settings?->italy_whatsapp))
                  @php
                    $italyWaNum = ltrim(preg_replace('/[^0-9]/', '', $settings->italy_whatsapp), '0');
                  @endphp
                  <a href="https://wa.me/{{ $italyWaNum }}?text=السلام%20عليكم،%20أود%20التواصل%20مع%20فرع%20إيطاليا%20بخصوص%20عقود%20العمل" target="_blank" rel="noopener noreferrer" class="btn btn-outline-success btn-sm rounded-pill">
                    <i class="fa-brands fa-whatsapp me-1"></i> واتساب فرع إيطاليا
                  </a>
                @endif
              </div>
            </div>
          @endif
        </div>
      </div>

      <!-- Easy Contact Form -->
      <div class="col-lg-7">
        <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5 bg-white h-100 reveal-on-scroll">
          <h4 class="fw-bold text-dark mb-2">أرسل لنا رسالة أو طلب استفسار</h4>
          <p class="text-muted small mb-4">املأ البيانات التالية وسيتصل بك أحد خبرائنا لشرح كافة تفاصيل العقد والراتب والفيزا:</p>

          <form id="mainContactForm">
            <div class="row g-3">
              <div class="col-md-6">
                <div class="form-floating">
                  <input type="text" class="form-control" id="contactName" placeholder="الاسم ثلاثي" required>
                  <label for="contactName">الاسم بالكامل *</label>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-floating">
                  <input type="tel" class="form-control" id="contactPhone" placeholder="رقم الهاتف أو الواتساب" required>
                  <label for="contactPhone">رقم الهاتف / الواتساب *</label>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-floating">
                  <select class="form-select" id="contactSubject">
                    <option value="استفسار عن عقود المطاعم والفندقة">عقود مطاعم وفندقة (ميلانو)</option>
                    <option value="استفسار عن عقود الزراعة الموسمية">عقود عمالة زراعية (توسكانا)</option>
                    <option value="استفسار عن عقود البناء والتشييد">عقود تشييد ومقاولات (روما)</option>
                    <option value="استفسار عن عقود سائقي الشاحنات">عقود سائقين ونقل لوجستي</option>
                    <option value="استفسار عام عن نظام فلوتسي">استفسار عام عن قانون فلوتسي</option>
                  </select>
                  <label for="contactSubject">المجال أو موضوع الاستفسار</label>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-floating">
                  <select class="form-select" id="contactGov">
                    <option value="">اختر المحافظة (اختياري)</option>
                    @if(isset($cities) && $cities->isNotEmpty())
                      @foreach($cities as $city)
                        <option value="{{ $city->id }}">{{ $city->name }}</option>
                      @endforeach
                    @else
                      <option value="1">القاهرة</option>
                      <option value="2">الجيزة</option>
                      <option value="3">الإسكندرية</option>
                      <option value="4">الشرقية</option>
                      <option value="5">الغربية</option>
                      <option value="6">الدقهلية</option>
                    @endif
                  </select>
                  <label for="contactGov">محافظة الإقامة في مصر</label>
                </div>
              </div>

              <div class="col-12">
                <div class="form-floating">
                  <textarea class="form-control" id="contactMessage" style="height: 120px" placeholder="اكتب استفسارك أو تفاصيل خبراتك هنا" required></textarea>
                  <label for="contactMessage">تفاصيل استفسارك أو خبراتك السابقة *</label>
                </div>
              </div>

              <div class="col-12">
                <button type="submit" class="btn btn-primary btn-lg w-100 py-3 rounded-pill fw-bold shadow text-wrap">
                  <i class="fa-solid fa-paper-plane me-2"></i> إرسال الاستفسار (متابعة فورية)
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
