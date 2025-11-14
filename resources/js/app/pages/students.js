import { API } from '../api/client';
import { showModal, hideModal, flashSuccess } from '../utils/dom';
import { renderStudentRows } from '../components/studentsTable';

// using shared dom utils

const renderRows = renderStudentRows;

async function loadDepartments(selectElement) {
  try {
    const departments = await API.departments();
    // Clear existing options except the first one
    while (selectElement.options.length > 1) {
      selectElement.remove(1);
    }
    // Add departments (only active ones)
    departments.filter(d => d.status === 'active').forEach(dept => {
      const option = document.createElement('option');
      option.value = dept.name;
      option.textContent = dept.name;
      selectElement.appendChild(option);
    });
  } catch (e) {
    console.error('Failed to load departments', e);
  }
}

async function loadCourses(selectElement) {
  try {
    const courses = await API.courses();
    // Clear existing options except the first one
    while (selectElement.options.length > 1) {
      selectElement.remove(1);
    }
    // Add courses (only active ones)
    courses.filter(c => c.status === 'active').forEach(course => {
      const option = document.createElement('option');
      option.value = course.name;
      option.textContent = course.name;
      selectElement.appendChild(option);
    });
  } catch (e) {
    console.error('Failed to load courses', e);
  }
}

export async function initStudentsPage() {
  try {
    const data = await API.students();
    renderRows(data);
  } catch (e) {
    console.error('Failed to load students', e);
  }

  // Load departments and courses when Add Student modal opens
  const addModal = document.getElementById('addStudentModal');
  if (addModal) {
    addModal.addEventListener('show.bs.modal', async () => {
      const deptSelect = document.getElementById('addStudentDepartment');
      if (deptSelect) await loadDepartments(deptSelect);
      const courseSelect = document.getElementById('addStudentCourse');
      if (courseSelect) await loadCourses(courseSelect);
    });
  }

  // Load departments and courses when Edit Student modal opens
  const editModal = document.getElementById('editStudentModal');
  if (editModal) {
    editModal.addEventListener('show.bs.modal', async () => {
      const deptSelect = document.getElementById('editStudentDepartment');
      if (deptSelect) await loadDepartments(deptSelect);
      const courseSelect = document.getElementById('editStudentCourse');
      if (courseSelect) await loadCourses(courseSelect);
    });
  }

  const createBtn = document.getElementById('createStudentBtn');
  if (createBtn) {
    createBtn.addEventListener('click', async () => {
      const form = document.getElementById('addStudentForm');
      if (!form) return;
      const body = Object.fromEntries(new FormData(form).entries());
      try {
        await API.createStudent(body);
        const rows = await API.students();
        renderRows(rows);
        hideModal(document.getElementById('addStudentModal'));
        form.reset();
        flashSuccess('studentsFlash', 'Student created successfully.');
      } catch (err) {
        alert('Failed to create student: ' + (err && err.message ? err.message : ''));
        console.error(err);
      }
    });
  }

  const tbody = document.querySelector('#studentsTable tbody');
  if (tbody) {
    tbody.addEventListener('click', async (e) => {
      const del = e.target.closest('.js-delete');
      const arch = e.target.closest('.js-archive');
      const edit = e.target.closest('.js-edit');
      if (!del && !arch && !edit) return;
      const id = (del||arch||edit).getAttribute('data-id');
      if (!id) return;

      if (del) {
        if (!confirm('Delete this student?')) return;
        try {
          await API.deleteStudent(id);
          const rows = await API.students();
          renderRows(rows);
        } catch (err) {
          alert('Failed to delete');
          console.error(err);
        }
        return;
      }

      if (arch) {
        const row = arch.closest('tr');
        const isInactive = row && row.querySelector('.status-inactive');
        try {
          if (isInactive) {
            await API.restoreStudent(id);
          } else {
            // change to archive? since delete is now hard delete, call restore toggle only here by ignoring
            await API.updateStudent(id, { status: 'inactive' });
          }
          const rows = await API.students();
          renderRows(rows);
        } catch (err) {
          alert('Failed to update status');
          console.error(err);
        }
        return;
      }

      if (edit) {
        const row = edit.closest('tr');
        const form = document.getElementById('editStudentForm');
        if (row && form) {
          form.elements['id'].value = id;
          form.elements['name'].value = row.children[2].textContent.trim();
          const courseValue = row.children[3].textContent.trim();
          const deptValue = row.children[4].textContent.trim();
          form.elements['status'].value = row.querySelector('.status-inactive') ? 'inactive' : 'active';
          // Map the year level cell (index 4)
          const yl = row.children[5] ? row.children[5].textContent.trim() : '';
          if (form.elements['year_level']) form.elements['year_level'].value = yl && yl !== '-' ? yl : '';
          const modalEl = document.getElementById('editStudentModal');
          const deptSelect = document.getElementById('editStudentDepartment');
          const courseSelect = document.getElementById('editStudentCourse');
          // Load departments and courses, then set the values
          if (deptSelect) {
            await loadDepartments(deptSelect);
            if (form.elements['department']) form.elements['department'].value = deptValue;
            if (form.elements['dept']) form.elements['dept'].value = deptValue;
          }
          if (courseSelect) {
            await loadCourses(courseSelect);
            form.elements['course'].value = courseValue;
          }
          showModal(modalEl);
        }
      }
    });
  }

  const saveBtn = document.getElementById('saveStudentBtn');
  if (saveBtn) {
    saveBtn.addEventListener('click', async () => {
      const form = document.getElementById('editStudentForm');
      const id = form.elements['id'].value;
      const body = Object.fromEntries(new FormData(form).entries());
      delete body.id;
      Object.keys(body).forEach(k => { if (body[k] === '') delete body[k]; });
      try {
        await API.updateStudent(id, body);
        const rows = await API.students();
        renderRows(rows);
        const modalEl = document.getElementById('editStudentModal');
        hideModal(modalEl);
        flashSuccess('studentsFlash', 'Student updated successfully.');
      } catch (err) {
        alert('Failed to save');
        console.error(err);
      }
    });
  }
}


