// Floating "Plan My Trip" card with a general enquiry popup
(function () {
    const ACTION = 'https://formspree.io/f/xvzlwlgw';

    const style = document.createElement('style');
    style.textContent = `
    .fq-tab{position:fixed;right:0;top:55%;z-index:90;width:6.5rem;padding:.8rem .5rem;background:#f4eeff;color:#111;border:0;border-bottom:4px solid #7000FF;border-radius:.75rem 0 0 .75rem;box-shadow:0 8px 22px rgba(0,0,0,.2);text-align:center;font-weight:600;font-size:.9rem;line-height:1.25;cursor:pointer;transition:padding .2s}
    .fq-tab b{display:block;font-size:1.8rem;margin-bottom:.20rem}
    .fq-tab:hover{padding-right:1rem}
    .fq{width:min(42rem,94vw);max-height:92vh;overflow:auto;border:0;border-radius:1rem;padding:1.75rem;color:#111;text-align:left}
    .fq::backdrop{background:rgba(0,0,0,.55)}
    .fq h2{font-size:1.5rem;font-weight:700;margin:0 2rem 1rem 0;line-height:1.3}
    .fq label{display:block;min-width:0;margin-bottom:1rem}
    .fq input{display:block;width:100%;margin-top:.4rem;padding:.8rem 1rem;border:1px solid #bbb;border-radius:.5rem;font-size:1rem}
    .fq .row{display:grid;grid-template-columns:1fr 1fr;column-gap:1rem}
    .fq .counts{display:flex;flex-wrap:wrap;gap:1rem;margin-bottom:1.25rem}
    .fq .step{display:flex;align-items:center;border:1px solid #ccc;border-radius:.5rem;margin-top:.4rem}
    .fq .step button{width:2.75rem;height:3rem;font-size:1.4rem}
    .fq .step input{width:2.5rem;margin:0;padding:0;border:0;text-align:center;font-weight:700}
    .fq .send{width:100%;padding:1rem;border-radius:999px;background:#7000FF;color:#fff;font-weight:700}
    .fq .close{position:absolute;top:.6rem;right:1rem;font-size:2rem;color:#555}
    .fq [role=status]{margin-top:.75rem;text-align:center;font-weight:600}
    @media (max-width:520px){.fq .row{grid-template-columns:1fr}.fq-tab{width:5rem;font-size:.75rem}}`;
    document.head.appendChild(style);

    const counter = (label, name, value, min) => `<div>${label}<div class="step">
        <button type="button" data-step="-1" aria-label="Fewer: ${label}">−</button>
        <input name="${name}" value="${value}" data-min="${min}" readonly aria-label="${label}">
        <button type="button" data-step="1" aria-label="More: ${label}">+</button></div></div>`;

    const tab = document.createElement('button');
    tab.type = 'button';
    tab.className = 'fq-tab';
    tab.innerHTML = '<b aria-hidden="true">✈️</b>Plan My Trip';

    const popup = document.createElement('dialog');
    popup.className = 'fq';
    popup.innerHTML = `
        <button type="button" class="close" aria-label="Close">×</button>
        <h2>Where would you like to teleport?</h2>
        <form>
            <label>Destination or Package<input name="destination" placeholder="Example: Bali" required></label>
            <div class="row">
                <label>Name<input name="name" placeholder="Your Name" required></label>
                <label>Mobile No.<input type="tel" name="phone" placeholder="10-digit number" inputmode="numeric" pattern="[6-9][0-9]{9}" maxlength="10" required></label>
            </div>
            <label>Email ID<input type="email" name="email" placeholder="Your E-Mail Address" required></label>
            <div class="counts">${counter('Adult', 'adults', 2, 1)}${counter('Child', 'children', 0, 0)}${counter('Infant', 'infants', 0, 0)}</div>
            <button type="submit" class="send">Enquire Now</button>
            <p role="status"></p>
        </form>`;
    document.body.append(tab, popup);

    const form = popup.querySelector('form');
    const status = popup.querySelector('[role=status]');
    const send = popup.querySelector('.send');

    tab.addEventListener('click', () => { status.textContent = ''; popup.showModal(); });
    popup.querySelector('.close').addEventListener('click', () => popup.close());
    popup.querySelectorAll('[data-step]').forEach(b => b.addEventListener('click', () => {
        const input = b.parentNode.querySelector('input');
        input.value = Math.min(20, Math.max(+input.dataset.min, +input.value + +b.dataset.step));
    }));

    form.addEventListener('submit', async e => {
        e.preventDefault();
        const data = new FormData(form);
        data.set('phone', '+91 ' + data.get('phone'));
        data.set('_subject', 'Trip enquiry: ' + data.get('destination'));
        data.set('Source URL', location.href);
        send.disabled = true;
        status.textContent = 'Sending…';
        try {
            const res = await fetch(ACTION, { method: 'POST', body: data, headers: { Accept: 'application/json' } });
            if (!res.ok) throw new Error();
            form.reset();
            status.textContent = 'Thank you! We will call you back shortly.';
        } catch (err) {
            status.textContent = 'Could not send. Please try again.';
        } finally {
            send.disabled = false;
        }
    });
})();