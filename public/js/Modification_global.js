//alert delet
    const dialog = document.getElementById('deleteDialog');
    const confirmForm = document.getElementById('confirmDeleteForm');
    const cancelBtn = document.getElementById('cancelDelete');

    function openDeleteDialog(actionUrl) {
        confirmForm.action = actionUrl;
        dialog.classList.remove('hidden');
        dialog.showModal();
    }

    cancelBtn.addEventListener('click', () => {
        dialog.classList.add('hidden');
        dialog.close();
    });

// Handle filter selection change
        document.getElementById('filterSelect').addEventListener('change', function() {
            window.location.href = this.value;
        });

        // Keep your existing delete dialog functions
        function openDeleteDialog(url) {
            document.getElementById('confirmDeleteForm').action = url;
            document.getElementById('deleteDialog').classList.remove('hidden');
        }

        document.getElementById('cancelDelete').addEventListener('click', function() {
            document.getElementById('deleteDialog').classList.add('hidden');
        });



