<?php
$level = $block->level()->or('h2');
$class = $block->customClass()->or($block->class());
$id = $block->customId()->or($block->id());
$text = $block->text();

// Convert project-wavey and project-wavey2 to project-wavey3 for H1 elements to enable dropdown functionality
if ($level === 'h1') {
    if (strpos($class, 'project-wavey2') !== false) {
        $class = str_replace('project-wavey2', 'project-wavey3', $class);
    } elseif (strpos($class, 'project-wavey') !== false && strpos($class, 'project-wavey3') === false) {
        $class = str_replace('project-wavey', 'project-wavey3', $class);
    }
}
?>
<<?= $level ?> class="<?= $class ?>" id="<?= $id ?>">
    <?= $text ?>
</<?= $level ?>>
