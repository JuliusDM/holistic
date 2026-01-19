// JSON Schema validation and defaults - v2

// Predefined color palettes
const colorPalettes = {
  earth: {
    name: 'Earth',
    description: 'Warm, natural, holistic tones',
    primary: '#8B7355',
    secondary: '#C4A57B',
    accent: '#E8DCC4',
    dark: '#4A3F35',
    light: '#F5F1E8',
    text: '#2D2520',
    textLight: '#6B5D52'
  },
  ocean: {
    name: 'Ocean',
    description: 'Cool, calming blue tones',
    primary: '#2C5F7C',
    secondary: '#5A9AB5',
    accent: '#A8D5E2',
    dark: '#1A3A4A',
    light: '#E8F4F8',
    text: '#1A2F3A',
    textLight: '#4A6B7C'
  },
  sunset: {
    name: 'Sunset',
    description: 'Warm, vibrant coral and gold',
    primary: '#D4745F',
    secondary: '#E8A87C',
    accent: '#F4D19B',
    dark: '#8B4F3F',
    light: '#FFF5E8',
    text: '#3D2520',
    textLight: '#8B6F5F'
  },
  forest: {
    name: 'Forest',
    description: 'Deep greens and earth tones',
    primary: '#4A6741',
    secondary: '#7A9B6F',
    accent: '#B8D4A8',
    dark: '#2D3E28',
    light: '#F0F5ED',
    text: '#1F2B1A',
    textLight: '#4A5D41'
  },
  lavender: {
    name: 'Lavender',
    description: 'Soft purples and gentle tones',
    primary: '#8B7BA8',
    secondary: '#B5A5C8',
    accent: '#E0D5ED',
    dark: '#4A3F5A',
    light: '#F5F1F8',
    text: '#2D2535',
    textLight: '#6B5D7A'
  }
};

// Section type definitions (simplified)
const sectionTypes = {
  hero: {
    name: 'Hero',
    description: 'Large banner with headline and CTA',
    icon: '🦸',
    defaultContent: {
      headline: 'Welcome to Our Site',
      subheadline: 'Build amazing experiences with ease',
      cta: {
        text: 'Get Started',
        link: '#'
      }
    }
  },
  content: {
    name: 'Content',
    description: 'Text content with flexible layouts',
    icon: '📝',
    defaultContent: {
      title: 'About Us',
      body: '<p>Your content goes here. You can use rich text formatting.</p>',
      layout: 'single-column' // single-column, two-column, centered
    }
  },
  features: {
    name: 'Features',
    description: 'Grid of feature cards',
    icon: '⭐',
    defaultContent: {
      title: 'Our Features',
      subtitle: 'Everything you need to succeed',
      items: [
        { icon: '🚀', title: 'Fast', description: 'Lightning fast performance' },
        { icon: '🎨', title: 'Beautiful', description: 'Stunning design' },
        { icon: '📱', title: 'Responsive', description: 'Works everywhere' }
      ]
    }
  },
  gallery: {
    name: 'Gallery',
    description: 'Image gallery grid',
    icon: '🖼️',
    defaultContent: {
      title: 'Gallery',
      columns: 3, // 2, 3, or 4
      images: [
        { url: 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4', alt: 'Mountain landscape', caption: 'Beautiful scenery' },
        { url: 'https://images.unsplash.com/photo-1469474968028-56623f02e42e', alt: 'Nature view', caption: 'Natural beauty' },
        { url: 'https://images.unsplash.com/photo-1447752875215-b2761acb3c5d', alt: 'Flower field', caption: 'Vibrant colors' }
      ]
    }
  },
  contact: {
    name: 'Contact',
    description: 'Contact form section',
    icon: '📧',
    defaultContent: {
      title: 'Get in Touch',
      subtitle: 'We\'d love to hear from you',
      fields: ['name', 'email', 'message'],
      submitText: 'Send Message'
    }
  },
  cta: {
    name: 'Call to Action',
    description: 'Prominent call-to-action banner',
    icon: '📣',
    defaultContent: {
      headline: 'Ready to Get Started?',
      description: 'Join thousands of satisfied customers today',
      cta: {
        text: 'Sign Up Now',
        link: '#'
      }
    }
  }
};

// Default navbar configuration
const defaultNavbar = {
  logo: 'Brand',
  links: [
    { text: 'Home', href: '#home' },
    { text: 'Features', href: '#features' },
    { text: 'About', href: '#about' },
    { text: 'Contact', href: '#contact' }
  ]
};

// Default site configuration
const defaultSiteConfig = {
  meta: {
    title: 'My Awesome Site',
    description: 'A beautiful site built with the site builder',
    palette: 'earth'
  },
  navbar: defaultNavbar,
  sections: [
    {
      id: 'hero-1',
      type: 'hero',
      content: {
        headline: 'Build Beautiful Sites',
        subheadline: 'The easiest way to create stunning websites',
        cta: {
          text: 'Get Started',
          link: '#features'
        }
      }
    }
  ]
};

// Validation functions
function validateSection(section) {
  if (!section.id || !section.type || !section.content) {
    return { valid: false, error: 'Section must have id, type, and content' };
  }

  if (!sectionTypes[section.type]) {
    return { valid: false, error: `Unknown section type: ${section.type}` };
  }

  return { valid: true };
}

function validateNavbar(navbar) {
  if (!navbar.logo || !navbar.links) {
    return { valid: false, error: 'Navbar must have logo and links' };
  }

  if (!Array.isArray(navbar.links)) {
    return { valid: false, error: 'Navbar links must be an array' };
  }

  return { valid: true };
}

function validateSiteConfig(config) {
  if (!config.meta || !config.navbar || !config.sections) {
    return { valid: false, error: 'Config must have meta, navbar, and sections' };
  }

  if (!colorPalettes[config.meta.palette]) {
    return { valid: false, error: `Unknown palette: ${config.meta.palette}` };
  }

  const navbarValidation = validateNavbar(config.navbar);
  if (!navbarValidation.valid) {
    return navbarValidation;
  }

  if (!Array.isArray(config.sections)) {
    return { valid: false, error: 'Sections must be an array' };
  }

  for (const section of config.sections) {
    const result = validateSection(section);
    if (!result.valid) {
      return result;
    }
  }

  return { valid: true };
}

module.exports = {
  colorPalettes,
  sectionTypes,
  defaultNavbar,
  defaultSiteConfig,
  validateSection,
  validateNavbar,
  validateSiteConfig
};
