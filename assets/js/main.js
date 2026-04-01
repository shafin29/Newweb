document.querySelector('.menu-toggle')?.addEventListener('click', () => {
  document.querySelector('.nav')?.classList.toggle('open');
});

const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) entry.target.classList.add('show');
  });
}, { threshold: 0.15 });

document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));

document.querySelectorAll('.ajax-form').forEach(form => {
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const endpoint = form.dataset.endpoint;
    const msg = form.querySelector('.form-message');
    const submitBtn = form.querySelector('button[type="submit"]');
    let spinner = form.querySelector('.spinner');
    if (!spinner) {
      spinner = document.createElement('span');
      spinner.className = 'spinner';
      submitBtn?.appendChild(spinner);
    }

    const data = new FormData(form);
    if (!data.get('csrf_token')) data.append('csrf_token', window.CSRF_TOKEN || '');

    msg.textContent = '';
    msg.className = 'form-message';
    spinner.style.display = 'inline-block';
    if (submitBtn) submitBtn.disabled = true;

    try {
      const response = await fetch(endpoint, { method: 'POST', body: data, headers: { 'X-Requested-With': 'XMLHttpRequest' } });
      const text = await response.text();
      let json = { success: false, message: 'Unexpected server response.' };
      try { json = JSON.parse(text); } catch (e) {}
      msg.textContent = json.message || 'Completed';
      msg.classList.add(json.success ? 'success' : 'error');
      if (json.success) form.reset();
    } catch (err) {
      msg.textContent = 'Something went wrong. Please try again.';
      msg.classList.add('error');
    } finally {
      spinner.style.display = 'none';
      if (submitBtn) submitBtn.disabled = false;
    }
  });
});
