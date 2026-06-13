@php $lang = app()->getLocale(); @endphp

@if($banner)
<div class="promo-bar">

    <div class="promo-content">
        ⏱️
        <span class="promo-text">
            {{ $banner->{'title_'.$lang} }}
        </span>
    </div>

    <div class="countdown" id="countdown"></div>

</div>
@endif
<script>
@if($banner)
let endDate = new Date("{{ $banner->end_date }}").getTime();

let x = setInterval(function() {

    let now = new Date().getTime();
    let distance = endDate - now;

    if (distance <= 0) {
        document.querySelector('.promo-bar').style.display = 'none';
        clearInterval(x);
        return;
    }

    let d = Math.floor(distance / (1000 * 60 * 60 * 24));
    let h = Math.floor((distance % (1000*60*60*24)) / (1000*60*60));
    let m = Math.floor((distance % (1000*60*60)) / (1000*60));
    let s = Math.floor((distance % (1000*60)) / 1000);

    document.getElementById("countdown").innerHTML =
        `<span class="count-box">${d}d</span>
         <span class="count-box">${h}h</span>
         <span class="count-box">${m}m</span>
         <span class="count-box">${s}s</span>`;

}, 1000);
@endif
</script>
