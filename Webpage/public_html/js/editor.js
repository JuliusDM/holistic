document.addEventListener('DOMContentLoaded', () => {
  // ============================================
  // STATE MANAGEMENT WITH UNDO/REDO
  // ============================================

  class EditorState {
    constructor() {
      this.history = [];
      this.currentIndex = -1;
      this.currentChanges = {}; // Live changes being edited
      this.sections = []; // Track section state

      // Initialize sections from DOM
      document.querySelectorAll('[data-section-index]').forEach((el, idx) => {
        this.sections.push({
          element: el,
          index: idx,
          deleted: false,
          originalIndex: idx
        });
      });

      this.snapshot(); // Initial state
    }

    snapshot() {
      const state = {
        changes: JSON.parse(JSON.stringify(this.currentChanges)),
        sections: this.sections.map(s => ({
          index: s.index,
          deleted: s.deleted,
          originalIndex: s.originalIndex,
          type: s.type,
          isNew: s.isNew
        }))
      };

      // Remove any future history
      if (this.currentIndex < this.history.length - 1) {
        this.history = this.history.slice(0, this.currentIndex + 1);
      }

      this.history.push(state);
      this.currentIndex++;

      // Limit to 50 states
      if (this.history.length > 50) {
        this.history.shift();
        this.currentIndex--;
      }
    }

    canUndo() {
      return this.currentIndex > 0;
    }

    canRedo() {
      return this.currentIndex < this.history.length - 1;
    }

    undo() {
      if (this.canUndo()) {
        this.currentIndex--;
        this.restoreState(this.history[this.currentIndex]);
        return true;
      }
      return false;
    }

    redo() {
      if (this.canRedo()) {
        this.currentIndex++;
        this.restoreState(this.history[this.currentIndex]);
        return true;
      }
      return false;
    }

    restoreState(state) {
      this.currentChanges = JSON.parse(JSON.stringify(state.changes));

      // First, revert ALL content to original state
      document.querySelectorAll('[data-cms-key]').forEach(el => {
        const key = el.dataset.cmsKey;

        if (this.currentChanges[key] !== undefined) {
          // Apply the change from state
          if (el.dataset.cmsType === 'image') {
            el.src = this.currentChanges[key];
          } else if (key.includes('.bg_color')) {
            // Handle background color separately (applied to section)
          } else {
            el.textContent = this.currentChanges[key];
          }
        } else {
          // Revert to original
          if (el.dataset.cmsType === 'image') {
            const original = el.dataset.originalSrc;
            if (original) el.src = original;
          } else if (!key.includes('.bg_color')) {
            const original = el.dataset.originalContent;
            if (original) el.textContent = original;
          }
        }
      });

      // Apply background colors
      this.sections.forEach((section, idx) => {
        const colorKey = `pages.home.sections.${section.index}.bg_color`;
        if (this.currentChanges[colorKey]) {
          section.element.style.backgroundColor = this.currentChanges[colorKey];
        } else {
          // Reset to original or default
          const originalColor = section.element.dataset.originalBgColor;
          if (originalColor) {
            section.element.style.backgroundColor = originalColor;
          } else {
            section.element.style.backgroundColor = '';
          }
        }
      });

      // Apply section visibility from state
      state.sections.forEach((sectionState, idx) => {
        const section = this.sections[idx];
        if (section && section.element) {
          if (sectionState.deleted) {
            section.element.style.display = 'none';
            section.deleted = true;
          } else {
            section.element.style.display = '';
            section.deleted = false;
          }
        }
      });
    }

    hasChanges() {
      return this.currentIndex > 0;
    }

    updateContent(key, value) {
      this.currentChanges[key] = value;
    }

    deleteSection(index) {
      const section = this.sections.find(s => s.index === index && !s.deleted);
      if (section) {
        section.deleted = true;
        section.element.style.display = 'none';
        this.snapshot();
      }
    }

    addSection(type, insertIndex) {
      // Create new section element
      const newSection = createNewSectionElement(type, insertIndex);

      // Find where to insert
      const sections = document.querySelectorAll('[data-section-index]');
      let insertBefore = null;

      sections.forEach(s => {
        const idx = parseInt(s.dataset.sectionIndex);
        if (idx === insertIndex && !insertBefore) {
          insertBefore = s;
        }
      });

      if (insertBefore) {
        insertBefore.parentNode.insertBefore(newSection, insertBefore);
      } else {
        // Append at end
        const lastSection = sections[sections.length - 1];
        if (lastSection) {
          lastSection.parentNode.insertBefore(newSection, lastSection.nextSibling);
        }
      }

      // Track the new section
      this.sections.splice(insertIndex, 0, {
        element: newSection,
        index: insertIndex,
        deleted: false,
        type: type,
        isNew: true
      });

      // Update indices for sections after insertion
      this.sections.forEach((s, i) => {
        if (i >= insertIndex) {
          s.index = i;
          s.element.dataset.sectionIndex = i;
        }
      });

      // Attach handlers to new section
      attachSectionHandlers(newSection, insertIndex);

      this.snapshot();
      return newSection;
    }

    getCurrentState() {
      return {
        changes: this.currentChanges,
        sections: this.sections.filter(s => !s.deleted || s.isNew)
      };
    }
  }

  const editorState = new EditorState();

  // Store original content for reset
  document.querySelectorAll('[data-cms-key]').forEach(el => {
    if (el.dataset.cmsType === 'image') {
      el.dataset.originalSrc = el.src;
    } else {
      el.dataset.originalContent = el.textContent;
    }
  });

  // Store original background colors
  document.querySelectorAll('[data-section-index]').forEach(el => {
    const bgColor = window.getComputedStyle(el).backgroundColor;
    el.dataset.originalBgColor = rgbToHex(bgColor);
  });

  // ============================================
  // UI SETUP
  // ============================================

  const saveBar = document.createElement('div');
  saveBar.className = 'cms-save-bar';
  saveBar.innerHTML = `
    <div class="cms-save-bar-left">
      <span id="cms-status">No changes</span>
    </div>
    <div class="cms-actions">
      <button class="cms-btn cms-btn-icon" id="cms-undo" title="Undo (Cmd+Z)" disabled>
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M3 7v6h6"/>
          <path d="M21 17a9 9 0 00-9-9 9 9 0 00-6 2.3L3 13"/>
        </svg>
      </button>
      <button class="cms-btn cms-btn-icon" id="cms-redo" title="Redo (Cmd+Shift+Z)" disabled>
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M21 7v6h-6"/>
          <path d="M3 17a9 9 0 019-9 9 9 0 016 2.3l3 2.7"/>
        </svg>
      </button>
      <button class="cms-btn cms-btn-secondary" id="cms-discard" disabled>Discard</button>
      <button class="cms-btn cms-btn-primary" id="cms-save" disabled>Save Changes</button>
    </div>
  `;
  document.body.appendChild(saveBar);

  const pickerOverlay = document.createElement('div');
  pickerOverlay.className = 'cms-modal-overlay';
  pickerOverlay.innerHTML = `
    <div class="cms-modal">
      <div class="cms-modal-header">
        <h2 class="cms-modal-title">Add Section</h2>
        <button class="cms-modal-close">&times;</button>
      </div>
      <div class="cms-component-grid" id="cms-component-grid"></div>
    </div>
  `;
  document.body.appendChild(pickerOverlay);

  const components = [
    {
      type: 'split',
      title: 'Split Section',
      desc: 'Image on one side, text on the other.',
      icon: '<svg width="60" height="40" viewBox="0 0 60 40" fill="none" stroke="currentColor"><rect x="5" y="5" width="20" height="30" rx="2"/><rect x="30" y="8" width="25" height="4"/></svg>'
    },
    {
      type: 'banner',
      title: 'Banner',
      desc: 'Full-width call to action.',
      icon: '<svg width="60" height="40" viewBox="0 0 60 40" fill="none" stroke="currentColor"><rect x="2" y="10" width="56" height="20" rx="2" fill="#eee"/></svg>'
    },
    {
      type: 'grid',
      title: 'Features Grid',
      desc: 'Grid of features.',
      icon: '<svg width="60" height="40" viewBox="0 0 60 40" fill="none" stroke="currentColor"><rect x="5" y="10" width="14" height="20" rx="2"/><rect x="23" y="10" width="14" height="20" rx="2"/><rect x="41" y="10" width="14" height="20" rx="2"/></svg>'
    }
  ];

  const gridEl = document.getElementById('cms-component-grid');
  let currentAddIndex = -1;

  components.forEach(comp => {
    const card = document.createElement('div');
    card.className = 'cms-component-card';
    card.innerHTML = `
      <div class="cms-component-icon">${comp.icon}</div>
      <div class="cms-component-title">${comp.title}</div>
      <div class="cms-component-desc">${comp.desc}</div>
    `;
    card.onclick = () => selectComponent(comp.type);
    gridEl.appendChild(card);
  });

  pickerOverlay.querySelector('.cms-modal-close').onclick = () => {
    pickerOverlay.classList.remove('visible');
  };

  pickerOverlay.addEventListener('click', (e) => {
    if (e.target === pickerOverlay) pickerOverlay.classList.remove('visible');
  });

  // ============================================
  // HELPER FUNCTIONS
  // ============================================

  function rgbToHex(rgb) {
    if (!rgb || rgb === 'transparent') return '#ffffff';
    const result = rgb.match(/\d+/g);
    if (!result) return '#ffffff';
    return '#' + result.map(x => {
      const hex = parseInt(x).toString(16);
      return hex.length === 1 ? '0' + hex : hex;
    }).join('');
  }

  function updateUI() {
    const hasChanges = editorState.hasChanges();
    const canUndo = editorState.canUndo();
    const canRedo = editorState.canRedo();

    const statusEl = document.getElementById('cms-status');
    if (hasChanges) {
      const changeCount = editorState.currentIndex;
      statusEl.textContent = `${changeCount} change${changeCount !== 1 ? 's' : ''}`;
      saveBar.classList.add('visible');
    } else {
      statusEl.textContent = 'No changes';
      saveBar.classList.remove('visible');
    }

    document.getElementById('cms-undo').disabled = !canUndo;
    document.getElementById('cms-redo').disabled = !canRedo;
    document.getElementById('cms-discard').disabled = !hasChanges;
    document.getElementById('cms-save').disabled = !hasChanges;
  }

  function showPicker(index) {
    currentAddIndex = index;
    pickerOverlay.classList.add('visible');
  }

  function selectComponent(type) {
    pickerOverlay.classList.remove('visible');
    if (currentAddIndex === -1) return;

    editorState.addSection(type, currentAddIndex);
    updateUI();

    // Re-add all add buttons
    refreshAddButtons();
  }

  function deleteSection(index) {
    if (!confirm('Delete this section?')) return;

    editorState.deleteSection(index);
    updateUI();
  }

  function changeSectionColor(section, index, color) {
    section.style.backgroundColor = color;

    const key = `pages.home.sections.${index}.bg_color`;
    editorState.updateContent(key, color);
    editorState.snapshot();
    updateUI();
  }

  function createNewSectionElement(type, index) {
    const section = document.createElement('section');
    section.dataset.sectionIndex = index;
    section.dataset.sectionType = type;
    section.style.position = 'relative';

    if (type === 'split') {
      section.className = 'section bg-white';
      section.innerHTML = `
        <div class="container">
          <div class="split-section">
            <div class="split-image">
              <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?w=800" alt="New section">
            </div>
            <div class="split-content">
              <span class="section-label" contenteditable="true" data-cms-key="pages.home.sections.${index}.label">New Section</span>
              <h2 contenteditable="true" data-cms-key="pages.home.sections.${index}.title">Your Title Here</h2>
              <p contenteditable="true" data-cms-key="pages.home.sections.${index}.text">Click to edit this text.</p>
            </div>
          </div>
        </div>
      `;
    } else if (type === 'banner') {
      section.className = 'banner banner-dark';
      section.innerHTML = `
        <div class="banner-content">
          <span class="banner-label" contenteditable="true" data-cms-key="pages.home.sections.${index}.label">Banner</span>
          <h2 contenteditable="true" data-cms-key="pages.home.sections.${index}.title">Call to Action</h2>
          <p contenteditable="true" data-cms-key="pages.home.sections.${index}.text">Your banner text here.</p>
        </div>
      `;
    } else if (type === 'grid') {
      section.className = 'features-section';
      section.innerHTML = `
        <div class="container">
          <div class="section-header text-center">
            <h2 contenteditable="true" data-cms-key="pages.home.sections.${index}.title">Our Features</h2>
          </div>
          <div class="features-grid">
            <div class="feature-card">
              <h3 contenteditable="true" data-cms-key="pages.home.sections.${index}.items.0.title">Feature 1</h3>
              <p contenteditable="true" data-cms-key="pages.home.sections.${index}.items.0.text">Description.</p>
            </div>
            <div class="feature-card">
              <h3 contenteditable="true" data-cms-key="pages.home.sections.${index}.items.1.title">Feature 2</h3>
              <p contenteditable="true" data-cms-key="pages.home.sections.${index}.items.1.text">Description.</p>
            </div>
            <div class="feature-card">
              <h3 contenteditable="true" data-cms-key="pages.home.sections.${index}.items.2.title">Feature 3</h3>
              <p contenteditable="true" data-cms-key="pages.home.sections.${index}.items.2.text">Description.</p>
            </div>
          </div>
        </div>
      `;
    }

    return section;
  }

  function attachSectionHandlers(section, index) {
    // Color picker
    const colorPicker = document.createElement('div');
    colorPicker.className = 'cms-color-picker';

    const colorPresets = [
      { name: 'White', value: '#ffffff' },
      { name: 'Off White', value: '#fafaf8' },
      { name: 'Cream', value: '#f5f3ef' },
      { name: 'Primary Dark', value: '#2c3e50' },
      { name: 'Light Gray', value: '#e8e6e1' }
    ];

    colorPresets.forEach(preset => {
      const colorOption = document.createElement('div');
      colorOption.className = 'cms-color-option';
      colorOption.style.backgroundColor = preset.value;
      colorOption.title = preset.name;

      colorOption.onclick = (e) => {
        e.stopPropagation();
        changeSectionColor(section, index, preset.value);

        colorPicker.querySelectorAll('.cms-color-option').forEach(opt => {
          opt.classList.remove('active');
        });
        colorOption.classList.add('active');
      };

      colorPicker.appendChild(colorOption);
    });

    section.appendChild(colorPicker);

    // Delete button
    const delBtn = document.createElement('button');
    delBtn.className = 'cms-delete-section-btn';
    delBtn.innerHTML = '&times;';
    delBtn.title = 'Remove Section';
    delBtn.onclick = (e) => {
      e.stopPropagation();
      deleteSection(index);
    };

    // Ensure section has relative positioning for absolute controls
    if (!section.style.position || section.style.position === 'static') {
      section.style.setProperty('position', 'relative', 'important');
    }

    section.appendChild(delBtn);

    // Content editing with debounce
    let debounceTimer;
    section.querySelectorAll('[contenteditable="true"]').forEach(el => {
      el.addEventListener('input', (e) => {
        const key = el.dataset.cmsKey;
        editorState.updateContent(key, el.textContent.trim());

        // Debounce snapshot creation
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
          editorState.snapshot();
          updateUI();
        }, 800);
      });

      // Add text color picker
      attachTextColorPicker(el, index);
    });
  }

  function attachTextColorPicker(element, sectionIndex) {
    element.style.position = 'relative';

    const textColorPicker = document.createElement('div');
    textColorPicker.className = 'cms-text-color-picker';

    const textColorPresets = [
      { name: 'Dark', value: '#2d2d2d' },
      { name: 'Primary', value: '#2c3e50' },
      { name: 'Accent', value: '#a67c52' },
      { name: 'White', value: '#ffffff' },
      { name: 'Gray', value: '#666666' }
    ];

    textColorPresets.forEach(preset => {
      const colorOption = document.createElement('div');
      colorOption.className = 'cms-text-color-option';
      colorOption.style.backgroundColor = preset.value;
      colorOption.title = preset.name;

      colorOption.onclick = (e) => {
        e.stopPropagation();
        e.preventDefault();

        element.style.color = preset.value;

        const key = `${element.dataset.cmsKey}_color`;
        editorState.updateContent(key, preset.value);
        editorState.snapshot();
        updateUI();

        textColorPicker.querySelectorAll('.cms-text-color-option').forEach(opt => {
          opt.classList.remove('active');
        });
        colorOption.classList.add('active');

        textColorPicker.classList.remove('visible');
      };

      textColorPicker.appendChild(colorOption);
    });

    element.appendChild(textColorPicker);

    element.addEventListener('click', (e) => {
      e.stopPropagation();

      document.querySelectorAll('.cms-text-color-picker.visible').forEach(picker => {
        if (picker !== textColorPicker) {
          picker.classList.remove('visible');
        }
      });

      textColorPicker.classList.toggle('visible');
    });

    document.addEventListener('click', (e) => {
      if (!element.contains(e.target)) {
        textColorPicker.classList.remove('visible');
      }
    });
  }

  function refreshAddButtons() {
    // Remove all existing add buttons
    document.querySelectorAll('.cms-add-section-btn').forEach(btn => btn.remove());

    // Get all visible sections
    const sections = Array.from(document.querySelectorAll('[data-section-index]'))
      .filter(s => s.style.display !== 'none');

    // Add button at top
    if (sections[0]) {
      const topBtn = createAddBtn(0);
      sections[0].parentNode.insertBefore(topBtn, sections[0]);
    }

    // Add buttons between and after sections
    sections.forEach((section, visualIndex) => {
      const actualIndex = parseInt(section.dataset.sectionIndex);
      const addBtn = createAddBtn(actualIndex + 1);
      section.parentNode.insertBefore(addBtn, section.nextSibling);
    });
  }

  function createAddBtn(index) {
    const btn = document.createElement('button');
    btn.className = 'cms-add-section-btn';
    btn.onclick = () => showPicker(index);
    return btn;
  }

  // ============================================
  // INITIALIZE EXISTING SECTIONS
  // ============================================

  const sections = document.querySelectorAll('[data-section-index]');
  sections.forEach((section, index) => {
    attachSectionHandlers(section, index);
  });

  refreshAddButtons();

  // ============================================
  // CONTENT EDITING (existing elements)
  // ============================================

  let debounceTimer;
  document.querySelectorAll('[data-cms-key]').forEach(el => {
    if (el.dataset.cmsType === 'text' || (!el.dataset.cmsType && el.contentEditable === 'true')) {
      el.addEventListener('input', (e) => {
        const key = el.dataset.cmsKey;
        editorState.updateContent(key, el.textContent.trim());

        // Debounce snapshot
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
          editorState.snapshot();
          updateUI();
        }, 800);
      });

      // Add text color picker to existing editable elements
      const match = el.dataset.cmsKey.match(/sections\.(\d+)\./);
      const sectionIndex = match ? parseInt(match[1]) : 0;
      attachTextColorPicker(el, sectionIndex);
    }
  });

  document.querySelectorAll('[data-cms-type="image"]').forEach(img => {
    img.addEventListener('click', (e) => {
      e.preventDefault();
      const newUrl = prompt('Enter new image URL:', img.src);
      if (newUrl && newUrl !== img.src) {
        img.src = newUrl;
        editorState.updateContent(img.dataset.cmsKey, newUrl);
        editorState.snapshot();
        updateUI();
      }
    });
  });

  document.querySelectorAll('[data-cms-type="link"]').forEach(link => {
    link.addEventListener('click', (e) => {
      e.preventDefault();
      const newUrl = prompt('Enter new Link URL:', link.getAttribute('href'));
      if (newUrl) {
        link.setAttribute('href', newUrl);
        editorState.updateContent(link.dataset.cmsKey, newUrl);
        editorState.snapshot();
        updateUI();
      }
    });
  });

  // ============================================
  // ACTIONS
  // ============================================

  document.getElementById('cms-undo').addEventListener('click', () => {
    if (editorState.undo()) {
      updateUI();
      refreshAddButtons();
    }
  });

  document.getElementById('cms-redo').addEventListener('click', () => {
    if (editorState.redo()) {
      updateUI();
      refreshAddButtons();
    }
  });

  document.getElementById('cms-discard').addEventListener('click', () => {
    if (confirm('Discard all changes?')) {
      window.location.reload();
    }
  });

  document.getElementById('cms-save').addEventListener('click', async () => {
    const saveBtn = document.getElementById('cms-save');
    saveBtn.innerText = 'Saving...';
    saveBtn.disabled = true;

    const state = editorState.getCurrentState();

    try {
      const response = await fetch('admin-api.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          changes: state.changes,
          action: 'save_with_sections',
          sections: state.sections.map(s => ({
            type: s.type || 'split',
            isNew: s.isNew,
            deleted: s.deleted,
            index: s.index
          }))
        }),
      });
      const res = await response.json();
      if (res.status === 'success') {
        window.location.reload();
      } else {
        alert('Error saving changes');
        saveBtn.innerText = 'Save Changes';
        saveBtn.disabled = false;
      }
    } catch (err) {
      console.error(err);
      alert('Error saving changes');
      saveBtn.innerText = 'Save Changes';
      saveBtn.disabled = false;
    }
  });

  // Keyboard shortcuts
  document.addEventListener('keydown', (e) => {
    if ((e.metaKey || e.ctrlKey) && e.key === 'z') {
      e.preventDefault();
      if (e.shiftKey) {
        if (editorState.redo()) {
          updateUI();
          refreshAddButtons();
        }
      } else {
        if (editorState.undo()) {
          updateUI();
          refreshAddButtons();
        }
      }
    }
  });

  updateUI();
});
