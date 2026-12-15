import 'bootstrap/dist/js/bootstrap.bundle.min.js';
import Choices from 'choices.js';
import 'choices.js/public/assets/styles/choices.min.css';

window.Choices = Choices;

const dashboardShell = document.querySelector('[data-dashboard-shell]');
const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
const compactSidebarMedia = window.matchMedia('(max-width: 720px)');
const compactSidebarStorageKey = 'dashboard-sidebar-compact';

const setSidebarCompact = (isCompact, persist = true) => {
    if (!dashboardShell || !sidebarToggle) {
        return;
    }

    dashboardShell.classList.toggle('sidebar-compact', isCompact);
    sidebarToggle.setAttribute('aria-pressed', isCompact ? 'true' : 'false');
    sidebarToggle.setAttribute(
        'aria-label',
        isCompact ? 'Expand sidebar' : 'Collapse sidebar',
    );
    sidebarToggle.setAttribute('title', isCompact ? 'Expand sidebar' : 'Collapse sidebar');

    const sidebarToggleIcon = sidebarToggle.querySelector('i');
    if (!sidebarToggleIcon) {
        throw new Error('The sidebar toggle button is missing its icon.');
    }

    sidebarToggleIcon.classList.toggle('fa-angles-left', !isCompact);
    sidebarToggleIcon.classList.toggle('fa-angles-right', isCompact);

    if (persist) {
        localStorage.setItem(compactSidebarStorageKey, isCompact ? 'true' : 'false');
    }
};

if (dashboardShell && sidebarToggle) {
    const savedCompactState = localStorage.getItem(compactSidebarStorageKey);
    setSidebarCompact(
        compactSidebarMedia.matches || savedCompactState === 'true',
        false,
    );

    sidebarToggle.addEventListener('click', () => {
        setSidebarCompact(!dashboardShell.classList.contains('sidebar-compact'));
    });

    compactSidebarMedia.addEventListener('change', (event) => {
        setSidebarCompact(
            event.matches || localStorage.getItem(compactSidebarStorageKey) === 'true',
            false,
        );
    });
}

const submitAnimationForms = document.querySelectorAll('[data-submit-animation-form]');
const submitAnimationOverlay = document.querySelector('[data-submit-animation-overlay]');

if (submitAnimationForms.length > 0 && !submitAnimationOverlay) {
    throw new Error('A submit-animation form requires a submit-animation overlay.');
}

submitAnimationForms.forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (form.dataset.submitting === 'true') {
            event.preventDefault();

            return;
        }

        form.dataset.submitting = 'true';
        form.setAttribute('aria-busy', 'true');
        submitAnimationOverlay.classList.remove('d-none');
        submitAnimationOverlay.setAttribute('aria-hidden', 'false');
        document.body.classList.add('overflow-hidden');
    });
});

document.querySelector('[data-theme-toggle]')?.addEventListener('click', () => {
    const nextTheme = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-bs-theme', nextTheme);
    localStorage.setItem('dashboard-theme', nextTheme);
});

const savedTheme = localStorage.getItem('dashboard-theme');
if (savedTheme === 'dark' || savedTheme === 'light') {
    document.documentElement.setAttribute('data-bs-theme', savedTheme);
}

document.querySelectorAll('[data-select-all]').forEach((selectAll) => {
    const form = selectAll.closest('form');

    if (!form) {
        throw new Error('The select-all checkbox must be inside a form.');
    }

    const updateBulkDeleteVisibility = () => {
        const selectedCount = form.querySelectorAll('input[name="ids[]"]:checked').length;
        const bulkDeleteButton = form.querySelector('[data-bulk-delete-button]');

        if (!bulkDeleteButton) {
            throw new Error('The bulk-delete form is missing its button.');
        }

        bulkDeleteButton.hidden = selectedCount === 0;
        selectAll.checked = selectedCount > 0
            && selectedCount === form.querySelectorAll('input[name="ids[]"]').length;
        selectAll.indeterminate = selectedCount > 0 && !selectAll.checked;
    };

    selectAll.addEventListener('change', () => {
        form.querySelectorAll(selectAll.dataset.selectAll).forEach((checkbox) => {
            checkbox.checked = selectAll.checked;
        });

        updateBulkDeleteVisibility();
    });

    form.addEventListener('change', (event) => {
        if (event.target instanceof HTMLInputElement && event.target.name === 'ids[]') {
            updateBulkDeleteVisibility();
        }
    });

    form.addEventListener('submit', (event) => {
        if (!window.confirm('Delete the selected records? This action cannot be undone.')) {
            event.preventDefault();
        }
    });

    updateBulkDeleteVisibility();
});
