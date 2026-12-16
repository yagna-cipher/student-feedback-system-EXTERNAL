const form = document.getElementById('feedbackForm');
const list = document.getElementById('feedbackList');
const message = document.getElementById('message');
const idField = document.getElementById('feedbackId');
const submitBtn = document.getElementById('submitBtn');
const cancelEdit = document.getElementById('cancelEdit');

function escapeHTML(value) {
  return String(value).replace(/[&<>"']/g, ch => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[ch]));
}
function showMessage(text, error = false) {
  message.textContent = text;
  message.className = error ? 'error-message' : 'success-message';
}
function getRating() {
  return form.querySelector('input[name="rating"]:checked')?.value || '';
}
function resetForm() {
  form.reset(); idField.value = '';
  document.getElementById('formTitle').textContent = 'Submit feedback';
  submitBtn.innerHTML = 'Submit feedback <span>→</span>';
  cancelEdit.classList.add('hidden'); message.textContent = '';
}
function renderFeedback(rows) {
  if (!rows.length) {
    list.innerHTML = '<div class="empty-state">No feedback yet. Be the first to share your thoughts.</div>';
    document.querySelector('.count').textContent = '0 entries';
    return;
  }
  document.querySelector('.count').textContent = `${rows.length} entries`;
  list.innerHTML = rows.map(item => `
    <article class="feedback-card" data-id="${Number(item.id)}">
      <div class="card-top"><div><h3>${escapeHTML(item.student_name)}</h3><p>${escapeHTML(item.email)} · ${escapeHTML(item.subject)}</p></div>
      <span class="rating">${'★'.repeat(Number(item.rating))}${'☆'.repeat(5-Number(item.rating))}</span></div>
      <p class="comment">${escapeHTML(item.comments).replace(/\n/g, '<br>')}</p>
      <div class="card-bottom"><small>${escapeHTML(new Date(item.created_at.replace(' ', 'T')).toLocaleString())}</small>
      <div><button class="text-btn edit-btn" type="button">Edit</button><button class="text-btn delete-btn" type="button">Delete</button></div></div>
    </article>`).join('');
}
async function loadFeedback() {
  const response = await fetch('api.php?action=list');
  const result = await response.json();
  if (result.success) renderFeedback(result.data);
}
form.addEventListener('submit', async event => {
  event.preventDefault();
  if (!form.reportValidity()) return;
  const data = {
    id: idField.value,
    student_name: document.getElementById('student_name').value.trim(),
    email: document.getElementById('email').value.trim(),
    subject: document.getElementById('subject').value.trim(),
    rating: getRating(),
    comments: document.getElementById('comments').value.trim()
  };
  if (!data.rating) { showMessage('Please select a rating.', true); return; }
  try {
    const response = await fetch('api.php?action=save', {
      method: 'POST', headers: {'Content-Type':'application/json'}, body: JSON.stringify(data)
    });
    const result = await response.json();
    if (!result.success) { showMessage(result.message, true); return; }
    showMessage(result.message); resetForm(); await loadFeedback();
  } catch { showMessage('Could not connect to the server. Try again.', true); }
});
list.addEventListener('click', async event => {
  const card = event.target.closest('.feedback-card');
  if (!card) return;
  const id = Number(card.dataset.id);
  if (event.target.classList.contains('edit-btn')) {
    const response = await fetch('api.php?action=list');
    const result = await response.json();
    const item = result.data.find(row => Number(row.id) === id);
    if (!item) return;
    idField.value = item.id;
    ['student_name','email','subject','comments'].forEach(key => document.getElementById(key).value = item[key]);
    form.querySelector(`input[name="rating"][value="${item.rating}"]`).checked = true;
    document.getElementById('formTitle').textContent = 'Edit feedback';
    submitBtn.textContent = 'Save changes'; cancelEdit.classList.remove('hidden');
    window.scrollTo({top: 0, behavior: 'smooth'});
  }
  if (event.target.classList.contains('delete-btn')) {
    if (!confirm('Are you sure you want to delete this feedback?')) return;
    const response = await fetch('api.php?action=delete', {
      method: 'POST', headers: {'Content-Type':'application/json'}, body: JSON.stringify({id})
    });
    const result = await response.json();
    showMessage(result.message, !result.success);
    if (result.success) await loadFeedback();
  }
});
cancelEdit.addEventListener('click', resetForm);
loadFeedback().catch(() => showMessage('Unable to load feedback. Check your database connection.', true));
