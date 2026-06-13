@php
    $locale = app()->getLocale();

    $currentLanguage = match($locale) {
        'ar' => 'العربية',
        'zh' => '中文',
        default => 'English',
    };
        $isArabic = app()->getLocale() == 'ar';

@endphp

  <!-- ===============>> Header section start here <<================= -->
  <header class="header-section">
    <div class="header-bottom">
      <div class="container">
        <div class="header-wrapper">
          <div class="logo">
            <a href="{{route('front.index')}}">
              <img  src="{{ asset('public/storage/' . $settings->logo) }}" style="width: 100px; padding:15px" alt="logo">
            </a>
          </div>
          <div class="menu-area">
                
            <ul class="menu menu--style1">
                 @if($isArabic)
                    {{-- عربي (معكوس) --}}
                    <li>
                        <a href="javascript:void(0)">{{ $currentLanguage }}</a>
                        <ul class="submenu">
                        <li><a href="{{ route('change.language', 'en') }}"> <img src="{{ url('/') }}/design/website/images/flags/flag_us.png" style="width: 30px"> English</a></li>
                        <li><a href="{{ route('change.language', 'ar') }}"> <img src="{{ url('/') }}/design/website/images/flags/flag_ar.png" style="width: 30px">العربية  </a></li>
                        <li><a href="{{ route('change.language', 'zh') }}"><img src="{{ url('/') }}/design/website/images/flags/flag_zh.png" style="width: 30px"> 中文</a></li>
                        </ul>
                    </li>
                    <li><a href="{{route('contact.front')}}">{{ __('menu.contact') }}</a></li>
                    <li><a href="{{route('faqs.front')}}">{{ __('menu.faq') }}</a></li>
                    <li><a href="{{route('about.front')}}">{{ __('menu.about') }}</a></li>
                    <li><a href="{{route('learnings.front')}}">{{ __('menu.learning') }}</a></li>
                    <li><a href="{{route('products.front')}}">{{ __('menu.products') }}</a></li>
                    <li><a href="{{route('front.index')}}">{{ __('menu.home') }}</a></li>
                @else
                    {{-- إنجليزي --}}
                    <li><a href="{{route('front.index')}}">{{ __('menu.home') }}</a></li>
                    <li><a href="{{route('products.front')}}">{{ __('menu.products') }}</a></li>
                    <li><a href="{{route('learnings.front')}}">{{ __('menu.learning') }}</a></li>
                    <li><a href="{{route('about.front')}}">{{ __('menu.about') }}</a></li>
                    <li><a href="{{route('faqs.front')}}">{{ __('menu.faq') }}</a></li>
                    <li><a href="{{route('contact.front')}}">{{ __('menu.contact') }}</a></li>
                    <li>
                        <a href="javascript:void(0)">{{ $currentLanguage }}</a>
                        <ul class="submenu">
                        <li><a href="{{ route('change.language', 'en') }}"> <img src="{{ url('/') }}/design/website/images/flags/flag_us.png" style="width: 30px"> English</a></li>
                        <li><a href="{{ route('change.language', 'ar') }}"> <img src="{{ url('/') }}/design/website/images/flags/flag_ar.png" style="width: 30px">العربية  </a></li>
                        <li><a href="{{ route('change.language', 'zh') }}"><img src="{{ url('/') }}/design/website/images/flags/flag_zh.png" style="width: 30px"> 中文</a></li>
                        </ul>
                    </li>
                @endif

            </ul>
          </div>
          <div class="lightdark-switch">
                    <span class="switch-btn" id="btnSwitch">
                    <img src="{{ url('/') }}/design/website/images/icon/moon.svg" alt="light-dark-switchbtn"
                        class="swtich-icon"></span>
                </div>
          <div class="header-action">
            <div class="menu-area">
                    @guest('web')
                        <ul class="menu menu--style1">
                            <li>
                                <a href="{{ route('showLogin') }}" class="trk-btn  ">
                                    {{ __('menu.sign_in') }}
                                </a>
                            </li>
                              <li>
                                <a href="{{ route('showSignup') }}" class="trk-btn trk-btn--border trk-btn--primary">
                                    {{ __('menu.sign_up') }}
                                </a>
                            </li>
                        </ul>
                    @endguest

                    @auth


                    <ul class="menu menu--style1">

                        <li>
                            <a href="javascript:void(0)">{{ auth()->user()->name }}</a>
                            <ul class="submenu">
                                <li>
                                    <a href="{{ route('profileSite') }}"> profile </a>
                                </li>
                                 <li>
                                    <a href="{{ route('admin.logout') }}"> Logout </a>
                                </li>
                            </ul>
                        </li>





                    </ul>
                    @endauth


              <!-- toggle icons -->
              <div class="header-bar d-lg-none header-bar--style1">
                <span></span>
                <span></span>
                <span></span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>
  <!-- ===============>> Header section end here <<================= -->

