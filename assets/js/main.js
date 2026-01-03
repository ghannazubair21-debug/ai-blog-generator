// main.js

document.addEventListener("DOMContentLoaded", () => {
  // Initialize all functions
  initAuthForms();
  initThemeToggle();
  initBlogGenerator();
  initTypewriterEffect();
  initAnimations();
  // Note: copyBlogContent is called from history.php, no need to initialize here
});

// 1. AUTH FORMS TOGGLE
function initAuthForms() {
  const showRegister = document.getElementById("showRegister");
  const showLogin = document.getElementById("showLogin");
  const loginForm = document.getElementById("loginForm");
  const registerForm = document.getElementById("registerForm");

  if (showRegister && loginForm && registerForm) {
    showRegister.addEventListener("click", (e) => {
      e.preventDefault();
      loginForm.classList.add("d-none");
      registerForm.classList.remove("d-none");
    });
  }

  if (showLogin && loginForm && registerForm) {
    showLogin.addEventListener("click", (e) => {
      e.preventDefault();
      registerForm.classList.add("d-none");
      loginForm.classList.remove("d-none");
    });
  }
}

// 2. THEME TOGGLE
function initThemeToggle() {
  const toggleBtn = document.getElementById("themeToggle");
  if (!toggleBtn) return;

  const savedTheme = localStorage.getItem("theme") || "dark";

  if (savedTheme === "light") {
    document.body.classList.add("light-mode");
    toggleBtn.textContent = "☀️";
  } else {
    document.body.classList.remove("light-mode");
    toggleBtn.textContent = "🌙";
  }

  toggleBtn.addEventListener("click", () => {
    document.body.classList.toggle("light-mode");
    const isLight = document.body.classList.contains("light-mode");
    toggleBtn.textContent = isLight ? "☀️" : "🌙";
    localStorage.setItem("theme", isLight ? "light" : "dark");
  });
}

// 3. BLOG GENERATOR
function initBlogGenerator() {
  const form = document.getElementById("blogForm");
  const output = document.getElementById("output");
  const wrapper = document.getElementById("outputWrapper");

  // 2️⃣ DEBUG: check if elements exist
  console.log("form:", form);
  console.log("output:", output);
  console.log("wrapper:", wrapper);
  // ✅ Guard clause (prevents crashes)
  
  if (!form || !output || !wrapper) {
    console.warn("Blog generator elements not found on this page.");
    return;
  }

  form.addEventListener("submit", async (e) => {
    e.preventDefault();

    wrapper.classList.remove("d-none");
    output.innerHTML = "<p>⏳ Generating blog...</p>";

    try {
      const formData = new FormData(form);
      const res = await fetch("generate_blog.php", {
        method: "POST",
        body: formData
      });

      const data = await res.json();

      if (data.error) {
        output.innerHTML = `<div class="alert alert-danger">${data.error}</div>`;
        return;
      }

      output.innerHTML = `
        <pre style="white-space: pre-wrap; line-height:1.6;">
${data.blog}
        </pre>
      `;
    } catch (err) {
      console.error(err);
      output.innerHTML =
        "<div class='alert alert-danger'>Failed to generate blog</div>";
    }
  });
}

// 4. COPY GENERATED BLOG FUNCTION
function copyGeneratedBlog() {
  const output = document.getElementById("output");
  if (!output) return;
  
  // Remove any buttons from the content before copying
  const tempDiv = document.createElement("div");
  tempDiv.innerHTML = output.innerHTML;
  const buttons = tempDiv.querySelectorAll("button");
  buttons.forEach(btn => btn.remove());
  
  const blogContent = tempDiv.innerText || tempDiv.textContent;
  
  navigator.clipboard.writeText(blogContent)
    .then(() => showToast("✅ Blog copied to clipboard!", "success"))
    .catch(err => {
      console.error("Copy failed:", err);
      alert("Failed to copy blog to clipboard. Please select and copy manually.");
    });
}

// 5. COPY BLOG FROM HISTORY
function copyBlogContent(blogId) {
  const contentElement = document.getElementById(`content-${blogId}`);
  if (!contentElement) {
    console.error(`Element with ID 'content-${blogId}' not found`);
    return;
  }
  
  const blogContent = contentElement.innerText || contentElement.textContent;
  
  navigator.clipboard.writeText(blogContent)
    .then(() => showToast("✅ Blog copied to clipboard!", "success"))
    .catch(err => {
      console.error("Copy failed:", err);
      alert("Failed to copy blog to clipboard. Please select and copy manually.");
    });
}

// 6. TYPEWRITER EFFECT
function initTypewriterEffect() {
  const typedTextElement = document.getElementById("typed-text");
  if (!typedTextElement) return;

  const texts = ["Blog Generator", "Content Creator", "SEO Assistant", "AI Writer"];
  let count = 0;
  let index = 0;
  let currentText = "";
  let isDeleting = false;
  let typingSpeed = 120;
  let deletingSpeed = 60;
  let pauseBetween = 1500;

  function type() {
    if (count === texts.length) count = 0;
    currentText = texts[count];

    if (isDeleting) {
      // Deleting text
      typedTextElement.textContent = currentText.substring(0, index - 1);
      index--;
      typingSpeed = deletingSpeed;
    } else {
      // Typing text
      typedTextElement.textContent = currentText.substring(0, index + 1);
      index++;
      typingSpeed = 120;
    }

    if (!isDeleting && index === currentText.length) {
      // Finished typing, pause then start deleting
      isDeleting = true;
      typingSpeed = pauseBetween;
    } else if (isDeleting && index === 0) {
      // Finished deleting, move to next text
      isDeleting = false;
      count++;
      typingSpeed = 500; // Pause before typing next word
    }

    setTimeout(type, typingSpeed);
  }

  // Start the effect
  setTimeout(type, 1000);
}

// 7. ANIMATIONS
function initAnimations() {
  // Accordion animations
  document.querySelectorAll('[data-bs-toggle="collapse"]').forEach(item => {
    item.addEventListener("click", () => {
      const target = document.querySelector(item.getAttribute("href"));
      if (target && window.gsap) {
        gsap.from(target, {
          height: 0,
          opacity: 0,
          duration: 0.5,
          ease: "power2.out"
        });
      }
    });
  });

  // Tab animations
  document.querySelectorAll(".nav-link[data-bs-toggle='tab']").forEach(tab => {
    tab.addEventListener("click", () => {
      if (window.gsap) {
        const activePane = document.querySelector(".tab-pane.active");
        if (activePane) {
          gsap.from(activePane, {
            opacity: 0,
            y: 20,
            duration: 0.6
          });
        }
      }
    });
  });
}

// 8. TOAST NOTIFICATION HELPER
function showToast(message, type = "success") {
  // Remove existing toasts
  const existingToasts = document.querySelectorAll(".custom-toast");
  existingToasts.forEach(toast => toast.remove());

  const toast = document.createElement("div");
  toast.className = `custom-toast position-fixed bottom-0 end-0 m-3 p-3 rounded shadow`;
  toast.style.cssText = `
    background-color: ${type === "success" ? "#28a745" : "#dc3545"};
    color: white;
    z-index: 1050;
    min-width: 250px;
    animation: fadeInUp 0.3s, fadeOut 0.3s 1.7s;
  `;
  toast.innerHTML = `
    <div class="d-flex align-items-center">
      <span class="me-2">${type === "success" ? "✅" : "❌"}</span>
      <span>${message}</span>
    </div>
  `;

  // Add CSS animations
  if (!document.querySelector("#toast-animations")) {
    const style = document.createElement("style");
    style.id = "toast-animations";
    style.textContent = `
      @keyframes fadeInUp {
        from {
          opacity: 0;
          transform: translateY(20px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }
      @keyframes fadeOut {
        from {
          opacity: 1;
          transform: translateY(0);
        }
        to {
          opacity: 0;
          transform: translateY(-20px);
        }
      }
    `;
    document.head.appendChild(style);
  }

  document.body.appendChild(toast);

  // Auto-remove after 2 seconds
  setTimeout(() => {
    if (toast.parentNode) {
      toast.remove();
    }
  }, 2000);
}

// 9. UTILITY: DOWNLOAD BLOG AS TEXT
function downloadBlogAsText(filename = "blog-post") {
  const output = document.getElementById("output");
  if (!output) return;
  
  const tempDiv = document.createElement("div");
  tempDiv.innerHTML = output.innerHTML;
  const buttons = tempDiv.querySelectorAll("button");
  buttons.forEach(btn => btn.remove());
  
  const blogContent = tempDiv.innerText || tempDiv.textContent;
  const blob = new Blob([blogContent], { type: "text/plain" });
  const url = URL.createObjectURL(blob);
  const a = document.createElement("a");
  
  a.href = url;
  a.download = `${filename.replace(/\s+/g, "-")}-${Date.now()}.txt`;
  document.body.appendChild(a);
  a.click();
  document.body.removeChild(a);
  URL.revokeObjectURL(url);
  
  showToast("📥 Blog downloaded as text file!", "success");
}

// Add to your main.js file

// Copy generated blog content
function copyGeneratedBlog() {
    const blogContent = document.getElementById('output');
    if (!blogContent) return;
    
    // Create a temporary element with just the blog content (excluding buttons)
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = blogContent.innerHTML;
    
    // Remove action buttons from copy
    const buttons = tempDiv.querySelectorAll('.action-buttons, .btn-copy, .btn-download');
    buttons.forEach(btn => btn.remove());
    
    // Get clean text
    const textToCopy = tempDiv.innerText;
    
    navigator.clipboard.writeText(textToCopy)
        .then(() => {
            // Show themed notification
            showThemedToast('✅ Blog content copied to clipboard!', 'success');
        })
        .catch(err => {
            console.error('Copy failed:', err);
            showThemedToast('❌ Failed to copy. Please try again.', 'error');
        });
}

// Download blog as text file
function downloadGeneratedBlog() {
    const blogContent = document.getElementById('output');
    if (!blogContent) return;
    
    // Get filename from topic
    const topicInput = document.querySelector('input[name="topic"]');
    const filename = topicInput ? topicInput.value.replace(/[^a-z0-9]/gi, '-').toLowerCase() : 'blog-post';
    
    // Create clean content
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = blogContent.innerHTML;
    const buttons = tempDiv.querySelectorAll('.action-buttons, .btn-copy, .btn-download');
    buttons.forEach(btn => btn.remove());
    
    const textContent = tempDiv.innerText;
    const blob = new Blob([textContent], { type: 'text/plain' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    
    a.href = url;
    a.download = `${filename}-${Date.now()}.txt`;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);
    
    showThemedToast('📥 Blog downloaded successfully!', 'success');
}

// Themed toast notification
function showThemedToast(message, type = 'success') {
    // Remove existing toasts
    document.querySelectorAll('.themed-toast').forEach(toast => toast.remove());
    
    const isLightMode = document.body.classList.contains('light-mode');
    
    const toast = document.createElement('div');
    toast.className = 'themed-toast';
    toast.style.cssText = `
        position: fixed;
        bottom: 20px;
        right: 20px;
        padding: 15px 25px;
        border-radius: 12px;
        z-index: 9999;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        animation: toastSlideIn 0.3s ease;
        background: ${isLightMode 
            ? (type === 'success' ? 'linear-gradient(135deg, #7c3aed, #4f46e5)' : 'linear-gradient(135deg, #ef4444, #dc2626)') 
            : (type === 'success' ? 'linear-gradient(135deg, #a855f7, #6366f1)' : 'linear-gradient(135deg, #ef4444, #dc2626)')};
        color: white;
        border: 1px solid ${isLightMode ? 'rgba(255,255,255,0.2)' : 'rgba(255,255,255,0.1)'};
    `;
    
    toast.innerHTML = `
        <span style="font-size: 1.2rem;">${type === 'success' ? '✅' : '❌'}</span>
        <span>${message}</span>
    `;
    
    document.body.appendChild(toast);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        toast.style.animation = 'toastSlideOut 0.3s ease';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
    
    // Add animations if not already present
    if (!document.querySelector('#toast-animations')) {
        const style = document.createElement('style');
        style.id = 'toast-animations';
        style.textContent = `
            @keyframes toastSlideIn {
                from {
                    opacity: 0;
                    transform: translateY(20px) translateX(20px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0) translateX(0);
                }
            }
            @keyframes toastSlideOut {
                from {
                    opacity: 1;
                    transform: translateY(0) translateX(0);
                }
                to {
                    opacity: 0;
                    transform: translateY(20px) translateX(20px);
                }
            }
        `;
        document.head.appendChild(style);
    }
}

// Add to your main.js
function initBlogWidthControls() {
    const widthButtons = document.querySelectorAll('.width-btn');
    if (!widthButtons.length) return;
    
    widthButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            // Remove active class from all buttons
            widthButtons.forEach(b => b.classList.remove('active'));
            
            // Add active class to clicked button
            btn.classList.add('active');
            
            // Apply width to any existing blog
            const widthClass = btn.dataset.width;
            const output = document.getElementById('output');
            if (output) {
                // Remove existing width classes
                output.classList.remove('blog-narrow', 'blog-medium', 'blog-wide', 'blog-full');
                // Add new width class
                output.classList.add(widthClass);
            }
            
            // Store preference for future blogs
            localStorage.setItem('blog-width', widthClass);
        });
    });
    
    // Apply saved width preference
    const savedWidth = localStorage.getItem('blog-width') || 'blog-medium';
    const output = document.getElementById('output');
    if (output) {
        output.classList.add(savedWidth);
    }
    
    // Activate saved button
    const savedBtn = document.querySelector(`[data-width="${savedWidth}"]`);
    if (savedBtn) {
        savedBtn.classList.add('active');
    }
}

// Call this in your DOMContentLoaded
document.addEventListener("DOMContentLoaded", () => {
    // ... your other init functions
    initBlogWidthControls();
});

// RESPONSIVE UTILITIES FOR MAIN.JS

// Initialize responsive features
function initResponsiveFeatures() {
    // Handle viewport changes
    handleViewportChanges();
    
    // Touch-friendly interactions
    initTouchOptimizations();
    
    // Responsive form handling
    initResponsiveForm();
    
    // Mobile menu toggle (if needed)
    initMobileMenu();
}

// Viewport change handler
function handleViewportChanges() {
    let vh = window.innerHeight * 0.01;
    document.documentElement.style.setProperty('--vh', `${vh}px`);
    
    window.addEventListener('resize', () => {
        vh = window.innerHeight * 0.01;
        document.documentElement.style.setProperty('--vh', `${vh}px`);
    });
}

// Touch optimizations
function initTouchOptimizations() {
    // Add touch feedback
    document.addEventListener('touchstart', function() {}, {passive: true});
    
    // Prevent zoom on double-tap
    let lastTouchEnd = 0;
    document.addEventListener('touchend', function(event) {
        const now = Date.now();
        if (now - lastTouchEnd <= 300) {
            event.preventDefault();
        }
        lastTouchEnd = now;
    }, false);
}

// Responsive form handling
function initResponsiveForm() {
    const form = document.getElementById('blogForm');
    if (!form) return;
    
    // Adjust form based on screen size
    function adjustFormLayout() {
        const isMobile = window.innerWidth < 768;
        
        if (isMobile) {
            form.classList.add('mobile-form');
            // Add mobile-specific attributes
            form.querySelectorAll('input, select, textarea').forEach(el => {
                el.setAttribute('autocorrect', 'on');
                el.setAttribute('autocapitalize', 'sentences');
            });
        } else {
            form.classList.remove('mobile-form');
        }
    }
    
    // Initial adjustment
    adjustFormLayout();
    
    // Adjust on resize
    window.addEventListener('resize', adjustFormLayout);
    
    // Handle mobile keyboard
    window.addEventListener('orientationchange', function() {
        setTimeout(adjustFormLayout, 100);
    });
}

// Mobile menu (for future use)
function initMobileMenu() {
    const menuToggle = document.getElementById('mobileMenuToggle');
    if (!menuToggle) return;
    
    menuToggle.addEventListener('click', function() {
        const navMenu = document.getElementById('mainNav');
        if (navMenu) {
            navMenu.classList.toggle('mobile-active');
            this.setAttribute('aria-expanded', 
                this.getAttribute('aria-expanded') === 'true' ? 'false' : 'true'
            );
        }
    });
}

// Responsive toast notification
function showResponsiveToast(message, type = 'success') {
    const existingToasts = document.querySelectorAll('.responsive-toast');
    existingToasts.forEach(toast => toast.remove());
    
    const isMobile = window.innerWidth < 768;
    const isLightMode = document.body.classList.contains('light-mode');
    
    const toast = document.createElement('div');
    toast.className = 'responsive-toast';
    toast.setAttribute('role', 'alert');
    toast.setAttribute('aria-live', 'assertive');
    
    toast.style.cssText = `
        position: fixed;
        ${isMobile ? 'bottom: 20px; left: 20px; right: 20px;' : 'bottom: 30px; right: 30px;'}
        padding: ${isMobile ? '12px 16px' : '15px 25px'};
        border-radius: 12px;
        z-index: 9999;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        animation: toastSlideIn 0.3s ease;
        background: ${isLightMode 
            ? (type === 'success' ? 'linear-gradient(135deg, #7c3aed, #4f46e5)' : '#ef4444') 
            : (type === 'success' ? 'linear-gradient(135deg, #a855f7, #6366f1)' : '#ef4444')};
        color: white;
        font-size: ${isMobile ? '14px' : '16px'};
        max-width: ${isMobile ? 'calc(100vw - 40px)' : '400px'};
    `;
    
    const icon = type === 'success' ? '✅' : '❌';
    toast.innerHTML = `
        <span style="font-size: 1.2em; flex-shrink: 0;">${icon}</span>
        <span style="flex: 1;">${message}</span>
        <button onclick="this.parentElement.remove()" 
                style="background: none; border: none; color: white; font-size: 1.2em; cursor: pointer; margin-left: 10px;"
                aria-label="Close notification">×</button>
    `;
    
    document.body.appendChild(toast);
    
    // Auto-remove
    setTimeout(() => {
        if (toast.parentNode) {
            toast.style.animation = 'toastSlideOut 0.3s ease';
            setTimeout(() => toast.remove(), 300);
        }
    }, 4000);
}

// Responsive blog width adjustment
function adjustBlogWidth() {
    const output = document.getElementById('output');
    if (!output) return;
    
    const width = window.innerWidth;
    
    if (width < 480) {
        output.style.maxWidth = '100%';
        output.style.padding = '15px';
    } else if (width < 768) {
        output.style.maxWidth = '95%';
        output.style.padding = '20px';
    } else if (width < 1024) {
        output.style.maxWidth = '90%';
        output.style.padding = '25px';
    } else {
        const savedWidth = localStorage.getItem('blog-width') || '800px';
        output.style.maxWidth = savedWidth;
    }
}

// Initialize on DOM ready
document.addEventListener("DOMContentLoaded", () => {
    initResponsiveFeatures();
    
    // Adjust blog width on resize
    window.addEventListener('resize', adjustBlogWidth);
    
    // Initial adjustment
    setTimeout(adjustBlogWidth, 100);
});