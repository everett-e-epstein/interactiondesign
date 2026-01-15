<?php
/*
  Agenda template - displays the weekly schedule
*/
?>
<?php snippet('header') ?>
<?php snippet('intro') ?>

<!-- Agenda Content -->
<?php snippet('layouts', ['field' => $page->layout()])  ?>

<!-- Project Main Images Grid -->
<?php
// Get all projects and extract main images from their layout content
$projectsPage = $site->find('1_projects') ?? $site->find('projects');
$projectImages = [];

if ($projectsPage && $projectsPage->hasChildren()):
  $projects = $projectsPage->children()->sortBy('slug', 'asc');
  foreach ($projects as $project):
    // Get the first image from the layout field
    $mainImage = null;
    $layoutField = $project->layout();
    
    if ($layoutField && $layoutField->isNotEmpty()):
      $layouts = $layoutField->toLayouts();
      foreach ($layouts as $layout):
        foreach ($layout->columns() as $column):
          foreach ($column->blocks() as $block):
            // Look for image blocks
            if ($block->type() === 'image'):
              // Try to get image from block
              $imageFile = $block->image()->toFile();
              if ($imageFile):
                $mainImage = $imageFile;
                break 3; // Break out of all loops
              endif;
            endif;
          endforeach;
        endforeach;
      endforeach;
    endif;
    
    // Fallback to cover image if no image found in layout
    if (!$mainImage):
      $mainImage = method_exists($project, 'cover') ? $project->cover() : ($project->image() ?? null);
    endif;
    
    if ($mainImage):
      $projectImages[] = [
        'image' => $mainImage,
        'project' => $project
      ];
    endif;
  endforeach;
endif;
?>

<?php if (!empty($projectImages)): ?>
<div class="project-images-grid" style="margin-top: 4rem; padding: 2rem 0;">
  <ul class="grid" style="--gutter: 1rem;">
    <?php foreach ($projectImages as $item): ?>
    <li class="column" style="--columns: 4">
      <a href="<?= $item['project']->url() ?>">
        <figure>
          <img src="<?= $item['image']->resize(400)->url() ?>" alt="<?= $item['image']->alt()->or($item['project']->title())->esc() ?>" loading="lazy">
        </figure>
      </a>
    </li>
    <?php endforeach ?>
  </ul>
</div>
<?php endif; ?>

<?php snippet('footer') ?>

