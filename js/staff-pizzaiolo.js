// staff-pizzaiolo.js
class PizzaioloForm {
    constructor() {
        this.form = document.getElementById('pizzaioloForm');
        if (!this.form) {
            console.log('Formulaire pizzaiolo non trouvé - arrêt de l initialisation');
            return;
        }
        
        this.submitBtn = this.form.querySelector('button[type="submit"]');
        this.init();
    }

    init() {
        if (!this.form) return;
        
        this.form.addEventListener('submit', (e) => this.handleSubmit(e));
        this.setupRealTimeValidation();
        this.setupInputAnimations();
        this.setupDateValidation();
    }

    setupRealTimeValidation() {
        if (!this.form) return;
        
        const fields = this.form.querySelectorAll('input, select, textarea');
        
        fields.forEach(field => {
            field.addEventListener('blur', () => this.validateField(field));
            field.addEventListener('input', () => {
                this.clearFieldError(field);
                if (field.hasAttribute('required') || field.value.trim()) {
                    this.validateField(field);
                }
            });

            if (field.tagName === 'SELECT') {
                field.addEventListener('change', () => {
                    if (field.hasAttribute('required') || field.value.trim()) {
                        this.validateField(field);
                    }
                });
            }
        });

        // Validation spécifique pour le téléphone
        const phoneField = document.getElementById('telephone');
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

        // Validation date
        const dateField = document.getElementById('date_debut');
        if (dateField) {
            dateField.addEventListener('change', () => this.validateField(dateField));
            dateField.addEventListener('blur', () => this.validateField(dateField));
        }
    }

    setupDateValidation() {
        const dateField = document.getElementById('date_debut');
        if (dateField) {
            const today = new Date().toISOString().split('T')[0];
            dateField.setAttribute('min', today);
            
            dateField.addEventListener('change', () => {
                this.validateDateField(dateField);
            });
        }
    }

    setupInputAnimations() {
        if (!this.form) return;
        
        const fields = this.form.querySelectorAll('input, select, textarea');
        
        fields.forEach(field => {
            if (field.value.trim()) {
                field.classList.add('has-value');
            }

            field.addEventListener('focus', () => {
                field.classList.add('focused');
            });
            
            field.addEventListener('blur', () => {
                field.classList.remove('focused');
                if (field.tagName === 'SELECT') {
                    field.classList.toggle('has-value', !!field.value);
                } else {
                    field.classList.toggle('has-value', !!field.value.trim());
                }
            });

            field.addEventListener('input', () => {
                if (field.tagName === 'SELECT') {
                    field.classList.toggle('has-value', !!field.value);
                } else {
                    field.classList.toggle('has-value', !!field.value.trim());
                }
            });

            if (field.tagName === 'SELECT') {
                field.addEventListener('change', () => {
                    field.classList.toggle('has-value', !!field.value);
                });
            }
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
        else if (field.id === 'telephone' && field.value.trim()) {
            if (!this.isValidPhone(field.value)) {
                this.showError(field, 'Veuillez entrer un numéro de téléphone valide (ex: 06 12 34 56 78 ou +33 6 12 34 56 78)');
                isValid = false;
            } else {
                this.showSuccess(field);
            }
        }
        else if (field.id === 'date_debut' && field.value.trim()) {
            if (!this.validateDateField(field)) {
                isValid = false;
            } else {
                this.showSuccess(field);
            }
        }
        else if (field.value.trim() || (field.tagName === 'SELECT' && field.value)) {
            this.showSuccess(field);
        } else {
            this.clearFieldError(field);
        }
        
        return isValid;
    }

    validateDateField(dateField) {
        const selectedDate = new Date(dateField.value);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        
        if (selectedDate < today) {
            this.showError(dateField, 'La date ne peut pas être dans le passé');
            return false;
        } else {
            this.showSuccess(dateField);
            return true;
        }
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
        
        const requiredFields = [
            'nom', 'prenom', 'email', 'telephone', 'entreprise', 
            'type_etablissement', 'date_debut', 'horaires_travail'
        ];
        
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

        if (!isValid && firstErrorField) {
            firstErrorField.scrollIntoView({ behavior: 'smooth', block: 'center' });
            firstErrorField.focus();
            this.showNotification('Veuillez corriger les erreurs dans le formulaire', 'error');
            this.resetButton();
            return;
        }

        await this.submitForm();
    }

    async submitForm() {
        this.setButtonState('loading');
        
        try {
            const formData = new FormData(this.form);
            
            console.log('🔍 Envoi des données vers traitement_staff_pizzaiolo.php...');
            
            const response = await fetch('traitement_staff_pizzaiolo.php', {
                method: 'POST',
                body: formData
            });

            console.log('📊 Statut HTTP:', response.status, response.statusText);
            
            if (!response.ok) {
                throw new Error(`Erreur HTTP ${response.status}: ${response.statusText}`);
            }

            const result = await response.text();
            console.log('📨 Réponse serveur brute:', result);
            
            if (result.startsWith('success:')) {
                const successMessage = result.replace('success:', '');
                
                if (result.includes('enregistrée avec succès')) {
                    this.showNotification(' ' + successMessage, 'success');
                } else if (result.includes('envoyée avec succès')) {
                    this.showNotification(' ' + successMessage, 'success');
                } else {
                    this.showNotification(' ' + successMessage, 'success');
                }
                
                this.form.reset();
                
                const fields = this.form.querySelectorAll('input, select, textarea');
                fields.forEach(field => {
                    this.clearFieldError(field);
                    field.classList.remove('has-value');
                });
                
            } else if (result.startsWith('error:')) {
                const errorMessage = result.replace('error:', '');
                
                if (result.includes('Erreur technique')) {
                    this.showNotification('🔧 ' + errorMessage, 'error');
                } else if (result.includes('Erreur lors de l\'enregistrement')) {
                    this.showNotification('❌ ' + errorMessage, 'error');
                } else {
                    this.showNotification('❌ ' + errorMessage, 'error');
                }
                
            } else {
                console.warn('⚠️ Format de réponse non reconnu');
                if (result.includes('succès') || result.includes('enregistrée') || result.includes('réussi') || result.includes('envoyée')) {
                    this.showNotification('Nous vous recontacterons dans les plus brefs délais.', 'success');
                    this.form.reset();
                    
                    const fields = this.form.querySelectorAll('input, select, textarea');
                    fields.forEach(field => {
                        this.clearFieldError(field);
                        field.classList.remove('has-value');
                    });
                } else {
                    throw new Error('Réponse serveur non reconnue: ' + result.substring(0, 100) + '...');
                }
            }
            
        } catch (error) {
            console.error('❌ Erreur complète:', error);
            
            if (error.message.includes('Failed to fetch')) {
                this.showNotification('❌ Impossible de se connecter au serveur. Vérifiez votre connexion internet.', 'error');
            } else if (error.message.includes('HTTP')) {
                this.showNotification('❌ Erreur serveur: ' + error.message, 'error');
            } else {
                this.showNotification('❌ Erreur: ' + error.message, 'error');
            }
        } finally {
            this.resetButton();
        }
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
                <span class="notification-message">${message}</span>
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
const pizzaioloFormStyles = document.createElement('style');
pizzaioloFormStyles.textContent = `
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
    .form-group.success select,
    .form-group.success textarea {
        border-color: #10b981 !important;
        box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.1);
    }

    .form-group.error input,
    .form-group.error select,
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
        top: 20px;
        right: 20px;
        padding: 0;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        z-index: 10000;
        max-width: 400px;
        transform: translateX(400px);
        opacity: 0;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border-left: 4px solid;
    }
    
    .notification.show {
        transform: translateX(0);
        opacity: 1;
    }
    
    .notification.hide {
        transform: translateX(400px);
        opacity: 0;
    }
    
    .notification-success {
        background: #f0f9f4;
        color: #0d6832;
        border-left-color: #10b981;
    }
    
    .notification-error {
        background: #fef2f2;
        color: #991b1b;
        border-left-color: #ef4444;
    }
    
    .notification-content {
        padding: 1.25rem 1.5rem;
        display: flex;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .notification-message {
        flex: 1;
        line-height: 1.5;
    }
    
    .notification-close {
        background: none;
        border: none;
        font-size: 1.5rem;
        cursor: pointer;
        color: inherit;
        opacity: 0.7;
        transition: opacity 0.2s ease;
        padding: 0;
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .notification-close:hover {
        opacity: 1;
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

    input#telephone {
        letter-spacing: 0.5px;
    }

    [data-theme="dark"] .notification-success {
        background: #0f2a1f;
        color: #10b981;
    }
    
    [data-theme="dark"] .notification-error {
        background: #2a0f0f;
        color: #ef4444;
    }
`;
document.head.appendChild(pizzaioloFormStyles);

// Initialisation
document.addEventListener('DOMContentLoaded', () => {
    const pizzaioloForm = document.getElementById('pizzaioloForm');
    if (pizzaioloForm) {
        new PizzaioloForm();
        
        const originalShowError = PizzaioloForm.prototype.showError;
        PizzaioloForm.prototype.showError = function(field, message) {
            originalShowError.call(this, field, message);
            if ('vibrate' in navigator) {
                navigator.vibrate(100);
            }
        };
        
        console.log('📋 PizzaioloForm initialisé avec succès - envoi vers traitement_staff_pizzaiolo.php');
    } else {
        console.log('❌ Formulaire pizzaiolo non trouvé - initialisation ignorée');
    }
});