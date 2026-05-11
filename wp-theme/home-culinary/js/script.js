/* ===================================================
   HOME CULINARY & TECHNICAL SCHOOL — Script
   Scroll animations, navbar scroll effect, mobile menu
   =================================================== */

document.addEventListener('DOMContentLoaded', () => {

  /* ---------- Intersection Observer — Scroll Animations ---------- */
  const animatedEls = document.querySelectorAll('.fade-up, .fade-in');

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        observer.unobserve(entry.target);
      }
    });
  }, {
    threshold: 0.12,
    rootMargin: '0px 0px -40px 0px'
  });

  animatedEls.forEach(el => observer.observe(el));

  /* ---------- Navbar Scroll Effect ---------- */
  const header = document.querySelector('.site-header');

  const handleScroll = () => {
    if (window.scrollY > 80) {
      header.classList.add('scrolled');
    } else {
      header.classList.remove('scrolled');
    }
  };

  window.addEventListener('scroll', handleScroll, { passive: true });
  handleScroll(); // Run on load

  /* ---------- Mobile Menu ---------- */
  const menuToggle = document.querySelector('.menu-toggle');
  const mobileNav = document.querySelector('.mobile-nav');
  const mobileNavClose = document.querySelector('.mobile-nav-close');

  if (menuToggle && mobileNav) {
    const closeMobileNav = () => {
      mobileNav.classList.remove('open');
      menuToggle.classList.remove('open');
      document.body.style.overflow = '';
    };

    menuToggle.addEventListener('click', () => {
      if (mobileNav.classList.contains('open')) {
        closeMobileNav();
      } else {
        mobileNav.classList.add('open');
        menuToggle.classList.add('open');
        document.body.style.overflow = 'hidden';
      }
    });

    if (mobileNavClose) {
      mobileNavClose.addEventListener('click', closeMobileNav);
    }

    // Close when clicking a link
    mobileNav.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', closeMobileNav);
    });
  }

  /* ---------- Smooth Scroll for Anchor Links ---------- */
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', (e) => {
      const targetId = anchor.getAttribute('href');
      if (targetId === '#') return;
      const target = document.querySelector(targetId);
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  /* ---------- Hero Image Slideshow ---------- */
  const heroSlides = document.querySelectorAll('.hero-bg');
  if (heroSlides.length > 1) {
    let currentSlide = 0;
    let slideTimer;
    const heroSection = heroSlides[0].closest('.hero');

    // Create dot indicators
    const dotsContainer = document.createElement('div');
    dotsContainer.className = 'hero-dots';
    heroSlides.forEach((_, i) => {
      const dot = document.createElement('button');
      dot.className = 'hero-dot' + (i === 0 ? ' active' : '');
      dot.setAttribute('aria-label', 'Go to slide ' + (i + 1));
      dot.addEventListener('click', () => goToSlide(i));
      dotsContainer.appendChild(dot);
    });
    heroSection.appendChild(dotsContainer);

    // Create arrow buttons
    const arrowLeft = document.createElement('button');
    arrowLeft.className = 'hero-arrow hero-arrow--left';
    arrowLeft.setAttribute('aria-label', 'Previous slide');
    arrowLeft.innerHTML = '<svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"></polyline></svg>';
    arrowLeft.addEventListener('click', prevSlide);

    const arrowRight = document.createElement('button');
    arrowRight.className = 'hero-arrow hero-arrow--right';
    arrowRight.setAttribute('aria-label', 'Next slide');
    arrowRight.innerHTML = '<svg viewBox="0 0 24 24"><polyline points="9 6 15 12 9 18"></polyline></svg>';
    arrowRight.addEventListener('click', nextSlide);

    heroSection.appendChild(arrowLeft);
    heroSection.appendChild(arrowRight);

    // Set initial state — first slide active, rest off-screen right
    heroSlides[0].classList.add('active');
    heroSlides[0].style.transform = 'translateX(0)';
    heroSlides[0].style.opacity = '1';
    for (let i = 1; i < heroSlides.length; i++) {
      heroSlides[i].style.transform = 'translateX(100%)';
      heroSlides[i].style.opacity = '0';
    }

    function goToSlide(targetIndex) {
      if (targetIndex === currentSlide) return;

      const prev = heroSlides[currentSlide];
      const next = heroSlides[targetIndex];
      const dots = dotsContainer.querySelectorAll('.hero-dot');

      // Determine direction
      const goingForward = targetIndex > currentSlide ||
        (currentSlide === heroSlides.length - 1 && targetIndex === 0);

      // Disable transition, position the incoming slide off-screen
      next.style.transition = 'none';
      next.style.transform = goingForward ? 'translateX(100%)' : 'translateX(-100%)';
      next.style.opacity = '0';
      next.offsetHeight; // reflow

      // Re-enable transition
      next.style.transition = '';

      // Animate: current slides out, next slides in
      requestAnimationFrame(() => {
        prev.style.transform = goingForward ? 'translateX(-100%)' : 'translateX(100%)';
        prev.style.opacity = '0';
        prev.classList.remove('active');

        next.style.transform = 'translateX(0)';
        next.style.opacity = '1';
        next.classList.add('active');
      });

      // Update dots
      dots.forEach((d, i) => {
        d.classList.toggle('active', i === targetIndex);
      });

      currentSlide = targetIndex;

      // Reset auto-timer
      clearInterval(slideTimer);
      startTimer();
    }

    function nextSlide() {
      goToSlide((currentSlide + 1) % heroSlides.length);
    }

    function prevSlide() {
      goToSlide((currentSlide - 1 + heroSlides.length) % heroSlides.length);
    }

    function startTimer() {
      slideTimer = setInterval(nextSlide, 3500);
    }

    startTimer();

    // Touch / Swipe support
    let touchStartX = 0;
    let touchEndX = 0;

    heroSection.addEventListener('touchstart', (e) => {
      touchStartX = e.changedTouches[0].screenX;
    }, { passive: true });

    heroSection.addEventListener('touchend', (e) => {
      touchEndX = e.changedTouches[0].screenX;
      const diff = touchStartX - touchEndX;
      if (Math.abs(diff) > 50) { // 50px threshold
        if (diff > 0) {
          nextSlide(); // Swiped left → next
        } else {
          prevSlide(); // Swiped right → previous
        }
      }
    }, { passive: true });

    // Mouse drag / swipe support (desktop) — passive, no cursor change
    let mouseStartX = 0;
    let isDragging = false;

    heroSection.addEventListener('mousedown', (e) => {
      if (e.target.closest('button')) return;
      isDragging = true;
      mouseStartX = e.clientX;
    });

    heroSection.addEventListener('mouseup', (e) => {
      if (!isDragging) return;
      isDragging = false;
      const diff = mouseStartX - e.clientX;
      if (Math.abs(diff) > 50) {
        if (diff > 0) {
          nextSlide();
        } else {
          prevSlide();
        }
      }
    });

    heroSection.addEventListener('mouseleave', () => {
      isDragging = false;
    });

  } else if (heroSlides.length === 1) {
    heroSlides[0].classList.add('active');
    heroSlides[0].style.transform = 'translateX(0)';
    heroSlides[0].style.opacity = '1';
  }

  /* ---------- Magnetic Buttons ---------- */
  /* Buttons subtly follow the cursor for a playful magnetic feel */
  const magneticBtns = document.querySelectorAll('.btn-primary, .btn-outline, .btn-outline-white, .error-links-grid a');

  magneticBtns.forEach(btn => {
    btn.addEventListener('mousemove', (e) => {
      const rect = btn.getBoundingClientRect();
      const x = e.clientX - rect.left - rect.width / 2;
      const y = e.clientY - rect.top - rect.height / 2;

      btn.style.transform = `translate(${x * 0.15}px, ${y * 0.3}px) scale(1.02)`;
    });

    btn.addEventListener('mouseleave', () => {
      btn.style.transform = '';
    });
  });

  /* ---------- 3D Card Tilt Effect ---------- */
  /* Cards subtly rotate in 3D following the cursor position on hover */
  const tiltCards = document.querySelectorAll('.card, .rate-card, .step');
  
  tiltCards.forEach(card => {
    const link = card.closest('.card-link') || card;
    
    link.addEventListener('mousemove', (e) => {
      const rect = card.getBoundingClientRect();
      // Calculate cursor position as percentage (-0.5 to 0.5) from center
      const x = (e.clientX - rect.left) / rect.width - 0.5;
      const y = (e.clientY - rect.top) / rect.height - 0.5;
      
      // Apply subtle 3D rotation (max ~5 degrees)
      card.classList.add('tilt-active');
      card.style.transform = `
        perspective(800px) 
        rotateY(${x * 8}deg) 
        rotateX(${-y * 6}deg) 
        scale(1.03)
      `;
    });

    link.addEventListener('mouseleave', () => {
      card.classList.remove('tilt-active');
      card.style.transform = '';
    });
  });

  /* ---------- Sparkle Burst on Enroll Now ---------- */
  /* When clicking Enroll Now, emit small gold sparkle dots that fade out */
  const enrollBtns = document.querySelectorAll('.btn-primary');
  
  enrollBtns.forEach(btn => {
    btn.addEventListener('click', (e) => {
      // Create 6 sparkle particles
      for (let i = 0; i < 6; i++) {
        const sparkle = document.createElement('span');
        sparkle.textContent = '✨';
        sparkle.style.cssText = `
          position: fixed;
          left: ${e.clientX}px;
          top: ${e.clientY}px;
          font-size: ${10 + Math.random() * 10}px;
          pointer-events: none;
          z-index: 9999;
          opacity: 1;
          transition: all 0.6s ease-out;
        `;
        document.body.appendChild(sparkle);

        // Animate each sparkle in a random direction
        requestAnimationFrame(() => {
          sparkle.style.transform = `translate(${(Math.random() - 0.5) * 120}px, ${(Math.random() - 0.5) * 120 - 40}px) scale(0.3)`;
          sparkle.style.opacity = '0';
        });

        // Clean up after animation
        setTimeout(() => sparkle.remove(), 700);
      }
    });
  });

});

/* ===================================================
   MULTI-STEP ADMISSION FORM LOGIC
   =================================================== */

let currentStep = 1;
const totalSteps = 5;

/* ---------- Program Data Map ---------- */
const programNames = {
  'culinary-arts': 'Culinary Arts',
  'cookery-nc-ii': 'Cookery NC II',
  'bread-and-pastry-nc-ii': 'Bread & Pastry Production NC II',
  'food-and-beverage-nc-ii': 'Food & Beverage Services NC II',
  'housekeeping-nc-ii': 'Housekeeping NC II',
  'barista-nc-ii': 'Barista NC II',
  'special-class': 'Special Class',
  'italian-cuisine': 'Italian Cuisine',
  'japanese-cuisine': 'Japanese Cuisine',
  'international-cuisine': 'International Cuisine',
  'asian-cuisine': 'Asian Cuisine',
  'baking': 'Baking'
};

/* ---------- Step Navigation ---------- */
function showStep(step) {
  // Hide all steps
  document.querySelectorAll('.form-step').forEach(s => s.classList.remove('active'));
  document.querySelectorAll('.progress-step').forEach(s => {
    s.classList.remove('active', 'completed');
  });

  // Show target step
  const target = document.getElementById('step-' + step);
  if (target) target.classList.add('active');

  // Update progress bar
  const progressBar = document.getElementById('progress-bar');
  if (progressBar) {
    const pct = ((step - 1) / (totalSteps - 1)) * 100;
    progressBar.style.setProperty('--progress', pct + '%');
  }

  document.querySelectorAll('.progress-step').forEach(s => {
    const stepNum = parseInt(s.dataset.step);
    if (stepNum < step) s.classList.add('completed');
    if (stepNum === step) s.classList.add('active');
  });

  currentStep = step;
  window.scrollTo({ top: 300, behavior: 'smooth' });

  // If step 5 (review), populate the review
  if (step === 5) populateReview();

  // If step 4. populate tuition
  if (step === 4) populateTuition();
}

function nextStep() {
  if (!validateStep(currentStep)) return;
  if (currentStep < totalSteps) showStep(currentStep + 1);
}

function prevStep() {
  if (currentStep > 1) showStep(currentStep - 1);
}

function goToStep(step) {
  showStep(step);
}

/* ---------- Inline Error Helpers ---------- */
/* Shows/hides a .inline-error element by its ID — replaces disruptive browser alerts */
function showInlineError(id) {
  const el = document.getElementById(id);
  if (el) el.classList.add('visible');
}

function hideInlineError(id) {
  const el = document.getElementById(id);
  if (el) el.classList.remove('visible');
}

/* ---------- Validation ---------- */
function validateStep(step) {
  let valid = true;

  if (step === 1) {
    const requiredFields = ['first-name', 'last-name', 'email', 'phone', 'dob', 'sex', 'address'];
    requiredFields.forEach(id => {
      const el = document.getElementById(id);
      if (!el) return;
      if (!el.value.trim()) {
        el.classList.add('error');
        valid = false;
      } else {
        el.classList.remove('error');
      }
    });
    // Email format check
    const emailEl = document.getElementById('email');
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (emailEl && emailEl.value && !emailRegex.test(emailEl.value)) {
      emailEl.classList.add('error');
      valid = false;
    }

    // Phone format check (must be 11 digits)
    const phoneEl = document.getElementById('phone');
    if (phoneEl && phoneEl.value && phoneEl.value.replace(/\D/g, '').length !== 11) {
      phoneEl.classList.add('error');
      valid = false;
    }
  }

  if (step === 2) {
    const selected = document.querySelector('input[name="program"]:checked');
    if (!selected) {
      showInlineError('program-error');
      valid = false;
    } else {
      hideInlineError('program-error');
    }
  }

  // Step 3: no strict validation (checklist is optional confirmation)

  if (step === 4) {
    const terms = document.getElementById('terms-agree');
    if (terms && !terms.checked) {
      showInlineError('terms-error');
      valid = false;
    } else {
      hideInlineError('terms-error');
    }

    // Privacy consent validation (Risk #16 — RA 10173 Data Privacy Act)
    const privacy = document.getElementById('privacy-agree');
    if (privacy && !privacy.checked) {
      showInlineError('privacy-error');
      valid = false;
    } else {
      hideInlineError('privacy-error');
    }

    const paymentSelected = document.querySelector('.payment-method.selected');
    if (!paymentSelected) {
      showInlineError('payment-error');
      valid = false;
    } else {
      hideInlineError('payment-error');
      const method = paymentSelected.dataset.method;

      // NOTE: Card and e-wallet field validation removed.
      // Those form inputs no longer exist (PCI security fix).
      // When QR PH is implemented, add validation for the new payment flow here.
      // Validate OTC fields
      if (method === 'otc') {
        // Validate OTC date — check hidden input has a value
        // Also apply error class to the visible display input for UX
        const otcDateEl = document.getElementById('otc-date');
        const otcDisplay = document.getElementById('otc-date-display');
        if (otcDateEl && !otcDateEl.value.trim()) {
            if (otcDisplay) otcDisplay.classList.add('error');
            valid = false;
        } else {
            if (otcDisplay) otcDisplay.classList.remove('error');
        }
        
        const otcTimeEl = document.getElementById('otc-time');
        if (otcTimeEl && !otcTimeEl.value.trim()) { otcTimeEl.classList.add('error'); valid = false; }
        else if (otcTimeEl) { otcTimeEl.classList.remove('error'); }
      }
    }
  }

  return valid;
}

/* ---------- Program Selection ---------- */
document.addEventListener('DOMContentLoaded', () => {
  const programOptions = document.querySelectorAll('.program-option');
  programOptions.forEach(opt => {
    opt.addEventListener('click', () => {
      programOptions.forEach(o => o.classList.remove('selected'));
      opt.classList.add('selected');
      const radio = opt.querySelector('input[type="radio"]');
      if (radio) radio.checked = true;
      // Auto-clear the program selection error when user picks one
      hideInlineError('program-error');
    });
  });

  // Auto-clear terms error when the checkbox is checked
  const termsCheckbox = document.getElementById('terms-agree');
  if (termsCheckbox) {
    termsCheckbox.addEventListener('change', () => {
      if (termsCheckbox.checked) hideInlineError('terms-error');
    });
  }

  // Auto-clear privacy error when the checkbox is checked
  const privacyCheckbox = document.getElementById('privacy-agree');
  if (privacyCheckbox) {
    privacyCheckbox.addEventListener('change', () => {
      if (privacyCheckbox.checked) hideInlineError('privacy-error');
    });
  }

  // Form submit handler — AJAX submission to save enrollment + send emails
  const form = document.getElementById('admission-form');
  if (form) {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();

      // Reference the submit button for loading state
      const submitBtn = form.querySelector('button[type="submit"]');
      const originalBtnText = submitBtn ? submitBtn.textContent : '';

      // Show loading state on the button
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Submitting...';
      }

      // ── Collect all form field values ──
      // WHY: We gather data into a plain object because the form uses custom
      // radio buttons and checkboxes that don't map to standard FormData
      const getValue = (id) => {
        const el = document.getElementById(id);
        return el ? el.value.trim() : '';
      };

      // Get the selected program's display name (not just the slug)
      const selectedProgram = document.querySelector('input[name="program"]:checked');
      const programSlug = selectedProgram ? selectedProgram.value : '';
      const programLabel = selectedProgram
        ? selectedProgram.closest('.program-option').querySelector('.program-name').textContent.trim()
        : '';

      // Get the selected payment method
      const paymentEl = document.querySelector('.payment-method.selected');
      const paymentMethod = paymentEl ? paymentEl.dataset.method : 'otc';

      // Count confirmed requirements
      const checkedReqs = document.querySelectorAll('#requirements-checklist .checklist-item.checked').length;

      // Build the POST data
      // WHY URLSearchParams: fetch() with this content type works natively
      // with WordPress's admin-ajax.php without needing JSON parsing
      const postData = new URLSearchParams({
        action: 'hc_submit_enrollment',
        nonce: typeof hcEnroll !== 'undefined' ? hcEnroll.nonce : '',
        first_name: getValue('first-name'),
        last_name: getValue('last-name'),
        email: getValue('email'),
        phone: getValue('phone'),
        dob: getValue('dob'),
        sex: getValue('sex'),
        address: getValue('address'),
        guardian_name: getValue('guardian-name'),
        guardian_contact: getValue('guardian-contact'),
        program: programSlug,
        program_name: programLabel,
        payment_method: paymentMethod,
        requirements_confirmed: checkedReqs,
        privacy_consented: document.getElementById('privacy-agree')?.checked ? '1' : '0',
      });

      try {
        // Send AJAX request to the enrollment handler
        const ajaxUrl = typeof hcEnroll !== 'undefined' ? hcEnroll.ajaxUrl : '/wp-admin/admin-ajax.php';
        const response = await fetch(ajaxUrl, {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: postData.toString(),
        });

        const result = await response.json();

        if (result.success) {
          // NOTE: When QR PH is implemented, add checkout redirect logic here.
          // Example: if (result.data && result.data.checkout_url) { window.location.href = result.data.checkout_url; return; }

          // Show the success modal with countdown (for OTC/Offline)
          const modal = document.getElementById('success-modal');
          if (modal) {
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';

            let count = 10;
            const btn = modal.querySelector('.btn-primary');
            if (btn) {
              const originalText = btn.textContent;
              btn.textContent = `${originalText} (${count}s)`;
              const timer = setInterval(() => {
                count--;
                if (count > 0) {
                  btn.textContent = `${originalText} (${count}s)`;
                } else {
                  clearInterval(timer);
                  if (btn.href) window.location.href = btn.href;
                }
              }, 1000);
            }
          }
        } else {
          // Show error message if submission failed
          const errMsg = result.data && result.data.message
            ? result.data.message
            : 'Something went wrong. Please try again.';
          showInlineError('submit-error');
          const errEl = document.getElementById('submit-error');
          if (errEl) errEl.textContent = '⚠ ' + errMsg;
        }
      } catch (err) {
        // Network error handling
        showInlineError('submit-error');
        const errEl = document.getElementById('submit-error');
        if (errEl) errEl.textContent = '⚠ Network error. Please check your connection and try again.';
      } finally {
        // Reset button state
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = originalBtnText;
        }
      }
    });
  }

  // Progress bar step clicking
  document.querySelectorAll('.progress-step').forEach(step => {
    step.addEventListener('click', () => {
      const stepNum = parseInt(step.dataset.step);
      if (stepNum < currentStep) {
        showStep(stepNum);
      }
    });
  });
});

/* ---------- Requirements Checklist ---------- */
function toggleCheck(item) {
  item.classList.toggle('checked');
  const cb = item.querySelector('input[type="checkbox"]');
  if (cb) cb.checked = !cb.checked;
  updateCheckCount();
}

function updateCheckCount() {
  const checked = document.querySelectorAll('.checklist-item.checked').length;
  const counter = document.getElementById('check-count');
  if (counter) counter.textContent = checked;
}

/* ---------- Payment Method Selection ---------- */
function selectPayment(method) {
  // Guard: Don't allow selecting disabled payment methods (Coming Soon)
  const target = document.querySelector('.payment-method[data-method="' + method + '"]');
  if (target && target.classList.contains('disabled')) return;

  // Highlight selected method
  document.querySelectorAll('.payment-method').forEach(m => m.classList.remove('selected'));
  const selected = document.querySelector('.payment-method[data-method="' + method + '"]');
  if (selected) selected.classList.add('selected');

  // Show corresponding details
  document.querySelectorAll('.payment-details').forEach(d => d.classList.remove('active'));
  const details = document.getElementById('payment-' + method);
  if (details) details.classList.add('active');

  // Auto-clear the "select a payment method" error when user picks one
  hideInlineError('payment-error');
}

/* ---------- Tuition Breakdown ---------- */
function populateTuition() {
  const selected = document.querySelector('input[name="program"]:checked');
  if (!selected) return;

  const option = selected.closest('.program-option');
  const tuition = parseInt(option.dataset.tuition) || 0;
  const programValue = selected.value;
  const name = programNames[programValue] || programValue;

  const nameEl = document.getElementById('selected-program-name');
  const totalEl = document.getElementById('tuition-total');
  const sixtyEl = document.getElementById('tuition-60');
  const fortyEl = document.getElementById('tuition-40');

  if (nameEl) nameEl.textContent = name;
  if (totalEl) totalEl.textContent = '₱' + tuition.toLocaleString();
  if (sixtyEl) sixtyEl.textContent = '₱' + Math.round(tuition * 0.6).toLocaleString();
  if (fortyEl) fortyEl.textContent = '₱' + Math.round(tuition * 0.4).toLocaleString();
}

/* ---------- Review Population ---------- */
function populateReview() {
  // Personal Info
  const personal = document.getElementById('review-personal');
  if (personal) {
    const firstName = document.getElementById('first-name')?.value || '';
    const lastName = document.getElementById('last-name')?.value || '';
    const email = document.getElementById('email')?.value || '';
    const phone = document.getElementById('phone')?.value || '';
    const dob = document.getElementById('dob')?.value || '';
    const sex = document.getElementById('sex')?.value || '';
    const address = document.getElementById('address')?.value || '';
    const guardian = document.getElementById('guardian-name')?.value || '';

    let html = `
      <div class="review-row"><span class="review-label">Name</span><span class="review-value">${firstName} ${lastName}</span></div>
      <div class="review-row"><span class="review-label">Email</span><span class="review-value">${email}</span></div>
      <div class="review-row"><span class="review-label">Phone</span><span class="review-value">${phone}</span></div>
      <div class="review-row"><span class="review-label">Date of Birth</span><span class="review-value">${dob}</span></div>
      <div class="review-row"><span class="review-label">Sex</span><span class="review-value">${sex.charAt(0).toUpperCase() + sex.slice(1)}</span></div>
      <div class="review-row"><span class="review-label">Address</span><span class="review-value">${address}</span></div>
    `;
    if (guardian) {
      const guardianContact = document.getElementById('guardian-contact')?.value || '';
      html += `<div class="review-row"><span class="review-label">Guardian</span><span class="review-value">${guardian} (${guardianContact})</span></div>`;
    }
    personal.innerHTML = html;
  }

  // Program
  const programReview = document.getElementById('review-program');
  const selected = document.querySelector('input[name="program"]:checked');
  if (programReview && selected) {
    const option = selected.closest('.program-option');
    const name = programNames[selected.value] || selected.value;
    const tuition = parseInt(option.dataset.tuition) || 0;
    const schedule = option.dataset.schedule || '';
    const duration = option.dataset.duration || '';

    programReview.innerHTML = `
      <div class="review-row"><span class="review-label">Program</span><span class="review-value">${name}</span></div>
      <div class="review-row"><span class="review-label">Tuition Fee</span><span class="review-value">₱${tuition.toLocaleString()}</span></div>
      <div class="review-row"><span class="review-label">Schedule</span><span class="review-value">${schedule}</span></div>
      <div class="review-row"><span class="review-label">Duration</span><span class="review-value">${duration}</span></div>
    `;
  }

  // Requirements
  const reqReview = document.getElementById('review-requirements');
  if (reqReview) {
    const total = document.querySelectorAll('.checklist-item').length;
    const checked = document.querySelectorAll('.checklist-item.checked').length;
    reqReview.innerHTML = `
      <div class="review-row"><span class="review-label">Documents Confirmed</span><span class="review-value">${checked} of ${total}</span></div>
      <div class="review-row"><span class="review-label">Status</span><span class="review-value" style="color: ${checked === total ? 'var(--teal)' : 'var(--gold)'}">${checked === total ? 'All confirmed ✓' : 'Incomplete — bring remaining on enrollment day'}</span></div>
    `;
  }

  // Payment
  const payReview = document.getElementById('review-payment');
  if (payReview && selected) {
    const option = selected.closest('.program-option');
    const tuition = parseInt(option.dataset.tuition) || 0;
    const paymentMethod = document.querySelector('.payment-method.selected');
    const methodName = paymentMethod ? paymentMethod.querySelector('.method-name').textContent : 'Not selected';
    const methodKey = paymentMethod ? paymentMethod.dataset.method : '';

    let paymentDetail = '';
    // NOTE: Card and e-wallet review sections removed (those inputs no longer exist).
    // When QR PH is implemented, add the new payment review display here.
    if (methodKey === 'otc') {
      const date = document.getElementById('otc-date')?.value || '';
      const time = document.getElementById('otc-time')?.value || '';
      paymentDetail = `<div class="review-row"><span class="review-label">Visit</span><span class="review-value">${date} (${time})</span></div>`;
    }

    payReview.innerHTML = `
      <div class="review-row"><span class="review-label">Total Tuition</span><span class="review-value">₱${tuition.toLocaleString()}</span></div>
      <div class="review-row"><span class="review-label">Due on Enrollment (60%)</span><span class="review-value">₱${Math.round(tuition * 0.6).toLocaleString()}</span></div>
      <div class="review-row"><span class="review-label">Remaining (40%)</span><span class="review-value">₱${Math.round(tuition * 0.4).toLocaleString()}</span></div>
      <div class="review-row"><span class="review-label">Payment Method</span><span class="review-value">${methodName}</span></div>
      ${paymentDetail}
    `;
  }
}

/* NOTE: formatCardNumber() and formatExpiry() functions removed.
   Card form inputs no longer exist (PCI security fix).
   When QR PH is implemented, add any new payment-related formatters here. */

/* ---------- Form Input Constraints ---------- */
document.addEventListener('DOMContentLoaded', () => {
    // Phone number formatting: 09XX XXX XXXX
    const phoneInput = document.getElementById('phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function(e) {
            let v = this.value.replace(/\D/g, ''); // Strip non-digits
            if (v.length > 11) v = v.substring(0, 11);
            
            let formatted = '';
            for (let i = 0; i < v.length; i++) {
                if (i === 4 || i === 7) formatted += ' ';
                formatted += v[i];
            }
            this.value = formatted;
        });
    }

    // DOB max date (No future dates)
    const dobInput = document.getElementById('dob');
    if (dobInput) {
        const today = new Date();
        const yyyy = today.getFullYear();
        const mm = String(today.getMonth() + 1).padStart(2, '0');
        const dd = String(today.getDate()).padStart(2, '0');
        dobInput.setAttribute('max', `${yyyy}-${mm}-${dd}`);
    }

    // OTC Custom Date Picker — renders a calendar that greys out weekends
    // WHY custom: Native <input type="date"> has no way to disable Sat/Sun visually.
    const otcDatepicker = document.getElementById('otc-datepicker');
    if (otcDatepicker) {
        const displayInput = document.getElementById('otc-date-display');
        const hiddenInput = document.getElementById('otc-date');
        const dropdown = document.getElementById('otc-dp-dropdown');
        const daysContainer = document.getElementById('otc-dp-days');
        const monthYearLabel = otcDatepicker.querySelector('.dp-month-year');
        const prevBtn = otcDatepicker.querySelector('.dp-prev');
        const nextBtn = otcDatepicker.querySelector('.dp-next');

        // Track which month we're viewing and what's selected
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        let viewYear = today.getFullYear();
        let viewMonth = today.getMonth();
        let selectedDate = null;

        const monthNames = [
            'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
        ];

        // Render the calendar grid for the current viewMonth/viewYear
        function renderCalendar() {
            monthYearLabel.textContent = `${monthNames[viewMonth]} ${viewYear}`;
            daysContainer.innerHTML = '';

            // First day of the month (0=Sun, 1=Mon, ... 6=Sat)
            const firstDay = new Date(viewYear, viewMonth, 1).getDay();
            // Convert to Mon=0 ... Sun=6 for our grid
            const startOffset = (firstDay === 0) ? 6 : firstDay - 1;
            const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();

            // Empty cells for offset (days before the 1st)
            for (let i = 0; i < startOffset; i++) {
                const empty = document.createElement('button');
                empty.type = 'button';
                empty.className = 'dp-day dp-empty';
                empty.disabled = true;
                daysContainer.appendChild(empty);
            }

            // Render each day of the month
            for (let d = 1; d <= daysInMonth; d++) {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'dp-day';
                btn.textContent = d;

                const dateObj = new Date(viewYear, viewMonth, d);
                const dayOfWeek = dateObj.getDay(); // 0=Sun, 6=Sat

                // Mark today
                if (dateObj.getTime() === today.getTime()) {
                    btn.classList.add('dp-today');
                }

                // Mark selected
                if (selectedDate && dateObj.getTime() === selectedDate.getTime()) {
                    btn.classList.add('dp-selected');
                }

                // Grey out weekends (Saturday=6, Sunday=0)
                if (dayOfWeek === 0 || dayOfWeek === 6) {
                    btn.classList.add('dp-weekend');
                    btn.disabled = true;
                }
                // Grey out past dates
                else if (dateObj < today) {
                    btn.classList.add('dp-disabled');
                    btn.disabled = true;
                }
                // Clickable weekday in the future/today
                else {
                    btn.addEventListener('click', () => {
                        selectedDate = dateObj;
                        // Format as YYYY-MM-DD for the hidden input (form submission)
                        const y = dateObj.getFullYear();
                        const m = String(dateObj.getMonth() + 1).padStart(2, '0');
                        const day = String(dateObj.getDate()).padStart(2, '0');
                        hiddenInput.value = `${y}-${m}-${day}`;

                        // Format as "May 12, 2026" for the display input
                        displayInput.value = dateObj.toLocaleDateString('en-US', {
                            month: 'long', day: 'numeric', year: 'numeric'
                        });

                        // Remove error state and close the dropdown
                        displayInput.classList.remove('error');
                        hiddenInput.classList.remove('error');
                        dropdown.classList.remove('open');
                        renderCalendar(); // Re-render to update selected highlight
                    });
                }

                daysContainer.appendChild(btn);
            }
        }

        // Toggle dropdown when clicking the display input
        displayInput.addEventListener('click', () => {
            dropdown.classList.toggle('open');
            if (dropdown.classList.contains('open')) {
                renderCalendar();
            }
        });

        // Month navigation
        prevBtn.addEventListener('click', () => {
            viewMonth--;
            if (viewMonth < 0) { viewMonth = 11; viewYear--; }
            renderCalendar();
        });

        nextBtn.addEventListener('click', () => {
            viewMonth++;
            if (viewMonth > 11) { viewMonth = 0; viewYear++; }
            renderCalendar();
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            if (!otcDatepicker.contains(e.target)) {
                dropdown.classList.remove('open');
            }
        });

        // Initial render
        renderCalendar();
    }
});
