export function renderFacultyRows(rows) {
  const tbody = document.querySelector('#facultyTable tbody');
  if (!tbody) return;
  tbody.innerHTML = '';
  for (const r of rows) {
    const tr = document.createElement('tr');
    tr.dataset.id = r.id; // Important for selection and archiving
    tr.dataset.dept = r.department;
    tr.dataset.name = (r.name || '').toLowerCase();
    tr.dataset.status = r.status;
    tr.dataset.email = r.email || '';
    
    // Determine status badge
    let statusBadge = '<span class="status-active">Active</span>';
    if (r.status === 'graduated') {
      statusBadge = '<span class="status-graduated">Graduated</span>';
    } else if (r.status === 'inactive') {
      statusBadge = '<span class="status-inactive">Inactive</span>';
    }
    
    // Format date
    const dateHired = r.created_at ? new Date(r.created_at).toISOString().slice(0, 19).replace('T', ' ') : '2025-08-14 16:52:00';
    const toggleLabel = (r.status === 'inactive') ? 'Activate' : 'Deactivate';
    
    tr.innerHTML = `
      <td><input type="checkbox" data-id="${r.id}"></td>
      <td><span class="app-id-badge">${r.application_id || r.faculty_id || r.code || r.id}</span></td>
      <td><span class="faculty-name">${r.name || 'Unknown'}</span></td>
      <td>
        <a href="#" class="view-doc-link" onclick="event.preventDefault();">
          <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
            <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z"/>
            <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8zm8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z"/>
          </svg>
          View Document
        </a>
      </td>
      <td><span class="dept-text">${r.department || 'Computer Studies Program'}</span></td>
      <td><span class="edu-text">${r.educational_background || "Master's in Computer Science"}</span></td>
      <td>${statusBadge}</td>
      <td>${dateHired}</td>
      <td>
        <div class="d-flex gap-2">
          <button class="btn btn-sm btn-outline-primary js-edit" data-id="${r.id}">Edit</button>
          <button class="btn btn-sm btn-outline-warning js-archive" data-id="${r.id}">${toggleLabel}</button>
          <button class="btn btn-sm btn-outline-danger js-delete" data-id="${r.id}">Delete</button>
        </div>
      </td>
    `;
    tbody.appendChild(tr);
  }
}


