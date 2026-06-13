<section class="videoFrame">

    @php
        preg_match(
            '/(?:youtube\.com.*(?:\?|&)v=|youtu\.be\/)([^&#]+)/',
            $video->video_url,
            $matches
        );

        $videoId = $matches[1] ?? '';
    @endphp

    <div class="video-wrapper">

        <iframe
            src="https://www.youtube.com/embed/{{ $videoId }}"
            frameborder="0"
            allow="autoplay; encrypted-media"
            allowfullscreen>
        </iframe>


    </div>

</section>
<script>
function getYoutubeId(url) {
    let regExp = /(?:youtube\.com.*(?:\?|&)v=|youtu\.be\/)([^&#]+)/;
    let match = url.match(regExp);
    return match ? match[1] : null;
}

function openVideo() {
    const card = document.querySelector('.video-card');
    let url = card.getAttribute('data-url');

    console.log(url); // 👈 هيظهر صح

    let videoId = getYoutubeId(url);

    const modal = document.getElementById("videoModal");
    const iframe = document.getElementById("videoFrame");

    modal.style.display = "block";

    setTimeout(() => {
        iframe.src = "https://www.youtube.com/embed/" + videoId;
    }, 200);
}

function closeVideo() {
    const modal = document.getElementById("videoModal");
    const iframe = document.getElementById("videoFrame");

    modal.style.display = "none";
    iframe.src = ""; // يوقف الفيديو
    document.body.style.overflow = "auto";
}

function outsideClick(e) {
    if (e.target.id === "videoModal") {
        closeVideo();
    }
}
</script>
