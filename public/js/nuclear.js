/**
 * Nuclear Mode JavaScript - Maximum Safe Chaos
 * This file contains all the chaotic DOM manipulation functions
 * Safe for testing, no malicious code
 */

// Global chaos state
const NUCLEAR = {
    isActive: true,
    mutationCount: 0,
    shadowRoots: [],
    templates: []
};

/**
 * Initialize Nuclear Mode on page load
 */
document.addEventListener('DOMContentLoaded', function() {
    console.log('🔥 Nuclear Mode Activated');
    
    // Initialize all chaos features
    initShadowDOM();
    initTemplateCloning();
    initMutationObserver();
    initRandomReorder();
    initDeepNesting();
    initAutoLinks();
    initBase64Links();
    initCanvasLinks();
    
    // Add expand button
    addExpandButton();
    
    console.log('✅ Nuclear Mode fully initialized');
});

/**
 * Shadow DOM Chaos
 */
function initShadowDOM() {
    const shadowHosts = document.querySelectorAll('.shadow-host');
    
    shadowHosts.forEach((host, index) => {
        if (!host.shadowRoot) {
            const shadow = host.attachShadow({ mode: 'open' });
            
            shadow.innerHTML = `
                <style>
                    .shadow-content {
                        padding: 20px;
                        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                        color: white;
                        border-radius: 5px;
                    }
                    a {
                        color: #ffd700;
                        text-decoration: none;
                        font-weight: bold;
                    }
                    a:hover {
                        text-decoration: underline;
                    }
                </style>
                <div class="shadow-content">
                    <h3>Shadow DOM Content #${index + 1}</h3>
                    <p>This content is inside a Shadow DOM!</p>
                    <a href="/shadow-link.php">Shadow Link ${index + 1}</a>
                </div>
            `;
            
            NUCLEAR.shadowRoots.push(shadow);
        }
    });
    
    console.log(`✅ Created ${NUCLEAR.shadowRoots.length} Shadow DOM instances`);
}

/**
 * Template Cloning Loop
 */
function initTemplateCloning() {
    const templates = document.querySelectorAll('template[data-nuclear]');
    
    templates.forEach(template => {
        const container = document.getElementById(template.dataset.target);
        if (container) {
            const count = parseInt(template.dataset.count) || 10;
            
            for (let i = 0; i < count; i++) {
                const clone = template.content.cloneNode(true);
                
                // Modify clone with unique data
                const links = clone.querySelectorAll('a');
                links.forEach(link => {
                    link.textContent += ` #${i + 1}`;
                    link.href += `?id=${i + 1}`;
                });
                
                container.appendChild(clone);
            }
            
            NUCLEAR.templates.push(template);
        }
    });
    
    console.log(`✅ Cloned ${NUCLEAR.templates.length} templates`);
}

/**
 * MutationObserver - Generate nodes progressively
 */
function initMutationObserver() {
    const observerTarget = document.getElementById('mutation-target');
    if (!observerTarget) return;
    
    let nodeCount = 0;
    const maxNodes = 2000;
    
    const observer = new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
            if (mutation.type === 'childList' && nodeCount < maxNodes) {
                mutation.addedNodes.forEach((node) => {
                    if (node.nodeType === 1 && nodeCount < maxNodes) {
                        // Add more chaos to newly added nodes
                        const chaosDiv = document.createElement('div');
                        chaosDiv.className = 'nested';
                        chaosDiv.innerHTML = `<span>Mutation ${++nodeCount}</span>`;
                        
                        if (nodeCount % 50 === 0) {
                            const link = document.createElement('a');
                            link.href = `/auto/${String(nodeCount).padStart(3, '0')}.php`;
                            link.textContent = `Auto Link ${nodeCount}`;
                            chaosDiv.appendChild(link);
                        }
                        
                        if (node.appendChild && nodeCount < maxNodes) {
                            node.appendChild(chaosDiv);
                        }
                    }
                });
            }
        });
    });
    
    observer.observe(observerTarget, {
        childList: true,
        subtree: true
    });
    
    // Trigger initial mutations
    for (let i = 0; i < 50; i++) {
        const div = document.createElement('div');
        div.className = 'nested layer-' + (i % 10);
        div.textContent = `Initial node ${i}`;
        observerTarget.appendChild(div);
    }
    
    console.log('✅ MutationObserver initialized');
}

/**
 * Random DOM Reorder
 */
function initRandomReorder() {
    const reorderBtn = document.getElementById('reorder-btn');
    if (reorderBtn) {
        reorderBtn.addEventListener('click', function() {
            const containers = document.querySelectorAll('.chaos-grid, .hybrid-grid');
            
            containers.forEach(container => {
                const items = Array.from(container.children);
                
                // Fisher-Yates shuffle
                for (let i = items.length - 1; i > 0; i--) {
                    const j = Math.floor(Math.random() * (i + 1));
                    container.appendChild(items[j]);
                }
            });
            
            console.log('🔀 DOM reordered');
        });
    }
}

/**
 * Deep Nesting Generator
 */
function initDeepNesting() {
    const deepContainer = document.getElementById('deep-nest-container');
    if (!deepContainer) return;
    
    let currentElement = deepContainer;
    const maxDepth = Math.floor(Math.random() * 45) + 5; // 5-50 levels
    
    for (let i = 0; i < maxDepth; i++) {
        const nested = document.createElement('div');
        nested.className = 'nested';
        nested.style.transform = `rotate(${i * 2}deg)`;
        nested.innerHTML = `<span>Level ${i + 1}</span>`;
        
        if (i === maxDepth - 1) {
            const secretLink = document.createElement('a');
            secretLink.href = '/deep-nested/page.php';
            secretLink.textContent = '🎯 Deep Secret Link';
            nested.appendChild(secretLink);
        }
        
        currentElement.appendChild(nested);
        currentElement = nested;
    }
    
    console.log(`✅ Created ${maxDepth} nesting levels`);
}

/**
 * Auto-generate Links
 */
function initAutoLinks() {
    const autoContainer = document.getElementById('auto-links');
    if (!autoContainer) return;
    
    for (let i = 1; i <= 50; i++) {
        const link = document.createElement('a');
        link.href = `/auto/${String(i).padStart(3, '0')}.php`;
        link.textContent = `Auto Page ${i}`;
        link.className = 'chaos-item';
        link.style.transform = `rotate(${Math.random() * 20 - 10}deg)`;
        
        autoContainer.appendChild(link);
    }
    
    console.log('✅ Generated 50 auto-links');
}

/**
 * Base64 Decoded Links
 */
function initBase64Links() {
    const base64Links = document.querySelectorAll('[data-base64-href]');
    
    base64Links.forEach(link => {
        try {
            const decoded = atob(link.dataset.base64Href);
            link.href = decoded;
            link.textContent = link.textContent || 'Base64 Decoded Link';
        } catch (e) {
            console.error('Base64 decode failed:', e);
        }
    });
    
    console.log(`✅ Decoded ${base64Links.length} base64 links`);
}

/**
 * Canvas-drawn Links
 */
function initCanvasLinks() {
    const canvases = document.querySelectorAll('canvas[data-link]');
    
    canvases.forEach(canvas => {
        const ctx = canvas.getContext('2d');
        const text = canvas.dataset.text || 'Canvas Link';
        const href = canvas.dataset.link;
        
        // Set canvas size
        canvas.width = 300;
        canvas.height = 60;
        
        // Draw gradient background
        const gradient = ctx.createLinearGradient(0, 0, 300, 60);
        gradient.addColorStop(0, '#667eea');
        gradient.addColorStop(1, '#764ba2');
        ctx.fillStyle = gradient;
        ctx.fillRect(0, 0, 300, 60);
        
        // Draw text
        ctx.fillStyle = 'white';
        ctx.font = 'bold 20px Arial';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(text, 150, 30);
        
        // Make canvas clickable
        canvas.style.cursor = 'pointer';
        canvas.addEventListener('click', function() {
            window.location.href = href;
        });
    });
    
    console.log(`✅ Generated ${canvases.length} canvas links`);
}

/**
 * Expand DOM Button
 */
function addExpandButton() {
    const expandBtn = document.getElementById('expand-dom-btn');
    if (expandBtn) {
        expandBtn.addEventListener('click', function() {
            expandDOM();
        });
    }
}

/**
 * Expand DOM - Add more chaos
 */
function expandDOM() {
    const container = document.getElementById('expansion-zone') || document.body;
    
    const expansionDiv = document.createElement('div');
    expansionDiv.className = 'chaos-grid';
    
    for (let i = 0; i < 100; i++) {
        const item = document.createElement('div');
        item.className = 'chaos-item';
        item.style.transform = `rotate(${Math.random() * 360}deg)`;
        item.innerHTML = `
            <p>Chaos Node ${i}</p>
            <a href="/hybrid${(i % 2) + 1}.php">Link ${i}</a>
        `;
        expansionDiv.appendChild(item);
    }
    
    container.appendChild(expansionDiv);
    console.log('💥 DOM expanded with 100 new nodes');
}

/**
 * Safe Iframe Injection
 */
function injectSafeIframe(containerId, src) {
    const container = document.getElementById(containerId);
    if (!container) return;
    
    const iframe = document.createElement('iframe');
    iframe.src = src;
    iframe.style.width = '100%';
    iframe.style.height = '400px';
    iframe.style.border = '2px solid #667eea';
    iframe.style.borderRadius = '5px';
    iframe.sandbox = 'allow-same-origin allow-scripts';
    
    container.appendChild(iframe);
}

/**
 * Pure JS Deep Nested DOM Builder
 */
function buildDeepNestedDOM(parent, depth, maxDepth) {
    if (depth >= maxDepth) return;
    
    const div = document.createElement('div');
    div.className = 'nested';
    div.textContent = `Depth ${depth}`;
    
    if (depth % 5 === 0) {
        const link = document.createElement('a');
        link.href = `/nested-${depth}.php`;
        link.textContent = ` [Link at depth ${depth}]`;
        div.appendChild(link);
    }
    
    parent.appendChild(div);
    buildDeepNestedDOM(div, depth + 1, maxDepth);
}

/**
 * Export functions for external use
 */
window.NUCLEAR = NUCLEAR;
window.expandDOM = expandDOM;
window.buildDeepNestedDOM = buildDeepNestedDOM;
window.injectSafeIframe = injectSafeIframe;

console.log('🔥 Nuclear.js loaded successfully');

