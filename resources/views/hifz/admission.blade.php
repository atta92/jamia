@extends('layouts.public')

@section('title', 'داخلہ فارم - '.($site['name'] ?? config('site.name')))
@section('meta_description', 'دارالعلوم پیر شہانی میں حفظ القرآن اور درس نظامی کے لیے آن لائن داخلہ فارم۔')

@php
    $dept = old('department', 'hifz');
    $firstActive = collect($darjat)->filter(fn ($d) => $d['active'])->keys()->first();
    $deptMeta = [
        'hifz' => ['desc' => 'ناظرہ و حفظِ قرآن کریم', 'icon' => 'M4 5a2 2 0 0 1 2-2h6v18H6a2 2 0 0 0-2 2V5zM20 5a2 2 0 0 0-2-2h-6v18h6a2 2 0 0 1 2 2V5z'],
        'dars_nizami' => ['desc' => 'عالم کورس — درجہ اولیٰ تا درجہ ثامنہ', 'icon' => 'M22 10 12 5 2 10l10 5 10-5zM6 12v5c3 2 9 2 12 0v-5'],
    ];
@endphp

@section('content')
    @include('partials.page-hero', [
        'kicker' => 'داخلہ',
        'title' => 'داخلہ فارم',
        'lead' => 'حفظ القرآن یا درس نظامی میں داخلے کے لیے درج ذیل فارم مکمل کریں۔',
        'crumbs' => [
            ['label' => 'صفحہ اول', 'url' => route('home')],
            ['label' => 'مدرسہ حفظ القرآن', 'url' => route('hifz.show')],
            ['label' => 'داخلہ فارم', 'url' => null],
        ],
    ])

    <section class="adm">
        <div class="page-shell">
            <div class="adm__wrap">
                @if (session('admission_success'))
                    <div class="adm-alert adm-alert--success" role="status">
                        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <span>{{ session('admission_success') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="adm-alert adm-alert--error" role="alert">
                        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v6M12 16.5v.5" stroke-linecap="round"/></svg>
                        <span>براہِ کرم نشان زدہ خانے درست بھریں۔</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('admission.store') }}" enctype="multipart/form-data" class="adm-card">
                    @csrf

                    <header class="adm-card__head">
                        <div>
                            <h2 class="adm-card__title font-display">درخواست برائے داخلہ</h2>
                            <p class="adm-card__lead">تمام معلومات درست اور مکمل لکھیں۔ <em>*</em> والے خانے ضروری ہیں۔</p>
                        </div>
                        <span class="adm-card__badge">{{ now()->year }}</span>
                    </header>

                    {{-- 1. Personal --}}
                    <fieldset class="adm-group">
                        <legend class="adm-group__title"><span class="adm-group__num">۱</span> ذاتی معلومات</legend>

                        <div class="adm-grid">
                            <div class="adm-field @error('name') is-invalid @enderror">
                                <label for="adm-name">نام <em>*</em></label>
                                <input id="adm-name" type="text" name="name" value="{{ old('name') }}" required maxlength="120" autocomplete="name">
                                @error('name') <small class="adm-field__error">{{ $message }}</small> @enderror
                            </div>
                            <div class="adm-field @error('father_name') is-invalid @enderror">
                                <label for="adm-father">ولدیت <em>*</em></label>
                                <input id="adm-father" type="text" name="father_name" value="{{ old('father_name') }}" required maxlength="120">
                                @error('father_name') <small class="adm-field__error">{{ $message }}</small> @enderror
                            </div>
                            <div class="adm-field @error('date_of_birth') is-invalid @enderror">
                                <label for="adm-dob">تاریخ پیدائش <em>*</em></label>
                                <input id="adm-dob" type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" required max="{{ now()->subDay()->toDateString() }}" dir="ltr">
                                @error('date_of_birth') <small class="adm-field__error">{{ $message }}</small> @enderror
                            </div>
                            <div class="adm-field @error('cnic') is-invalid @enderror">
                                <label for="adm-cnic">شناختی کارڈ / ب فارم نمبر</label>
                                <input id="adm-cnic" type="text" name="cnic" value="{{ old('cnic') }}" maxlength="13" inputmode="numeric" pattern="[0-9]{13}" title="صرف 13 ہندسے لکھیں" placeholder="13 ہندسوں کا نمبر" dir="ltr">
                                @error('cnic') <small class="adm-field__error">{{ $message }}</small> @enderror
                            </div>
                        </div>
                    </fieldset>

                    {{-- 2. Contact & education --}}
                    <fieldset class="adm-group">
                        <legend class="adm-group__title"><span class="adm-group__num">۲</span> تعلیم و رابطہ</legend>

                        <div class="adm-grid">
                            <div class="adm-field @error('education') is-invalid @enderror">
                                <label for="adm-edu">تعلیم <em>*</em></label>
                                <input id="adm-edu" type="text" name="education" value="{{ old('education') }}" required maxlength="255" placeholder="مثلاً پرائمری، مڈل، میٹرک">
                                @error('education') <small class="adm-field__error">{{ $message }}</small> @enderror
                            </div>
                            <div class="adm-field @error('phone') is-invalid @enderror">
                                <label for="adm-phone">رابطہ نمبر</label>
                                <input id="adm-phone" type="tel" name="phone" value="{{ old('phone') }}" maxlength="40" autocomplete="tel" placeholder="03XX-XXXXXXX" dir="ltr">
                                @error('phone') <small class="adm-field__error">{{ $message }}</small> @enderror
                            </div>
                            <div class="adm-field adm-field--full @error('address') is-invalid @enderror">
                                <label for="adm-address">پتہ <em>*</em></label>
                                <textarea id="adm-address" name="address" rows="3" required maxlength="1000" placeholder="مکمل پتہ: گاؤں / محلہ، تحصیل، ضلع">{{ old('address') }}</textarea>
                                @error('address') <small class="adm-field__error">{{ $message }}</small> @enderror
                            </div>
                        </div>
                    </fieldset>

                    {{-- 3. Admission --}}
                    <fieldset class="adm-group">
                        <legend class="adm-group__title"><span class="adm-group__num">۳</span> داخلہ کی تفصیل</legend>

                        <div class="adm-field @error('department') is-invalid @enderror">
                            <span class="adm-field__label">مطلوب داخلہ شعبہ <em>*</em></span>
                            <div class="adm-choices" role="radiogroup">
                                @foreach ($departments as $value => $label)
                                    <label class="adm-choice">
                                        <input type="radio" name="department" value="{{ $value }}" required data-dept @checked($dept === $value)>
                                        <span class="adm-choice__icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $deptMeta[$value]['icon'] }}"/></svg>
                                        </span>
                                        <span class="adm-choice__text">
                                            <strong>{{ $label }}</strong>
                                            <small>{{ $deptMeta[$value]['desc'] }}</small>
                                        </span>
                                        <span class="adm-choice__check" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m6 12 4 4 8-8"/></svg>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                            @error('department') <small class="adm-field__error">{{ $message }}</small> @enderror
                        </div>

                        {{-- Hifz: free-text class --}}
                        <div class="adm-field @error('class_requested') is-invalid @enderror" data-dept-panel="hifz" @if ($dept !== 'hifz') hidden @endif>
                            <label for="adm-class">درجہ مطلوب داخلہ <em>*</em></label>
                            <input id="adm-class" type="text" name="class_requested" value="{{ old('class_requested') }}" required maxlength="120" placeholder="مثلاً ناظرہ، حفظ، گردان" @disabled($dept !== 'hifz')>
                            @error('class_requested') <small class="adm-field__error">{{ $message }}</small> @enderror
                        </div>

                        {{-- Dars-e-Nizami: darja picker --}}
                        <div class="adm-field @error('darja') is-invalid @enderror" data-dept-panel="dars_nizami" @if ($dept !== 'dars_nizami') hidden @endif>
                            <span class="adm-field__label">درجہ مطلوب داخلہ <em>*</em></span>
                            <div class="adm-darjat" role="radiogroup">
                                @foreach ($darjat as $key => $darja)
                                    <label class="adm-darja {{ $darja['active'] ? '' : 'is-closed' }}">
                                        <input type="radio" name="darja" value="{{ $key }}"
                                            @if ($darja['active']) required @checked(old('darja', $firstActive) === $key) @endif
                                            @disabled(! $darja['active'] || $dept !== 'dars_nizami')
                                            data-darja-active="{{ $darja['active'] ? '1' : '0' }}">
                                        <span class="adm-darja__num">{{ $loop->iteration }}</span>
                                        <span class="adm-darja__label">{{ $darja['label'] }}</span>
                                        @unless ($darja['active'])
                                            <span class="adm-darja__tag">جلد</span>
                                        @endunless
                                    </label>
                                @endforeach
                            </div>
                            <small class="adm-field__hint">فی الحال صرف درجہ اولیٰ میں داخلہ جاری ہے۔</small>
                            @error('darja') <small class="adm-field__error">{{ $message }}</small> @enderror
                        </div>
                    </fieldset>

                    {{-- 4. Photo --}}
                    <fieldset class="adm-group">
                        <legend class="adm-group__title"><span class="adm-group__num">۴</span> تصویر</legend>

                        <div class="adm-field @error('photo') is-invalid @enderror">
                            <label class="adm-upload" for="adm-photo">
                                <span class="adm-upload__preview" data-photo-preview>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/></svg>
                                </span>
                                <span class="adm-upload__text">
                                    <strong>تصویر منتخب کریں <em>*</em></strong>
                                    <small data-photo-name>پاسپورٹ سائز تصویر — JPG / PNG / WEBP، زیادہ سے زیادہ 3MB</small>
                                </span>
                                <span class="adm-upload__btn">براؤز</span>
                                <input id="adm-photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp" required class="adm-upload__input">
                            </label>
                            @error('photo') <small class="adm-field__error">{{ $message }}</small> @enderror
                        </div>
                    </fieldset>

                    {{-- Honeypot --}}
                    <input type="text" name="website" value="" tabindex="-1" autocomplete="off" class="contact-form__hp" aria-hidden="true">

                    <footer class="adm-card__foot">
                        <p>فارم جمع ہونے کے بعد جامعہ کی انتظامیہ آپ سے رابطہ کرے گی۔</p>
                        <button type="submit" class="adm-submit" data-submit>
                            <span class="adm-submit__spinner" aria-hidden="true"></span>
                            <span class="adm-submit__label" data-submit-label>فارم جمع کریں</span>
                            <span class="adm-submit__arrow" aria-hidden="true">←</span>
                        </button>
                    </footer>
                </form>
            </div>
        </div>
    </section>

    <script>
        (function () {
            var form = document.querySelector('.adm-card');
            var btn = document.querySelector('[data-submit]');
            var label = document.querySelector('[data-submit-label]');
            if (form && btn) {
                form.addEventListener('submit', function (e) {
                    if (btn.classList.contains('is-loading')) {
                        e.preventDefault();
                        return;
                    }
                    btn.classList.add('is-loading');
                    btn.setAttribute('aria-busy', 'true');
                    label.textContent = 'جمع ہو رہا ہے…';
                });
                window.addEventListener('pageshow', function () {
                    btn.classList.remove('is-loading');
                    btn.removeAttribute('aria-busy');
                    label.textContent = 'فارم جمع کریں';
                });
            }

            var deptRadios = document.querySelectorAll('[data-dept]');
            var syncDept = function () {
                var checked = document.querySelector('[data-dept]:checked');
                var current = checked ? checked.value : 'hifz';
                document.querySelectorAll('[data-dept-panel]').forEach(function (panel) {
                    var on = panel.getAttribute('data-dept-panel') === current;
                    panel.hidden = !on;
                    panel.querySelectorAll('input').forEach(function (el) {
                        // closed darjat stay disabled whatever the department
                        el.disabled = !on || el.getAttribute('data-darja-active') === '0';
                    });
                });
            };
            deptRadios.forEach(function (r) { r.addEventListener('change', syncDept); });
            syncDept();

            var cnic = document.getElementById('adm-cnic');
            if (cnic) {
                cnic.addEventListener('input', function () {
                    var digits = cnic.value.replace(/\D+/g, '').slice(0, 13);
                    if (digits !== cnic.value) cnic.value = digits;
                });
            }

            var input = document.getElementById('adm-photo');
            if (!input) return;
            var preview = document.querySelector('[data-photo-preview]');
            var name = document.querySelector('[data-photo-name]');
            input.addEventListener('change', function () {
                var file = input.files && input.files[0];
                if (!file) return;
                name.textContent = file.name;
                var reader = new FileReader();
                reader.onload = function (e) {
                    preview.innerHTML = '';
                    var img = document.createElement('img');
                    img.src = e.target.result;
                    img.alt = '';
                    preview.appendChild(img);
                    preview.classList.add('has-image');
                };
                reader.readAsDataURL(file);
            });
        })();
    </script>
@endsection
