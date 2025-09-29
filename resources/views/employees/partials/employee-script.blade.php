<script>
    
        // Show selected file name
        document.getElementById('photo').addEventListener('change', function(e) {
            var fileName = e.target.files[0].name;
            var nextSibling = e.target.nextElementSibling;
            nextSibling.innerText = fileName;
        });

        // Calculate age based on date of birth
        document.getElementById('date_of_birth').addEventListener('change', function() {
            const dob = new Date(this.value);
            const today = new Date();
            let age = today.getFullYear() - dob.getFullYear();
            const m = today.getMonth() - dob.getMonth();

            if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
                age--;
            }

            // You can display the age somewhere if needed
            console.log('Calculated age:', age);
        });

        // Form validation enhancement
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                const requiredFields = form.querySelectorAll('[required]');
                let valid = true;

                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        field.classList.add('is-invalid');
                        valid = false;
                    }
                });

                if (!valid) {
                    e.preventDefault();
                    // Scroll to first error
                    const firstError = form.querySelector('.is-invalid');
                    if (firstError) {
                        firstError.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                    }
                }
            });
        });
  
        document.addEventListener('DOMContentLoaded', function() {
            const dropZone = document.getElementById('dropZone');
            const fileInput = document.getElementById('photo');
            const fileName = document.getElementById('fileName');
            const uploadArea = document.getElementById('uploadArea');
            const previewArea = document.getElementById('previewArea');
            const imagePreview = document.getElementById('imagePreview');
            const clearButton = document.getElementById('clearButton');
            const uploadIcon = document.getElementById('uploadIcon');
            const successMessage = document.getElementById('successMessage');
            const fileInfo = document.getElementById('fileInfo');

            // Update file name text and show preview
            fileInput.addEventListener('change', function() {
                if (this.files.length > 0) {
                    handleFile(this.files[0]);
                }
            });

            // Drag and drop event handlers
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                dropZone.addEventListener(eventName, preventDefaults, false);
            });

            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }

            // Highlight drop area when file is dragged over it
            ['dragenter', 'dragover'].forEach(eventName => {
                dropZone.addEventListener(eventName, highlight, false);
            });

            function highlight() {
                dropZone.classList.add('drag-over-effect');
                uploadIcon.classList.add('text-primary');
            }

            // Remove highlight when file leaves drop area
            ['dragleave', 'drop'].forEach(eventName => {
                dropZone.addEventListener(eventName, unhighlight, false);
            });

            function unhighlight() {
                dropZone.classList.remove('drag-over-effect');
                uploadIcon.classList.remove('text-primary');
            }

            // Handle dropped files
            dropZone.addEventListener('drop', handleDrop, false);

            function handleDrop(e) {
                const dt = e.dataTransfer;
                const files = dt.files;

                if (files.length) {
                    handleFile(files[0]);
                }
            }

            function handleFile(file) {
                // Validate file type
                const validImageTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
                if (!validImageTypes.includes(file.type)) {
                    alert('Please select a valid image file (JPEG, PNG, JPG, GIF).');
                    return;
                }

                // Validate file size (5MB)
                if (file.size > 5 * 1024 * 1024) {
                    alert('File size exceeds 5MB limit.');
                    return;
                }

                // Update file name
                fileName.textContent = file.name;
                successMessage.textContent = 'Photo successfully added!';

                // Format file size for display
                const fileSize = formatFileSize(file.size);
                fileInfo.textContent = `${file.name} (${fileSize})`;

                // Create preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;

                    // Show preview area and hide upload area
                    uploadArea.classList.add('d-none');
                    previewArea.classList.remove('d-none');

                    // Add success animation
                    imagePreview.classList.add('drop-success');
                    setTimeout(() => {
                        imagePreview.classList.remove('drop-success');
                    }, 1000);
                };
                reader.readAsDataURL(file);
            }

            // Format file size to readable format
            function formatFileSize(bytes) {
                if (bytes === 0) return '0 Bytes';
                const k = 1024;
                const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            }

            // Clear button functionality
            clearButton.addEventListener('click', function(e) {
                e.stopPropagation(); // Prevent triggering the file input
                resetFileInput();
            });

            // Clicking on drop zone opens file dialog only if no image is selected
            dropZone.addEventListener('click', function(e) {
                if (e.target !== clearButton && !e.target.closest('.btn-clear')) {
                    fileInput.click();
                }
            });

            // Reset file input function
            function resetFileInput() {
                fileInput.value = '';
                fileName.textContent = 'No file chosen';
                uploadArea.classList.remove('d-none');
                previewArea.classList.add('d-none');
                successMessage.textContent = '';
                fileInfo.textContent = '';
            }

            // Reset file input when form is reset
            const form = document.querySelector('form');
            form.addEventListener('reset', function() {
                setTimeout(resetFileInput, 0);
            });
        });
 
</script>