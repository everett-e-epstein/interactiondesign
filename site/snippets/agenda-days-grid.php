<?php
/*
  Agenda Days Grid - displays all days as numbered boxes
  Extracts days from child pages (new structure) or Layout JSON (old structure)
*/
// Get page from snippet variables (passed from template or header)
// If not provided, try to find agenda page
if (!isset($page)) {
  $kirby = \Kirby\Cms\App::instance();
  $page = $kirby->site()->find('1_agenda') ?? $kirby->site()->find('agenda');
  if (!$page) {
    return; // Exit if page not found
  }
}

$days = [];
$dayNumber = 1;

// First, try to get days from child pages (new structure)
$dayPages = $page->children()->filter(function($child) {
  return $child->intendedTemplate()->value() === 'agenda-day' || 
         $child->blueprint()->name() === 'pages/agenda-day';
});
if ($dayPages->count() > 0) {
  // Use child pages
  $dayPages = $dayPages->sortBy('dayNumber', 'asc');
  foreach ($dayPages as $dayPage) {
    $dayNumber = $dayPage->dayNumber()->or($dayPage->num())->value();
    $date = $dayPage->date()->value();
    $dateFull = $dayPage->dateFull()->value();
    $inClass = $dayPage->inClass()->value();
    $forNextWeek = $dayPage->forNextWeek()->value();
    
    // Build JSON structure compatible with existing popup format
    $layoutArray = [
      'id' => 'day-' . $dayNumber,
      'attrs' => [],
      'columns' => [[
        'id' => 'day-' . $dayNumber . '-col',
        'width' => '1/1',
        'blocks' => [
          [
            'id' => 'day-' . $dayNumber . '-date',
            'type' => 'heading',
            'isHidden' => false,
            'content' => [
              'level' => 'h2',
              'text' => $date,
              'customid' => '',
              'customclass' => 'week-date'
            ]
          ],
          [
            'id' => 'day-' . $dayNumber . '-date-full',
            'type' => 'heading',
            'isHidden' => false,
            'content' => [
              'level' => 'h3',
              'text' => $dateFull ?: $date,
              'customid' => '',
              'customclass' => 'week-date-full'
            ]
          ],
          [
            'id' => 'day-' . $dayNumber . '-inclass-head',
            'type' => 'heading',
            'isHidden' => false,
            'content' => [
              'level' => 'h4',
              'text' => 'In class',
              'customid' => '',
              'customclass' => 'section-head'
            ]
          ],
          [
            'id' => 'day-' . $dayNumber . '-inclass',
            'type' => 'text',
            'isHidden' => false,
            'content' => [
              'text' => $inClass,
              'customid' => '',
              'customclass' => 'in-class-list'
            ]
          ],
          [
            'id' => 'day-' . $dayNumber . '-homework-head',
            'type' => 'heading',
            'isHidden' => false,
            'content' => [
              'level' => 'h4',
              'text' => 'For next week',
              'customid' => '',
              'customclass' => 'section-head'
            ]
          ],
          [
            'id' => 'day-' . $dayNumber . '-homework',
            'type' => 'text',
            'isHidden' => false,
            'content' => [
              'text' => $forNextWeek,
              'customid' => '',
              'customclass' => 'homework-list'
            ]
          ]
        ]
      ]]
    ];
    
    $days[] = [
      'number' => $dayNumber,
      'date' => trim($date),
      'sectionId' => 'day-' . $dayNumber,
      'json' => json_encode($layoutArray, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
    ];
  }
} else {
  // Fallback to layout JSON parsing (old structure)
  // Get layout data using Kirby's API - convert layouts to array
  $layoutField = $page->layout();

// Debug: check what we have
$fieldValue = $layoutField->value();
$fieldIsEmpty = $layoutField->isEmpty();
$fieldExists = $layoutField ? true : false;

// Check if layout field exists and has content
if (!$fieldExists || $fieldIsEmpty) {
  // Debug: try to see what we have
  $debugInfo = 'Layout field is empty or missing. Value type: ' . gettype($fieldValue) . ', Value length: ' . (is_string($fieldValue) ? strlen($fieldValue) : 'N/A');
} else {
  // The field value is a JSON string, so we need to parse it first
  // Try to get layouts - toLayouts() should handle JSON strings, but if not, parse manually
  $layouts = $layoutField->toLayouts();
  $layoutCount = $layouts->count();
  
  // If toLayouts() returns 0, try parsing the JSON directly
  if ($layoutCount === 0 && is_string($fieldValue)) {
    // Clean the JSON string
    $cleanJson = trim($fieldValue);
    
    // If JSON is incomplete (doesn't end with ]), try to extract what we can
    // by finding complete layout objects
    if (substr($cleanJson, -1) !== ']') {
      // Try to extract complete layout objects using regex
      // Match each complete layout object: {"attrs":...,"columns":...,"id":"..."}
      preg_match_all('/\{"attrs":\[.*?\],"columns":\[.*?\],"id":"[^"]+"\}/s', $cleanJson, $matches);
      if (!empty($matches[0])) {
        // Reconstruct a valid JSON array from matched layouts
        $cleanJson = '[' . implode(',', $matches[0]) . ']';
      }
    }
    
    // Try PHP's json_decode
    $layoutData = json_decode($cleanJson, true);
    $jsonError = json_last_error();
    
    if ($jsonError !== JSON_ERROR_NONE) {
      // If still failing, try reading the file directly
      try {
        $contentFile = $page->storage()->contentFile();
        if (file_exists($contentFile)) {
          $fileContent = file_get_contents($contentFile);
          // Extract Layout field value
          if (preg_match('/^Layout:\s*(.+)$/ms', $fileContent, $fileMatches)) {
            $fileJson = trim($fileMatches[1]);
            // Try to complete the JSON if it's truncated
            if (substr($fileJson, -1) !== ']') {
              // Find the last complete layout object and close the array
              $lastComplete = strrpos($fileJson, '}],"id":"');
              if ($lastComplete !== false) {
                $lastComplete = strpos($fileJson, '}', $lastComplete) + 1;
                $fileJson = substr($fileJson, 0, $lastComplete) . ']';
              }
            }
            $layoutData = json_decode($fileJson, true);
            $jsonError = json_last_error();
          }
        }
      } catch (\Throwable $e) {
        // Ignore file read errors
      }
    }
    
    if ($jsonError !== JSON_ERROR_NONE) {
      $debugInfo = "JSON decode error: " . json_last_error_msg() . " (code: $jsonError)";
    } else if ($layoutData && is_array($layoutData) && !empty($layoutData)) {
      $debugInfo = "JSON parsed successfully. Found " . count($layoutData) . " layout rows.";
      $blocksChecked = 0;
      $weekDateBlocksFound = 0;
      // Manually process the parsed JSON
      foreach ($layoutData as $layoutRow) {
        $sectionId = $layoutRow['id'] ?? '';
        
        // Skip the title row
        if (strpos($sectionId, 'title') !== false) {
          continue;
        }
        
        $date = null;
        
        // Look through columns and blocks for week-date
        if (isset($layoutRow['columns']) && is_array($layoutRow['columns'])) {
          foreach ($layoutRow['columns'] as $column) {
            if (isset($column['blocks']) && is_array($column['blocks'])) {
              foreach ($column['blocks'] as $block) {
                // Check if this is a week-date heading block
                if (isset($block['type']) && $block['type'] === 'heading') {
                  $blocksChecked++;
                  $content = $block['content'] ?? [];
                  $customClass = $content['customclass'] ?? $content['customClass'] ?? '';
                  
                  // Check if it's a week-date block (not week-date-full)
                  if (strtolower(trim($customClass)) === 'week-date') {
                    $weekDateBlocksFound++;
                    $date = $content['text'] ?? '';
                    if ($date && !empty(trim($date))) {
                      break 2; // Break out of both loops
                    }
                  }
                  // Also check by block ID pattern as backup
                  $blockId = $block['id'] ?? '';
                  if (!$date && strpos($blockId, '-date') !== false && 
                      strpos($blockId, 'week-') !== false &&
                      strpos($blockId, '-date-full') === false) {
                    $date = $content['text'] ?? '';
                    if ($date && !empty(trim($date))) {
                      break 2;
                    }
                  }
                }
              }
            }
          }
        }
        
        // If we found a date, add it as a day
        if ($date && !empty(trim($date))) {
          $days[] = [
            'number' => $dayNumber++,
            'date' => trim($date),
            'sectionId' => $sectionId,
            'json' => json_encode($layoutRow, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
          ];
        }
      }
      $debugInfo .= " Checked $blocksChecked heading blocks, found $weekDateBlocksFound week-date blocks, extracted " . count($days) . " days.";
    } else {
      $debugInfo = "JSON decode returned null or empty array. Type: " . gettype($layoutData) . ", Count: " . (is_array($layoutData) ? count($layoutData) : 'N/A');
    }
  } else if ($layoutCount > 0) {
  // Loop through each layout row using Kirby's API
  foreach ($layouts as $layout) {
    $sectionId = $layout->id();
    
    // Skip the title row
    if (strpos($sectionId, 'title') !== false) {
      continue;
    }
    
    $date = null;
    
    // Look through columns and blocks for week-date
    foreach ($layout->columns() as $column) {
      foreach ($column->blocks() as $block) {
        // Check if this is a week-date heading block
        if ($block->type() === 'heading') {
          // Get custom class from block - try both methods
          $customClass = $block->customClass()->or('')->value();
          
          // Also check block ID pattern as backup
          $blockId = $block->id();
          $isWeekDate = (
            strtolower(trim($customClass)) === 'week-date' ||
            (strpos($blockId, '-date') !== false && 
             strpos($blockId, 'week-') !== false &&
             strpos($blockId, '-date-full') === false)
          );
          
          if ($isWeekDate) {
            $date = $block->text()->value();
            if ($date && !empty(trim($date))) {
              break 2; // Break out of both loops
            }
          }
        }
      }
    }
    
    // If we found a date, add it as a day
    if ($date && !empty(trim($date))) {
      // Convert layout to array for JSON encoding
      $layoutArray = [
        'id' => $layout->id(),
        'attrs' => $layout->attrs()->toArray(),
        'columns' => []
      ];
      foreach ($layout->columns() as $column) {
        $layoutArray['columns'][] = [
          'id' => $column->id(),
          'width' => $column->span(),
          'blocks' => []
        ];
        foreach ($column->blocks() as $block) {
          $layoutArray['columns'][count($layoutArray['columns']) - 1]['blocks'][] = $block->toArray();
        }
      }
      
      $days[] = [
        'number' => $dayNumber++,
        'date' => trim($date),
        'sectionId' => $sectionId,
        'json' => json_encode($layoutArray, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
      ];
    }
  }
  } else {
    $debugInfo = "Layout field exists but toLayouts() returned 0 layouts. Field value type: " . gettype($layoutField->value());
  }
}
} // End of fallback to layout JSON
?>

<?php if (!empty($days)): ?>
<div class="agenda-days-grid">
  <?php foreach ($days as $index => $day): ?>
    <a href="#<?= esc($day['sectionId'], 'attr') ?>" class="day-box <?= $index === 0 ? 'active' : '' ?>" data-day="<?= $day['number'] ?>" data-json="<?= esc(base64_encode($day['json'] ?? ''), 'attr') ?>" data-date="<?= esc($day['date'], 'attr') ?>">
      <span class="day-number"><?= $day['number'] ?></span>
      <?php if ($day['number'] === 1): ?>
        <span class="day-date"><?= esc($day['date']) ?></span>
      <?php endif; ?>
    </a>
  <?php endforeach; ?>
</div>

<!-- Day Content Popup Modal -->
<div id="day-popup" class="day-popup" style="display: none;">
  <div class="day-popup-content">
    <div class="day-popup-header">
      <h2 id="day-popup-date"></h2>
      <button class="day-popup-close" id="day-popup-close">&times;</button>
    </div>
    <div class="day-popup-body" id="day-popup-body">
      <!-- Content will be inserted here -->
    </div>
  </div>
</div>

<script>
(function() {
  const dayBoxes = document.querySelectorAll('.day-box');
  const popup = document.getElementById('day-popup');
  const popupClose = document.getElementById('day-popup-close');
  const popupDate = document.getElementById('day-popup-date');
  const popupBody = document.getElementById('day-popup-body');
  
  function formatDayContent(jsonObj) {
    let html = '';
    let currentSection = null;
    let inClassContent = '';
    let forNextWeekContent = '';
    
    // Look through columns and blocks
    if (jsonObj.columns && Array.isArray(jsonObj.columns)) {
      jsonObj.columns.forEach(function(column) {
        if (column.blocks && Array.isArray(column.blocks)) {
          column.blocks.forEach(function(block, index) {
            if (block.type === 'heading' && block.content) {
              const customClass = (block.content.customclass || block.content.customClass || '').toLowerCase();
              const text = (block.content.text || '').toLowerCase();
              
              // Check if this is a section header
              if (customClass === 'section-head' || customClass.includes('section-head')) {
                if (text.includes('in class')) {
                  currentSection = 'inclass';
                } else if (text.includes('for next week') || text.includes('homework')) {
                  currentSection = 'homework';
                }
              }
            } else if (block.type === 'text' && block.content) {
              const customClass = (block.content.customClass || block.content.customclass || '').toLowerCase();
              const text = block.content.text || '';
              
              // Check if this block belongs to a section based on custom class
              if (customClass.includes('inclass') || customClass.includes('in-class')) {
                inClassContent = text;
              } else if (customClass.includes('homework') || customClass.includes('for-next-week')) {
                forNextWeekContent = text;
              } else if (currentSection === 'inclass') {
                // If we're in the inclass section, this text belongs to it
                inClassContent = text;
                currentSection = null; // Reset after capturing
              } else if (currentSection === 'homework') {
                // If we're in the homework section, this text belongs to it
                forNextWeekContent = text;
                currentSection = null; // Reset after capturing
              }
            }
          });
        }
      });
    }
    
    // Build HTML
    if (inClassContent) {
      html += '<div class="day-popup-section">';
      html += '<h3>In class</h3>';
      html += '<div class="day-popup-text">' + inClassContent + '</div>';
      html += '</div>';
    }
    
    if (forNextWeekContent) {
      html += '<div class="day-popup-section">';
      html += '<h3>For next week</h3>';
      html += '<div class="day-popup-text">' + forNextWeekContent + '</div>';
      html += '</div>';
    }
    
    return html || '<p>No content available for this day.</p>';
  }
  
  dayBoxes.forEach(function(box) {
    box.addEventListener('click', function(e) {
      const jsonEncoded = this.getAttribute('data-json');
      const day = this.getAttribute('data-day');
      const date = this.getAttribute('data-date');
      
      if (jsonEncoded) {
        e.preventDefault();
        try {
          // Decode base64 and parse JSON
          const jsonString = atob(jsonEncoded);
          const jsonObj = JSON.parse(jsonString);
          
          // Format and display content
          popupDate.textContent = date;
          popupBody.innerHTML = formatDayContent(jsonObj);
          popup.style.display = 'flex';
          document.body.style.overflow = 'hidden';
        } catch (err) {
          console.error('Error parsing JSON:', err);
          // Fallback: show date only
          popupDate.textContent = date;
          popupBody.innerHTML = '<p>Error loading content</p>';
          popup.style.display = 'flex';
          document.body.style.overflow = 'hidden';
        }
      }
    });
  });
  
  function closePopup() {
    popup.style.display = 'none';
    document.body.style.overflow = '';
  }
  
  popupClose.addEventListener('click', closePopup);
  
  popup.addEventListener('click', function(e) {
    if (e.target === popup) {
      closePopup();
    }
  });
  
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && popup.style.display === 'flex') {
      closePopup();
    }
  });
})();
</script>
<?php endif; ?>

