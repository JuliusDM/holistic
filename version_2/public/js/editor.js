// Visual Editor JavaScript - v2

let currentConfig = null;
let currentDevice = 'desktop';
let previewTimeout = null;

const { colorPalettes, sectionTypes } = {
    colorPalettes: {
        earth: { name: 'Earth', description: 'Warm, natural tones' },
        ocean: { name: 'Ocean', description: 'Cool, calming blues' },
        sunset: { name: 'Sunset', description: 'Vibrant coral and gold' },
        forest: { name: 'Forest', description: 'Deep greens' },
        lavender: { name: 'Lavender', description: 'Soft purples' }
    },
    sectionTypes: {
        hero: { name: 'Hero', icon: '🦸', description: 'Large banner with headline and CTA' },
        content: { name: 'Content', icon: '📝', description: 'Text content with flexible layouts' },
        features: { name: 'Features', icon: '⭐', description: 'Grid of feature cards' },
        gallery: { name: 'Gallery', icon: '🖼️', description: 'Image gallery grid' },
        contact: { name: 'Contact', icon: '📧', description: 'Contact form section' },
        cta: { name: 'Call to Action', icon: '📣', description: 'Prominent CTA banner' }
    }
};

// Initialize
document.addEventListener('DOMContentLoaded', async () => {
    await loadConfig();
    setupEventListeners();
    renderSectionsList();
    updatePreview();
});

// Load config from server
async function loadConfig() {
    try {
        const response = await fetch('/api/config');
        currentConfig = await response.json();
        document.getElementById('jsonEditor').value = JSON.stringify(currentConfig, null, 2);
        updateEditorStatus('✓ Configuration loaded', 'success');
    } catch (error) {
        console.error('Error loading config:', error);
        updateEditorStatus('✗ Error loading configuration', 'error');
    }
}

// Save config to server
async function saveConfig() {
    try {
        const jsonText = document.getElementById('jsonEditor').value;
        const config = JSON.parse(jsonText);

        const response = await fetch('/api/config', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(config)
        });

        if (response.ok) {
            currentConfig = config;
            updateEditorStatus('✓ Configuration saved successfully', 'success');
            renderSectionsList();
            updatePreview();
        } else {
            const error = await response.json();
            updateEditorStatus(`✗ Error: ${error.error}`, 'error');
        }
    } catch (error) {
        updateEditorStatus(`✗ Invalid JSON: ${error.message}`, 'error');
    }
}

// Update preview
async function updatePreview() {
    const previewLoading = document.getElementById('previewLoading');
    const previewFrame = document.getElementById('previewFrame');

    previewLoading.classList.add('active');

    try {
        const jsonText = document.getElementById('jsonEditor').value;
        const config = JSON.parse(jsonText);

        const response = await fetch('/api/preview', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ config, device: currentDevice })
        });

        if (response.ok) {
            const html = await response.text();
            const blob = new Blob([html], { type: 'text/html' });
            const url = URL.createObjectURL(blob);
            previewFrame.src = url;

            // Update frame size based on device
            if (currentDevice === 'mobile') {
                previewFrame.classList.add('mobile-view');
            } else {
                previewFrame.classList.remove('mobile-view');
            }
        } else {
            const error = await response.json();
            updateEditorStatus(`✗ Preview error: ${error.error}`, 'error');
        }
    } catch (error) {
        console.error('Preview error:', error);
    } finally {
        setTimeout(() => {
            previewLoading.classList.remove('active');
        }, 300);
    }
}

// Debounced preview update
function schedulePreviewUpdate() {
    if (previewTimeout) {
        clearTimeout(previewTimeout);
    }
    previewTimeout = setTimeout(() => {
        updatePreview();
    }, 1000);
}

// Update editor status
function updateEditorStatus(message, type = '') {
    const status = document.getElementById('editorStatus');
    status.textContent = message;
    status.className = `editor-status ${type}`;
}

// Render sections list
function renderSectionsList() {
    const list = document.getElementById('sectionsList');
    if (!currentConfig || !currentConfig.sections) return;

    list.innerHTML = currentConfig.sections.map((section, index) => `
    <div class="section-item" data-index="${index}">
      <div class="section-info">
        <div class="section-icon">${sectionTypes[section.type]?.icon || '📄'}</div>
        <div class="section-details">
          <h4>${sectionTypes[section.type]?.name || section.type}</h4>
          <p>ID: ${section.id}</p>
        </div>
      </div>
      <div class="section-actions">
        <button onclick="moveSection(${index}, -1)" ${index === 0 ? 'disabled' : ''}>↑</button>
        <button onclick="moveSection(${index}, 1)" ${index === currentConfig.sections.length - 1 ? 'disabled' : ''}>↓</button>
        <button class="delete" onclick="deleteSection(${index})">🗑️</button>
      </div>
    </div>
  `).join('');
}

// Move section
function moveSection(index, direction) {
    if (!currentConfig) return;

    const newIndex = index + direction;
    if (newIndex < 0 || newIndex >= currentConfig.sections.length) return;

    const sections = [...currentConfig.sections];
    [sections[index], sections[newIndex]] = [sections[newIndex], sections[index]];
    currentConfig.sections = sections;

    updateConfigEditor();
    renderSectionsList();
    updatePreview();
}

// Delete section
function deleteSection(index) {
    if (!currentConfig) return;
    if (!confirm('Are you sure you want to delete this section?')) return;

    currentConfig.sections.splice(index, 1);
    updateConfigEditor();
    renderSectionsList();
    updatePreview();
}

// Update config editor
function updateConfigEditor() {
    document.getElementById('jsonEditor').value = JSON.stringify(currentConfig, null, 2);
}

// Add section
function showAddSectionModal() {
    const modal = document.getElementById('addSectionModal');
    const grid = document.getElementById('sectionTypesGrid');

    grid.innerHTML = Object.entries(sectionTypes).map(([type, info]) => `
    <div class="section-type-card" onclick="addSection('${type}')">
      <span class="icon">${info.icon}</span>
      <h3>${info.name}</h3>
      <p>${info.description}</p>
    </div>
  `).join('');

    modal.classList.add('active');
}

function closeAddSectionModal() {
    document.getElementById('addSectionModal').classList.remove('active');
}

async function addSection(type) {
    closeAddSectionModal();

    const defaults = {
        hero: {
            headline: 'New Hero Section',
            subheadline: 'Add your subheadline here',
            cta: { text: 'Get Started', link: '#' }
        },
        content: {
            title: 'Content Section',
            body: '<p>Your content goes here...</p>',
            layout: 'single-column'
        },
        features: {
            title: 'Features',
            subtitle: 'What we offer',
            items: [
                { icon: '🚀', title: 'Feature 1', description: 'Description here' },
                { icon: '🎨', title: 'Feature 2', description: 'Description here' },
                { icon: '📱', title: 'Feature 3', description: 'Description here' }
            ]
        },
        gallery: {
            title: 'Gallery',
            columns: 3,
            images: [
                { url: 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4', alt: 'Image 1', caption: '' },
                { url: 'https://images.unsplash.com/photo-1469474968028-56623f02e42e', alt: 'Image 2', caption: '' }
            ]
        },
        contact: {
            title: 'Contact Us',
            subtitle: 'Get in touch',
            fields: ['name', 'email', 'message'],
            submitText: 'Send'
        },
        cta: {
            headline: 'Ready to get started?',
            description: 'Join us today',
            cta: { text: 'Sign Up', link: '#' }
        }
    };

    const newSection = {
        id: `${type}-${Date.now()}`,
        type: type,
        content: defaults[type]
    };

    currentConfig.sections.push(newSection);
    updateConfigEditor();
    renderSectionsList();
    updatePreview();
    updateEditorStatus('✓ Section added', 'success');
}

// Format JSON
function formatJSON() {
    try {
        const jsonText = document.getElementById('jsonEditor').value;
        const config = JSON.parse(jsonText);
        document.getElementById('jsonEditor').value = JSON.stringify(config, null, 2);
        updateEditorStatus('✓ JSON formatted', 'success');
    } catch (error) {
        updateEditorStatus(`✗ Invalid JSON: ${error.message}`, 'error');
    }
}

// Validate JSON
function validateJSON() {
    try {
        const jsonText = document.getElementById('jsonEditor').value;
        const config = JSON.parse(jsonText);

        if (!config.meta || !config.navbar || !config.sections) {
            throw new Error('Config must have meta, navbar, and sections');
        }

        updateEditorStatus('✓ Configuration is valid', 'success');
    } catch (error) {
        updateEditorStatus(`✗ Validation error: ${error.message}`, 'error');
    }
}

// Export config
function exportConfig() {
    const jsonText = document.getElementById('jsonEditor').value;
    const blob = new Blob([jsonText], { type: 'application/json' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'site-config.json';
    a.click();
    URL.revokeObjectURL(url);
    updateEditorStatus('✓ Configuration exported', 'success');
}

// Setup event listeners
function setupEventListeners() {
    // Device toggle
    document.querySelectorAll('.device-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.device-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            currentDevice = btn.dataset.device;
            updatePreview();
        });
    });

    // Tabs
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const tab = btn.dataset.tab;
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById(`${tab}Tab`).classList.add('active');
        });
    });

    // JSON editor
    document.getElementById('jsonEditor').addEventListener('input', () => {
        schedulePreviewUpdate();
    });

    // Buttons
    document.getElementById('saveBtn').addEventListener('click', saveConfig);
    document.getElementById('formatBtn').addEventListener('click', formatJSON);
    document.getElementById('validateBtn').addEventListener('click', validateJSON);
    document.getElementById('refreshBtn').addEventListener('click', updatePreview);
    document.getElementById('exportBtn').addEventListener('click', exportConfig);
    document.getElementById('addSectionBtn').addEventListener('click', showAddSectionModal);
    document.getElementById('closeModal').addEventListener('click', closeAddSectionModal);

    // Close modal on outside click
    document.getElementById('addSectionModal').addEventListener('click', (e) => {
        if (e.target.id === 'addSectionModal') {
            closeAddSectionModal();
        }
    });
}
