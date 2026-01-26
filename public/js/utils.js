class FormValidator {
    constructor(formId) {
        this.form = document.getElementById(formId);
        if(!this.form) return;
        
        this.form.addEventListener('submit', (e) => this.validate(e));
    }

    validate(e) {
        let isValid = true;
        this.clearErrors();

        // Required fields
        this.form.querySelectorAll('[required]').forEach(input => {
            if (!input.value.trim()) {
                this.showError(input, 'This field is required');
                isValid = false;
            }
        });

        // Date logic: End > Start
        const start = this.form.querySelector('[name="start_date"]');
        const end = this.form.querySelector('[name="end_date"]');
        if (start && end && start.value && end.value) {
            if (new Date(start.value) >= new Date(end.value)) {
                this.showError(end, 'End date must be after start date');
                isValid = false;
            }
        }

        if (!isValid) e.preventDefault();
    }

    showError(input, message) {
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-msg'; 
        errorDiv.style.color = 'var(--color-danger)';
        errorDiv.style.fontSize = '0.875rem';
        errorDiv.style.marginTop = '0.25rem';
        errorDiv.innerText = message;
        input.parentNode.appendChild(errorDiv);
        input.style.borderColor = 'var(--color-danger)';
    }

    clearErrors() {
        this.form.querySelectorAll('.error-msg').forEach(el => el.remove());
        this.form.querySelectorAll('input').forEach(el => el.style.borderColor = '');
    }
}
