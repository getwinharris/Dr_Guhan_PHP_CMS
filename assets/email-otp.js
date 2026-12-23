document.querySelectorAll('.email-otp').forEach(group => {
  const form = group.closest('form');
  const email = form.querySelector('#' + CSS.escape(group.dataset.emailInput || 'contact-email'));
  const send = group.querySelector('.otp-send');
  const code = group.querySelector('[name="email_otp"]');
  const status = group.querySelector('.otp-status');
  const submit = form.querySelector('button[type="submit"]');
  const first = group.hasAttribute('data-verify-first');
  if (!email || !send || !code || !status || !submit) return;

  const address = () => email.value.trim().toLowerCase();
  let current = address();
  let revision = 0;
  let busy = false;
  let resendAt = 0;
  let verifiedUntil = 0;
  let timer;
  let verify;

  function refresh() {
    clearTimeout(timer);
    const now = Date.now();
    if (verifiedUntil && verifiedUntil <= now) {
      verifiedUntil = 0;
      status.textContent = 'Verification expired. Send a new code to continue.';
    }
    const seconds = Math.max(0, Math.ceil((resendAt - now) / 1000));
    send.disabled = busy || seconds > 0;
    send.textContent = seconds ? 'Resend in ' + seconds + 's' : resendAt ? 'Resend code' : 'Send code';
    if (first) {
      const done = verifiedUntil > now;
      group.classList.toggle('is-verified', done);
      submit.disabled = !done;
      code.disabled = done;
      code.readOnly = busy;
      verify.disabled = busy || !/^[0-9]{6}$/.test(code.value);
      if (done) {
        timer = setTimeout(refresh, verifiedUntil - now);
        return;
      }
    }
    if (seconds) timer = setTimeout(refresh, 1000);
  }

  function resetAddress() {
    if (current === address()) return;
    current = address();
    revision++;
    busy = false;
    resendAt = verifiedUntil = 0;
    code.value = '';
    status.textContent = 'Send a code to the email address above.';
    refresh();
  }

  async function request(check) {
    resetAddress();
    if (busy || !email.reportValidity() || (check && !code.reportValidity())) return;
    const attempt = ++revision;
    const body = new FormData();
    body.set('_csrf', form.querySelector('[name="_csrf"]').value);
    body.set('email', current);
    body.set('context', group.dataset.otpContext || 'contact');
    if (check) {
      body.set('intent', 'verify');
      body.set('email_otp', code.value);
    }
    busy = true;
    status.textContent = check ? 'Checking the code…' : 'Sending code…';
    refresh();
    try {
      const response = await fetch('/forms/email-otp', {method:'POST', body, headers:{Accept:'application/json'}});
      const result = await response.json();
      if (attempt !== revision) return;
      if (!response.ok || !result.success) {
        status.textContent = result.error || 'Please try again.';
        if (check) code.select();
      } else if (check) {
        verifiedUntil = Date.now() + result.verified_seconds * 1000;
        code.value = '';
        status.textContent = 'Email verified. You can now send your enquiry.';
      } else {
        code.value = '';
        resendAt = Date.now() + 60000;
        status.textContent = result.message + (first ? ' Enter it here and choose Verify code.' : '');
        code.focus();
      }
    } catch {
      if (attempt === revision) status.textContent = 'Connection interrupted. Please try again.';
    } finally {
      if (attempt === revision) {
        busy = false;
        refresh();
        if (verifiedUntil) submit.focus({preventScroll:true});
      }
    }
  }

  if (first) {
    verify = document.createElement('button');
    verify.type = 'button';
    verify.className = 'btn otp-verify';
    verify.textContent = 'Verify code';
    code.after(verify);
    code.addEventListener('input', refresh);
    code.addEventListener('keydown', event => {
      if (event.key === 'Enter') {
        event.preventDefault();
        if (!verify.disabled) verify.click();
      }
    });
    verify.addEventListener('click', () => request(true));
    if (Number(group.dataset.validFor) > 0 && current && current === email.defaultValue.trim().toLowerCase()) {
      verifiedUntil = Date.now() + Number(group.dataset.validFor) * 1000;
      status.textContent = 'Email verified. You can now send your enquiry.';
    } else {
      status.textContent = 'Send a code to your email, then verify it here before submitting.';
    }
    form.addEventListener('submit', event => {
      resetAddress();
      refresh();
      if (submit.disabled) event.preventDefault();
    });
  }
  send.addEventListener('click', () => request(false));
  email.addEventListener('input', resetAddress);
  email.addEventListener('change', resetAddress);
  window.addEventListener('pageshow', () => { resetAddress(); refresh(); });
  refresh();
});
