const form = document.getElementById('booking');
const error = document.getElementById('error');
const date = document.getElementById('date');
const notes = document.getElementById('notes');

// Block past dates (uses the visitor's local date)
const now = new Date();
date.min = new Date(now - now.getTimezoneOffset() * 60000).toISOString().slice(0, 10);

// Extra feature: live character counter
notes.addEventListener('input', () => {
  document.getElementById('count').textContent = notes.value.length + ' / 300';
});

form.addEventListener('submit', (e) => {
  const f = form.elements;
  let msg = '';
  if (f.name.value.trim().length < 3) msg = 'Enter your full name.';
  else if (!/^0[17]\d{8}$/.test(f.phone.value.trim())) msg = 'Enter a 10-digit phone number starting 07 or 01.';
  else if (!/^\S+@\S+\.\S+$/.test(f.email.value.trim())) msg = 'Enter a valid email.';
  else if (!f.service.value) msg = 'Choose a service.';
  else if (!date.value || date.value < date.min) msg = 'Choose today or a later date.';
  else if (new Date(date.value).getUTCDay() === 0) msg = 'We are closed on Sundays.';
  else if (!f.time.value) msg = 'Choose a time.';
  if (msg) { e.preventDefault(); error.textContent = msg; }
});
