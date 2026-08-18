/**
 * Foundry OnePage Standalone Live Preview Engine
 * 
 * Simulates WordPress backend AJAX handling for forms and handles viewport switching.
 */

(function() {
  'use strict';

  // Intercept window.fetch to simulate WordPress admin-ajax.php
  const originalFetch = window.fetch;
  window.fetch = function(url, options) {
    if (typeof url === 'string' && (url.includes('admin-ajax.php') || url === '/wp-admin/admin-ajax.php')) {
      return new Promise(function(resolve) {
        setTimeout(function() {
          const body = options.body;
          let action = '';
          let formType = 'contact';

          if (body instanceof FormData) {
            action = body.get('action');
            formType = body.get('form_type') || (action && action.includes('callback') ? 'callback' : 'contact');
          }

          if (action === 'foundry_submit_contact' || formType === 'contact') {
            resolve({
              ok: true,
              status: 200,
              json: () => Promise.resolve({
                success: true,
                data: {
                  message: 'Thanks! Your inquiry has been received. Our team will get back to you shortly.',
                  lead_id: Date.now()
                }
              })
            });
          } else if (action === 'foundry_submit_callback' || formType === 'callback') {
            resolve({
              ok: true,
              status: 200,
              json: () => Promise.resolve({
                success: true,
                data: {
                  message: 'Callback scheduled! An engineer will connect with you during your requested time window.',
                  lead_id: Date.now()
                }
              })
            });
          }
        }, 500);
      });
    }

    return originalFetch.apply(this, arguments);
  };

  /**
   * Toolbar Viewport Switcher
   */
  const wrapper = document.querySelector('.preview-viewport-wrapper');
  const viewportBtns = document.querySelectorAll('.viewport-btn');

  viewportBtns.forEach(function(btn) {
    btn.addEventListener('click', function() {
      viewportBtns.forEach(b => b.classList.remove('is-active'));
      btn.classList.add('is-active');

      const view = btn.getAttribute('data-view');
      if (wrapper) {
        wrapper.className = 'preview-viewport-wrapper';
        if (view === 'tablet') wrapper.classList.add('view-tablet');
        if (view === 'mobile') wrapper.classList.add('view-mobile');
      }
    });
  });

})();
