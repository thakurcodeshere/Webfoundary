/**
 * Foundry OnePage Client-Side Interaction & Lead Pipeline Engine
 * 
 * Features:
 * - Smooth scroll with sticky offset
 * - IntersectionObserver Scroll Spy
 * - Mobile Navigation Drawer
 * - Accessible Modal Dialog with Focus Trap
 * - AJAX Lead Submissions with Real-Time Validation
 * - Toast Notification System
 * - Analytics Event Dispatcher
 *
 * @package Foundry_OnePage
 * @version 1.0.0
 */

(function() {
  'use strict';

  // Config & Localization
  const config = window.foundryData || {
    ajaxUrl: '/wp-admin/admin-ajax.php',
    nonce: '',
    i18n: {
      submitting: 'Sending...',
      submitSuccess: 'Thanks! Your request has been received. We will get back to you shortly.',
      submitError: 'Something went wrong. Please check your inputs and try again.',
      rateLimitError: 'Please wait a moment before submitting another request.',
      requiredField: 'This field is required.',
      invalidEmail: 'Please provide a valid email address.',
      invalidPhone: 'Please provide a valid phone number.'
    }
  };

  /**
   * DOM Elements
   */
  const header = document.getElementById('site-header');
  const mobileToggle = document.getElementById('mobile-menu-toggle');
  const mobileDrawer = document.getElementById('mobile-nav');
  const navLinks = document.querySelectorAll('.nav-link, .mobile-nav-link');
  const sections = document.querySelectorAll('section[id]');
  const toastEl = document.getElementById('foundry-toast');
  const backToTopBtn = document.getElementById('back-to-top');

  let activeModal = null;
  let lastActiveElement = null;

  /**
   * 1. Header Scroll Shrink & Back to Top Toggle
   */
  function handleScroll() {
    const scrollY = window.pageYOffset || document.documentElement.scrollTop;

    if (header) {
      if (scrollY > 30) {
        header.classList.add('is-scrolled');
      } else {
        header.classList.remove('is-scrolled');
      }
    }

    if (backToTopBtn) {
      if (scrollY > 400) {
        backToTopBtn.classList.add('is-visible');
      } else {
        backToTopBtn.classList.remove('is-visible');
      }
    }
  }

  window.addEventListener('scroll', handleScroll, { passive: true });
  handleScroll();

  /**
   * 2. Smooth Scrolling for Anchor Links
   */
  document.addEventListener('click', function(e) {
    const link = e.target.closest('a[href^="#"]');
    if (!link) return;

    const targetId = link.getAttribute('href');
    if (targetId === '#' || targetId === '') return;

    const targetSection = document.querySelector(targetId);
    if (targetSection) {
      e.preventDefault();

      // Close mobile drawer if open
      closeMobileMenu();

      const headerOffset = (header ? header.offsetHeight : 80) + 10;
      const targetPosition = targetSection.getBoundingClientRect().top + window.pageYOffset - headerOffset;

      window.scrollTo({
        top: targetPosition,
        behavior: 'smooth'
      });

      // Update URL hash without jumping
      if (history.pushState) {
        history.pushState(null, null, targetId);
      }
    }
  });

  if (backToTopBtn) {
    backToTopBtn.addEventListener('click', function() {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  /**
   * 3. IntersectionObserver Navigation Scroll Spy
   */
  if ('IntersectionObserver' in window && sections.length > 0) {
    const observerOptions = {
      root: null,
      rootMargin: '-20% 0px -60% 0px',
      threshold: 0
    };

    const sectionObserver = new IntersectionObserver(function(entries) {
      entries.forEach(function(entry) {
        if (entry.isIntersecting) {
          const id = entry.target.getAttribute('id');
          navLinks.forEach(function(link) {
            if (link.getAttribute('href') === '#' + id || link.getAttribute('data-nav') === id) {
              link.classList.add('is-active');
            } else {
              link.classList.remove('is-active');
            }
          });
        }
      });
    }, observerOptions);

    sections.forEach(function(section) {
      sectionObserver.observe(section);
    });
  }

  /**
   * 4. Mobile Drawer Navigation
   */
  function toggleMobileMenu() {
    const isOpen = mobileToggle.getAttribute('aria-expanded') === 'true';
    if (isOpen) {
      closeMobileMenu();
    } else {
      openMobileMenu();
    }
  }

  function openMobileMenu() {
    if (!mobileToggle || !mobileDrawer) return;
    mobileToggle.setAttribute('aria-expanded', 'true');
    mobileDrawer.setAttribute('aria-hidden', 'false');
    mobileDrawer.style.display = 'block';
  }

  function closeMobileMenu() {
    if (!mobileToggle || !mobileDrawer) return;
    mobileToggle.setAttribute('aria-expanded', 'false');
    mobileDrawer.setAttribute('aria-hidden', 'true');
    mobileDrawer.style.display = 'none';
  }

  if (mobileToggle) {
    mobileToggle.addEventListener('click', toggleMobileMenu);
  }

  /**
   * 5. Modal Dialog Management (Focus Trap & Accessible ESC)
   */
  function openModal(modalSelector, triggerBtn) {
    const modal = document.querySelector(modalSelector);
    if (!modal) return;

    lastActiveElement = triggerBtn || document.activeElement;
    activeModal = modal;

    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';

    // If trigger had a service name attached, pre-fill topic
    if (triggerBtn && triggerBtn.hasAttribute('data-service-name')) {
      const topicInput = modal.querySelector('#callback-note');
      if (topicInput) {
        topicInput.value = 'Inquiry: ' + triggerBtn.getAttribute('data-service-name');
      }
    }

    // Set focus to first input or close button
    const firstInput = modal.querySelector('input:not([type="hidden"]), select, textarea, button');
    if (firstInput) {
      setTimeout(function() { firstInput.focus(); }, 100);
    }
  }

  function closeModal() {
    if (!activeModal) return;

    activeModal.classList.remove('is-open');
    activeModal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';

    // Clear feedback messages inside modal
    const statusBox = activeModal.querySelector('.form-status-box');
    if (statusBox) {
      statusBox.style.display = 'none';
      statusBox.innerHTML = '';
      statusBox.className = 'form-status-box';
    }

    if (lastActiveElement && typeof lastActiveElement.focus === 'function') {
      lastActiveElement.focus();
    }

    activeModal = null;
  }

  // Delegated Modal Triggers
  document.addEventListener('click', function(e) {
    const trigger = e.target.closest('[data-modal-target]');
    if (trigger) {
      e.preventDefault();
      closeMobileMenu();
      const target = trigger.getAttribute('data-modal-target');
      openModal(target, trigger);
    }

    const closeBtn = e.target.closest('[data-modal-close]');
    if (closeBtn) {
      e.preventDefault();
      closeModal();
    }
  });

  // ESC key listener for modal
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' || e.keyCode === 27) {
      if (activeModal) {
        closeModal();
      }
      closeMobileMenu();
    }

    // Focus trap inside active modal
    if (activeModal && (e.key === 'Tab' || e.keyCode === 9)) {
      const focusable = activeModal.querySelectorAll('a[href], button:not([disabled]), textarea:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), [tabindex="0"]');
      if (focusable.length === 0) return;

      const firstFocusable = focusable[0];
      const lastFocusable = focusable[focusable.length - 1];

      if (e.shiftKey) {
        if (document.activeElement === firstFocusable) {
          e.preventDefault();
          lastFocusable.focus();
        }
      } else {
        if (document.activeElement === lastFocusable) {
          e.preventDefault();
          firstFocusable.focus();
        }
      }
    }
  });

  /**
   * 6. Toast Notification Helper
   */
  let toastTimeout = null;
  function showToast(message, type) {
    if (!toastEl) return;

    if (toastTimeout) clearTimeout(toastTimeout);

    const iconSvg = (type === 'error') 
      ? '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--color-status-error)" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>'
      : '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--color-status-success)" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>';

    toastEl.innerHTML = iconSvg + '<span>' + message + '</span>';
    toastEl.classList.add('is-visible');

    toastTimeout = setTimeout(function() {
      toastEl.classList.remove('is-visible');
    }, 5000);
  }

  /**
   * 7. Lead Form Validation & AJAX Processing Pipeline
   */
  const leadForms = document.querySelectorAll('.foundry-lead-form');

  leadForms.forEach(function(form) {
    const formType = form.getAttribute('data-form-type'); // 'contact' or 'callback'
    const statusBox = form.querySelector('.form-status-box');
    const submitBtn = form.querySelector('.btn-submit');

    // Real-time error clearing on field input
    form.querySelectorAll('.form-control').forEach(function(input) {
      input.addEventListener('input', function() {
        input.setAttribute('aria-invalid', 'false');
        const group = input.closest('.form-group');
        if (group) {
          group.classList.remove('has-error');
          const errMsg = group.querySelector('.field-error-msg');
          if (errMsg) errMsg.textContent = '';
        }
      });
    });

    form.addEventListener('submit', function(e) {
      e.preventDefault();

      // Clear previous states
      clearFormErrors(form);
      if (statusBox) {
        statusBox.style.display = 'none';
        statusBox.className = 'form-status-box';
        statusBox.innerHTML = '';
      }

      // Client-Side Validation
      const isValid = validateForm(form, formType);
      if (!isValid) {
        if (statusBox) {
          statusBox.textContent = config.i18n.submitError;
          statusBox.classList.add('status-error');
          statusBox.style.display = 'block';
        }
        return;
      }

      // Prepare Submission
      if (submitBtn) submitBtn.classList.add('is-loading');

      const formData = new FormData(form);
      formData.append('action', formType === 'callback' ? 'foundry_submit_callback' : 'foundry_submit_contact');

      // Track analytics start/submit event
      if (window.FoundryAnalytics) {
        window.FoundryAnalytics.track(formType + '_form_submit', { form: formType });
      }

      // Dispatch AJAX Fetch Request
      fetch(config.ajaxUrl, {
        method: 'POST',
        body: formData,
        headers: {
          'X-Requested-With': 'XMLHttpRequest'
        }
      })
      .then(function(response) {
        return response.json();
      })
      .then(function(result) {
        if (submitBtn) submitBtn.classList.remove('is-loading');

        if (result && result.success) {
          // Success State
          const successMsg = (result.data && result.data.message) ? result.data.message : config.i18n.submitSuccess;
          
          if (statusBox) {
            statusBox.textContent = successMsg;
            statusBox.classList.add('status-success');
            statusBox.style.display = 'block';
          }

          showToast(successMsg, 'success');
          form.reset();

          if (window.FoundryAnalytics) {
            window.FoundryAnalytics.track(formType + '_form_success', {
              lead_id: result.data ? result.data.lead_id : null
            });
          }

          // If inside modal, auto close after 2.5s
          if (form.classList.contains('modal-form')) {
            setTimeout(function() {
              closeModal();
            }, 2500);
          }
        } else {
          // Server Failure Response
          const errMsg = (result.data && result.data.message) ? result.data.message : config.i18n.submitError;

          if (statusBox) {
            statusBox.textContent = errMsg;
            statusBox.classList.add('status-error');
            statusBox.style.display = 'block';
          }

          showToast(errMsg, 'error');

          if (window.FoundryAnalytics) {
            window.FoundryAnalytics.track(formType + '_form_error', { message: errMsg });
          }

          if (result.data && result.data.errors) {
            for (const fieldKey in result.data.errors) {
              highlightFieldError(form, fieldKey, result.data.errors[fieldKey]);
            }
          }
        }
      })
      .catch(function() {
        if (submitBtn) submitBtn.classList.remove('is-loading');

        const netErr = config.i18n.networkError;
        if (statusBox) {
          statusBox.textContent = netErr;
          statusBox.classList.add('status-error');
          statusBox.style.display = 'block';
        }

        showToast(netErr, 'error');
      });
    });
  });

  /**
   * Helper: Client-Side Form Validation
   */
  function validateForm(form, type) {
    let valid = true;

    if (type === 'contact') {
      const nameInput = form.querySelector('#contact-name');
      const emailInput = form.querySelector('#contact-email');
      const messageInput = form.querySelector('#contact-message');

      if (nameInput && nameInput.value.trim().length < 2) {
        highlightFieldError(form, 'lead_name', config.i18n.requiredField);
        valid = false;
      }

      if (emailInput) {
        const emailVal = emailInput.value.trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailVal || !emailRegex.test(emailVal)) {
          highlightFieldError(form, 'lead_email', config.i18n.invalidEmail);
          valid = false;
        }
      }

      if (messageInput && messageInput.value.trim().length < 10) {
        highlightFieldError(form, 'lead_message', 'Please write at least 10 characters.');
        valid = false;
      }
    } else if (type === 'callback') {
      const nameInput = form.querySelector('#callback-name');
      const phoneInput = form.querySelector('#callback-phone');
      const timeSelect = form.querySelector('#callback-time');

      if (nameInput && nameInput.value.trim().length < 2) {
        highlightFieldError(form, 'lead_name', config.i18n.requiredField);
        valid = false;
      }

      if (phoneInput) {
        const phoneVal = phoneInput.value.replace(/[^0-9]/g, '');
        if (phoneVal.length < 7) {
          highlightFieldError(form, 'lead_phone', config.i18n.invalidPhone);
          valid = false;
        }
      }

      if (timeSelect && !timeSelect.value) {
        highlightFieldError(form, 'lead_preferred_time', config.i18n.requiredField);
        valid = false;
      }
    }

    return valid;
  }

  function highlightFieldError(form, fieldName, message) {
    const input = form.querySelector('[name="' + fieldName + '"]');
    if (input) {
      input.setAttribute('aria-invalid', 'true');
      const group = input.closest('.form-group');
      if (group) {
        group.classList.add('has-error');
        const errEl = group.querySelector('.field-error-msg');
        if (errEl) errEl.textContent = message;
      }
    }
  }

  function clearFormErrors(form) {
    form.querySelectorAll('.form-group').forEach(function(grp) {
      grp.classList.remove('has-error');
      const errEl = grp.querySelector('.field-error-msg');
      if (errEl) errEl.textContent = '';
      const input = grp.querySelector('.form-control');
      if (input) input.setAttribute('aria-invalid', 'false');
    });
  }

  /**
   * 8. Analytics Click Event Tracking Bridge
   */
  document.addEventListener('click', function(e) {
    const trackedEl = e.target.closest('[data-track-event]');
    if (trackedEl && window.FoundryAnalytics) {
      const eventName = trackedEl.getAttribute('data-track-event');
      const label = trackedEl.getAttribute('data-track-label') || '';
      window.FoundryAnalytics.track(eventName, { label: label });
    }
  });

})();
