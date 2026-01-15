<<?= $level = $block->level()->or('ul') ?> class="<?= $block->customClass()->or($block->class()) ?>" id="<?= $block->customId()->or($block->id()) ?>">
    <?= $block->text() ?>
</<?= $level ?>>