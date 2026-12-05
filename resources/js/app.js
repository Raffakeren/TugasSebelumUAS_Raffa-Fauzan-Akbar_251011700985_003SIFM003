import './bootstrap';
import 'bootstrap'; // JS Bootstrap (menu responsif, pop-up detail produk)

// ---------- Pop-up WhatsApp ----------
const widget = document.getElementById('waWidget');

if (widget) {
    const toggle = document.getElementById('waToggle');
    const popup = document.getElementById('waPopup');

    const setOpen = (open) => {
        popup.hidden = !open;
        widget.classList.toggle('open', open);
        toggle.setAttribute('aria-expanded', String(open));
    };

    toggle.addEventListener('click', () => setOpen(popup.hidden));
    widget.querySelectorAll('[data-wa-close]').forEach((el) => el.addEventListener('click', () => setOpen(false)));
    document.addEventListener('keydown', (e) => e.key === 'Escape' && setOpen(false));
    document.addEventListener('click', (e) => {
        if (!popup.hidden && !widget.contains(e.target)) setOpen(false);
    });
}
