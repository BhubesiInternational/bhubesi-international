<?php /* The live Facebook Page timeline. app.js loads it when it scrolls into view, sized to the
   screen; without JavaScript, or where Facebook is blocked, the link below stays. */ $height = $height ?? 640; ?>
<div class="fb-feed" data-fb-page="<?= h(FACEBOOK_PAGE) ?>" data-height="<?= (int)$height ?>">
  <a class="fb-fallback" href="<?= h(FACEBOOK_PAGE) ?>" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M13.5 22v-8h2.7l.4-3.2h-3.1V8.8c0-.9.3-1.6 1.6-1.6h1.7V4.3c-.3 0-1.3-.1-2.5-.1-2.5 0-4.1 1.5-4.1 4.2v2.4H7.4V14h2.8v8h3.3z"/></svg><span><b>Football Connection on Facebook</b><small>The latest posts, photos and videos. Opens Facebook.</small></span></a>
</div>
