/**
 * Dynamic Forms Handler
 * Handles dynamic form interactions like dependent dropdowns
 */
class DynamicForms {
    constructor() {
        this.initializeDependentSelects();
        this.initializeAjaxForms();
    }

    /**
     * Initialize all dependent select elements
     */
    initializeDependentSelects() {
        // Handle niveau → classe → élève chaining
        this.setupDependentSelect('niveau_id', 'classe_id', '/api/classes/by-niveau');
        this.setupDependentSelect('classe_id', 'user_id', '/api/eleves/by-classe');
    }

    /**
     * Set up a dependent select field
     * @param {string} parentId - The ID of the parent select
     * @param {string} childId - The ID of the child select
     * @param {string} url - The API endpoint to fetch options
     */
    setupDependentSelect(parentId, childId, url) {
        const parentSelect = document.getElementById(parentId);
        const childSelect = document.getElementById(childId);

        if (!parentSelect || !childSelect) return;

        parentSelect.addEventListener('change', async () => {
            const parentValue = parentSelect.value;
            
            if (!parentValue) {
                this.clearAndDisableSelect(childSelect);
                return;
            }

            try {
                this.showLoading(childSelect);
                const response = await fetch(`${url}/${parentValue}`);
                const data = await response.json();
                
                this.populateSelect(childSelect, data);
                this.enableSelect(childSelect);
                
                // Trigger change event to update any dependent selects
                childSelect.dispatchEvent(new Event('change'));
            } catch (error) {
                console.error('Error loading dependent options:', error);
                notify('error', 'Erreur lors du chargement des options');
                this.clearAndDisableSelect(childSelect);
            } finally {
                this.hideLoading(childSelect);
            }
        });
    }

    /**
     * Populate a select with options
     * @param {HTMLSelectElement} select - The select element to populate
     * @param {Array} options - Array of {id, name} objects
     */
    populateSelect(select, options) {
        // Store current value
        const currentValue = select.value;
        
        // Clear existing options except the first one (default/placeholder)
        while (select.options.length > 1) {
            select.remove(1);
        }

        // Add new options
        options.forEach(option => {
            const optionElement = document.createElement('option');
            optionElement.value = option.id;
            optionElement.textContent = option.name || option.libelle || option.nom_complet || option.id;
            select.appendChild(optionElement);
        });

        // Restore previous value if it still exists
        if (currentValue && Array.from(select.options).some(opt => opt.value === currentValue)) {
            select.value = currentValue;
        } else if (select.options.length > 1) {
            select.selectedIndex = 1; // Select first non-placeholder option
        }
    }

    /**
     * Clear and disable a select
     * @param {HTMLSelectElement} select - The select element to clear
     */
    clearAndDisableSelect(select) {
        while (select.options.length > 1) {
            select.remove(1);
        }
        select.disabled = true;
    }

    /**
     * Enable a select and remove loading state
     * @param {HTMLSelectElement} select - The select element to enable
     */
    enableSelect(select) {
        select.disabled = false;
        select.classList.remove('is-loading');
    }

    /**
     * Show loading state for a select
     * @param {HTMLSelectElement} select - The select element to show loading for
     */
    showLoading(select) {
        select.disabled = true;
        select.classList.add('is-loading');
    }

    /**
     * Hide loading state for a select
     * @param {HTMLSelectElement} select - The select element to hide loading for
     */
    hideLoading(select) {
        select.classList.remove('is-loading');
    }

    /**
     * Initialize AJAX form submissions
     */
    initializeAjaxForms() {
        document.querySelectorAll('form[data-ajax="true"]').forEach(form => {
            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                
                const formData = new FormData(form);
                const submitButton = form.querySelector('[type="submit"]');
                const originalButtonText = submitButton ? submitButton.innerHTML : '';
                
                try {
                    // Show loading state
                    if (submitButton) {
                        submitButton.disabled = true;
                        submitButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Traitement...';
                    }

                    const response = await fetch(form.action, {
                        method: form.method,
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    });

                    const data = await response.json();

                    if (response.ok) {
                        // Handle success
                        notify('success', data.message || 'Opération réussie');
                        
                        // Redirect if specified
                        if (data.redirect) {
                            window.location.href = data.redirect;
                        }
                        
                        // Reload page if needed
                        if (data.reload) {
                            window.location.reload();
                        }
                    } else {
                        // Handle errors
                        notify('error', data.message || 'Une erreur est survenue');
                        
                        // Display validation errors if any
                        if (data.errors) {
                            Object.entries(data.errors).forEach(([field, messages]) => {
                                const input = form.querySelector(`[name="${field}"]`);
                                if (input) {
                                    const feedback = document.createElement('div');
                                    feedback.className = 'invalid-feedback d-block';
                                    feedback.textContent = Array.isArray(messages) ? messages[0] : messages;
                                    
                                    // Remove existing feedback
                                    const existingFeedback = input.nextElementSibling;
                                    if (existingFeedback && existingFeedback.classList.contains('invalid-feedback')) {
                                        existingFeedback.remove();
                                    }
                                    
                                    // Add error class and feedback
                                    input.classList.add('is-invalid');
                                    input.after(feedback);
                                }
                            });
                        }
                    }
                } catch (error) {
                    console.error('Form submission error:', error);
                    notify('error', 'Erreur lors de la soumission du formulaire');
                } finally {
                    // Restore button state
                    if (submitButton) {
                        submitButton.disabled = false;
                        submitButton.innerHTML = originalButtonText;
                    }
                }
            });
        });
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.dynamicForms = new DynamicForms();
});
