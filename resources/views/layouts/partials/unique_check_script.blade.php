<script>
    document.addEventListener('DOMContentLoaded', function() {
    // Use event delegation to handle dynamically added fields
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('check-unique')) {
            validateUnique(e.target);
        }
        // If it's a phone prefix, trigger validation on the following digits input
        if (e.target.name === 'phone_prefix[]' || e.target.classList.contains('phone-prefix-select')) {
            const digitsInput = e.target.closest('.input-group').querySelector('.phone-input');
            if (digitsInput && digitsInput.classList.contains('check-unique')) {
                validateUnique(digitsInput);
            }
        }
    });

    document.addEventListener('focusout', function(e) {
        if (e.target.classList.contains('check-unique')) {
            validateUnique(e.target);
        }
    }, true);

        function validateUnique(element) {
            // Use data-field if present (e.g. for mapped names), else use name attribute
            let field = element.getAttribute('data-field') || element.getAttribute('name'); 
            let value = element.value;
            
            if(!field) return;

            // Special handling for phone fields with prefixes
            if (field === 'phone_digits[]' || field.includes('phone')) {
                const inputGroup = element.closest('.input-group');
                if (inputGroup) {
                    const prefixSelect = inputGroup.querySelector('select[name="phone_prefix[]"]') || inputGroup.querySelector('.phone-prefix-select');
                    if (prefixSelect) {
                        const prefix = prefixSelect.value;
                        // Construct the full phone like it's stored in controller: "+251 " + prefix + digits
                        value = "+251 " + prefix + value;
                    }
                }
                field = 'phone'; // Unify for the backend Rule
            }

            // Determine placement target (input-group if exists, else the element itself)
            let targetElement = element;
            if (element.closest('.input-group')) {
                targetElement = element.closest('.input-group');
            }

            // Look for existing error message specifically associated with this target
            let errorSpan = targetElement.nextElementSibling;
            if (!errorSpan || !errorSpan.classList.contains('unique-error')) {
                errorSpan = null;
            }
            
            // If not found, create it and insert immediately after the target
            if (!errorSpan) {
                errorSpan = document.createElement('small');
                errorSpan.className = 'text-danger unique-error d-block mt-1 font-weight-bold';
                if(targetElement.parentNode) {
                    targetElement.parentNode.insertBefore(errorSpan, targetElement.nextSibling);
                }
            }
            
            // Reset state
            errorSpan.innerText = '';
            element.classList.remove('is-invalid');
            element.classList.remove('is-valid');

            if (!value || value.trim() === '') return;

            // Show loading state if desired, or just wait
            
            fetch('{{ route("admin.verify_unique") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ field: field, value: value })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'error') {
                    element.classList.add('is-invalid');
                    errorSpan.innerText = data.message;
                } else {
                    element.classList.add('is-valid');
                }
            })
            .catch(error => console.error('Error verifying uniqueness:', error));
        }
    });
</script>
