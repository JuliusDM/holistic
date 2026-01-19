const express = require('express');
const bodyParser = require('body-parser');
const path = require('path');
const fs = require('fs');
const { compileSite } = require('./compiler');
const { validateSiteConfig, defaultSiteConfig } = require('./schema');

const app = express();
const PORT = 3000;

// Middleware
app.use(bodyParser.json({ limit: '10mb' }));
app.use(express.static('public'));

// In-memory config storage (in production, use a database)
let currentConfig = defaultSiteConfig;

// Load config from file if exists
const configPath = path.join(__dirname, 'config', 'site-config.json');
if (fs.existsSync(configPath)) {
    try {
        currentConfig = JSON.parse(fs.readFileSync(configPath, 'utf8'));
    } catch (err) {
        console.error('Error loading config:', err);
    }
}

// Routes

// Serve editor
app.get('/editor', (req, res) => {
    res.sendFile(path.join(__dirname, 'public', 'editor.html'));
});

// Get current config
app.get('/api/config', (req, res) => {
    res.json(currentConfig);
});

// Save config
app.post('/api/config', (req, res) => {
    const config = req.body;

    const validation = validateSiteConfig(config);
    if (!validation.valid) {
        return res.status(400).json({ error: validation.error });
    }

    currentConfig = config;

    // Save to file
    const configDir = path.join(__dirname, 'config');
    if (!fs.existsSync(configDir)) {
        fs.mkdirSync(configDir, { recursive: true });
    }

    fs.writeFileSync(configPath, JSON.stringify(config, null, 2));

    res.json({ success: true });
});

// Serve compiled desktop site
app.get('/site/desktop', (req, res) => {
    const html = compileSite(currentConfig, 'desktop');
    res.send(html);
});

// Serve compiled mobile site
app.get('/site/mobile', (req, res) => {
    const html = compileSite(currentConfig, 'mobile');
    res.send(html);
});

// Preview endpoint for editor
app.post('/api/preview', (req, res) => {
    const { config, device } = req.body;

    const validation = validateSiteConfig(config);
    if (!validation.valid) {
        return res.status(400).json({ error: validation.error });
    }

    const html = compileSite(config, device || 'desktop');
    res.send(html);
});

// Default route
app.get('/', (req, res) => {
    res.redirect('/editor');
});

app.listen(PORT, () => {
    console.log(`🚀 Site Builder running at http://localhost:${PORT}`);
    console.log(`📝 Editor: http://localhost:${PORT}/editor`);
    console.log(`🖥️  Desktop site: http://localhost:${PORT}/site/desktop`);
    console.log(`📱 Mobile site: http://localhost:${PORT}/site/mobile`);
});
