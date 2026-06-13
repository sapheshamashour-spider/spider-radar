


<div class="button_free text-center">
@php
    $user = auth()->user();
@endphp
@auth
@if(auth()->check())
    @if(auth()->user()->hasVerifiedEmail())
        @if(auth()->user()->status != 'active')
            @if(auth()->user()->status == 'waiting_for_edit')
                <button id="tryBtntwo"
                class="try-btn trk-btn trk-btn--border trk-btn--primary">
                {{ __('menu.edit_tradingView_username') }}
                </button>
            @elseif(auth()->user()->status == 'waiting')
                <button
                    class="try-btn trk-btn trk-btn--border trk-btn--primary"
                    disabled>
                    {{ __('menu.trial_request_pending') }}
                </button>
            @else
                <button id="tryBtntwo"
                class="try-btn trk-btn trk-btn--border trk-btn--primary">
                {{ __('menu.start_free_trial') }}     </button>
            @endif
        @endif
        
    @else

        <a href="{{ route('verification.notice') }}"class="try-btn trk-btn trk-btn--border trk-btn--primary">
            Start Free Trial
        </a>
    @endif

@endif
@else

<button id="tryBtntwo"
class="try-btn trk-btn trk-btn--border trk-btn--primary">
 {{ __('menu.start_free_trial') }}</button>

@endauth
<div id="usernameModal" class="custom-modal">
    <div class="modal-box">
        <div class="close-btn" onclick="closeUsernameModal()">×</div>
        <h2>{{ __('menu.tradingView_username') }}</h2>

        <form action="{{route('save.tradingview')}}" method="POST">
            @csrf
            @auth
           
            <input type="text" required name="tradingview_username"  value="{{ auth()->user()->tradingview_username }}"placeholder="Enter Tradingview username">
            @if($user->country == null)
        <input 
                            type="text" 
                            id="country" 
                            name="country" 
                            class="form-control"
                            placeholder="{{ __('menu.Choose_Country') }}"
                           value="{{ old('country', auth()->user()->country ?? '') }}"/>            @endif
            @if($user->date_of_birth == null)

            <input type="date" name="date_of_birth" required value="{{ $user->date_of_birth ?? '' }}" class="form-control mt-2">
            @endif
            @if($user->gender == null)

            <select name="gender" required class="form-control mt-2">
                <option value="">Select Gender</option>
                <option value="male" {{ ($user->gender ?? '') == 'male' ? 'selected' : '' }}>Male</option>
                <option value="female" {{ ($user->gender ?? '') == 'female' ? 'selected' : '' }}>Female</option>
            </select>
            @endif
            
            
            
            
            @else
            <input type="text" required name="tradingview_username" placeholder="Enter Tradingview username">
            @endauth
            

           <div class="terms-text mt-3">
                <label class="terms-label">
                    <input type="checkbox" id="termsCheck">
                    <span> {{ __('menu.agree_terms') }}
                        <span class="terms-link" onclick="openTermsModal()">
                            {{ __('menu.terms_conditions') }}
                        </span>
                    </span>
                </label>
                <div id="termsModal" class="terms-modal">
                <div class="terms-box">

                    <span class="close-btn close-terms" onclick="closeTermsModal()">×</span>
                    <h3>{{ __('menu.terms_conditions') }}</h3>
                                
                    <div class="terms-content">
                        {{-- تقدر تجيبها من الداتا بيز أو ترجمة --}}
                        @foreach ($terms as $term)
            
                        <div class="section">
                            <h3>{{$term->order}}.  {{ $term->{'title_' . $locale} }}</h3>
                            <p>
                            {!! $term->{'content_' . $locale} !!}
                            </p>
                        </div>
                        @endforeach
                    </div>
            
                </div>
            </div>
            
            <div class="terms-text mt-3">
                <label class="terms-label">
                    <input type="checkbox" id="privacyCheck">
                    <span>
                        {{ __('menu.agree_terms') }}
                        <span class="terms-link" onclick="openPrivacyModal()">
                            {{ __('menu.privacy_policy') }}
                        </span>
                    </span>
                </label>
                <div id="privacyModal" class="terms-modal">
                <div class="terms-box">
            
                    <span class="close-btn close-privacy" >×</span>

                    <h3>{{ __('menu.privacy_policy') }}</h3>
                                
                    <div class="terms-content">
                        @foreach ($privacys as $privacy)
                            <div class="section">
                                <h3>{{$privacy->order}}. {{ $privacy->{'title_' . $locale} }}</h3>
                                <p>{!! $privacy->{'content_' . $locale} !!}</p>
                            </div>
                        @endforeach
                    </div>
            
                </div>
            </div>
</div>
           <button type="submit">   {{ __('menu.Continue') }}</button>
        </form>
    </div>
</div>


<!-- 🔥 messages للترجمة -->
<input type="hidden" id="msg_terms" value="{{ __('menu.accept_terms') }}">
<input type="hidden" id="msg_privacy" value="{{ __('menu.accept_privacy') }}">
<input type="hidden" id="msg_country" value="{{ __('menu.select_country') }}">


</div>


                       <div id="toast" class="custom-toast"></div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const usernameModal = document.getElementById("usernameModal");
    const termsModal = document.getElementById("termsModal");
    const privacyModal = document.getElementById("privacyModal");
    const tryBtntwo = document.getElementById("tryBtntwo");

    // فتح المودال
    if (tryBtntwo) {
        tryBtntwo.addEventListener("click", function () {
            if (!isLoggedIn) {
                window.location.href = "{{ route('showLogin') }}";
                return;
            }
            usernameModal.style.display = "flex";
        });
    }



    
    // 🔹 فتح terms
    window.openTermsModal = function () {
        termsModal.style.display = "flex";
    };

    // 🔹 فتح privacy
    window.openPrivacyModal = function () {
        privacyModal.style.display = "flex";
    };
document.querySelectorAll(".close-terms").forEach(function(btn){
    btn.addEventListener("click", function(e){
        e.stopPropagation();
        termsModal.style.display = "none";
    });
});
    // 🔹 قفل privacy
   // 🔥 ربط كل أزرار إغلاق الـ Privacy
   
document.querySelectorAll(".close-privacy").forEach(function(btn){
    btn.addEventListener("click", function(e){
        e.stopPropagation(); // ✅ ده المهم
        privacyModal.style.display = "none";
    });
});
    
    
privacyModal.querySelector(".terms-box").addEventListener("click", function(e){
    e.stopPropagation();
});
    // 🔹 قفل المودال الكبير
    window.closeUsernameModal = function () {
    usernameModal.style.display = "none";
};
   window.closeTermsModal = function () {
        if (missingProfile) return;
        termsModal.style.display = "none";
    };
   window.closePrivacyModal = function () {
        if (missingProfile) return;
        privacyModal.style.display = "none";
    };
    // قفل عند الضغط بره
    window.addEventListener("click", function(e) {

      if (e.target.classList.contains("custom-modal") && !missingProfile) {
    e.target.style.display = "none";
}

        if (e.target === termsModal) {
            termsModal.style.display = "none";
        }

        if (e.target === privacyModal) {
            privacyModal.style.display = "none";
        }
    });

     // 🔥 Validation
    document.querySelector("#usernameModal form").addEventListener("submit", function(e){

        if (!document.getElementById("termsCheck").checked) {
            e.preventDefault();
            showToast(document.getElementById("msg_terms").value);
            return;
        }

        if (!document.getElementById("privacyCheck").checked) {
            e.preventDefault();
            showToast(document.getElementById("msg_privacy").value);
            return;
        }

        if ($("#country").length && !$("#country").val()) {
            e.preventDefault();
            showToast(document.getElementById("msg_country").value);
        }
    });

});

// 🔥 Toast function
function showToast(message, type = "error") {
    let toast = document.getElementById("toast");

    let icon = type === "success" ? "✔️" : "⚠️";

    toast.innerHTML = `
        <span class="toast-icon">${icon}</span>
        <span>${message}</span>
    `;

    toast.className = "custom-toast";

    if (type === "success") {
        toast.classList.add("toast-success");
    } else {
        toast.classList.add("toast-error");
    }

    toast.classList.add("show");

    setTimeout(() => {
        toast.classList.remove("show");
    }, 3000);
}
</script>

