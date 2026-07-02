 // Gallery data
        const galleryItems = [
            {
                image: "https://images.unsplash.com/photo-1581595219315-a187dd40c322?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80",
                title: "Modern ENT Clinic",
                description: "Our state-of-the-art examination rooms equipped with the latest diagnostic technology"
            },
            {
                image: "https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80",
                title: "Hearing Tests",
                description: "Comprehensive hearing evaluations for patients of all ages in our soundproof booths"
            },
            {
                image: "https://images.unsplash.com/photo-1581595219315-a187dd40c322?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80",
                title: "Surgical Suite",
                description: "Advanced surgical procedures performed by our expert ENT surgeons with precision instruments"
            },
            {
                image: "https://silverstreakhospital.com/wp-content/uploads/2024/06/ENT_Regular-Routine-Examination-in-ENT-Head-Neck.webp",
                title: "Neck Examination",
                description: "Specialized evaluation for head and neck conditions with ultrasound guidance"
            },
            {
                image: "https://www.mhfkolkata.com/wp-content/uploads/speech-5-1080x565.jpg",
                title: "Voice Therapy",
                description: "Specialized treatment for voice disorders and speech difficulties with our speech pathologists"
            },
            {
                image: "https://images.unsplash.com/photo-1504439468489-c8920d796a29?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80",
                title: "Sleep Study",
                description: "Comprehensive evaluation for sleep apnea and other sleep disorders in our comfortable sleep lab"
            }
        ];
        
        let currentItemIndex = null;
        
        // Lightbox functionality
        function openLightbox(imageSrc, captionText) {
            document.getElementById('lightbox-img').src = imageSrc;
            document.getElementById('lightbox-caption').textContent = captionText;
            document.getElementById('lightbox').style.display = 'block';
        }
        
        function closeLightbox() {
            document.getElementById('lightbox').style.display = 'none';
        }
        
        // Update modal functionality
        function openUpdateModal(index) {
            currentItemIndex = index;
            const item = galleryItems[index];
            
            document.getElementById('current-image').src = item.image;
            document.getElementById('image-url').value = item.image;
            document.getElementById('image-title').value = item.title;
            document.getElementById('image-description').value = item.description;
            
            document.getElementById('updateModal').style.display = 'block';
        }
        
        function closeUpdateModal() {
            document.getElementById('updateModal').style.display = 'none';
        }
        
        function updateGalleryItem() {
            if (currentItemIndex === null) return;
            
            const newImageUrl = document.getElementById('image-url').value;
            const newTitle = document.getElementById('image-title').value;
            const newDescription = document.getElementById('image-description').value;
            
            // Update the galleryItems array
            galleryItems[currentItemIndex] = {
                image: newImageUrl,
                title: newTitle,
                description: newDescription
            };
            
            // Update the DOM
            const galleryItemElements = document.querySelectorAll('.gallery-item');
            const itemElement = galleryItemElements[currentItemIndex];
            
            // Update image
            itemElement.querySelector('.gallery-img').src = newImageUrl;
            
            // Update overlay content
            const overlay = itemElement.querySelector('.gallery-overlay');
            overlay.querySelector('h3').textContent = newTitle;
            overlay.querySelector('p').textContent = newDescription;
            
            // Update lightbox onclick
            const expandButton = itemElement.querySelector('.gallery-btn');
            expandButton.setAttribute('onclick', `openLightbox('${newImageUrl}', '${newTitle}')`);
            
            // Close the modal
            closeUpdateModal();
            
            // Show success message
            alert('Gallery item updated successfully!');
        }
        
        // Close modals when clicking outside
        window.onclick = function(event) {
            const lightbox = document.getElementById('lightbox');
            const updateModal = document.getElementById('updateModal');
            
            if (event.target === lightbox) {
                closeLightbox();
            }
            
            if (event.target === updateModal) {
                closeUpdateModal();
            }
        }