// contact.js - version mise à jour pour gérer les messages PHP
class ContactForm {
    constructor() {
        this.form = document.getElementById('contactForm');
        if (!this.form) {
            console.log('Formulaire contact non trouvé - arrêt de l initialisation');
            return;
        }
        
        this.submitBtn = this.form.querySelector('button[type="submit"]');
        this.init();
        this.checkForPhpMessages();
    }

    init() {
        if (!this.form) return;
        
        this.form.addEventListener('submit', (e) => this.handleSubmit(e));
        this.setupRealTimeValidation();
        this.setupInputAnimations();
    }

    checkForPhpMessages() {
        // Vérifier s'il y a des messages PHP à afficher
        const successElement = document.getElementById('php-success-message');
        const errorElement = document.getElementById('php-error-message');
        const validationErrorsElement = document.getElementById('php-validation-errors');
        
        if (successElement) {
            const message = successElement.getAttribute('data-message');
            if (message) {
                // Attendre que le DOM soit complètement chargé
                setTimeout(() => {
                    this.showNotification(message, 'success');
                    // Supprimer l'élément après affichage
                    successElement.remove();
                }, 100);
            }
        }
        
        if (errorElement) {
            const message = errorElement.getAttribute('data-message');
            if (message) {
                setTimeout(() => {
                    this.showNotification(message, 'error');
                    errorElement.remove();
                }, 100);
            }
        }
        
        if (validationErrorsElement) {
            try {
                const errors = JSON.parse(validationErrorsElement.getAttribute('data-errors'));
                if (Array.isArray(errors) && errors.length > 0) {
                    setTimeout(() => {
                        this.showNotification(errors.join(' '), 'error');
                        validationErrorsElement.remove();
                    }, 100);
                }
            } catch (e) {
                console.error('Erreur parsing JSON des erreurs:', e);
            }
        }
    }

    setupRealTimeValidation() {
        if (!this.form) return;
        
        const fields = this.form.querySelectorAll('input, textarea');
        
        fields.forEach(field => {
            field.addEventListener('blur', () => this.validateField(field));
            field.addEventListener('input', () => {
                this.clearFieldError(field);
                if (field.hasAttribute('required') || field.value.trim()) {
                    this.validateField(field);
                }
            });
        });

        // Validation spécifique pour le téléphone
        const phoneField = document.getElementById('phone');
        if (phoneField) {
            phoneField.addEventListener('input', (e) => {
                let value = e.target.value.replace(/\s/g, '').replace(/[^0-9+]/g, '');
                
                if (value.startsWith('0') && value.length > 1) {
                    value = value.substring(0, 10);
                    let formatted = '';
                    for (let i = 0; i < value.length; i++) {
                        if (i === 2 || i === 4 || i === 6 || i === 8) {
                            formatted += ' ';
                        }
                        formatted += value[i];
                    }
                    e.target.value = formatted.trim();
                } else if (value.startsWith('+33') && value.length > 3) {
                    value = value.substring(0, 12);
                    let formatted = value.substring(0, 3) + ' ';
                    const rest = value.substring(3);
                    for (let i = 0; i < rest.length; i++) {
                        if (i === 1 || i === 3 || i === 5 || i === 7) {
                            formatted += ' ';
                        }
                        formatted += rest[i];
                    }
                    e.target.value = formatted.trim();
                }
                
                this.validateField(e.target);
            });

            phoneField.addEventListener('blur', () => this.validateField(phoneField));
        }

        // Validation email
        const emailField = document.getElementById('email');
        if (emailField) {
            emailField.addEventListener('input', () => {
                if (emailField.value.trim()) {
                    this.validateField(emailField);
                }
            });
            emailField.addEventListener('blur', () => this.validateField(emailField));
        }
    }

    setupInputAnimations() {
        if (!this.form) return;
        
        const fields = this.form.querySelectorAll('input, textarea');
        
        fields.forEach(field => {
            if (field.value.trim()) {
                field.classList.add('has-value');
            }

            field.addEventListener('focus', () => {
                field.classList.add('focused');
            });
            
            field.addEventListener('blur', () => {
                field.classList.remove('focused');
                field.classList.toggle('has-value', !!field.value.trim());
            });

            field.addEventListener('input', () => {
                field.classList.toggle('has-value', !!field.value.trim());
            });
        });
    }

    validateField(field) {
        const errorElement = this.getErrorElement(field);
        let isValid = true;
        
        if (field.hasAttribute('required') && !field.value.trim()) {
            this.showError(field, 'Ce champ est obligatoire');
            isValid = false;
        }
        else if (field.type === 'email' && field.value.trim()) {
            if (!this.isValidEmail(field.value)) {
                this.showError(field, 'Veuillez entrer un email valide (ex: exemple@email.com)');
                isValid = false;
            } else {
                this.showSuccess(field);
            }
        }
        else if (field.id === 'phone' && field.value.trim()) {
            if (!this.isValidPhone(field.value)) {
                this.showError(field, 'Veuillez entrer un numéro de téléphone valide (ex: 06 12 34 56 78 ou +33 6 12 34 56 78)');
                isValid = false;
            } else {
                this.showSuccess(field);
            }
        }
        else if (field.value.trim()) {
            this.showSuccess(field);
        } else {
            this.clearFieldError(field);
        }
        
        return isValid;
    }

    getErrorElement(field) {
        let errorElement = field.nextElementSibling?.classList.contains('error-message') 
            ? field.nextElementSibling 
            : null;
        
        if (!errorElement) {
            errorElement = field.parentElement.querySelector('.error-message');
        }
        
        return errorElement;
    }

    showError(field, message) {
        let errorElement = this.getErrorElement(field);
        
        if (!errorElement) {
            errorElement = document.createElement('span');
            errorElement.className = 'error-message';
            field.parentNode.appendChild(errorElement);
        }
        
        errorElement.textContent = message;
        errorElement.style.display = 'block';
        
        field.classList.add('error');
        field.classList.remove('success');
        field.parentElement.classList.add('error');
        field.parentElement.classList.remove('success');
    }

    showSuccess(field) {
        const errorElement = this.getErrorElement(field);
            
        if (errorElement) {
            errorElement.style.display = 'none';
        }
        
        field.classList.add('success');
        field.classList.remove('error');
        field.parentElement.classList.add('success');
        field.parentElement.classList.remove('error');
    }

    clearFieldError(field) {
        const errorElement = this.getErrorElement(field);
            
        if (errorElement) {
            errorElement.style.display = 'none';
        }
        
        field.classList.remove('error', 'success');
        field.parentElement.classList.remove('error', 'success');
    }

    isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    isValidPhone(phone) {
        const cleanedPhone = phone.replace(/\s/g, '');
        const phoneRegex = /^(?:(?:\+|00)33\s?|0)[1-9](?:[\s.-]?\d{2}){4}$/;
        return phoneRegex.test(cleanedPhone);
    }

    async handleSubmit(e) {
        e.preventDefault();
        
        if (!this.form) return;
        
        this.animateButton();
        
        // Validation de tous les champs requis
        const requiredFields = ['name', 'email', 'message'];
        
        let isValid = true;
        let firstErrorField = null;

        requiredFields.forEach(fieldName => {
            const field = document.getElementById(fieldName);
            if (field && !this.validateField(field)) {
                isValid = false;
                if (!firstErrorField) {
                    firstErrorField = field;
                }
            }
        });

        // Validation optionnelle du téléphone s'il est rempli
        const phoneField = document.getElementById('phone');
        if (phoneField && phoneField.value.trim() && !this.validateField(phoneField)) {
            isValid = false;
            if (!firstErrorField) {
                firstErrorField = phoneField;
            }
        }

        if (!isValid && firstErrorField) {
            firstErrorField.scrollIntoView({ behavior: 'smooth', block: 'center' });
            firstErrorField.focus();
            this.showNotification('Veuillez corriger les erreurs dans le formulaire', 'error');
            this.resetButton();
            return;
        }

        // Soumettre le formulaire normalement (redirection PHP)
        this.setButtonState('loading');
        this.form.submit();
    }

    animateButton() {
        if (!this.submitBtn) return;
        this.submitBtn.style.transform = 'scale(0.95)';
        setTimeout(() => {
            if (this.submitBtn) {
                this.submitBtn.style.transform = 'scale(1)';
            }
        }, 150);
    }

    setButtonState(state) {
        if (!this.submitBtn) return;
        
        const btnText = this.submitBtn.querySelector('.btn-text');
        const btnLoading = this.submitBtn.querySelector('.btn-loading');
        
        if (state === 'loading') {
            if (btnText) btnText.style.display = 'none';
            if (btnLoading) btnLoading.style.display = 'flex';
            this.submitBtn.disabled = true;
            this.submitBtn.classList.add('loading');
        }
    }

    resetButton() {
        if (!this.submitBtn) return;
        
        const btnText = this.submitBtn.querySelector('.btn-text');
        const btnLoading = this.submitBtn.querySelector('.btn-loading');
        
        if (btnText) btnText.style.display = 'flex';
        if (btnLoading) btnLoading.style.display = 'none';
        this.submitBtn.disabled = false;
        this.submitBtn.classList.remove('loading');
        this.submitBtn.style.transform = 'scale(1)';
    }

    showNotification(message, type) {
        const existingNotifications = document.querySelectorAll('.notification');
        existingNotifications.forEach(notification => notification.remove());

        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.innerHTML = `
            <div class="notification-content">
                <div class="notification-icon">
                    ${type === 'success' ? '✓' : '✗'}
                </div>
                <div class="notification-body">
                    <div class="notification-title">
                        ${type === 'success' ? 'Succès !' : 'Erreur !'}
                    </div>
                    <div class="notification-message">${message}</div>
                </div>
                <button class="notification-close" aria-label="Fermer la notification">&times;</button>
            </div>
        `;

        document.body.appendChild(notification);

        setTimeout(() => {
            notification.classList.add('show');
        }, 10);

        const duration = type === 'success' ? 8000 : 6000;
        const autoRemove = setTimeout(() => {
            this.removeNotification(notification);
        }, duration);

        const closeBtn = notification.querySelector('.notification-close');
        if (closeBtn) {
            closeBtn.addEventListener('click', () => {
                clearTimeout(autoRemove);
                this.removeNotification(notification);
            });
        }

        notification.addEventListener('click', (e) => {
            if (e.target === notification) {
                clearTimeout(autoRemove);
                this.removeNotification(notification);
            }
        });
    }

    removeNotification(notification) {
        notification.classList.remove('show');
        notification.classList.add('hide');
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 300);
    }
}

// CSS dynamique
const contactFormStyles = document.createElement('style');
contactFormStyles.textContent = `
    .error-message {
        color: #ef4444;
        font-size: 0.875rem;
        margin-top: 0.5rem;
        display: none;
    }

    .form-group {
        position: relative;
        transition: all 0.3s ease;
    }

    .form-group.success input,
    .form-group.success textarea {
        border-color: #10b981 !important;
        box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.1);
    }

    .form-group.error input,
    .form-group.error textarea {
        border-color: #ef4444 !important;
        box-shadow: 0 0 0 2px rgba(239, 68, 68, 0.1);
    }

    select.has-value {
        color: #1f2937;
    }

    select:not(.has-value) {
        color: #6b7280;
    }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }
    
    .notification {
        position: fixed;
        top: 24px;
        right: 24px;
        width: 380px;
        max-width: calc(100vw - 48px);
        background: white;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15), 0 2px 8px rgba(0, 0, 0, 0.08);
        z-index: 999999;
        transform: translateX(420px) translateY(0);
        opacity: 0;
        transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        overflow: hidden;
        border-left: 5px solid;
    }
    
    .notification.show {
        transform: translateX(0) translateY(0);
        opacity: 1;
    }
    
    .notification.hide {
        transform: translateX(420px) translateY(0);
        opacity: 0;
    }
    
    .notification-success {
        border-left-color: #10b981;
        background: linear-gradient(to right, #f0fdf4, #f0f9f4);
    }
    
    .notification-error {
        border-left-color: #ef4444;
        background: linear-gradient(to right, #fef2f2, #fef2f2);
    }
    
    .notification-content {
        padding: 20px;
        display: flex;
        align-items: flex-start;
        gap: 16px;
    }
    
    .notification-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        font-weight: bold;
        flex-shrink: 0;
    }
    
    .notification-success .notification-icon {
        background: #d1fae5;
        color: #065f46;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
    }
    
    .notification-error .notification-icon {
        background: #fee2e2;
        color: #991b1b;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
    }
    
    .notification-body {
        flex: 1;
        min-width: 0;
    }
    
    .notification-title {
        font-weight: 700;
        font-size: 16px;
        margin-bottom: 4px;
        letter-spacing: 0.3px;
    }
    
    .notification-success .notification-title {
        color: #065f46;
    }
    
    .notification-error .notification-title {
        color: #991b1b;
    }
    
    .notification-message {
        font-size: 14px;
        line-height: 1.5;
        color: #374151;
        opacity: 0.9;
    }
    
    .notification-close {
        background: none;
        border: none;
        font-size: 22px;
        cursor: pointer;
        color: #9ca3af;
        opacity: 0.7;
        transition: all 0.2s ease;
        padding: 4px;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        margin: -8px -8px -8px auto;
        flex-shrink: 0;
    }
    
    .notification-close:hover {
        opacity: 1;
        color: #6b7280;
        background: rgba(0, 0, 0, 0.05);
    }
    
    .btn.loading {
        pointer-events: none;
        opacity: 0.7;
    }

    .btn-loading {
        display: none;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-loading svg {
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    input#phone {
        letter-spacing: 0.5px;
    }

    [data-theme="dark"] .notification-success {
        border-left-color: #10b981;
        background: linear-gradient(to right, #0f2a1f, #0f241c);
    }
    
    [data-theme="dark"] .notification-error {
        border-left-color: #ef4444;
        background: linear-gradient(to right, #2a0f0f, #251010);
    }
    
    [data-theme="dark"] .notification-success .notification-icon {
        background: rgba(16, 185, 129, 0.2);
        color: #10b981;
    }
    
    [data-theme="dark"] .notification-error .notification-icon {
        background: rgba(239, 68, 68, 0.2);
        color: #ef4444;
    }
    
    [data-theme="dark"] .notification-message {
        color: #e5e7eb;
    }
    
    [data-theme="dark"] .notification-close {
        color: #9ca3af;
    }
    
    [data-theme="dark"] .notification-close:hover {
        color: #d1d5db;
        background: rgba(255, 255, 255, 0.1);
    }
`;
document.head.appendChild(contactFormStyles);

// Initialisation
document.addEventListener('DOMContentLoaded', () => {
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        new ContactForm();
        
        // Ajout d'un effet de vibration sur les erreurs
        const originalShowError = ContactForm.prototype.showError;
        ContactForm.prototype.showError = function(field, message) {
            originalShowError.call(this, field, message);
            if ('vibrate' in navigator) {
                navigator.vibrate(100);
            }
        };
        
        console.log('ContactForm initialisé avec succès - gestion des messages PHP activée');
    } else {
        console.log('Formulaire contact non trouvé - initialisation ignorée');
    }
});