export function renderStudentRows(rows) {
  const tbody = document.querySelector('#studentsTable tbody');
  if (!tbody) return;
  tbody.innerHTML = '';
  for (const r of rows) {
    const tr = document.createElement('tr');
    tr.dataset.id = r.id; // Important for selection and archiving
    tr.dataset.dept = r.department || r.dept;
    tr.dataset.course = r.course;
    tr.dataset.name = (r.name || '').toLowerCase();
    tr.dataset.status = r.status;
    
    // Determine status badge
    let statusBadge = '<span class="status-active">Active</span>';
    if (r.status === 'graduated') {
      statusBadge = '<span class="status-graduated">Graduated</span>';
    } else if (r.status === 'inactive') {
      statusBadge = '<span class="status-inactive">Inactive</span>';
    }
    
    // Determine year level text color
    let yearLevelText = r.year_level || 'First Year';
    let yearClass = 'year-text';
    
    // Format date
    const entryDate = r.entry_date || r.created_at ? new Date(r.entry_date || r.created_at).toISOString().slice(0, 19).replace('T', ' ') : '2025-08-14 16:52:00';
    const toggleLabel = (r.status === 'inactive') ? 'Activate' : 'Deactivate';
    
    tr.innerHTML = `
      <td><input type="checkbox" data-id="${r.id}"></td>
      <td><span class="school-id-badge">${r.school_id || r.student_no || r.id}</span></td>
      <td><span class="student-name">${r.name || 'Unknown'}</span></td>
      <td><span class="course-text">${r.course || 'Computer Science'}</span></td>
      <td><span class="dept-text">${r.department || r.dept || 'Computer Studies Program'}</span></td>
      <td><span class="${yearClass}">${yearLevelText}</span></td>
      <td>${statusBadge}</td>
      <td>${entryDate}</td>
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


