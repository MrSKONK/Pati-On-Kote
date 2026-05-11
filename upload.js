document.addEventListener('DOMContentLoaded', function() {
    // Setup for both drop zones
    setupDropZone('dropZone1', 'fileInput1', 'filePath1', 'fileInfo1', 'uploadBtn1', 'uploadOverlay1');
    
    // Show the green outline around the second drop zone
    document.getElementById('greenOutline').classList.add('active-outline');
    
    // Get status notifications
    const successStatus = document.getElementById('successStatus');
    const errorStatus = document.getElementById('errorStatus');
    
    function setupDropZone(dropZoneId, fileInputId, filePathId, fileInfoId, uploadBtnId, uploadOverlayId) {
        const dropZone = document.getElementById(dropZoneId);
        const fileInput = document.getElementById(fileInputId);
        const filePath = document.getElementById(filePathId);
        const fileInfo = document.getElementById(fileInfoId);
        const uploadBtn = document.getElementById(uploadBtnId);
        const uploadOverlay = document.getElementById(uploadOverlayId);
        
        // Click the dropzone to trigger file input
        dropZone.addEventListener('click', function(e) {
            if (e.target.tagName !== 'BUTTON') {
                fileInput.click();
            }
        });
        
        // Click the browse button to trigger file input
        dropZone.querySelector('.browse-btn').addEventListener('click', function() {
            fileInput.click();
        });
        
        // Handle file selection via input
        fileInput.addEventListener('change', function() {
            if (fileInput.files.length) {
                updateFileInfo(fileInput.files[0]);
            }
        });
        
        // Handle drag enter
        dropZone.addEventListener('dragenter', function(e) {
            e.preventDefault();
            e.stopPropagation();
            dropZone.classList.add('active');
        });
        
        // Handle drag over
        dropZone.addEventListener('dragover', function(e) {
            e.preventDefault();
            e.stopPropagation();
            dropZone.classList.add('active');
        });
        
        // Handle drag leave
        dropZone.addEventListener('dragleave', function(e) {
            e.preventDefault();
            e.stopPropagation();
            if (dropZoneId === 'dropZone1') {
                dropZone.classList.remove('active');
            }
        });
        
        // Handle drop
        dropZone.addEventListener('drop', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            if (dropZoneId === 'dropZone1') {
                dropZone.classList.remove('active');
            }
            
            if (e.dataTransfer.files.length) {
                fileInput.files = e.dataTransfer.files;
                updateFileInfo(e.dataTransfer.files[0]);
            }
        });
        
        // Handle upload button click - simulate sending to server
        uploadBtn.addEventListener('click', function() {
            if (fileInput.files.length) {
                // Create FormData for server upload
                const formData = new FormData();
                formData.append('file', fileInput.files[0]);
                
                // Show upload overlay with spinner
                uploadOverlay.classList.add('show');
                
                // Simulate API call to server with success/failure possibility
                console.log(`Uploading file: ${fileInput.files[0].name} to server...`);
                
                // In a real application, you would send the formData to your server:
                /*
                fetch('/upload', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    console.log('Success:', data);
                    uploadOverlay.classList.remove('show');
                    showUploadStatus('success');
                })
                .catch(error => {
                    console.error('Error:', error);
                    uploadOverlay.classList.remove('show');
                    showUploadStatus('error');
                });
                */
                
                // For this example, simulate a random success/failure
                const simulateSuccess = Math.random() > 0.3; // 70% success rate
                
                setTimeout(() => {
                    uploadOverlay.classList.remove('show');
                    
                    if (simulateSuccess) {
                        showUploadStatus('success', fileInput.files[0].name);
                    } else {
                        showUploadStatus('error', fileInput.files[0].name);
                    }
                }, 2000); // Simulate 2 second upload time
            } else {
                showUploadStatus('error', 'No file selected');
            }
        });
        
        function updateFileInfo(file) {
            // Update file info display
            const fileName = file.name;
            // Simulate full path (browsers restrict actual path for security)
            const fakeFullPath = `C:/Users/username/Documents/${fileName}`;
            
            // Show file info and update path
            filePath.textContent = fakeFullPath;
            fileInfo.style.display = 'block';
        }
    }
    
    // Function to show the upload status notification
    function showUploadStatus(status, fileName) {
        const notification = (status === 'success') ? successStatus : errorStatus;
        
        // Set the message
        if (status === 'success') {
            notification.querySelector('span').textContent = `"${fileName}" uploaded successfully!`;
            
            // Animate the checkmark
            const checkmark = notification.querySelector('.checkmark');
            checkmark.classList.remove('draw');
            void checkmark.offsetWidth; // Force reflow
            checkmark.classList.add('draw');
        } else {
            notification.querySelector('span').textContent = status === 'error' && fileName === 'No file selected' 
                ? 'Please select a file first!' 
                : `Upload of "${fileName}" failed!`;
            
            // Animate the X
            const errorX = notification.querySelector('.error-x');
            errorX.classList.remove('animate');
            void errorX.offsetWidth; // Force reflow
            errorX.classList.add('animate');
        }
        
        // Show the notification
        notification.classList.add('show');
        
        // Hide after 4 seconds
        setTimeout(() => {
            notification.classList.remove('show');
        }, 4000);
    }
});
