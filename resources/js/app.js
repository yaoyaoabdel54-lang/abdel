

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const photoInput = document.querySelector('[data-photo-input]');
const photoPreview = document.querySelector('#photo-preview');
const photoPlaceholder = document.querySelector('#photo-placeholder');

if (photoInput instanceof HTMLInputElement && photoPreview instanceof HTMLImageElement) {
    photoInput.addEventListener('change', () => {
        const [file] = photoInput.files ?? [];

        if (!file) {
            return;
        }

        photoPreview.src = URL.createObjectURL(file);
        photoPreview.hidden = false;

        if (photoPlaceholder instanceof HTMLElement) {
            photoPlaceholder.hidden = true;
        }
    });
}

const documentsInput = document.querySelector('[data-documents-input]');
const selectedFiles = document.querySelector('[data-selected-files]');
const documentDropzone = documentsInput?.closest('.document-dropzone');

if (documentsInput instanceof HTMLInputElement && selectedFiles instanceof HTMLElement) {
    const updateSelectedFiles = () => {
        const files = Array.from(documentsInput.files ?? []);

        selectedFiles.textContent = files.length
            ? `${files.length} fichier${files.length > 1 ? 's' : ''} sélectionné${files.length > 1 ? 's' : ''} : ${files.map((file) => file.name).join(', ')}`
            : '';
    };

    documentsInput.addEventListener('change', updateSelectedFiles);

    if (documentDropzone instanceof HTMLElement) {
        documentDropzone.addEventListener('dragover', (event) => {
            event.preventDefault();
            documentDropzone.classList.add('is-dragging');
        });

        documentDropzone.addEventListener('dragleave', () => {
            documentDropzone.classList.remove('is-dragging');
        });

        documentDropzone.addEventListener('drop', (event) => {
            event.preventDefault();
            documentDropzone.classList.remove('is-dragging');

            if (event.dataTransfer?.files.length) {
                documentsInput.files = event.dataTransfer.files;
                updateSelectedFiles();
            }
        });
    }
}

document.querySelectorAll('[data-dismiss-flash]').forEach((button) => {
    button.addEventListener('click', () => button.closest('.flash-message')?.remove());
});

document.querySelectorAll('form[data-confirm-delete]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        const name = form.getAttribute('data-confirm-delete') ?? 'cet élément';

        if (!window.confirm(`Supprimer définitivement « ${name} » ?`)) {
            event.preventDefault();
        }
    });
});

document.querySelectorAll('.student-form').forEach((form) => {
    form.addEventListener('submit', () => {
        const submitButton = form.querySelector('button[type="submit"]');

        if (submitButton instanceof HTMLButtonElement) {
            submitButton.disabled = true;
            submitButton.setAttribute('aria-busy', 'true');
        }
    });
});
