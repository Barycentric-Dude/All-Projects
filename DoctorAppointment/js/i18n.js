window.__translations = {};
window.__currentLang = 'en';

function __(key, fallback) {
    if (window.__translations && window.__translations[key]) {
        return window.__translations[key];
    }
    return fallback || key;
}

async function i18nInit(lang) {
    let targetLang = lang || localStorage.getItem('preferred_lang') || '';
    let url = 'api/lang.php' + (targetLang ? '?lang=' + targetLang : '');

    try {
        const res = await fetch(url);
        const data = await res.json();
        window.__translations = data;
        window.__currentLang = data._lang || 'en';
    } catch (_) {
        console.error('i18n: Failed to load translations');
    }

    replaceI18nAttributes();
    updateLanguageSwitcher();
}

function replaceI18nAttributes() {
    document.querySelectorAll('[data-i18n]').forEach(el => {
        const key = el.dataset.i18n;
        const translation = __(key);
        if (translation && translation !== key) {
            if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') {
                if (el.dataset.i18nTarget === 'placeholder') {
                    el.placeholder = translation;
                }
            } else if (el.tagName === 'META') {
                el.content = translation;
            } else {
                el.textContent = translation;
            }
        }
    });
}

function updateLanguageSwitcher() {
    document.querySelectorAll('.lang-switcher').forEach(sw => {
        if (sw.tagName === 'SELECT') {
            sw.value = window.__currentLang;
        } else {
            sw.querySelectorAll('.lang-option').forEach(opt => {
                opt.classList.toggle('active', opt.dataset.lang === window.__currentLang);
            });
        }
    });
}

function switchLanguage(lang) {
    if (!['en', 'hi', 'mr'].includes(lang)) return;
    localStorage.setItem('preferred_lang', lang);
    window.__currentLang = lang;
    i18nInit(lang);
}
