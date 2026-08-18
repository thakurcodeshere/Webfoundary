/**
 * Subsystem: Admin Lead Pipeline JavaScript
 *
 * Handles live status updating and detail modal viewing in WP Admin
 *
 * @package Foundry_OnePage
 * @version 1.0.0
 */

jQuery(document).ready(function($) {
  'use strict';

  var adminData = window.foundryAdmin || {};

  // 1. Live Lead Status Change
  $('.lead-status-select').on('change', function() {
    var $select = $(this);
    var leadId = $select.data('id');
    var newStatus = $select.val();

    $select.prop('disabled', true);

    $.ajax({
      url: adminData.ajaxUrl,
      type: 'POST',
      data: {
        action: 'foundry_update_lead_status',
        id: leadId,
        status: newStatus,
        nonce: adminData.nonce
      },
      success: function(res) {
        $select.prop('disabled', false);
        if (res && res.success) {
          $select.css('background-color', '#ecfdf5');
          setTimeout(function() {
            $select.css('background-color', '');
          }, 1200);
        } else {
          alert('Failed to update status: ' + (res.data ? res.data.message : 'Unknown error'));
        }
      },
      error: function() {
        $select.prop('disabled', false);
        alert('Network error occurred while updating status.');
      }
    });
  });

  // 2. View Lead Details Modal
  $('.view-lead-btn').on('click', function() {
    var rawLead = $(this).attr('data-lead');
    if (!rawLead) return;

    try {
      var lead = JSON.parse(rawLead);
      var $modal = $('#foundry-admin-lead-modal');
      var $content = $('#modal-lead-content');
      var $title = $('#modal-lead-title');

      $title.text('Lead #' + lead.id + ' — ' + lead.name);

      var html = '<table class="modal-detail-table">';
      html += '<tr><td>Pipeline Type:</td><td><strong>' + (lead.lead_type === 'callback' ? 'Call Back Request' : 'Direct Contact Form') + '</strong></td></tr>';
      html += '<tr><td>Prospect Name:</td><td>' + escapeHtml(lead.name) + '</td></tr>';
      if (lead.email) html += '<tr><td>Email:</td><td><a href="mailto:' + escapeHtml(lead.email) + '">' + escapeHtml(lead.email) + '</a></td></tr>';
      if (lead.phone) html += '<tr><td>Phone:</td><td><a href="tel:' + escapeHtml(lead.phone) + '">' + escapeHtml(lead.phone) + '</a></td></tr>';
      if (lead.preferred_time) html += '<tr><td>Preferred Time:</td><td><strong style="color:#059669;">' + escapeHtml(lead.preferred_time) + '</strong></td></tr>';
      if (lead.service_interest) html += '<tr><td>Service Interest:</td><td>' + escapeHtml(lead.service_interest) + '</td></tr>';
      html += '<tr><td>Pipeline Status:</td><td><span class="foundry-badge">' + escapeHtml(lead.status.toUpperCase()) + '</span></td></tr>';
      html += '<tr><td>IP Address:</td><td><code>' + escapeHtml(lead.ip_address || 'N/A') + '</code></td></tr>';
      html += '<tr><td>Submitted At:</td><td>' + escapeHtml(lead.created_at) + '</td></tr>';
      html += '</table>';

      if (lead.message) {
        html += '<h4 style="margin: 16px 0 6px 0; font-size: 13px; color: #0f172a;">Message / Topic Note:</h4>';
        html += '<div class="modal-message-box">' + escapeHtml(lead.message).replace(/\n/g, '<br>') + '</div>';
      }

      $content.html(html);
      $modal.show();
    } catch (e) {
      console.error('Error parsing lead JSON', e);
    }
  });

  // Close Admin Modal
  $('.close-admin-modal, #foundry-admin-lead-modal').on('click', function(e) {
    if (e.target === this || $(e.target).hasClass('close-admin-modal')) {
      $('#foundry-admin-lead-modal').hide();
    }
  });

  function escapeHtml(text) {
    if (!text) return '';
    var map = {
      '&': '&amp;',
      '<': '&lt;',
      '>': '&gt;',
      '"': '&quot;',
      "'": '&#039;'
    };
    return text.toString().replace(/[&<>"']/g, function(m) { return map[m]; });
  }
});
