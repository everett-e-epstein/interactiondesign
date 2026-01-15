<?php
/*
  Snippets are a great way to store code snippets for reuse
  or to keep your templates clean.

  The note snippet renders an excerpt of a blog article.

  More about snippets:
  https://getkirby.com/docs/guide/templates/snippets
*/
?>

<article class="note-excerpt">
  <a href="<?= $note->url() ?>">
    <header>
      <h2 class="note-excerpt-title"><?= $note->title()->esc() ?></h2>
    </header>
    <?php if (($excerpt ?? true) !== false): ?>

    <?php endif ?>
  </a>
</article>
