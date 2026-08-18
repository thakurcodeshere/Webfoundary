# Lead Pipeline & CRM Management Guide

The Foundry OnePage theme includes an enterprise-grade Lead Pipeline subsystem embedded directly in your WordPress Admin dashboard.

---

## 1. Accessing the Pipeline (**WP Admin → Leads**)

Navigate to **Leads** in the main sidebar. You will see:
1. **Pipeline KPI Overview Cards**:
   - Total Inquiries
   - Action Needed (New leads requiring prompt response)
   - Callbacks Requested
   - Contact Form Inquiries
2. **Interactive Search & Filter Bar**:
   - Filter by Lead Type (`Contact Form` vs `Call Back Request`)
   - Filter by Stage (`New`, `Contacted`, `Qualified`, `Scheduled`, etc.)
   - Keyword Search across prospect name, email, phone number, and message notes.

---

## 2. The 7-Stage Lead Status Lifecycle

Foundry supports a standard sales qualification pipeline:

```text
New Lead
   ↓
Contacted (Initial outreach completed)
   ↓
Qualified (Requirements and budget confirmed)
   ↓
Scheduled (Consultation or discovery call booked)
   ↓
Completed (Consultation held, proposal delivered)
   ↓
Converted (Contract signed / Client onboarded)
   ↓
Archived (Historical reference / Closed)
```

### Updating a Lead's Stage:
Select the new status from the dropdown in the **Pipeline Status** column. The update saves immediately via AJAX without page reload (flashing green upon success).

---

## 3. Viewing Complete Lead Details

Click the **View (Eye Icon)** button in any table row to open the Lead Detail Modal. This modal displays:
- Submission Type (Contact Form vs Callback)
- Full Name, Phone, and Email (clickable links)
- Preferred Time Window (for callbacks)
- Selected Service Interest
- Full Unabridged Project Message
- Visitor IP Address & Exact Timestamp

---

## 4. Exporting Leads to CSV

Click the **Export to CSV** button in the top right corner. This instantly generates and downloads a sanitized CSV file containing all historical leads, timestamps, contact details, and pipeline stages for import into Salesforce, HubSpot, ActiveCampaign, or Excel.
