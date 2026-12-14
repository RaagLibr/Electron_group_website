const fs = require('fs');
const path = require('path');
const { renderPhpTemplate } = require('../server');

const ROOT = path.resolve(__dirname, '..');

const STATIC_FORM_SCRIPT = `
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form.sidebar-contact-form').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var firstNameInput = form.querySelector('input[name="first_name"]');
            var emailInput = form.querySelector('input[name="email"]');
            var firstName = firstNameInput ? firstNameInput.value.trim() : '';
            var email = emailInput ? emailInput.value.trim() : '';
            var existingAlert = form.parentNode.querySelector('.alert');
            if (existingAlert) existingAlert.remove();

            var alertBox = document.createElement('div');
            if (!firstName || !email || !/^[^\\s@]+@[^\\s@]+\\.[^\\s@]+$/.test(email)) {
                alertBox.className = 'alert alert-danger';
                alertBox.textContent = 'Please provide your name and a valid email address.';
            } else {
                alertBox.className = 'alert alert-success';
                alertBox.textContent = 'Thank you, ' + firstName + '! Your inquiry has been noted. For immediate assistance, email info@electrongroup.com or call +91 99200 77766.';
                form.reset();
            }
            form.parentNode.insertBefore(alertBox, form);
        });
    });
});
</script>
`;

/**
 * Rewrite internal .php page references to .html while preserving query strings and external URLs.
 */
function rewritePhpLinks(html) {
    return html
        .replace(/((?:href|action)\s*=\s*["'])([a-zA-Z0-9_-]+)\.php([?#][^"']*)?(["'])/g, '$1$2.html$3$4')
        .replace(/(link\s*:\s*["'])([a-zA-Z0-9_-]+)\.php([?#][^"']*)?(["'])/g, '$1$2.html$3$4')
        .replace(/(window\.location\.href\s*=\s*`?)([a-zA-Z0-9_-]+)\.php/g, '$1$2.html')
        .replace(/([a-zA-Z0-9_-]+)\.php(\?product=)/g, '$1.html$2');
}

function buildAll() {
    const phpFiles = fs.readdirSync(ROOT).filter((name) => name.endsWith('.php'));
    let builtCount = 0;

    for (const file of phpFiles) {
        const srcPath = path.join(ROOT, file);
        const outName = file.replace(/\.php$/i, '.html');
        const outPath = path.join(ROOT, outName);

        let html = renderPhpTemplate(srcPath, {
            query: {},
            body: {},
            reqPath: '/' + outName
        });

        html = rewritePhpLinks(html);
        html = html.replace('</body>', STATIC_FORM_SCRIPT + '\n</body>');

        fs.writeFileSync(outPath, html, 'utf-8');
        builtCount += 1;
    }

    console.log(`Generated ${builtCount} static HTML pages for GitHub Pages.`);
}

buildAll();
