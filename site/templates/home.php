<?php
/*
  Templates render the content of your pages.

  They contain the markup together with some control structures
  like loops or if-statements. The `$page` variable always
  refers to the currently active page.

  To fetch the content from each field we call the field name as a
  method on the `$page` object, e.g. `$page->title()`.

  This home template renders content from others pages, the children of
  the `photography` page to display a nice gallery grid.

  Snippets like the header and footer contain markup used in
  multiple templates. They also help to keep templates clean.

  More about templates: https://getkirby.com/docs/guide/templates/basics
*/

?>
<?php snippet('header') ?>
  <?php snippet('intro') ?>
  <?php
  /*
    We always use an if-statement to check if a page exists to
    prevent errors in case the page was deleted or renamed before
    we call a method like `children()` in this case
  */
  ?>

<!-- The Rock Livestream -->
<div class="livestream-container">
  <div class="rock-player-wrapper">
    <video 
      id="rock-livestream-player"
      class="rock-livestream-video"
      playsinline
      webkit-playsinline
      autoplay
      muted>
      <source src="https://wza.utk.edu/rock/front.stream_VO/playlist.m3u8" type="application/x-mpegURL">
      Your browser does not support the video tag or HLS streaming.
    </video>
    <button class="rock-rotate-btn" id="rock-rotate-btn" aria-label="Switch camera view">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M1 4v6h6"></path>
        <path d="M23 20v-6h-6"></path>
        <path d="M20.49 9A9 9 0 0 0 5.64 5.64L1 10m22 4l-4.64 4.36A9 9 0 0 1 3.51 15"></path>
      </svg>
    </button>
  </div>
  <div class="rock-timestamp" id="rock-timestamp"></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/hls.js@latest"></script>
<script>
(function() {
  const video = document.getElementById('rock-livestream-player');
  const rotateBtn = document.getElementById('rock-rotate-btn');
  const frontStream = 'https://wza.utk.edu/rock/front.stream_VO/playlist.m3u8';
  const backStream = 'https://wza.utk.edu/rock/rear.stream/playlist.m3u8';
  const frontMask = '../rock-mask.png';
  const backMask = '../rock-mask-back.png';
  let currentStream = frontStream;
  let hls = null;
  let isNativeHLS = false;
  
  function updateMask(isFrontView) {
    if (isFrontView) {
      video.classList.remove('back-view');
    } else {
      video.classList.add('back-view');
    }
  }
  
  function loadStream(streamUrl) {
    // Destroy existing HLS instance if it exists
    if (hls) {
      hls.destroy();
      hls = null;
    }
    
    // Pause and reset video
    video.pause();
    video.src = '';
    
    if (video.canPlayType('application/vnd.apple.mpegurl')) {
      // Native HLS support (Safari)
      isNativeHLS = true;
      video.src = streamUrl;
      video.play().catch(function(error) {
        console.log('Autoplay prevented:', error);
      });
    } else if (Hls.isSupported()) {
      // HLS.js for browsers that don't support HLS natively
      isNativeHLS = false;
      hls = new Hls({
        enableWorker: true,
        lowLatencyMode: true,
        backBufferLength: 90
      });
      hls.loadSource(streamUrl);
      hls.attachMedia(video);
      
      hls.on(Hls.Events.MANIFEST_PARSED, function() {
        video.play().catch(function(error) {
          console.log('Autoplay prevented:', error);
        });
      });
      
      hls.on(Hls.Events.ERROR, function(event, data) {
        if (data.fatal) {
          switch(data.type) {
            case Hls.ErrorTypes.NETWORK_ERROR:
              console.log('Fatal network error, trying to recover...');
              hls.startLoad();
              break;
            case Hls.ErrorTypes.MEDIA_ERROR:
              console.log('Fatal media error, trying to recover...');
              hls.recoverMediaError();
              break;
            default:
              console.log('Fatal error, destroying player...');
              hls.destroy();
              break;
          }
        }
      });
    } else {
      console.error('HLS is not supported in this browser');
    }
  }
  
  // Initialize with front stream
  loadStream(frontStream);
  updateMask(true);
  
  // Handle rotation button click
  rotateBtn.addEventListener('click', function() {
    // Toggle between front and back
    if (currentStream === frontStream) {
      currentStream = backStream;
      updateMask(false);
    } else {
      currentStream = frontStream;
      updateMask(true);
    }
    loadStream(currentStream);
  });
})();
</script>

<script>
// Update timestamp for Knoxville, TN (Eastern Time)
(function() {
  const timestampEl = document.getElementById('rock-timestamp');
  
  function updateTimestamp() {
    const now = new Date();
    // Format for Eastern Time (Knoxville, TN)
    const options = {
      timeZone: 'America/New_York',
      year: 'numeric',
      month: 'long',
      day: 'numeric',
      hour: 'numeric',
      minute: '2-digit',
      second: '2-digit',
      hour12: true
    };
    
    const dateTime = now.toLocaleString('en-US', options);
    timestampEl.textContent = dateTime;
  }
  
  // Update immediately and then every second
  updateTimestamp();
  setInterval(updateTimestamp, 1000);
})();
</script>

<?php snippet('layouts', ['field' => $page->layout()])  ?>

<!-- <aside class="contact">
  <h2 class="h1">Get in contact</h2>
  <div class="grid" style="--gutter: 1.5rem">
    <section class="column text" style="--columns: 4">
      <h3>Address</h3>
      <?= $page->address() ?>
    </section>
    <section class="column text" style="--columns: 4">
      <h3>Email</h3>
      <p><?= Html::email($page->email()) ?></p>
      <h3>Phone</h3>
      <p><?= Html::tel($page->phone()) ?></p>
    </section>
    <section class="column text" style="--columns: 4">
      <h3>On the web</h3>
      <ul>
        <?php foreach ($page->social()->toStructure() as $social): ?>
        <li><?= Html::a($social->url(), $social->platform()) ?></li>
        <?php endforeach ?>
      </ul>
    </section>
  </div>
</aside> -->

<!-- <a class="contact"href="mailto:eepstein@utk.edu">
  <h2 style="text-decoration:underline">Contact</h2>
        <p>
Everett Epstein <br>
Pronouns: he/him/his <br>
eepstein@utk.edu <br><br>
Office Hours By Appointment <br>
Course materials will be <br>
available via Canvas <br>
        </p>
 </a> -->

<?php snippet('footer') ?>
