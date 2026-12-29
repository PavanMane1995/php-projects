// "Request Callback" popup for the package pages
(function () {
    const old = document.querySelector('input[name="Package Name"]')?.form;
    if (!old) return;

    const style = document.createElement('style');
    style.textContent = `
    .cb{width:min(42rem,94vw);max-height:92vh;overflow:auto;border:0;border-radius:1rem;padding:2rem;color:#111;text-align:left}
    .cb::backdrop{background:rgba(0,0,0,.55)}
    .cb h2{font-size:1.6rem;font-weight:700;margin:0 2rem 1rem 0;line-height:1.3}
    .cb h4{font-size:1.2rem;font-weight:700;margin:1.25rem 0 .75rem}
    .cb label{display:block;min-width:0}
    .cb input:not([type=hidden]){display:block;width:100%;margin-top:.4rem;padding:.85rem 1rem;border:1px solid #bbb;border-radius:.5rem;font-size:1rem}
    .cb .row{display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1rem}
    .cb .phone{display:flex;align-items:center;gap:.5rem}
    .cb .phone span{margin-top:.4rem;font-weight:600}
    .cb .counts{display:flex;flex-wrap:wrap;gap:1rem;margin:1rem 0 1.5rem}
    .cb .step{display:flex;align-items:center;border:1px solid #ccc;border-radius:.5rem;margin-top:.4rem}
    .cb .step button{width:2.75rem;height:3rem;font-size:1.4rem}
    .cb .step input:not([type=hidden]){width:2.5rem;margin:0;padding:0;border:0;text-align:center;font-weight:700;font-size:1.2rem}
    .cb .send{width:100%;padding:1rem;border-radius:999px;background:#7000FF;color:#fff;font-weight:700;font-size:1.1rem}
    .cb .close{position:absolute;top:.75rem;right:1rem;font-size:2rem;color:#555}
    .cb [role=status]{margin-top:.75rem;text-align:center;font-weight:600}
    @media (max-width:520px){.cb{padding:1.25rem}.cb .row{grid-template-columns:1fr}}`;
    document.head.appendChild(style);

    const counter = (label, name, value, min) => `<div>${label}<div class="step">
        <button type="button" data-step="-1" aria-label="Fewer: ${label}">−</button>
        <input name="${name}" value="${value}" data-min="${min}" readonly aria-label="${label}">
        <button type="button" data-step="1" aria-label="More: ${label}">+</button></div></div>`;

    const popup = document.createElement('dialog');
    popup.className = 'cb';
    popup.innerHTML = `
        <button type="button" class="close" aria-label="Close">×</button>
        <h2>Want to Go For A Memorable Holiday?</h2>
        <form>
            <label>Package Name<input name="Package Name" readonly></label>
            <h4>Personal Details</h4>
            <div class="row">
                <label>Name<input name="name" placeholder="Your Name" required></label>
                <label>Mobile No.<div class="phone"><span>+91</span><input type="tel" name="phone" placeholder="Mobile No." inputmode="numeric" pattern="[6-9][0-9]{9}" maxlength="10" title="Enter a 10-digit mobile number" required></div></label>
            </div>
            <label>Email ID<input type="email" name="email" placeholder="Your E-Mail Address" required></label>
            <div class="counts">${counter('Adult', 'adults', 2, 1)}${counter('Child', 'children', 0, 0)}${counter('Infant', 'infants', 0, 0)}</div>
            <button type="submit" class="send">Enquire Now</button>
            <p role="status"></p>
        </form>`;
    document.body.appendChild(popup);

    const form = popup.querySelector('form');
    const status = popup.querySelector('[role=status]');
    const send = popup.querySelector('.send');
    const title = document.querySelector('h1')?.textContent.replace(/\s+/g, ' ').trim() || document.title;

    function open(e) {
        e.preventDefault();
        status.textContent = '';
        form.elements['Package Name'].value = title;
        popup.showModal();
    }
    document.querySelectorAll('a[href="#enquire"]').forEach(a => a.addEventListener('click', open));

    // Replace the side form with a single button
    const button = document.createElement('button');
    button.type = 'button';
    button.textContent = 'Request Callback';
    button.className = 'w-full bg-purple-main text-white py-4 rounded-2xl font-bold';
    button.addEventListener('click', open);
    old.before(button);
    old.style.display = 'none';

    popup.querySelector('.close').addEventListener('click', () => popup.close());
    popup.querySelectorAll('[data-step]').forEach(b => b.addEventListener('click', () => {
        const input = b.parentNode.querySelector('input');
        input.value = Math.min(20, Math.max(+input.dataset.min, +input.value + +b.dataset.step));
    }));

    form.addEventListener('submit', async e => {
        e.preventDefault();
        const data = new FormData(form);
        data.set('phone', '+91 ' + data.get('phone'));
        data.set('_subject', old.elements['_subject']?.value || 'Callback request: ' + title);
        data.set('Source URL', location.href);
        send.disabled = true;
        status.textContent = 'Sending…';
        try {
            const res = await fetch(old.action, { method: 'POST', body: data, headers: { Accept: 'application/json' } });
            if (!res.ok) throw new Error();
            form.reset();
            form.elements['Package Name'].value = title;
            status.textContent = 'Thank you! We will call you back shortly.';
        } catch (err) {
            status.textContent = 'Could not send. Please try again.';
        } finally {
            send.disabled = false;
        }
    });
})();