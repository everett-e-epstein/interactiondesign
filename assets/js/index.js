// Lightbox
if (typeof basicLightbox !== 'undefined') {
  Array.from(document.querySelectorAll("[data-lightbox]")).forEach(element => {
    element.onclick = (e) => {
      e.preventDefault();
      basicLightbox.create(`<img src="${element.href}">`).show();
    };
  });
}

// Convert project1-components list items to details dropdowns
console.log('=== Details Dropdown Script Starting ===');
(function() {
  console.log('[Details Dropdown] IIFE executing');
  
  function initDetailsDropdowns() {
    try {
      console.log('[Details Dropdown] initDetailsDropdowns called');
    } catch (e) {
      console.error('[Details Dropdown] Error in logging:', e);
    }
    
    // The class is on the ul/ol itself, so find those elements
    const projectComponents = document.querySelectorAll('ul.project1-components, ol.project1-components');
    
    console.log('[Details Dropdown] Query result:', projectComponents.length, 'elements found');
    
    if (projectComponents.length === 0) {
      // Also check if the class exists anywhere
      const anyProjectComponents = document.querySelectorAll('.project1-components');
      console.log('[Details Dropdown] No ul/ol.project1-components found. Total .project1-components:', anyProjectComponents.length);
      if (anyProjectComponents.length > 0) {
        console.log('[Details Dropdown] Found elements with class:', Array.from(anyProjectComponents).map(el => el.tagName));
      }
      return;
    }
    
    console.log('[Details Dropdown] Found', projectComponents.length, 'list(s) with .project1-components');
    
    projectComponents.forEach(function(list) {
      // Find all direct child list items (top-level <li>)
      const topLevelItems = Array.from(list.children).filter(child => child.tagName === 'LI');
      
      if (topLevelItems.length === 0) {
        return;
      }
      
      console.log('[Details Dropdown] Processing', topLevelItems.length, 'top-level items');
      
      topLevelItems.forEach(function(li, index) {
        try {
          // Skip if already converted
          if (li.closest('details')) {
            console.log('[Details Dropdown] Item', index, 'already converted, skipping');
            return;
          }
          
          // Check if this list item has a direct nested list (not deeply nested)
          let nestedList = null;
          for (let child of li.children) {
            if (child.tagName === 'UL' || child.tagName === 'OL') {
              nestedList = child;
              break;
            }
          }
          
          // Skip if no nested list
          if (!nestedList) {
            console.log('[Details Dropdown] Item', index, 'has no nested list. Children:', Array.from(li.children).map(c => c.tagName));
            return;
          }
          
          console.log('[Details Dropdown] Converting list item', index, 'with nested list');
          
          // Create details element
          const details = document.createElement('details');
          
          // Create summary element
          const summary = document.createElement('summary');
          
          // Get text content before nested list for summary
          let summaryText = '';
          const fullText = li.textContent.trim();
          const nestedText = nestedList.textContent.trim();
          const beforeIndex = fullText.indexOf(nestedText);
          
          if (beforeIndex > 0) {
            summaryText = fullText.substring(0, beforeIndex).trim();
          } else {
            // Fallback: use first line or first 100 chars
            const firstLine = fullText.split('\n')[0];
            summaryText = (firstLine.length > 100 ? firstLine.substring(0, 100) + '...' : firstLine).trim();
          }
          
          // Set summary text
          summary.textContent = summaryText;
          
          // Clone the nested list and everything after it into details
          // We clone because we'll clear innerHTML later
          const childNodes = Array.from(li.childNodes);
          let foundNestedList = false;
          
          for (let i = 0; i < childNodes.length; i++) {
            const node = childNodes[i];
            if (node === nestedList) {
              foundNestedList = true;
            }
            if (foundNestedList) {
              // Clone nodes starting from nested list
              if (node.nodeType === Node.ELEMENT_NODE) {
                details.appendChild(node.cloneNode(true));
              } else if (node.nodeType === Node.TEXT_NODE && node.textContent.trim()) {
                details.appendChild(node.cloneNode(true));
              }
            }
          }
          
          // Insert summary as first child
          details.insertBefore(summary, details.firstChild);
          
          // Now replace the li content with details
          li.innerHTML = '';
          li.appendChild(details);
          
          // Add a class to the li for styling
          li.classList.add('has-details');
          
          // Remove list-style from the li since it now contains details
          li.style.listStyle = 'none';
          li.style.marginLeft = '0';
          li.style.paddingLeft = '0';
          
          console.log('[Details Dropdown] Successfully converted item', index);
        } catch (e) {
          console.error('[Details Dropdown] Error converting item', index, ':', e);
        }
    });
    } catch (e) {
      console.error('[Details Dropdown] Error processing list:', e);
    }
  }
  
  // Wait for DOM to be fully ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function() {
      initDetailsDropdowns();
      // Run again after a delay to catch any late-loading content
      setTimeout(initDetailsDropdowns, 500);
    });
  } else {
    // DOM already ready, run immediately
    initDetailsDropdowns();
    // Run again after a delay
    setTimeout(initDetailsDropdowns, 500);
  }
  
  // Use MutationObserver to watch for dynamically added content
  // Wait for body to exist before setting up observer
  function setupObserver() {
    if (!document.body) {
      setTimeout(setupObserver, 100);
      return;
    }
    
    const observer = new MutationObserver(function(mutations) {
      let shouldRun = false;
      mutations.forEach(function(mutation) {
        if (mutation.addedNodes.length > 0) {
          mutation.addedNodes.forEach(function(node) {
            if (node.nodeType === Node.ELEMENT_NODE) {
              if (node.classList && node.classList.contains('project1-components')) {
                shouldRun = true;
              } else if (node.querySelector && node.querySelector('.project1-components')) {
                shouldRun = true;
              }
            }
          });
        }
      });
      if (shouldRun) {
        console.log('[Details Dropdown] MutationObserver detected new content, re-running');
        setTimeout(initDetailsDropdowns, 100);
      }
    });
    
    // Start observing
    observer.observe(document.body, {
      childList: true,
      subtree: true
    });
    console.log('[Details Dropdown] MutationObserver set up');
  }
  
  setupObserver();
})();
