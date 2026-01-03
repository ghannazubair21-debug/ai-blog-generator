<?php include "includes/header.php"; ?>

<section class="hero-section">
  <div class="hero-content text-center">
    <!-- Split into two separate elements -->
    <div class="hero-title-static">
      AI-Powered Blog Generator
    </div>
    
    <div id="typed-container" class="hero-title-dynamic">
      <span id="typed-text"></span>
    </div>

    <p class="hero-subtitle">
      Instantly create SEO-friendly blog posts with just a few keywords.
    </p>

    <div class="hero-actions">
      <a href="register.php" class="btn btn-primary btn-lg btn-animated shadow-lg">
        <span class="btn-content">
          <span class="btn-text">Get Started Free</span>
          <span class="btn-icon-wrapper">
            <i class="fas fa-rocket ms-2"></i>
          </span>
        </span>
        <span class="btn-hover-effect"></span>
      </a>
      
      <a href="login.php" class="btn btn-outline-light btn-lg btn-animated-secondary">
        <span class="btn-content">
          <i class="fas fa-sign-in-alt me-2"></i>
          <span class="btn-text">Login to Account</span>
        </span>
      </a>
    </div>
  </div>
</section>

<style>
/* Hero Title Styles */
.hero-title-static {
  font-size: 3.2rem;
  font-weight: 700;
  color: #e9d5ff;
  margin-bottom: 0;
  line-height: 1.2;
}

.hero-title-dynamic {
  font-size: 3.2rem;
  font-weight: 700;
  min-height: 70px; /* Fixed height to prevent layout shift */
  margin-bottom: 20px;
  display: flex;
  justify-content: center;
  align-items: center;
}

#typed-text {
  display: inline-block;
  text-align: center;
  font-size: 3.2rem;
  font-weight: 700;
  position: relative;
  min-width: 250px; /* Enough for longest text */
}

/* Typed text colors
.typed-blue { 
  color: #3B82F6 !important; 
  text-shadow: 0 0 10px rgba(59, 130, 246, 0.3);
}
.typed-green { 
  color: #10B981 !important; 
  text-shadow: 0 0 10px rgba(16, 185, 129, 0.3);
}
.typed-orange { 
  color: #F59E0B !important; 
  text-shadow: 0 0 10px rgba(245, 158, 11, 0.3);
} */

/* Cursor animation */
.cursor {
  display: inline-block;
  width: 3px;
  height: 50px;
  margin-left: 5px;
  animation: blink 1s infinite;
  background-color: #a855f7;
  vertical-align: middle;
}

@keyframes blink {
  0%, 50% { opacity: 1; }
  51%, 100% { opacity: 0; }
}

/* Fade animation for text change */
.fade-in {
  animation: fadeIn 0.5s ease-in;
}

.fade-out {
  animation: fadeOut 0.5s ease-out;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}

@keyframes fadeOut {
  from { opacity: 1; transform: translateY(0); }
  to { opacity: 0; transform: translateY(-10px); }
}

/* Button Styles (keep your existing button styles) */
.hero-actions {
  display: flex;
  justify-content: center;
  gap: 1.5rem;
  margin-top: 2.5rem;
  flex-wrap: wrap;
}

.btn-animated {
  position: relative;
  overflow: hidden;
  border: none;
  background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
  padding: 1rem 2.5rem;
  border-radius: 12px;
  transition: all 0.4s ease;
  color: white;
  text-decoration: none;
  display: inline-block;
}

.btn-animated:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 20px rgba(106, 17, 203, 0.3);
  color: white;
}

.btn-animated .btn-hover-effect {
  position: absolute;
  top: 50%;
  left: 50%;
  width: 0;
  height: 0;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.2);
  transform: translate(-50%, -50%);
  transition: width 0.6s, height 0.6s;
}

.btn-animated:hover .btn-hover-effect {
  width: 300px;
  height: 300px;
}

.btn-animated .btn-content {
  position: relative;
  z-index: 2;
  display: flex;
  align-items: center;
  justify-content: center;
}

.btn-animated .btn-icon-wrapper {
  transition: transform 0.3s ease;
}

.btn-animated:hover .btn-icon-wrapper {
  transform: translateX(5px) rotate(15deg);
}

/* Outline Button Style */
.btn-animated-secondary {
  padding: 1rem 2.5rem;
  border-radius: 12px;
  border-width: 2px;
  background: transparent;
  transition: all 0.3s ease;
  color: white;
  text-decoration: none;
  display: inline-block;
  border: 2px solid white;
}

.btn-animated-secondary:hover {
  background: rgba(255, 255, 255, 0.1);
  transform: translateY(-5px);
  box-shadow: 0 8px 20px rgba(255, 255, 255, 0.1);
  border-color: white;
  color: white;
}

.btn-animated-secondary .btn-content {
  display: flex;
  align-items: center;
}

.btn-animated-secondary i {
  transition: transform 0.3s ease;
}

.btn-animated-secondary:hover i {
  transform: scale(1.2);
}

/* Glow Animation for button only */
@keyframes btn-glow {
  0%, 100% {
    box-shadow: 0 0 20px rgba(106, 17, 203, 0.4);
  }
  50% {
    box-shadow: 0 0 30px rgba(106, 17, 203, 0.8);
  }
}

.btn-animated {
  animation: btn-glow 3s infinite;
}

/* Responsive Design */
@media (max-width: 768px) {
  .hero-title-static {
    font-size: 2.2rem;
  }
  
  .hero-title-dynamic {
    font-size: 2.2rem;
    min-height: 50px;
  }
  
  #typed-text {
    font-size: 2.2rem;
    min-width: 200px;
  }
  
  .hero-actions {
    flex-direction: column;
    align-items: center;
  }
  
  .btn-animated,
  .btn-animated-secondary {
    width: 250px;
    justify-content: center;
  }
  
  .cursor {
    height: 35px;
  }
}
</style>

<!-- Replace the script with this simpler version -->
<script>
  
document.addEventListener('DOMContentLoaded', function() {
  const texts = ["Blog Generator", "Content Creator", "SEO Assistant"];
  
  let textIndex = 0;
  let charIndex = 0;
  let isPaused = false;
  const typedTextElement = document.getElementById('typed-text');
  
  function type() {
    if (isPaused) {
      setTimeout(type, 1500);
      isPaused = false;
      return;
    }
    
    const currentText = texts[textIndex];
    const currentColor = colors[textIndex];
    
    if (charIndex <= currentText.length) {
      // Typing
      typedTextElement.innerHTML = `<span style="color: ${currentColor}">${currentText.substring(0, charIndex)}</span><span class="cursor"></span>`;
      charIndex++;
      setTimeout(type, 100);
    } else {
      // Finished typing, pause then move to next
      isPaused = true;
      charIndex = 0;
      textIndex = (textIndex + 1) % texts.length;
      setTimeout(type, 100);
    }
  }
  
  // Start typing animation
  setTimeout(type, 1000);
});
</script>

<?php include "includes/footer.php"; ?>