function resizeTextarea(textarea) {
    textarea.style.height = 'auto';
    textarea.style.height = `${textarea.scrollHeight}px`;
}

function initTextareaAutosize(root = document) {
    root.querySelectorAll('textarea').forEach((textarea) => {
        if (textarea.dataset.autosizeBound === 'true') {
            resizeTextarea(textarea);
            return;
        }

        textarea.dataset.autosizeBound = 'true';
        textarea.addEventListener('input', () => resizeTextarea(textarea));
        resizeTextarea(textarea);
    });
}

document.addEventListener('DOMContentLoaded', () => initTextareaAutosize());
document.addEventListener('turbo:load', () => initTextareaAutosize());
document.addEventListener('turbo:render', () => initTextareaAutosize());
