{{--
    Shared error page (4xx). Child views set before extending:
    $code, $heading, $message, optional $showLinks (bool), $reload (bool).
--}}
@extends('layouts.public')

@php
    $solidHeader = true;
    $showLinks = $showLinks ?? false;
    $reload = $reload ?? false;
    $siteName = $site['name'] ?? config('site.name');
@endphp

@section('title', $heading.' - '.$siteName)
@section('meta_description', $message)
@section('robots', 'noindex,nofollow')

@section('content')
<section class="err">
    <div class="page-cage" aria-hidden="true"></div>

    <div class="page-shell err__shell">
        <div class="err__card">
            <p class="err__code font-counter" dir="ltr" aria-hidden="true">{{ $code }}</p>
            <p class="err__kicker">خرابی {{ $code }}</p>
            <h1 class="err__title font-display">{{ $heading }}</h1>
            <p class="err__message">{{ $message }}</p>

            <div class="err__actions">
                @if ($reload)
                    <a href="{{ url()->previous() !== url()->current() ? url()->previous() : url()->current() }}" class="err__btn err__btn--solid">صفحہ دوبارہ کھولیں</a>
                @endif
                <a href="{{ route('home') }}" class="err__btn {{ $reload ? 'err__btn--ghost' : 'err__btn--solid' }}">صفحہ اول</a>
                <button type="button" class="err__btn err__btn--ghost" onclick="history.length > 1 ? history.back() : (location.href='{{ route('home') }}')">
                    واپس جائیں
                </button>
            </div>

            @if ($showLinks)
                <nav class="err__links" aria-label="مفید روابط">
                    <p class="err__links-title">شاید آپ یہ تلاش کر رہے تھے:</p>
                    <ul>
                        <li><a href="{{ route('hifz.show') }}">مدرسہ حفظ القرآن</a></li>
                        <li><a href="{{ route('admission.create') }}">داخلہ فارم</a></li>
                        <li><a href="{{ route('hadith.index') }}">احادیث</a></li>
                        <li><a href="{{ route('events.index') }}">پروگرامات</a></li>
                        <li><a href="{{ route('contact') }}">رابطہ</a></li>
                    </ul>
                </nav>
            @endif
        </div>
    </div>
</section>
@endsection
