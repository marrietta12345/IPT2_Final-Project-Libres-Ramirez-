export function initSettings() {
  // Tab switching is handled in the blade template
  // Just render the data
  renderCourses();
  renderDepartments();
  renderAcademicYears();

  // Save handlers
  const saveCourse = document.getElementById('saveCourseBtn');
  if (saveCourse) saveCourse.addEventListener('click', createCourse);
  const saveDept = document.getElementById('saveDeptBtn');
  if (saveDept) saveDept.addEventListener('click', createDept);
  const saveAy = document.getElementById('saveAyBtn');
  if (saveAy) saveAy.addEventListener('click', createAy);

  // Prevent native form submits (use AJAX instead)
  const fCourse = document.getElementById('addCourseForm');
  if (fCourse) fCourse.addEventListener('submit', function(ev){ ev.preventDefault(); createCourse(); });
  const fDept = document.getElementById('addDeptForm');
  if (fDept) fDept.addEventListener('submit', function(ev){ ev.preventDefault(); createDept(); });
  const fAy = document.getElementById('addAyForm');
  if (fAy) fAy.addEventListener('submit', function(ev){ ev.preventDefault(); createAy(); });
}

async function fetchJSON(url) {
  const res = await fetch(url, { headers: { 'Accept': 'application/json' }, cache: 'no-store' });
  if (!res.ok) throw new Error('Request failed: ' + res.status);
  return await res.json();
}

async function renderCourses() {
  const table = document.querySelector('#coursesTable tbody');
  if (!table) return;
  try {
    const rows = await fetchJSON('/api/settings/courses');
    table.innerHTML = '';
    rows.forEach(r => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td><span class="code-badge">${r.code || '-'}</span></td>
        <td><span class="name-text">${r.name || '-'}</span></td>
        <td><span class="dept-text">${r.department || '-'}</span></td>
        <td>${badge(r.status)}</td>
      `;
      table.appendChild(tr);
    });
  } catch (_) {}
}

async function renderDepartments() {
  const table = document.querySelector('#departmentsTable tbody');
  if (!table) return;
  try {
    const rows = await fetchJSON('/api/settings/departments');
    table.innerHTML = '';
    rows.forEach(r => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td><span class="code-badge">${r.code || '-'}</span></td>
        <td><span class="name-text">${r.name || '-'}</span></td>
        <td>${badge(r.status)}</td>
      `;
      table.appendChild(tr);
    });
  } catch (_) {}
}

async function renderAcademicYears() {
  const table = document.querySelector('#academicTable tbody');
  if (!table) return;
  try {
    const rows = await fetchJSON('/api/settings/academic-years');
    table.innerHTML = '';
    rows.forEach(r => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td><span class="name-text">${r.year || '-'}</span></td>
        <td>${badge(r.status)}</td>
        <td>
          <button class="btn btn-sm btn-outline-danger delete-ay-btn" data-id="${r.id}">Delete</button>
        </td>
      `;
      table.appendChild(tr);
    });
    
    // Add delete event listeners
    table.querySelectorAll('.delete-ay-btn').forEach(btn => {
      btn.addEventListener('click', async (e) => {
        const id = e.target.dataset.id;
        if (confirm('Delete this academic year? This cannot be undone.')) {
          try {
            const res = await fetch(`/api/settings/academic-years/${id}`, {
              method: 'DELETE',
              headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
              }
            });
            if (!res.ok) throw new Error('Delete failed');
            await renderAcademicYears();
            alert('Academic year deleted successfully');
          } catch (error) {
            console.error('Error deleting academic year:', error);
            alert('Error deleting academic year');
          }
        }
      });
    });
  } catch (_) {}
}

function badge(status) {
  return status === 'active' 
    ? '<span class="status-active">Active</span>' 
    : '<span class="status-inactive">Inactive</span>';
}

async function createCourse(){
  const form = document.getElementById('addCourseForm');
  const body = Object.fromEntries(new FormData(form).entries());
  const btn = document.getElementById('saveCourseBtn'); if (btn) btn.disabled = true;
  try {
    const res = await fetch('/api/settings/courses', { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' }, body: JSON.stringify(body) });
    if (!res.ok) {
      let msg = await res.text();
      try { const j = JSON.parse(msg); msg = j.message || JSON.stringify(j.errors || j); } catch(_){}
      throw new Error(msg || ('HTTP ' + res.status));
    }
    await renderCourses();
    const modalEl = document.getElementById('addCourseModal');
    if (modalEl) { modalEl.classList.remove('show'); modalEl.style.display='none'; document.querySelectorAll('.modal-backdrop').forEach(b=>b.remove()); document.body.classList.remove('modal-open'); }
    form.reset();
  } catch (e) { alert('Failed to add course: ' + (e && e.message ? e.message : '')); console.error(e); }
  finally { if (btn) btn.disabled = false; }
}

async function createDept(){
  const form = document.getElementById('addDeptForm');
  const body = Object.fromEntries(new FormData(form).entries());
  const btn = document.getElementById('saveDeptBtn'); if (btn) btn.disabled = true;
  try {
    const res = await fetch('/api/settings/departments', { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' }, body: JSON.stringify(body) });
    if (!res.ok) {
      let msg = await res.text();
      try { const j = JSON.parse(msg); msg = j.message || JSON.stringify(j.errors || j); } catch(_){}
      throw new Error(msg || ('HTTP ' + res.status));
    }
    await renderDepartments();
    const modalEl = document.getElementById('addDeptModal');
    if (modalEl) { modalEl.classList.remove('show'); modalEl.style.display='none'; document.querySelectorAll('.modal-backdrop').forEach(b=>b.remove()); document.body.classList.remove('modal-open'); }
    form.reset();
  } catch (e) { alert('Failed to add department: ' + (e && e.message ? e.message : '')); console.error(e); }
  finally { if (btn) btn.disabled = false; }
}

async function createAy(){
  const form = document.getElementById('addAyForm');
  const body = Object.fromEntries(new FormData(form).entries());
  const btn = document.getElementById('saveAyBtn'); if (btn) btn.disabled = true;
  try {
    const res = await fetch('/api/settings/academic-years', { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' }, body: JSON.stringify(body) });
    if (!res.ok) {
      let msg = await res.text();
      try { const j = JSON.parse(msg); msg = j.message || JSON.stringify(j.errors || j); } catch(_){}
      throw new Error(msg || ('HTTP ' + res.status));
    }
    await renderAcademicYears();
    const modalEl = document.getElementById('addAyModal');
    if (modalEl) { modalEl.classList.remove('show'); modalEl.style.display='none'; document.querySelectorAll('.modal-backdrop').forEach(b=>b.remove()); document.body.classList.remove('modal-open'); }
    form.reset();
  } catch (e) { alert('Failed to add academic year: ' + (e && e.message ? e.message : '')); console.error(e); }
  finally { if (btn) btn.disabled = false; }
}


