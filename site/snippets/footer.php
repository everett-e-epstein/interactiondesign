<?php
/*
  Snippets are a great way to store code snippets for reuse
  or to keep your templates clean.

  This footer snippet is reused in all templates.

  More about snippets:
  https://getkirby.com/docs/guide/templates/snippets
*/
?>
  </main>

  <footer class="footer">
    <div class="footer-content">
      <div class="footer-left">
        <div class="footer-toggle" id="footer-acknowledgements">
          <div class="footer-section">
            <span class="footer-triangle">▼</span>
            <span class="footer-label">acknowledgements</span>
          </div>
          <div class="footer-content-section">
            <p class="footer-text">
              Thanks to stacy kim, rosa mcelheny, matt flores, sasha portis, and chris hamamoto for their help with the course.
            </p>
          </div>
        </div>

        <div class="footer-toggle" id="footer-about">
          <div class="footer-section">
            <span class="footer-triangle">▼</span>
            <span class="footer-label">about this site</span>
          </div>
          <div class="footer-content-section">
            <p class="footer-text">
              The course materials for this site have been adapted from Rosa McElheny and Chris Hamamoto's iteration of Interaction Design. The site structure and materials are also influenced by the work of Laurel Schwulst, Aidan Quinlan, Sasha Portis, Elliott Cost, and previous iterations of Core 1 Interaction, Web Design, and Web Programming classes.
            </p>
            <p class="footer-text">
              This colophon has been adapted from Laurel Schwulst's colophon for Gifting at Princeton, Spring 2024. The site is built with <a href="https://getkirby.com/">Kirby</a> and <a href="https://www.cursor.com/">Cursor</a>.
            </p>
          </div>
        </div>

        <div class="footer-toggle" id="footer-copyright">
          <div class="footer-section">
            <span class="footer-triangle">▼</span>
            <span class="footer-label footer-copyright-box">copyright</span>
          </div>
          <div class="footer-content-section">
            <p class="footer-text">
              This site and its contents are the property of Everett Epstein.
            </p>
            <p class="footer-text">
              Copying or adapting teaching materials for personal educational projects is not permitted without explicit permission. Please email with your request and rationale. Any adaptations must include clear citation and a link back to this site.
            </p>
          </div>
        </div>
      </div>

      <div class="footer-right">
        <div class="footer-contact">
          everett epstein<br>
          <a href="mailto:eepstein@utk.edu">eepstein@utk.edu</a>
        </div>
      </div>
    </div>
  </footer>

  <?= js([
    'assets/js/prism.js',
    'assets/js/lightbox.js',
    'assets/js/index.js',
    '@auto'
  ]) ?>

  <script>
// Footer toggle functionality
(function() {
  function initFooterToggles() {
    const footerToggles = document.querySelectorAll('.footer-toggle');
    
    footerToggles.forEach(function(toggle) {
      // Skip if already initialized
      if (toggle.dataset.initialized) {
        return;
      }
      toggle.dataset.initialized = 'true';
      
      // Find the footer-section (clickable area)
      const footerSection = toggle.querySelector('.footer-section');
      if (!footerSection) {
        return;
      }
      
      // Add click handler to the footer-section
      footerSection.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        // Toggle the active class on the parent footer-toggle
        toggle.classList.toggle('active');
      });
    });
  }
  
  // Run when DOM is ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initFooterToggles);
  } else {
    initFooterToggles();
  }
})();
</script>

  <script>
(function(){
  var el = document.querySelectorAll(".wavey")[0];
  if (el) {
    var oldText = el.innerText;
    var newHtml = "";
    for (var i in el.innerText) { newHtml += ("<span style='animation-delay: " + i/10 + "s;'>" + oldText[i] + "</span>"); }
    el.innerHTML = newHtml;
  }
})();
</script>

<script>
// Removed - project-wavey and project-wavey2 are now converted to project-wavey3
// Animation is handled by the project-wavey3 dropdown arrow script below
</script>

<script>
// Add triangle arrow to .project-wavey3 elements (no wavey animation)
// Note: This only handles elements that aren't handled by the toggle handler below
(function(){
  function addDropdownArrows() {
    const wavey3Elements = document.querySelectorAll(".project-wavey3, h1.project-wavey3");
    wavey3Elements.forEach(function(el) {
      // Skip if already processed or if it's handled by toggle handler
      if (el.dataset.dropdownArrowAdded || el.dataset.toggleAttached) {
        return;
      }
      el.dataset.dropdownArrowAdded = 'true';
      
      // Remove any existing spans and add triangle arrow on the left
      const text = el.textContent.trim();
      el.innerHTML = '<span class="dropdown-arrow">▶</span><span>' + text + '</span>';
    });
  }
  
  // Run when DOM is ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', addDropdownArrows);
  } else {
    addDropdownArrows();
  }
  
  // Also run after a delay to catch dynamically loaded content
  setTimeout(addDropdownArrows, 500);
  setTimeout(addDropdownArrows, 1000);
})();
</script>

<script>
// Generic toggle handler for .project-wavey3 elements
// Maps heading IDs to their corresponding sections to toggle
(function() {
  // Map of heading IDs to section classes they should toggle
  const toggleMap = {
    'crit-philosophy-id': '.crit-philosophy',
    'course-assessment-id': '.section2',
    'policies-id': '.policies'
  };
  
  function initToggleHandlers() {
    // Initialize: hide all toggleable sections on page load
    Object.values(toggleMap).forEach(function(selector) {
      const elements = document.querySelectorAll(selector);
      elements.forEach(function(el) {
        el.classList.add('hidden');
      });
    });
    
    // Find headings by ID (more reliable than class)
    Object.keys(toggleMap).forEach(function(headingId) {
      const headingEl = document.getElementById(headingId);
      if (!headingEl) {
        return;
      }
      
      // Skip if already has click handler
      if (headingEl.dataset.toggleAttached) {
        return;
      }
      
      // Mark as having handler attached
      headingEl.dataset.toggleAttached = 'true';
      
      // Remove old wavey classes that cause animation
      headingEl.classList.remove('project-wavey', 'project-wavey2');
      
      // Add project-wavey3 class if not already present (for styling)
      if (!headingEl.classList.contains('project-wavey3')) {
        headingEl.classList.add('project-wavey3');
      }
      
      // Make it look clickable
      headingEl.style.cursor = 'pointer';
      
      // Add dropdown arrow if not already present (only add once)
      if (!headingEl.querySelector('.dropdown-arrow')) {
        const text = headingEl.textContent.trim();
        headingEl.innerHTML = '<span class="dropdown-arrow">▶</span><span>' + text + '</span>';
      }
      
      headingEl.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const sectionSelector = toggleMap[headingId];
        
        if (sectionSelector) {
          // Find the section(s) to toggle
          const sectionElements = document.querySelectorAll(sectionSelector);
          
          if (sectionElements.length > 0) {
            // Toggle visibility of all matching sections
            sectionElements.forEach(function(el) {
              el.classList.toggle('hidden');
            });
            
            // Toggle active state on the clicked element
            headingEl.classList.toggle('active');
          }
        }
      });
    });
  }
  
  // Run when DOM is ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function() {
      initToggleHandlers();
      setTimeout(initToggleHandlers, 1000);
    });
  } else {
    initToggleHandlers();
    setTimeout(initToggleHandlers, 1000);
  }
  
  // Use MutationObserver to watch for dynamically added .project-wavey3 elements
  if (document.body) {
    const observer = new MutationObserver(function(mutations) {
      let shouldRun = false;
      mutations.forEach(function(mutation) {
        if (mutation.addedNodes.length > 0) {
          mutation.addedNodes.forEach(function(node) {
            if (node.nodeType === Node.ELEMENT_NODE) {
              if (node.classList && (node.classList.contains('project-wavey3') || node.querySelector('.project-wavey3'))) {
                shouldRun = true;
              }
            }
          });
        }
      });
      if (shouldRun) {
        setTimeout(initToggleHandlers, 100);
      }
    });
    
    observer.observe(document.body, {
      childList: true,
      subtree: true
    });
  }
})();
</script>

<script>

$(document).ready(function() {
    let rotation = 0;
    let interval;

    $('.contact').on('mouseenter', function() {
        clearInterval(interval); // Stop any existing rotation interval
        $(this).css('transition', 'transform 0s'); // Disable transition
        rotation += 1; // Increase rotation by 1 degree
        $(this).css('transform', `rotate(${rotation}deg)`); // Apply the new rotation
       
      

        // Start the continuous rotation
        interval = setInterval(() => {
            rotation += 1; // Increment rotation
            $(this).css('transform', `rotate(${rotation}deg)`); // Apply the new rotation
        }, 16); // Roughly 60 FPS
    });

    $('.contact').on('mouseleave', function() {
        clearInterval(interval); // Stop the rotation when mouse leaves
    });
});
</script>


<script>
// Convert project1-components list items to details dropdowns
console.log('=== Details Dropdown Script Starting (Inline) ===');
(function() {
  function initDetailsDropdowns() {
    console.log('[Details] Looking for project1-components...');
    const projectComponents = document.querySelectorAll('ul.project1-components, ol.project1-components');
    
    console.log('[Details] Found', projectComponents.length, 'lists with project1-components class');
    
    if (projectComponents.length === 0) {
      // Check if class exists anywhere
      const anyWithClass = document.querySelectorAll('.project1-components');
      console.log('[Details] Total elements with project1-components:', anyWithClass.length);
      if (anyWithClass.length > 0) {
        console.log('[Details] Elements found:', Array.from(anyWithClass).map(el => el.tagName + (el.className ? '.' + el.className.split(' ').join('.') : '')));
      }
      return;
    }
    
    projectComponents.forEach(function(list, listIndex) {
      console.log('[Details] Processing list', listIndex);
      console.log('[Details] List element:', list);
      console.log('[Details] List children:', Array.from(list.children).map(c => c.tagName + (c.className ? '.' + c.className : '')));
      console.log('[Details] List childNodes:', Array.from(list.childNodes).map(n => n.nodeType === Node.ELEMENT_NODE ? n.tagName : (n.nodeType === Node.TEXT_NODE ? 'TEXT' : 'OTHER')));
      
      // Check if direct children are <li> or nested <ul>/<ol>
      const directChildren = Array.from(list.children);
      let topLevelItems = [];
      
      // If direct children are <li>, use them
      const directLi = directChildren.filter(child => child.tagName === 'LI');
      if (directLi.length > 0) {
        topLevelItems = directLi;
        console.log('[Details] Found', topLevelItems.length, 'direct <li> children');
      } else {
        // If direct children are <ul> or <ol>, get <li> from the first nested list
        const nestedList = directChildren.find(child => child.tagName === 'UL' || child.tagName === 'OL');
        if (nestedList) {
          console.log('[Details] Found nested list, getting <li> from it');
          topLevelItems = Array.from(nestedList.children).filter(child => child.tagName === 'LI');
          console.log('[Details] Found', topLevelItems.length, 'list items in nested list');
        } else {
          // Fallback: find all <li> that are direct children of any <ul> or <ol> inside
          const allItems = list.querySelectorAll('ul > li, ol > li');
          console.log('[Details] Fallback: Found', allItems.length, 'list items');
          // Filter to get only the first level (not nested inside other <li>)
          topLevelItems = Array.from(allItems).filter(li => {
            const parent = li.parentElement;
            // Check if parent is directly inside our target list or is the nested list
            return parent.parentElement === list || (parent.classList && parent.classList.contains('project1-components'));
          });
          console.log('[Details] After filtering:', topLevelItems.length, 'top-level items');
        }
      }
      
      if (topLevelItems.length === 0) {
        console.log('[Details] No list items found, skipping this list');
        return;
      }
      
      console.log('[Details] Processing', topLevelItems.length, 'top-level items');
      
      topLevelItems.forEach(function(li, itemIndex) {
        console.log('[Details] Checking item', itemIndex);
        if (li.closest('details')) {
          return;
        }
        
        let nestedList = null;
        for (let child of li.children) {
          if (child.tagName === 'UL' || child.tagName === 'OL') {
            nestedList = child;
            break;
          }
        }
        
        if (!nestedList) {
          console.log('[Details] Item', itemIndex, 'has no nested list. Direct children:', Array.from(li.children).map(c => c.tagName));
          return;
        }
        
        console.log('[Details] Converting item', itemIndex, 'with nested list');
        const details = document.createElement('details');
        const summary = document.createElement('summary');
        
        let summaryText = '';
        const fullText = li.textContent.trim();
        const nestedText = nestedList.textContent.trim();
        const beforeIndex = fullText.indexOf(nestedText);
        
        if (beforeIndex > 0) {
          summaryText = fullText.substring(0, beforeIndex).trim();
        } else {
          const firstLine = fullText.split('\n')[0];
          summaryText = (firstLine.length > 100 ? firstLine.substring(0, 100) + '...' : firstLine).trim();
        }
        
        summary.textContent = summaryText;
        
        const childNodes = Array.from(li.childNodes);
        let foundNestedList = false;
        
        for (let i = 0; i < childNodes.length; i++) {
          const node = childNodes[i];
          if (node === nestedList) {
            foundNestedList = true;
          }
          if (foundNestedList) {
            if (node.nodeType === Node.ELEMENT_NODE) {
              details.appendChild(node.cloneNode(true));
            } else if (node.nodeType === Node.TEXT_NODE && node.textContent.trim()) {
              details.appendChild(node.cloneNode(true));
            }
          }
        }
        
        details.insertBefore(summary, details.firstChild);
        li.innerHTML = '';
        li.appendChild(details);
        li.classList.add('has-details');
        li.style.listStyle = 'none';
        li.style.marginLeft = '0';
        li.style.paddingLeft = '0';
        
        console.log('[Details] Successfully converted item', itemIndex, '- details element created:', details);
      });
    });
    console.log('[Details] Finished processing all lists');
  }
  
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function() {
      initDetailsDropdowns();
      setTimeout(initDetailsDropdowns, 500);
    });
  } else {
    initDetailsDropdowns();
    setTimeout(initDetailsDropdowns, 500);
  }
})();
</script>

</body>
</html>
