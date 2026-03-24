document.addEventListener('DOMContentLoaded', function() {
    // Image preview for file inputs
    const fileInputs = document.querySelectorAll('input[type="file"]');
    fileInputs.forEach(function(input) {
        input.addEventListener('change', function() {
            const preview = document.querySelector(`#${this.id}-preview`);
            if (preview && this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    });

    // Remove image button functionality
    const removeImageBtns = document.querySelectorAll('.remove-image');
    removeImageBtns.forEach(function(btn) {
        btn.addEventListener('click', function() {
            const inputId = this.getAttribute('data-input');
            const input = document.getElementById(inputId);
            const preview = document.getElementById(`${inputId}-preview`);
            const removeField = document.getElementById(`${inputId}-remove`);
            
            if (input) input.value = '';
            if (preview) preview.style.display = 'none';
            if (removeField) removeField.value = '1';
            
            this.closest('.current-image').style.display = 'none';
        });
    });

    // Confirmation for delete actions
    const deleteButtons = document.querySelectorAll('.delete-btn, .action-btn.delete');
    deleteButtons.forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
                e.preventDefault();
            }
        });
    });

    // Toggle sidebar on mobile
    const menuToggle = document.querySelector('.menu-toggle');
    const adminSidebar = document.querySelector('.admin-sidebar');
    
    if (menuToggle && adminSidebar) {
        menuToggle.addEventListener('click', function() {
            adminSidebar.classList.toggle('open');
        });
        
        // Close sidebar when clicking outside
        document.addEventListener('click', function(e) {
            if (adminSidebar.classList.contains('open') && 
                !adminSidebar.contains(e.target) && 
                !menuToggle.contains(e.target)) {
                adminSidebar.classList.remove('open');
            }
        });
    }

    // Form validation
    const forms = document.querySelectorAll('form');
    forms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(function(field) {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('error');
                    
                    // Add error message if not already present
                    const errorMessage = field.nextElementSibling;
                    if (!errorMessage || !errorMessage.classList.contains('error-message')) {
                        const message = document.createElement('div');
                        message.classList.add('error-message');
                        message.textContent = 'This field is required';
                        field.parentNode.insertBefore(message, field.nextSibling);
                    }
                } else {
                    field.classList.remove('error');
                    
                    // Remove error message if present
                    const errorMessage = field.nextElementSibling;
                    if (errorMessage && errorMessage.classList.contains('error-message')) {
                        errorMessage.remove();
                    }
                }
            });
            
            if (!isValid) {
                e.preventDefault();
            }
        });
    });

    // WYSIWYG editor initialization
    const descriptionTextareas = document.querySelectorAll('.wysiwyg-editor');
    descriptionTextareas.forEach(function(textarea) {
        // Simple implementation - in a real project, you'd use a library like TinyMCE, CKEditor, etc.
        const toolbar = document.createElement('div');
        toolbar.className = 'wysiwyg-toolbar';
        toolbar.innerHTML = `
            <button type="button" data-command="bold" title="Bold"><i class="fas fa-bold"></i></button>
            <button type="button" data-command="italic" title="Italic"><i class="fas fa-italic"></i></button>
            <button type="button" data-command="underline" title="Underline"><i class="fas fa-underline"></i></button>
            <button type="button" data-command="insertUnorderedList" title="Bullet List"><i class="fas fa-list-ul"></i></button>
            <button type="button" data-command="insertOrderedList" title="Numbered List"><i class="fas fa-list-ol"></i></button>
            <button type="button" data-command="createLink" title="Insert Link"><i class="fas fa-link"></i></button>
            <button type="button" data-command="removeFormat" title="Clear Formatting"><i class="fas fa-eraser"></i></button>
        `;
        
        textarea.parentNode.insertBefore(toolbar, textarea);
        
        const buttons = toolbar.querySelectorAll('button');
        buttons.forEach(function(button) {
            button.addEventListener('click', function() {
                const command = this.getAttribute('data-command');
                
                if (command === 'createLink') {
                    const url = prompt('Enter the URL:');
                    if (url) document.execCommand(command, false, url);
                } else {
                    document.execCommand(command, false, null);
                }
                
                textarea.focus();
            });
        });
    });
});