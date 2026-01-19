// Site compiler v2 - Tailwind CSS based

const { colorPalettes } = require('./schema');

// Compile navbar
function compileNavbar(navbar, palette) {
  const colors = colorPalettes[palette];

  const linksHtml = navbar.links.map(link => `
    <a href="${link.href}" class="text-sm font-medium hover:text-opacity-80 transition-colors">
      ${link.text}
    </a>
  `).join('');

  return `
    <nav class="sticky top-0 z-50 backdrop-blur-md bg-white/90 border-b" style="border-color: ${colors.accent};">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <div class="flex-shrink-0">
            <span class="text-xl font-bold" style="color: ${colors.primary};">
              ${navbar.logo}
            </span>
          </div>
          <div class="hidden md:flex items-center space-x-8" style="color: ${colors.text};">
            ${linksHtml}
          </div>
          <button class="md:hidden p-2 rounded-md" style="color: ${colors.primary};">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
          </button>
        </div>
      </div>
    </nav>
  `;
}

// Compile hero section
function compileHero(content, palette, device) {
  const colors = colorPalettes[palette];
  const headlineSize = device === 'desktop' ? 'text-6xl' : 'text-4xl';
  const subheadlineSize = device === 'desktop' ? 'text-2xl' : 'text-xl';
  const padding = device === 'desktop' ? 'py-32 px-8' : 'py-20 px-6';

  return `
    <section class="${padding} relative overflow-hidden" style="background: linear-gradient(135deg, ${colors.primary} 0%, ${colors.secondary} 100%);">
      <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 40px 40px;"></div>
      </div>
      <div class="max-w-4xl mx-auto text-center relative z-10">
        <h1 class="${headlineSize} font-extrabold mb-6 leading-tight" style="color: ${colors.light};">
          ${content.headline}
        </h1>
        <p class="${subheadlineSize} mb-10 opacity-95" style="color: ${colors.light};">
          ${content.subheadline}
        </p>
        <a href="${content.cta.link}" class="inline-block px-10 py-4 rounded-full font-semibold text-lg transition-all duration-300 hover:scale-105 hover:shadow-2xl" style="background-color: ${colors.light}; color: ${colors.primary}; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
          ${content.cta.text}
        </a>
      </div>
    </section>
  `;
}

// Compile content section
function compileContent(content, palette, device) {
  const colors = colorPalettes[palette];
  const padding = device === 'desktop' ? 'py-24 px-8' : 'py-16 px-6';

  let layoutClass = 'max-w-4xl mx-auto';
  if (content.layout === 'two-column') {
    layoutClass = 'max-w-6xl mx-auto grid md:grid-cols-2 gap-12';
  } else if (content.layout === 'centered') {
    layoutClass = 'max-w-3xl mx-auto text-center';
  }

  return `
    <section class="${padding}" style="background-color: ${colors.light};">
      <div class="${layoutClass}">
        <div>
          <h2 class="text-4xl md:text-5xl font-bold mb-6" style="color: ${colors.dark};">
            ${content.title}
          </h2>
          <div class="prose prose-lg" style="color: ${colors.textLight};">
            ${content.body}
          </div>
        </div>
      </div>
    </section>
  `;
}

// Compile features section
function compileFeatures(content, palette, device) {
  const colors = colorPalettes[palette];
  const padding = device === 'desktop' ? 'py-24 px-8' : 'py-16 px-6';
  const columns = device === 'desktop' ? 'md:grid-cols-3' : 'grid-cols-1';

  const itemsHtml = content.items.map(item => `
    <div class="p-8 rounded-2xl transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl" style="background-color: white; border: 2px solid ${colors.accent};">
      <div class="text-5xl mb-4">${item.icon}</div>
      <h3 class="text-2xl font-bold mb-3" style="color: ${colors.primary};">
        ${item.title}
      </h3>
      <p class="leading-relaxed" style="color: ${colors.textLight};">
        ${item.description}
      </p>
    </div>
  `).join('');

  return `
    <section class="${padding}" style="background-color: ${colors.light};">
      <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16">
          <h2 class="text-4xl md:text-5xl font-bold mb-4" style="color: ${colors.dark};">
            ${content.title}
          </h2>
          ${content.subtitle ? `<p class="text-xl" style="color: ${colors.textLight};">${content.subtitle}</p>` : ''}
        </div>
        <div class="grid ${columns} gap-8">
          ${itemsHtml}
        </div>
      </div>
    </section>
  `;
}

// Compile gallery section
function compileGallery(content, palette, device) {
  const colors = colorPalettes[palette];
  const padding = device === 'desktop' ? 'py-24 px-8' : 'py-16 px-6';
  const columns = device === 'desktop' ? `md:grid-cols-${content.columns || 3}` : 'grid-cols-2';

  const imagesHtml = content.images.map(img => `
    <div class="relative overflow-hidden rounded-xl group aspect-square">
      <img src="${img.url}" alt="${img.alt}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
      ${img.caption ? `
        <div class="absolute inset-x-0 bottom-0 p-4 text-white font-medium" style="background: linear-gradient(transparent, rgba(0,0,0,0.8));">
          ${img.caption}
        </div>
      ` : ''}
    </div>
  `).join('');

  return `
    <section class="${padding}" style="background-color: white;">
      <div class="max-w-7xl mx-auto">
        <h2 class="text-4xl md:text-5xl font-bold mb-12 text-center" style="color: ${colors.dark};">
          ${content.title}
        </h2>
        <div class="grid ${columns} gap-6">
          ${imagesHtml}
        </div>
      </div>
    </section>
  `;
}

// Compile contact section
function compileContact(content, palette, device) {
  const colors = colorPalettes[palette];
  const padding = device === 'desktop' ? 'py-24 px-8' : 'py-16 px-6';

  const fieldsHtml = content.fields.map(field => {
    const isTextarea = field === 'message';
    const inputClass = 'w-full px-4 py-3 rounded-lg border-2 transition-colors focus:outline-none focus:ring-2';

    return `
      <div class="mb-6">
        <label class="block mb-2 font-semibold capitalize" style="color: ${colors.dark};">
          ${field}
        </label>
        ${isTextarea
        ? `<textarea name="${field}" rows="5" class="${inputClass}" style="border-color: ${colors.accent}; color: ${colors.text};" required></textarea>`
        : `<input type="${field === 'email' ? 'email' : 'text'}" name="${field}" class="${inputClass}" style="border-color: ${colors.accent}; color: ${colors.text};" required>`
      }
      </div>
    `;
  }).join('');

  return `
    <section class="${padding}" style="background-color: ${colors.light};">
      <div class="max-w-2xl mx-auto">
        <div class="text-center mb-12">
          <h2 class="text-4xl md:text-5xl font-bold mb-4" style="color: ${colors.dark};">
            ${content.title}
          </h2>
          ${content.subtitle ? `<p class="text-xl" style="color: ${colors.textLight};">${content.subtitle}</p>` : ''}
        </div>
        <form class="p-8 rounded-2xl" style="background-color: white; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
          ${fieldsHtml}
          <button type="submit" class="w-full py-4 rounded-lg font-semibold text-lg transition-all duration-300 hover:scale-105" style="background: linear-gradient(135deg, ${colors.primary} 0%, ${colors.secondary} 100%); color: ${colors.light};">
            ${content.submitText}
          </button>
        </form>
      </div>
    </section>
  `;
}

// Compile CTA section
function compileCTA(content, palette, device) {
  const colors = colorPalettes[palette];
  const padding = device === 'desktop' ? 'py-24 px-8' : 'py-16 px-6';
  const headlineSize = device === 'desktop' ? 'text-5xl' : 'text-3xl';

  return `
    <section class="${padding} text-center" style="background: linear-gradient(135deg, ${colors.secondary} 0%, ${colors.accent} 100%);">
      <div class="max-w-4xl mx-auto">
        <h2 class="${headlineSize} font-bold mb-6" style="color: ${colors.dark};">
          ${content.headline}
        </h2>
        <p class="text-xl mb-10" style="color: ${colors.textLight};">
          ${content.description}
        </p>
        <a href="${content.cta.link}" class="inline-block px-10 py-4 rounded-full font-semibold text-lg transition-all duration-300 hover:scale-105 hover:shadow-2xl" style="background-color: ${colors.dark}; color: ${colors.light};">
          ${content.cta.text}
        </a>
      </div>
    </section>
  `;
}

// Compile individual section
function compileSection(section, palette, device) {
  const { type, content } = section;

  switch (type) {
    case 'hero':
      return compileHero(content, palette, device);
    case 'content':
      return compileContent(content, palette, device);
    case 'features':
      return compileFeatures(content, palette, device);
    case 'gallery':
      return compileGallery(content, palette, device);
    case 'contact':
      return compileContact(content, palette, device);
    case 'cta':
      return compileCTA(content, palette, device);
    default:
      return `<div class="p-8 text-center text-red-600">Unknown section type: ${type}</div>`;
  }
}

// Compile full site
function compileSite(config, device) {
  const palette = config.meta.palette;
  const colors = colorPalettes[palette];

  const navbarHtml = compileNavbar(config.navbar, palette);
  const sectionsHtml = config.sections.map(section =>
    compileSection(section, palette, device)
  ).join('\n');

  return `
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="${config.meta.description}">
  <title>${config.meta.title}</title>
  
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  
  <style>
    * {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }
    
    body {
      margin: 0;
      padding: 0;
      background-color: ${colors.light};
      color: ${colors.text};
    }
    
    .prose {
      max-width: none;
    }
    
    .prose p {
      margin-bottom: 1rem;
      line-height: 1.8;
    }
    
    /* Smooth scrolling */
    html {
      scroll-behavior: smooth;
    }
    
    /* Custom scrollbar */
    ::-webkit-scrollbar {
      width: 10px;
    }
    
    ::-webkit-scrollbar-track {
      background: ${colors.light};
    }
    
    ::-webkit-scrollbar-thumb {
      background: ${colors.secondary};
      border-radius: 5px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
      background: ${colors.primary};
    }
  </style>
</head>
<body>
  ${navbarHtml}
  ${sectionsHtml}
</body>
</html>
  `;
}

module.exports = {
  compileSite,
  compileSection,
  compileNavbar
};
