<style>
  .areas-video {
    width: 100%;
    height: auto;
    display: block;
    margin: 0;
    padding: 0;
  }
</style>

<!-- Background Video (lazy-loaded to avoid blocking homepage) -->
<video muted loop playsinline class="areas-video js-lazy-video" preload="none">
  <source data-src="{{ asset('front-end/images/WEBSITE.mp4') }}" type="video/mp4">
</video>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    var lazyVideos = document.querySelectorAll('.js-lazy-video');

    if (!lazyVideos.length) {
      return;
    }

    var loadVideo = function (video) {
      var source = video.querySelector('source[data-src]');
      if (!source || source.src) {
        return;
      }

      source.src = source.dataset.src;
      video.load();

      var playPromise = video.play();
      if (playPromise && typeof playPromise.catch === 'function') {
        playPromise.catch(function () {
          // Ignore autoplay restrictions silently.
        });
      }
    };

    if (!('IntersectionObserver' in window)) {
      lazyVideos.forEach(loadVideo);
      return;
    }

    var observer = new IntersectionObserver(function (entries, io) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) {
          return;
        }

        loadVideo(entry.target);
        io.unobserve(entry.target);
      });
    }, { rootMargin: '200px 0px' });

    lazyVideos.forEach(function (video) {
      observer.observe(video);
    });
  });
</script>
