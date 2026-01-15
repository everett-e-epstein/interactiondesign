<?php
/*
  Snippets are a great way to store code snippets for reuse
  or to keep your templates clean.

  This header snippet is reused in all templates.
  It fetches information from the `site.txt` content file
  and contains the site navigation.

  More about snippets:
  https://getkirby.com/docs/guide/templates/snippets
*/
?>
<!DOCTYPE html>
<html lang="en">
<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">

  <?php
  /*
    In the title tag we show the title of our
    site and the title of the current page
  */
  ?>
  <title><?= $site->title()->esc() ?> | <?= $page->title()->esc() ?></title>

  <?php
  /*
    Stylesheets can be included using the `css()` helper.
    Kirby also provides the `js()` helper to include script file.
    More Kirby helpers: https://getkirby.com/docs/reference/templates/helpers
  */
  ?>

  <?= js([
    'assets/js/jquery.js',
    'assets/js/schedule.js'
  ]) ?>

  <?= css([
    'assets/css/prism.css',
    'assets/css/lightbox.css',
    'assets/css/index.css',
    '@auto'
  ]) ?>


<link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
<link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>
<script type="text/javascript" src="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
				

<!-- <script type="text/javascript">
// <![CDATA[
var colour="#000000";
var sparkles=120;

/****************************
*  Tinkerbell Magic Sparkle *
* (c) 2005 mf2fm web-design *
*  http://www.mf2fm.com/rv  *
* DON'T EDIT BELOW THIS BOX *
****************************/
var x=ox=400;
var y=oy=300;
var swide=800;
var shigh=600;
var sleft=sdown=0;
var tiny=new Array();
var star=new Array();
var starv=new Array();
var starx=new Array();
var stary=new Array();
var tinyx=new Array();
var tinyy=new Array();
var tinyv=new Array();

window.onload=function() { if (document.getElementById) {
  var i, rats, rlef, rdow;
  for (var i=0; i<sparkles; i++) {
    var rats=createDiv(3, 3);
    rats.style.visibility="hidden";
    document.body.appendChild(tiny[i]=rats);
    starv[i]=0;
    tinyv[i]=0;
    var rats=createDiv(5, 5);
    rats.style.backgroundColor="transparent";
    rats.style.visibility="hidden";
    var rlef=createDiv(1, 5);
    var rdow=createDiv(5, 1);
    rats.appendChild(rlef);
    rats.appendChild(rdow);
    rlef.style.top="2px";
    rlef.style.left="0px";
    rdow.style.top="0px";
    rdow.style.left="2px";
    document.body.appendChild(star[i]=rats);
  }
  set_width();
  sparkle();
}}

function sparkle() {
  var c;
  if (x!=ox || y!=oy) {
    ox=x;
    oy=y;
    for (c=0; c<sparkles; c++) if (!starv[c]) {
      star[c].style.left=(starx[c]=x)+"px";
      star[c].style.top=(stary[c]=y)+"px";
      star[c].style.clip="rect(0px, 5px, 5px, 0px)";
      star[c].style.visibility="visible";
      starv[c]=50;
      break;
    }
  }
  for (c=0; c<sparkles; c++) {
    if (starv[c]) update_star(c);
    if (tinyv[c]) update_tiny(c);
  }
  setTimeout("sparkle()", 40);
}

function update_star(i) {
  if (--starv[i]==25) star[i].style.clip="rect(1px, 4px, 4px, 1px)";
  if (starv[i]) {
    stary[i]+=1+Math.random()*3;
    if (stary[i]<shigh+sdown) {
      star[i].style.top=stary[i]+"px";
      starx[i]+=(i%5-2)/5;
      star[i].style.left=starx[i]+"px";
    }
    else {
      star[i].style.visibility="hidden";
      starv[i]=0;
      return;
    }
  }
  else {
    tinyv[i]=50;
    tiny[i].style.top=(tinyy[i]=stary[i])+"px";
    tiny[i].style.left=(tinyx[i]=starx[i])+"px";
    tiny[i].style.width="2px";
    tiny[i].style.height="2px";
    star[i].style.visibility="hidden";
    tiny[i].style.visibility="visible"
  }
}

function update_tiny(i) {
  if (--tinyv[i]==25) {
    tiny[i].style.width="1px";
    tiny[i].style.height="1px";
  }
  if (tinyv[i]) {
    tinyy[i]+=1+Math.random()*3;
    if (tinyy[i]<shigh+sdown) {
      tiny[i].style.top=tinyy[i]+"px";
      tinyx[i]+=(i%5-2)/5;
      tiny[i].style.left=tinyx[i]+"px";
    }
    else {
      tiny[i].style.visibility="hidden";
      tinyv[i]=0;
      return;
    }
  }
  else tiny[i].style.visibility="hidden";
}

document.onmousemove=mouse;
function mouse(e) {
  set_scroll();
  y=(e)?e.pageY:event.y+sdown;
  x=(e)?e.pageX:event.x+sleft;
}

function set_scroll() {
  if (typeof(self.pageYOffset)=="number") {
    sdown=self.pageYOffset;
    sleft=self.pageXOffset;
  }
  else if (document.body.scrollTop || document.body.scrollLeft) {
    sdown=document.body.scrollTop;
    sleft=document.body.scrollLeft;
  }
  else if (document.documentElement && (document.documentElement.scrollTop || document.documentElement.scrollLeft)) {
    sleft=document.documentElement.scrollLeft;
	sdown=document.documentElement.scrollTop;
  }
  else {
    sdown=0;
    sleft=0;
  }
}

window.onresize=set_width;
function set_width() {
  if (typeof(self.innerWidth)=="number") {
    swide=self.innerWidth;
    shigh=self.innerHeight;
  }
  else if (document.documentElement && document.documentElement.clientWidth) {
    swide=document.documentElement.clientWidth;
    shigh=document.documentElement.clientHeight;
  }
  else if (document.body.clientWidth) {
    swide=document.body.clientWidth;
    shigh=document.body.clientHeight;
  }
}

function createDiv(height, width) {
  var div=document.createElement("div");
  div.style.position="absolute";
  div.style.height=height+"px";
  div.style.width=width+"px";
  div.style.overflow="hidden";
  div.style.backgroundColor=colour;
  return (div);
}
// ]]>
</script> -->



  <?php
  /*
    The `url()` helper is a great way to create reliable
    absolute URLs in Kirby that always start with the
    base URL of your site.
  */
  ?>
  <link rel="shortcut icon" type="image/x-icon" href="<?= url('favicon.ico') ?>">
  <link rel="shortcut icon" href="favicon.ico">
  <link rel="apple-touch-icon" sizes="60x60" href="apple-touch-icon.png">
  <link rel="icon" type="image/png" href="favicon-16x16.png" sizes="16x16">
  <link rel="icon" type="image/png" href="favicon-32x32.png" sizes="32x32">
  </head>
<body>

  <header class="header">
    <?php
    /*
      We use `$site->url()` to create a link back to the homepage
      for the logo and `$site->title()` as a temporary logo. You
      probably want to replace this with an SVG.
    */
    ?>

    <div class="nav-bar">
    <a class="logo" href="<?= $site->url() ?>">
    <!-- <h1 class="wavey"> -->
       <?= $site->title()->esc() ?> 
    <!-- </h1> -->
    </a>
  
    </div>
  
    <div class="desktop-nav">
     <div class="nav-column nav-column-left">
       <a href="<?= $site->url() ?>" class="nav-logo">Local, Software</a>
     </div>

     <div class="nav-column nav-column-center">
       <?php 
       // Get agenda page first to count days
       $agendaPage = $site->find('1_agenda') ?? $site->find('agenda') ?? $site->children()->find('1_agenda') ?? $site->children()->find('agenda');
       $totalDays = 0;
       $days = [];
       
       if ($agendaPage):
         // First, try to get days from child pages (new structure)
         $dayPages = $agendaPage->children()->filter(function($child) {
           return $child->intendedTemplate()->value() === 'agenda-day' || 
                  $child->blueprint()->name() === 'pages/agenda-day';
         });
         if ($dayPages->count() > 0):
           // Use child pages
           $dayPages = $dayPages->sortBy('dayNumber', 'asc');
           foreach ($dayPages as $dayPage):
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
           endforeach;
           $totalDays = count($days);
         elseif ($agendaPage->layout()->isNotEmpty()):
           // Fallback to layout JSON parsing (old structure)
           $layoutField = $agendaPage->layout();
           if (!$layoutField->isEmpty()):
             $layouts = $layoutField->toLayouts();
             $dayNumber = 1;
             foreach ($layouts as $layout):
               $sectionId = $layout->id();
               if (strpos($sectionId, 'title') !== false) continue;
               
               $date = null;
               foreach ($layout->columns() as $column):
                 foreach ($column->blocks() as $block):
                   if ($block->type() === 'heading'):
                     $customClass = $block->customClass()->or('')->value();
                     $blockId = $block->id();
                     $isWeekDate = (
                       strtolower(trim($customClass)) === 'week-date' ||
                       (strpos($blockId, '-date') !== false &&
                        strpos($blockId, 'week-') !== false &&
                        strpos($blockId, '-date-full') === false)
                     );
                     if ($isWeekDate):
                       $date = $block->text()->value();
                       if ($date && !empty(trim($date))) break 2;
                     endif;
                   endif;
                 endforeach;
               endforeach;
               
               if ($date && !empty(trim($date))):
                 // Convert layout to array for JSON encoding
                 $layoutArray = [
                   'id' => $layout->id(),
                   'attrs' => $layout->attrs()->toArray(),
                   'columns' => []
                 ];
                 foreach ($layout->columns() as $column):
                   $layoutArray['columns'][] = [
                     'id' => $column->id(),
                     'width' => $column->span(),
                     'blocks' => []
                   ];
                   foreach ($column->blocks() as $block):
                     $layoutArray['columns'][count($layoutArray['columns']) - 1]['blocks'][] = $block->toArray();
                   endforeach;
                 endforeach;
                 
                 $days[] = [
                   'number' => $dayNumber++,
                   'date' => trim($date),
                   'sectionId' => $sectionId,
                   'json' => json_encode($layoutArray, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
                 ];
               endif;
             endforeach;
             $totalDays = count($days);
           endif;
         endif;
       endif;
       
       // Project day ranges mapping (start day, end day)
       // Format: 'project-slug' => [start_day, end_day]
       $projectRanges = [
         'localhost' => [1, 7],   // Private Utility spans days 1-7
         'privateutility' => [8, 13],  // Adjust as needed
         'publicutility' => [14, 24], // Adjust as needed
         'database' => [25, 31], // Adjust as needed
       ];
       ?>
       
       <?php if ($totalDays > 0): ?>
         <div class="nav-projects-agenda-wrapper">
           <div class="nav-projects-agenda-left">
             <div class="nav-projects-section">
               <span class="nav-label">Projects</span>
               <div class="nav-projects-agenda-grid" style="--total-days: <?= $totalDays ?>">
                <?php 
                // Get projects and display their subheadlines
                $projectsPage = $site->find('1_projects') ?? $site->find('projects');
                if ($projectsPage):
                  // Get all children (both listed and drafts if needed)
                  $projects = $projectsPage->children();
                  // Sort projects by their grid position (startDay) instead of slug
                  // This ensures they render in the correct visual order
                  $projectsArray = [];
                  foreach ($projects as $project):
                    $slug = $project->slug();
                    $startDay = isset($projectRanges[$slug]) ? $projectRanges[$slug][0] : 999; // Put unmapped projects at the end
                    $projectsArray[] = ['project' => $project, 'startDay' => $startDay];
                  endforeach;
                  // Sort by startDay
                  usort($projectsArray, function($a, $b) {
                    return $a['startDay'] <=> $b['startDay'];
                  });
                  foreach ($projectsArray as $item):
                    $project = $item['project'];
                     // Get subheadline, fallback to title if subheadline is empty
                     $displayText = $project->subheadline()->isNotEmpty() ? $project->subheadline()->esc() : $project->title()->esc();
                     $slug = $project->slug();
                     $startDay = isset($projectRanges[$slug]) ? $projectRanges[$slug][0] : null;
                     $endDay = isset($projectRanges[$slug]) ? $projectRanges[$slug][1] : null;
                     
                     if ($startDay && $endDay):
                       $span = $endDay - $startDay + 1;
                       $gridColumn = $startDay;
                 ?>
                     <a class="schedule project-box" 
                        href="<?= $project->url() ?>" 
                        style="grid-column: <?= $gridColumn ?> / span <?= $span ?>;">
                       <?= $displayText ?>
                     </a>
                 <?php 
                     else:
                 ?>
                     <a class="schedule" href="<?= $project->url() ?>"><?= $displayText ?></a>
                 <?php 
                     endif;
                   endforeach;
                 else: ?>
                   <!-- Fallback to hardcoded links if projects page not found -->
                   <a class="schedule" href="/projects/localhost">Project 1</a>
                   <a class="schedule" href="/projects/privateutility">Project 2</a>
                   <a class="schedule" href="/projects/publicutility">Project 3</a>
                   <a class="schedule" href="/projects/database">Project 4</a>
                 <?php endif; ?>
               </div>
             </div>
             
             <div class="nav-agenda-section">
               <span class="nav-label">Agenda</span>
               <div class="nav-projects-agenda-grid" style="--total-days: <?= $totalDays ?>">
                 <?php foreach ($days as $index => $day): ?>
                   <a href="#<?= esc($day['sectionId'], 'attr') ?>" 
                      class="day-box <?= $index === 0 ? 'active' : '' ?>" 
                      data-day="<?= $day['number'] ?>" 
                      data-json="<?= esc(base64_encode($day['json'] ?? ''), 'attr') ?>"
                      data-date="<?= esc($day['date'], 'attr') ?>"
                      style="grid-column: <?= $day['number'] ?>;">
                     <span class="day-number"><?= $day['number'] ?></span>
                     <?php if ($day['number'] === 1): ?>
                       <span class="day-date"><?= esc($day['date']) ?></span>
                     <?php endif; ?>
                   </a>
                 <?php endforeach; ?>
               </div>
             </div>
           </div>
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
                         inClassContent += text;
                       } else if (customClass.includes('homework') || customClass.includes('for-next-week')) {
                         forNextWeekContent += text;
                       } else if (currentSection === 'inclass') {
                         inClassContent += text;
                       } else if (currentSection === 'homework') {
                         forNextWeekContent += text;
                       }
                     }
                   });
                 }
               });
             }
             
             // Build HTML structure
             if (inClassContent || forNextWeekContent) {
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
             } else {
               html = '<p>No content available for this day.</p>';
             }
             
             return html;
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
           
           if (popupClose) {
             popupClose.addEventListener('click', closePopup);
           }
           
           if (popup) {
             popup.addEventListener('click', function(e) {
               if (e.target === popup) {
                 closePopup();
               }
             });
           }
           
           document.addEventListener('keydown', function(e) {
             if (e.key === 'Escape' && popup && popup.style.display === 'flex') {
               closePopup();
             }
           });
         })();
         </script>
       <?php else: ?>
         <!-- Fallback if no agenda days found -->
         <div class="nav-projects-section">
           <span class="nav-label">Projects</span>
           <div class="nav-projects-row">
             <?php 
             $projectsPage = $site->find('1_projects') ?? $site->find('projects');
             if ($projectsPage):
               $projects = $projectsPage->children();
               $projects = $projects->sortBy('slug', 'asc');
               foreach ($projects as $project): 
                 $displayText = $project->subheadline()->isNotEmpty() ? $project->subheadline()->esc() : $project->title()->esc();
             ?>
               <a class="schedule" href="<?= $project->url() ?>"><?= $displayText ?></a>
             <?php endforeach; 
             endif; ?>
           </div>
         </div>
       <?php endif; ?>
     </div>

     <div class="nav-column nav-column-right">
     <a href="https://docs.google.com/spreadsheets/d/1y7hk4Y8W1RmIx78IxUlP4_TSUSzRZmFqTeuxyCPoIw8/edit?usp=sharing" 
        target="_blank" 
        class="office-hours-pill">
       Office Hours
     </a>
     <div class="dropdown">
         <button class="dropbtn" id="people-dropdown-btn">
           <span>People</span>
           <span class="dropdown-arrow">▶</span>
         </button>
         <div class="dropdown-content" id="people-dropdown">
           <a class="person-link" href="https://callieutkp1.glitch.me/">Sophia</a>
           <a class="person-link" href="https://brandonutkp1.glitch.me/">Daya</a>
           <a class="person-link" href="https://perryutkp1.glitch.me/">Paige</a>
           <a class="person-link" href="https://mkutkp1.glitch.me/">Raegan</a>
           <a class="person-link" href="https://carolineutkp1.glitch.me/">Sam</a>
           <a class="person-link" href="https://kennedyutkp1.glitch.me/">Zach</a>
           <a class="person-link" href="https://kadynutkp1.glitch.me/">Abigail</a>
           <a class="person-link" href="https://juliautkp1.glitch.me/">Amelie</a>
           <a class="person-link" href="https://rachelutkp1.glitch.me/">Anna</a>
           <a class="person-link" href="https://zachutkp1.glitch.me/">Kian</a>
           <a class="person-link" href="https://tallulahutkp1.glitch.me/">Madison</a>
           <a class="person-link" href="https://rowanutkp1.glitch.me/">Lila</a>
           <a class="person-link" href="https://lailahutkp1.glitch.me/">Izzie</a>
           <a class="person-link" href="https://brookeutkp1.glitch.me/">Addison</a>
           <a class="person-link" href="https://macyutkp1.glitch.me/">Isabella</a>
           <a class="person-link" href="https://corautkp1.glitch.me/">Odie</a>
           <a class="person-link" href="https://lailahutkp1.glitch.me/">Diego</a>
           <a class="person-link" href="https://brookeutkp1.glitch.me/">Madi</a>
           <a class="person-link" href="https://macyutkp1.glitch.me/">Katelyn</a>
         </div>
          </div>
      </div>
    </div>


  


    <nav class="menu">
      <?php
      /*
        In the menu, we only fetch listed pages,
        i.e. the pages that have a prepended number
        in their foldername.

        We do not want to display links to unlisted
        `error`, `home`, or `sandbox` pages.

        More about page status:
        https://getkirby.com/docs/reference/panel/blueprints/page#statuses
      */
      ?>
    
      <!-- <?php foreach ($site->children()->listed() as $item): ?>
      <a <?php e($item->isOpen(), 'aria-current="page"') ?> href="<?= $item->url() ?>"><?= $item->title()->esc() ?></a>
      <?php endforeach ?> -->
      

     <div class="site-info">
 
        UTK Spring 2025 <br>
        <!-- Interaction Design <br> -->
        GRDS 256 <br>
        M/W, 12:40–4:00 <br>
        Everett Epstein
        eepstein@utk.edu <br>
   
       
      </div>
    </nav>

    <nav class="mobile-menu">

 
<div id="nav-icon" class="">
    <span></span>
    <span></span> 
    <span></span>
</div> 

    <div id="about">
      <ul class="about-text mobile-projects-list">
        <?php 
        // Project day ranges mapping (start day, end day) - same as in nav
        $projectRanges = [
          'localhost' => [1, 7],
          'privateutility' => [8, 13],
          'publicutility' => [14, 24],
          'database' => [25, 31],
        ];
        
        // Get projects for mobile menu
        $projectsPage = $site->find('1_projects') ?? $site->find('projects');
        if ($projectsPage):
          $projects = $projectsPage->children();
          // Sort projects by their grid position (startDay) if available
          $projectsArray = [];
          foreach ($projects as $project):
            $slug = $project->slug();
            $startDay = isset($projectRanges[$slug]) ? $projectRanges[$slug][0] : 999;
            $projectsArray[] = ['project' => $project, 'startDay' => $startDay];
          endforeach;
          // Sort by startDay
          usort($projectsArray, function($a, $b) {
            return $a['startDay'] <=> $b['startDay'];
          });
          foreach ($projectsArray as $item):
            $project = $item['project'];
            $displayText = $project->subheadline()->isNotEmpty() ? $project->subheadline()->esc() : $project->title()->esc();
        ?>
          <li><a href="<?= $project->url() ?>"><?= $displayText ?></a></li>
        <?php 
          endforeach;
        else: ?>
          <!-- Fallback to hardcoded links if projects page not found -->
          <li><a href="/projects/localhost">Project 1</a></li>
          <li><a href="/projects/privateutility">Project 2</a></li>
          <li><a href="/projects/publicutility">Project 3</a></li>
          <li><a href="/projects/database">Project 4</a></li>
        <?php endif; ?>
      </ul>
    </div>

    </nav>
   
  </header>

  


  <script>
      $(document).ready(function() {
        $("#nav-icon").click(function(){
          $(this).toggleClass("open-icon");
          $("header").toggleClass("open");
          $("#about").toggleClass("open");
        });
        
        // Close menu when clicking outside
        $(document).click(function(e) {
          if (!$(e.target).closest('#nav-icon, #about').length) {
            $("#nav-icon").removeClass("open-icon");
            $("header").removeClass("open");
            $("#about").removeClass("open");
          }
        });
      });
  </script>

  <script>
  // People dropdown click handler
  (function() {
    const peopleBtn = document.getElementById('people-dropdown-btn');
    const peopleDropdown = document.getElementById('people-dropdown');
    const dropdownContainer = peopleBtn ? peopleBtn.closest('.dropdown') : null;
    
    if (peopleBtn && peopleDropdown && dropdownContainer) {
      peopleBtn.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        // Toggle dropdown
        peopleDropdown.classList.toggle('show');
        peopleBtn.classList.toggle('active');
        dropdownContainer.classList.toggle('active');
      });
      
      // Close dropdown when clicking outside
      document.addEventListener('click', function(e) {
        if (!dropdownContainer.contains(e.target)) {
          peopleDropdown.classList.remove('show');
          peopleBtn.classList.remove('active');
          dropdownContainer.classList.remove('active');
        }
      });
    }
  })();
  </script>

  <script>
  // Wandering letters animation for "Public(s)"
  (function() {
    const logo = document.querySelector('.nav-logo');
    if (!logo) return;
    
    const text = logo.textContent.trim();
    const letters = text.split('');
    
    // Wrap each letter in a span
    logo.innerHTML = letters.map((letter, index) => {
      if (letter === ' ') {
        return '<span class="letter" style="display: inline-block; width: 0.25em;">&nbsp;</span>';
      }
      return `<span class="letter" data-index="${index}">${letter}</span>`;
    }).join('');
    
    const letterSpans = Array.from(logo.querySelectorAll('.letter')).filter(span => span.textContent.trim() !== '');
    
    // Get header element for boundary constraints
    const header = document.querySelector('.header');
    if (!header) return;
    
    // Store original positions for each letter
    const originalPositions = [];
    const letterDimensions = [];
    letterSpans.forEach((span, index) => {
      const rect = span.getBoundingClientRect();
      originalPositions[index] = {
        x: rect.left,
        y: rect.top
      };
      letterDimensions[index] = {
        width: rect.width,
        height: rect.height
      };
    });
    
    const minDistance = 25; // Minimum distance between letters to prevent overlap
    const maxDistance = 60; // Maximum distance from original position
    
    function getHeaderBounds() {
      const headerRect = header.getBoundingClientRect();
      return {
        left: headerRect.left,
        right: headerRect.right,
        top: headerRect.top,
        bottom: headerRect.bottom,
        width: headerRect.width,
        height: headerRect.height
      };
    }
    
    function getNonOverlappingPosition(index, usedPositions) {
      let attempts = 0;
      const maxAttempts = 100; // Increased attempts
      const headerBounds = getHeaderBounds();
      const padding = 3; // Reduced padding
      
      // Get letter dimensions
      const letterWidth = letterDimensions[index].width || 10;
      const letterHeight = letterDimensions[index].height || 15;
      
      // Calculate available space in header
      const availableWidth = headerBounds.width - letterWidth - (padding * 2);
      const availableHeight = headerBounds.height - letterHeight - (padding * 2);
      
      while (attempts < maxAttempts) {
        // Random distance and angle
        const distance = Math.random() * (maxDistance - 10) + 10;
        const angle = Math.random() * Math.PI * 2;
        
        const offsetX = Math.cos(angle) * distance;
        const offsetY = Math.sin(angle) * distance;
        
        const newX = originalPositions[index].x + offsetX;
        const newY = originalPositions[index].y + offsetY;
        
        // Check if position is within header bounds (accounting for letter size)
        const withinBounds = newX >= headerBounds.left + padding &&
                            newX + letterWidth <= headerBounds.right - padding &&
                            newY >= headerBounds.top + padding &&
                            newY + letterHeight <= headerBounds.bottom - padding;
        
        if (!withinBounds) {
          attempts++;
          continue;
        }
        
        // Check if position overlaps with other letters
        let overlaps = false;
        for (let i = 0; i < usedPositions.length; i++) {
          const dx = newX - usedPositions[i].x;
          const dy = newY - usedPositions[i].y;
          const dist = Math.sqrt(dx * dx + dy * dy);
          
          if (dist < minDistance) {
            overlaps = true;
            break;
          }
        }
        
        if (!overlaps) {
          return {
            x: offsetX,
            y: offsetY,
            absoluteX: newX,
            absoluteY: newY
          };
        }
        
        attempts++;
      }
      
      // Fallback: return a position closer to original, clamped to header bounds
      const fallbackDistance = Math.random() * 15 + 5;
      const angle = Math.random() * Math.PI * 2;
      let fallbackX = originalPositions[index].x + Math.cos(angle) * fallbackDistance;
      let fallbackY = originalPositions[index].y + Math.sin(angle) * fallbackDistance;
      
      // Clamp fallback to header bounds
      fallbackX = Math.max(headerBounds.left + padding, Math.min(fallbackX, headerBounds.right - letterWidth - padding));
      fallbackY = Math.max(headerBounds.top + padding, Math.min(fallbackY, headerBounds.bottom - letterHeight - padding));
      
      return {
        x: fallbackX - originalPositions[index].x,
        y: fallbackY - originalPositions[index].y,
        absoluteX: fallbackX,
        absoluteY: fallbackY
      };
    }
    
    function wanderLetters() {
      if (letterSpans.length === 0) return;
      
      const usedPositions = [];
      const letterOffsets = [];
      
      // Recalculate original positions in case header moved
      letterSpans.forEach((span, index) => {
        const rect = span.getBoundingClientRect();
        originalPositions[index] = {
          x: rect.left,
          y: rect.top
        };
        // Update dimensions if needed
        if (!letterDimensions[index]) {
          letterDimensions[index] = {
            width: rect.width,
            height: rect.height
          };
        }
      });
      
      // Calculate all positions first to ensure no overlaps
      letterSpans.forEach((span, index) => {
        const position = getNonOverlappingPosition(index, usedPositions);
        letterOffsets[index] = position;
        usedPositions.push({
          x: position.absoluteX,
          y: position.absoluteY
        });
      });
      
      // Move letters to calculated positions
      letterSpans.forEach((span, index) => {
        const offset = letterOffsets[index];
        if (!offset) return; // Skip if no offset calculated
        
        // Stagger the animation - each letter starts moving slightly after the previous
        const delay = index * 80 + Math.random() * 200;
        
        const timeout1 = setTimeout(() => {
          if (span && span.style && isAnimating) {
            span.style.transform = `translate(${offset.x}px, ${offset.y}px)`;
          }
        }, delay);
        activeTimeouts.push(timeout1);
      });
      
      // Return letters to original positions after wandering (only if still hovering)
      const totalWanderTime = letterSpans.length * 80 + 2000;
      const holdTime = 2500;
      const returnDelay = totalWanderTime + holdTime;
      
      const returnTimeout = setTimeout(() => {
        if (!isAnimating) return; // Don't return if mouse has left
        letterSpans.forEach((span, index) => {
          const delay = index * 60 + Math.random() * 150;
          const timeout2 = setTimeout(() => {
            if (span && span.style && isAnimating) {
              span.style.transform = 'translate(0, 0)';
            }
          }, delay);
          activeTimeouts.push(timeout2);
        });
      }, returnDelay);
      activeTimeouts.push(returnTimeout);
    }
    
    // Wait for layout to be ready, then set up hover handlers
    let animationInterval = null;
    let isAnimating = false;
    let activeTimeouts = []; // Track all active timeouts to cancel them
    
    function resetLetters() {
      // Cancel all pending animations
      activeTimeouts.forEach(timeout => clearTimeout(timeout));
      activeTimeouts = [];
      
      // Immediately return all letters to original positions
      letterSpans.forEach((span, index) => {
        if (span && span.style) {
          span.style.transition = 'transform 0.3s ease-out';
          span.style.transform = 'translate(0, 0)';
        }
      });
    }
    
    function startAnimation() {
      if (isAnimating) return; // Prevent multiple simultaneous animations
      isAnimating = true;
      
      // Clear any existing timeouts
      activeTimeouts.forEach(timeout => clearTimeout(timeout));
      activeTimeouts = [];
      
      // Recalculate original positions
      letterSpans.forEach((span, index) => {
        const rect = span.getBoundingClientRect();
        originalPositions[index] = {
          x: rect.left,
          y: rect.top
        };
        letterDimensions[index] = {
          width: rect.width,
          height: rect.height
        };
        // Remove transition for instant movement during animation
        if (span && span.style) {
          span.style.transition = 'none';
        }
      });
      
      wanderLetters();
      
      // Repeat the animation every 10 seconds while hovering
      animationInterval = setInterval(() => {
        if (isAnimating) {
          wanderLetters();
        }
      }, 10000);
    }
    
    function stopAnimation() {
      isAnimating = false;
      if (animationInterval) {
        clearInterval(animationInterval);
        animationInterval = null;
      }
      // Return letters to original positions immediately
      resetLetters();
    }
    
    setTimeout(() => {
      // Recalculate original positions after layout
      letterSpans.forEach((span, index) => {
        const rect = span.getBoundingClientRect();
        originalPositions[index] = {
          x: rect.left,
          y: rect.top
        };
        letterDimensions[index] = {
          width: rect.width,
          height: rect.height
        };
      });
      
      // Set up hover handlers
      if (logo && letterSpans.length > 0) {
        logo.addEventListener('mouseenter', startAnimation);
        logo.addEventListener('mouseleave', stopAnimation);
      }
    }, 1000);
    
    // Recalculate positions on window resize
    let resizeTimeout;
    window.addEventListener('resize', () => {
      clearTimeout(resizeTimeout);
      resizeTimeout = setTimeout(() => {
        letterSpans.forEach((span, index) => {
          const rect = span.getBoundingClientRect();
          originalPositions[index] = {
            x: rect.left,
            y: rect.top
          };
          letterDimensions[index] = {
            width: rect.width,
            height: rect.height
          };
        });
      }, 250);
    });
  })();
  </script>

  <main class="main">

  <script>

  // $(".logo").hover(
  //   function() {
  //     // Function to execute when mouse enters the element
  //     updateText(text)
  //   },


    
// function updateText(text){

// let delay = 100;

// 	let h1 = document.getElementById("animated");

//       h1.innerHTML = text
//         .split("")
//         .map(letter => {
//           console.log(letter);
//           return `<span>` + letter + `</span>`;
//         })
//         .join("");

//       Array.from(h1.children).forEach((span, index) => {
//         setTimeout(() => {
//           span.classList.add("wavy");
//         }, index * 120 + delay);
//       });

// }

// document.getElementById('textField').addEventListener('input', (event)=>{
// 	updateText(event.target.value);
// })

// updateText("Interaction Design");

</script>