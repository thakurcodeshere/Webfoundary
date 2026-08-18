/**
 * Foundry OnePage Standalone Live Preview Engine
 * 
 * Simulates WordPress backend AJAX handling, lead database persistence (in localStorage),
 * email notification simulation, and full WP Admin lead status triage.
 */

(function() {
  'use strict';

  // Seed sample demo leads if localStorage is empty
  const STORAGE_KEY = 'foundry_demo_leads_db';
  
  function getStoredLeads() {
    try {
      const data = localStorage.getItem(STORAGE_KEY);
      if (data) return JSON.parse(data);
    } catch(e) {}
    
    // Default seed leads
    const initialSeed = [
      {
        id: 101,
        lead_type: 'callback',
        name: 'David Vance',
        phone: '+1 (555) 389-1120',
        email: 'david.vance@apexglobal.com',
        preferred_time: 'Morning (9:00 AM - 12:00 PM EST)',
        service_interest: 'Custom Technical Architecture',
        message: 'Looking to re-architect our legacy web application for sub-second performance and higher conversion rates.',
        status: 'new',
        ip_address: '192.168.1.42',
        created_at: new Date(Date.now() - 3600000 * 2).toISOString().replace('T', ' ').substring(0, 19)
      },
      {
        id: 100,
        lead_type: 'contact',
        name: 'Sarah Chen',
        email: 'sarah.chen@innovate.co',
        phone: '+1 (555) 890-4412',
        preferred_time: '',
        service_interest: 'Bespoke Web Development',
        message: 'We are launching a new enterprise SaaS product and need a clean, conversion-engineered WordPress foundation.',
        status: 'qualified',
        ip_address: '10.0.4.18',
        created_at: new Date(Date.now() - 3600000 * 24).toISOString().replace('T', ' ').substring(0, 19)
      }
    ];

    localStorage.setItem(STORAGE_KEY, JSON.stringify(initialSeed));
    return initialSeed;
  }

  function saveLeads(leads) {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(leads));
    renderAdminTable();
  }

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
            formType = body.get('form_type') || (action.includes('callback') ? 'callback' : 'contact');
          }

          const leads = getStoredLeads();
          const nextId = leads.length > 0 ? Math.max(...leads.map(l => l.id)) + 1 : 101;

          if (action === 'foundry_submit_contact' || formType === 'contact') {
            const newLead = {
              id: nextId,
              lead_type: 'contact',
              name: body.get('lead_name'),
              email: body.get('lead_email'),
              phone: '',
              preferred_time: '',
              service_interest: body.get('lead_service_interest') || 'General Inquiry',
              message: body.get('lead_message'),
              status: 'new',
              ip_address: '127.0.0.1 (Simulated)',
              created_at: new Date().toISOString().replace('T', ' ').substring(0, 19)
            };

            leads.unshift(newLead);
            saveLeads(leads);

            resolve({
              ok: true,
              status: 200,
              json: () => Promise.resolve({
                success: true,
                data: {
                  message: 'Thanks! Your inquiry has been received. Our team will get back to you shortly.',
                  lead_id: nextId
                }
              })
            });
          } else if (action === 'foundry_submit_callback' || formType === 'callback') {
            const newLead = {
              id: nextId,
              lead_type: 'callback',
              name: body.get('lead_name'),
              email: '',
              phone: body.get('lead_phone'),
              preferred_time: body.get('lead_preferred_time'),
              service_interest: 'Call Back Request',
              message: body.get('lead_note') || '',
              status: 'new',
              ip_address: '127.0.0.1 (Simulated)',
              created_at: new Date().toISOString().replace('T', ' ').substring(0, 19)
            };

            leads.unshift(newLead);
            saveLeads(leads);

            resolve({
              ok: true,
              status: 200,
              json: () => Promise.resolve({
                success: true,
                data: {
                  message: 'Callback scheduled! An engineer will connect with you during your requested time window.',
                  lead_id: nextId
                }
              })
            });
          } else if (action === 'foundry_update_lead_status') {
            const leadId = parseInt(body.get('id'), 10);
            const status = body.get('status');
            const target = leads.find(l => l.id === leadId);
            if (target) {
              target.status = status;
              saveLeads(leads);
            }
            resolve({
              ok: true,
              status: 200,
              json: () => Promise.resolve({ success: true, data: { message: 'Status updated.' } })
            });
          }
        }, 500);
      });
    }

    return originalFetch.apply(this, arguments);
  };

  /**
   * Toolbar View Switcher
   */
  const tabBtns = document.querySelectorAll('.preview-tab-btn');
  const frontView = document.getElementById('frontend-view');
  const adminView = document.getElementById('admin-simulation-view');
  const wrapper = document.querySelector('.preview-viewport-wrapper');
  const viewportBtns = document.querySelectorAll('.viewport-btn');

  tabBtns.forEach(function(btn) {
    btn.addEventListener('click', function() {
      tabBtns.forEach(b => b.classList.remove('is-active'));
      btn.classList.add('is-active');

      const tab = btn.getAttribute('data-tab');
      if (tab === 'frontend') {
        frontView.style.display = 'block';
        adminView.style.display = 'none';
      } else {
        frontView.style.display = 'none';
        adminView.style.display = 'block';
        renderAdminTable();
      }
    });
  });

  viewportBtns.forEach(function(btn) {
    btn.addEventListener('click', function() {
      viewportBtns.forEach(b => b.classList.remove('is-active'));
      btn.classList.add('is-active');

      const view = btn.getAttribute('data-view');
      wrapper.className = 'preview-viewport-wrapper';
      if (view === 'tablet') wrapper.classList.add('view-tablet');
      if (view === 'mobile') wrapper.classList.add('view-mobile');
    });
  });

  /**
   * Inline Toggle Button
   */
  const toggleInlineBtn = document.getElementById('toggle-inline-pipeline-btn');
  const inlineContent = document.getElementById('inline-pipeline-content');
  const toggleText = document.getElementById('toggle-pipeline-text');

  if (toggleInlineBtn && inlineContent && toggleText) {
    toggleInlineBtn.addEventListener('click', function() {
      if (inlineContent.style.display === 'none') {
        inlineContent.style.display = 'block';
        toggleText.textContent = 'Hide Live Pipeline View';
      } else {
        inlineContent.style.display = 'none';
        toggleText.textContent = 'Show Live Pipeline View';
      }
    });
  }

  /**
   * Render Admin Leads Table in Simulation Mode
   */
  function renderAdminTable() {
    const tbodies = [
      document.getElementById('admin-leads-tbody'),
      document.getElementById('admin-leads-tbody-tab')
    ].filter(Boolean);

    const leads = getStoredLeads();
    
    // Update metric cards
    const metricTotal = document.getElementById('metric-total');
    const metricNew = document.getElementById('metric-new');
    const metricCallback = document.getElementById('metric-callback');
    const metricContact = document.getElementById('metric-contact');

    if (metricTotal) metricTotal.textContent = leads.length;
    if (metricNew) metricNew.textContent = leads.filter(l => l.status === 'new').length;
    if (metricCallback) metricCallback.textContent = leads.filter(l => l.lead_type === 'callback').length;
    if (metricContact) metricContact.textContent = leads.filter(l => l.lead_type === 'contact').length;

    tbodies.forEach(function(tbody) {
      if (leads.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8" style="text-align:center; padding: 30px;">No leads recorded yet. Submit the form on the frontend to see leads appear here.</td></tr>';
        return;
      }

      const validStatuses = ['new', 'contacted', 'qualified', 'scheduled', 'completed', 'converted', 'archived'];

      let html = '';
      leads.forEach(function(lead) {
        const typeBadge = lead.lead_type === 'callback'
          ? '<span class="foundry-badge badge-callback">Callback</span>'
          : '<span class="foundry-badge badge-contact">Inquiry</span>';

        let optionsHtml = '';
        validStatuses.forEach(function(st) {
          const selected = lead.status === st ? 'selected' : '';
          optionsHtml += `<option value="${st}" ${selected}>${st.charAt(0).toUpperCase() + st.slice(1)}</option>`;
        });

        html += `
          <tr data-lead-id="${lead.id}">
            <td><strong>#${lead.id}</strong></td>
            <td>${typeBadge}</td>
            <td>
              <strong>${escapeHtml(lead.name)}</strong>
              ${lead.service_interest ? `<div class="lead-subtext">${escapeHtml(lead.service_interest)}</div>` : ''}
            </td>
            <td>
              ${lead.email ? `<div><a href="mailto:${escapeHtml(lead.email)}">${escapeHtml(lead.email)}</a></div>` : ''}
              ${lead.phone ? `<div><a href="tel:${escapeHtml(lead.phone)}">${escapeHtml(lead.phone)}</a></div>` : ''}
            </td>
            <td>
              ${lead.preferred_time ? `<div class="preferred-time-tag"><strong>Time:</strong> ${escapeHtml(lead.preferred_time)}</div>` : ''}
              ${lead.message ? `<div class="lead-message-preview">${escapeHtml(lead.message).substring(0, 45)}...</div>` : ''}
            </td>
            <td>
              <select class="lead-status-select" data-id="${lead.id}">
                ${optionsHtml}
              </select>
            </td>
            <td>
              <span>${lead.created_at.substring(0, 10)}</span>
              <div class="lead-time-sub">${lead.created_at.substring(11, 16)}</div>
            </td>
            <td style="text-align:center;">
              <button type="button" class="button button-small sim-view-lead-btn" data-id="${lead.id}">View</button>
            </td>
          </tr>
        `;
      });

      tbody.innerHTML = html;

      // Attach status change listener
      tbody.querySelectorAll('.lead-status-select').forEach(function(sel) {
        sel.addEventListener('change', function() {
          const id = parseInt(sel.getAttribute('data-id'), 10);
          const newStatus = sel.value;
          const currentLeads = getStoredLeads();
          const target = currentLeads.find(l => l.id === id);
          if (target) {
            target.status = newStatus;
            saveLeads(currentLeads);
          }
        });
      });

      // Attach view modal listener
      tbody.querySelectorAll('.sim-view-lead-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
          const id = parseInt(btn.getAttribute('data-id'), 10);
          const lead = getStoredLeads().find(l => l.id === id);
          if (!lead) return;

          const modal = document.getElementById('foundry-admin-lead-modal');
          const title = document.getElementById('modal-lead-title');
          const content = document.getElementById('modal-lead-content');

          title.textContent = `Lead #${lead.id} — ${lead.name}`;

          let detailHtml = `
            <table class="modal-detail-table">
              <tr><td>Pipeline Type:</td><td><strong>${lead.lead_type === 'callback' ? 'Call Back Request' : 'Direct Inquiry'}</strong></td></tr>
              <tr><td>Prospect Name:</td><td>${escapeHtml(lead.name)}</td></tr>
              ${lead.email ? `<tr><td>Email:</td><td><a href="mailto:${escapeHtml(lead.email)}">${escapeHtml(lead.email)}</a></td></tr>` : ''}
              ${lead.phone ? `<tr><td>Phone:</td><td><a href="tel:${escapeHtml(lead.phone)}">${escapeHtml(lead.phone)}</a></td></tr>` : ''}
              ${lead.preferred_time ? `<tr><td>Preferred Time:</td><td><strong style="color:#059669;">${escapeHtml(lead.preferred_time)}</strong></td></tr>` : ''}
              ${lead.service_interest ? `<tr><td>Service Interest:</td><td>${escapeHtml(lead.service_interest)}</td></tr>` : ''}
              <tr><td>Status:</td><td><span class="foundry-badge">${escapeHtml(lead.status.toUpperCase())}</span></td></tr>
              <tr><td>IP Address:</td><td><code>${escapeHtml(lead.ip_address)}</code></td></tr>
              <tr><td>Created At:</td><td>${escapeHtml(lead.created_at)}</td></tr>
            </table>
          `;

          if (lead.message) {
            detailHtml += `<h4 style="margin: 16px 0 6px 0; font-size: 13px; color: #0f172a;">Message / Topic Note:</h4>`;
            detailHtml += `<div class="modal-message-box">${escapeHtml(lead.message).replace(/\n/g, '<br>')}</div>`;
          }

          content.innerHTML = detailHtml;
          modal.style.display = 'flex';
        });
      });
    });
  }

  // Admin Export CSV in preview
  const exportBtns = [
    document.getElementById('sim-export-csv-btn'),
    document.getElementById('sim-export-csv-btn-tab')
  ].filter(Boolean);

  exportBtns.forEach(function(btn) {
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      const leads = getStoredLeads();
      let csvContent = "data:text/csv;charset=utf-8,ID,Type,Name,Email,Phone,Preferred Time,Service,Message,Status,Date\n";
      leads.forEach(function(l) {
        csvContent += `"${l.id}","${l.lead_type}","${l.name}","${l.email || ''}","${l.phone || ''}","${l.preferred_time || ''}","${l.service_interest || ''}","${(l.message || '').replace(/"/g, '""')}","${l.status}","${l.created_at}"\n`;
      });
      const encodedUri = encodeURI(csvContent);
      const link = document.createElement("a");
      link.setAttribute("href", encodedUri);
      link.setAttribute("download", `foundry_leads_${new Date().toISOString().slice(0,10)}.csv`);
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
    });
  });

  // Close admin modal
  document.addEventListener('click', function(e) {
    if (e.target.classList.contains('close-admin-modal') || e.target.id === 'foundry-admin-lead-modal') {
      document.getElementById('foundry-admin-lead-modal').style.display = 'none';
    }
  });

  function escapeHtml(text) {
    if (!text) return '';
    const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
    return text.toString().replace(/[&<>"']/g, function(m) { return map[m]; });
  }

  // Initial render
  renderAdminTable();

})();
