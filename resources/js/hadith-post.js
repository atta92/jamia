/**
 * Homepage "hadith of the day" card: copy text + save as a 1000×1000 post image.
 *
 * The image is drawn on a <canvas> (not screenshotted from the DOM) so Urdu
 * Nastaliq shapes correctly and the layout is identical on every device.
 */

const SIZE = 1000;
const PAD = 70;

const COLORS = {
    cream: '#F7F4EE',
    teal: '#0b6b5e',
    tealDark: '#062e29',
    gold: '#e8a45c',
    ink: '#1c1b19',
    muted: '#6b6860',
};

const FONT_URDU = '"Jameel Noori Nastaleeq", "Noto Nastaliq Urdu", serif';
const FONT_DISPLAY = '"Nafees", "Noto Nastaliq Urdu", serif';
const FONT_LATIN = 'Epilogue, system-ui, sans-serif';

function readData() {
    const el = document.getElementById('daily-hadith-data');
    if (!el) return null;
    try {
        return JSON.parse(el.textContent || '{}');
    } catch {
        return null;
    }
}

/* ---------- copy ---------- */

function buildCopyText(d) {
    return [
        d.heading,
        '',
        d.urdu,
        d.arabic ? `\n${d.arabic}` : '',
        '',
        d.reference ? `(${d.reference})` : '',
        '',
        `${d.site} — ${d.url}`,
    ]
        .filter((line, i, all) => !(line === '' && all[i - 1] === ''))
        .join('\n')
        .trim();
}

async function copyText(text) {
    if (navigator.clipboard && window.isSecureContext) {
        await navigator.clipboard.writeText(text);
        return;
    }
    // Fallback for http:// (e.g. local network) where the Clipboard API is blocked.
    const ta = document.createElement('textarea');
    ta.value = text;
    ta.setAttribute('readonly', '');
    ta.style.position = 'fixed';
    ta.style.opacity = '0';
    document.body.appendChild(ta);
    ta.select();
    const ok = document.execCommand('copy');
    ta.remove();
    if (!ok) throw new Error('copy failed');
}

/* ---------- canvas helpers ---------- */

function wrapLines(ctx, text, maxWidth) {
    const lines = [];
    for (const paragraph of String(text).split(/\n+/)) {
        const words = paragraph.trim().split(/\s+/).filter(Boolean);
        let line = '';
        for (const word of words) {
            const next = line ? `${line} ${word}` : word;
            if (line && ctx.measureText(next).width > maxWidth) {
                lines.push(line);
                line = word;
            } else {
                line = next;
            }
        }
        if (line) lines.push(line);
    }
    return lines;
}

function loadImage(src) {
    return new Promise((resolve) => {
        if (!src) return resolve(null);
        const img = new Image();
        img.onload = () => resolve(img);
        img.onerror = () => resolve(null);
        img.src = src;
    });
}

async function ensureFonts() {
    if (!document.fonts) return;
    await Promise.allSettled([
        document.fonts.load(`40px ${FONT_URDU}`, 'حدیث'),
        document.fonts.load(`40px ${FONT_DISPLAY}`, 'حدیث'),
        document.fonts.load(`700 40px ${FONT_LATIN}`, '2026'),
    ]);
}

/**
 * Find the largest font sizes at which the Urdu (and, if room, the Arabic)
 * text fit inside the body box.
 */
function fitBody(ctx, d, width, height) {
    const attempts = d.arabic ? [true, false] : [false];

    for (const withArabic of attempts) {
        for (let urduSize = 46; urduSize >= 24; urduSize -= 2) {
            const urduLH = urduSize * 1.95;
            ctx.font = `${urduSize}px ${FONT_URDU}`;
            const urduLines = wrapLines(ctx, d.urdu, width);

            let arabicSize = 0;
            let arabicLH = 0;
            let arabicLines = [];
            const gap = withArabic ? urduSize * 0.9 : 0;

            if (withArabic) {
                arabicSize = Math.round(urduSize * 0.78);
                arabicLH = arabicSize * 1.85;
                ctx.font = `${arabicSize}px ${FONT_DISPLAY}`;
                arabicLines = wrapLines(ctx, d.arabic, width);
            }

            const total = urduLines.length * urduLH + gap + arabicLines.length * arabicLH;
            // Arabic is a bonus: keep it only while the Urdu stays comfortably large.
            if (total <= height && (!withArabic || urduSize >= 30)) {
                return { urduSize, urduLH, urduLines, arabicSize, arabicLH, arabicLines, gap, total };
            }
        }
    }

    // Last resort: smallest size, clip the Urdu with an ellipsis.
    const urduSize = 24;
    const urduLH = urduSize * 1.95;
    ctx.font = `${urduSize}px ${FONT_URDU}`;
    let urduLines = wrapLines(ctx, d.urdu, width);
    const maxLines = Math.floor(height / urduLH);
    if (urduLines.length > maxLines) {
        urduLines = urduLines.slice(0, maxLines);
        urduLines[maxLines - 1] += ' …';
    }
    return { urduSize, urduLH, urduLines, arabicSize: 0, arabicLH: 0, arabicLines: [], gap: 0, total: urduLines.length * urduLH };
}

function drawPattern(ctx, x, y, w, h) {
    ctx.save();
    ctx.beginPath();
    ctx.rect(x, y, w, h);
    ctx.clip();
    ctx.strokeStyle = 'rgba(255,255,255,0.06)';
    ctx.lineWidth = 1;
    for (let i = x; i <= x + w; i += 40) {
        ctx.beginPath();
        ctx.moveTo(i, y);
        ctx.lineTo(i, y + h);
        ctx.stroke();
    }
    for (let j = y; j <= y + h; j += 40) {
        ctx.beginPath();
        ctx.moveTo(x, j);
        ctx.lineTo(x + w, j);
        ctx.stroke();
    }
    ctx.restore();
}

function roundRect(ctx, x, y, w, h, r) {
    ctx.beginPath();
    ctx.moveTo(x + r, y);
    ctx.arcTo(x + w, y, x + w, y + h, r);
    ctx.arcTo(x + w, y + h, x, y + h, r);
    ctx.arcTo(x, y + h, x, y, r);
    ctx.arcTo(x, y, x + w, y, r);
    ctx.closePath();
}

async function renderPost(d) {
    await ensureFonts();
    const logo = await loadImage(d.logo);

    const canvas = document.createElement('canvas');
    canvas.width = SIZE;
    canvas.height = SIZE;
    const ctx = canvas.getContext('2d');
    ctx.direction = 'rtl';
    ctx.textBaseline = 'middle';

    // Background
    ctx.fillStyle = COLORS.tealDark;
    ctx.fillRect(0, 0, SIZE, SIZE);
    drawPattern(ctx, 0, 0, SIZE, SIZE);

    // Header band
    const headerH = 190;
    const grad = ctx.createLinearGradient(0, 0, SIZE, headerH);
    grad.addColorStop(0, COLORS.teal);
    grad.addColorStop(1, COLORS.tealDark);
    ctx.fillStyle = grad;
    ctx.fillRect(0, 0, SIZE, headerH);

    ctx.textAlign = 'center';
    ctx.fillStyle = '#ffffff';
    ctx.font = `bold 58px ${FONT_DISPLAY}`;
    ctx.fillText(d.heading, SIZE / 2, 78);

    ctx.fillStyle = 'rgba(255,255,255,0.8)';
    ctx.font = `28px ${FONT_URDU}`;
    ctx.fillText([d.date, d.hijri].filter(Boolean).join('  •  '), SIZE / 2, 146);

    ctx.fillStyle = COLORS.gold;
    ctx.fillRect(0, headerH - 6, SIZE, 6);

    // Content card
    const cardX = 50;
    const cardY = headerH + 34;
    const cardW = SIZE - cardX * 2;
    const footerH = 120;
    const cardH = SIZE - cardY - footerH - 10;

    ctx.save();
    ctx.shadowColor = 'rgba(0,0,0,0.35)';
    ctx.shadowBlur = 40;
    ctx.shadowOffsetY = 14;
    ctx.fillStyle = COLORS.cream;
    roundRect(ctx, cardX, cardY, cardW, cardH, 34);
    ctx.fill();
    ctx.restore();

    // Decorative quote marks
    ctx.fillStyle = 'rgba(11,107,94,0.12)';
    ctx.font = `bold 150px Georgia, serif`;
    ctx.textAlign = 'right';
    ctx.fillText('”', cardX + cardW - 30, cardY + 70);
    ctx.textAlign = 'left';
    ctx.fillText('“', cardX + 30, cardY + cardH - 50);

    // Body text (auto-fit)
    const refH = 70;
    const bodyX = cardX + PAD;
    const bodyW = cardW - PAD * 2;
    const bodyTop = cardY + 60;
    const bodyH = cardH - 60 - refH - 60;
    const fit = fitBody(ctx, d, bodyW, bodyH);

    let y = bodyTop + (bodyH - fit.total) / 2;
    ctx.textAlign = 'center';

    ctx.fillStyle = COLORS.ink;
    ctx.font = `${fit.urduSize}px ${FONT_URDU}`;
    for (const line of fit.urduLines) {
        ctx.fillText(line, SIZE / 2, y + fit.urduLH / 2);
        y += fit.urduLH;
    }

    if (fit.arabicLines.length) {
        y += fit.gap;
        ctx.fillStyle = COLORS.teal;
        ctx.font = `${fit.arabicSize}px ${FONT_DISPLAY}`;
        for (const line of fit.arabicLines) {
            ctx.fillText(line, SIZE / 2, y + fit.arabicLH / 2);
            y += fit.arabicLH;
        }
    }

    // Reference pill
    if (d.reference) {
        ctx.font = `bold 28px ${FONT_URDU}`;
        const refW = Math.min(bodyW, ctx.measureText(d.reference).width + 70);
        const refY = cardY + cardH - refH - 24;
        ctx.fillStyle = 'rgba(11,107,94,0.1)';
        roundRect(ctx, (SIZE - refW) / 2, refY, refW, 60, 30);
        ctx.fill();
        ctx.fillStyle = COLORS.teal;
        ctx.fillText(d.reference, SIZE / 2, refY + 30);
    }

    // Footer: logo + site name + url
    const footY = SIZE - footerH / 2 - 6;
    ctx.textAlign = 'right';
    let nameRight = SIZE - 60;
    if (logo) {
        const s = 70;
        ctx.save();
        ctx.beginPath();
        ctx.arc(SIZE - 60 - s / 2, footY, s / 2, 0, Math.PI * 2);
        ctx.closePath();
        ctx.fillStyle = '#fff';
        ctx.fill();
        ctx.clip();
        // contain (not cover) so wide calligraphy logos are not cropped
        const ratio = Math.min((s - 10) / logo.width, (s - 10) / logo.height);
        const lw = logo.width * ratio;
        const lh = logo.height * ratio;
        ctx.drawImage(logo, SIZE - 60 - s / 2 - lw / 2, footY - lh / 2, lw, lh);
        ctx.restore();
        nameRight -= s + 20;
    }
    ctx.fillStyle = '#ffffff';
    ctx.font = `bold 36px ${FONT_DISPLAY}`;
    ctx.fillText(d.site, nameRight, footY);

    ctx.direction = 'ltr';
    ctx.textAlign = 'left';
    ctx.fillStyle = COLORS.gold;
    ctx.font = `600 24px ${FONT_LATIN}`;
    ctx.fillText(d.url, 60, footY);

    return canvas;
}

function canvasToBlob(canvas) {
    return new Promise((resolve, reject) => {
        canvas.toBlob((b) => (b ? resolve(b) : reject(new Error('toBlob failed'))), 'image/png');
    });
}

function downloadBlob(blob, filename) {
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = filename;
    document.body.appendChild(a);
    a.click();
    a.remove();
    setTimeout(() => URL.revokeObjectURL(url), 4000);
}

/* ---------- wiring ---------- */

function flash(btn, text, ms = 1800) {
    const label = btn.querySelector('[data-label]');
    if (!label) return;
    if (!btn.dataset.original) btn.dataset.original = label.textContent;
    label.textContent = text;
    clearTimeout(btn._flashTimer);
    btn._flashTimer = setTimeout(() => {
        label.textContent = btn.dataset.original;
    }, ms);
}

async function onCopy(btn) {
    const d = readData();
    if (!d) return;
    try {
        await copyText(buildCopyText(d));
        flash(btn, 'کاپی ہو گیا ✓');
    } catch {
        flash(btn, 'کاپی نہیں ہو سکا');
    }
}

async function onImage(btn) {
    const d = readData();
    if (!d || btn.classList.contains('is-busy')) return;

    btn.classList.add('is-busy');
    btn.disabled = true;
    flash(btn, 'تصویر بن رہی ہے…', 60000);

    try {
        const blob = await canvasToBlob(await renderPost(d));
        downloadBlob(blob, d.file || 'hadith.png');
        flash(btn, 'محفوظ ہو گئی ✓');
    } catch {
        flash(btn, 'تصویر نہیں بن سکی');
    } finally {
        btn.classList.remove('is-busy');
        btn.disabled = false;
    }
}

/** Entry point, called from app.js after this module is lazily imported. */
export function handleClick(btn) {
    if (btn.hasAttribute('data-hadith-copy')) return onCopy(btn);
    if (btn.hasAttribute('data-hadith-image')) return onImage(btn);
}

// Exposed for previewing in the browser console: hadithPost.preview()
export async function previewHadithPost() {
    const d = readData();
    return d ? (await renderPost(d)).toDataURL('image/png') : null;
}
