/**
 * RentWise Client Actions
 */
document.addEventListener('DOMContentLoaded', function() {
    // 1. Auto-dismiss Flash Alerts
    const flashAlert = document.getElementById('msg-flash');
    if (flashAlert) {
        setTimeout(function() {
            const bsAlert = new bootstrap.Alert(flashAlert);
            bsAlert.close();
        }, 5000); // Close after 5 seconds
    }

    // 2. Dynamic Booking Price Calculation
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    const rentalRateInput = document.getElementById('rental_rate');
    const quantityInput = document.getElementById('quantity');
    const displayDays = document.getElementById('calc_days');
    const displayTotal = document.getElementById('calc_total');
    const priceSummaryBox = document.getElementById('price_summary_box');

    if (startDateInput && endDateInput && rentalRateInput) {
        function calculateTotalPrice() {
            const startDateVal = startDateInput.value;
            const endDateVal = endDateInput.value;
            const dailyRate = parseFloat(rentalRateInput.value);
            const qty = quantityInput ? parseInt(quantityInput.value) || 1 : 1;

            if (startDateVal && endDateVal && !isNaN(dailyRate)) {
                const start = new Date(startDateVal);
                const end = new Date(endDateVal);

                // Set times to midnight to avoid DST hour offset issues
                start.setHours(0,0,0,0);
                end.setHours(0,0,0,0);

                if (end >= start) {
                    // Calculate difference in milliseconds and convert to days
                    const timeDiff = end.getTime() - start.getTime();
                    // Include the start day as well, so 1-day rental (e.g. July 2 to July 2) is 1 day.
                    const days = Math.round(timeDiff / (1000 * 3600 * 24)) + 1;

                    const totalCost = days * dailyRate * qty;

                    // Update UI
                    if (displayDays) displayDays.textContent = days;
                    if (displayTotal) displayTotal.textContent = 'PKR ' + totalCost.toFixed(2);
                    if (priceSummaryBox) priceSummaryBox.classList.remove('d-none');
                } else {
                    // Invalid date range
                    if (priceSummaryBox) priceSummaryBox.classList.add('d-none');
                }
            } else {
                if (priceSummaryBox) priceSummaryBox.classList.add('d-none');
            }
        }

        startDateInput.addEventListener('change', calculateTotalPrice);
        endDateInput.addEventListener('change', calculateTotalPrice);
        if (quantityInput) {
            quantityInput.addEventListener('change', calculateTotalPrice);
        }

        // Run calculation once in case inputs are pre-filled
        calculateTotalPrice();
    }

    // 3. Confirm Delete Prompts
    const deleteButtons = document.querySelectorAll('.confirm-delete');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            const item = this.getAttribute('data-item') || 'this item';
            if (!confirm(`Are you sure you want to delete ${item}? This action cannot be undone.`)) {
                e.preventDefault();
            }
        });
    });

    // 4. Set Minimum Date on Date Inputs (prevent picking past dates)
    const today = new Date().toISOString().split('T')[0];
    if (startDateInput) {
        startDateInput.min = today;
        startDateInput.addEventListener('change', function() {
            if (endDateInput) {
                // End date cannot be before start date
                endDateInput.min = this.value;
                if (endDateInput.value && endDateInput.value < this.value) {
                    endDateInput.value = this.value;
                }
            }
        });
    }

    // 5. Toggle Password Visibility
    const togglePassword = document.getElementById('togglePassword');
    const passwordField = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');
    if (togglePassword && passwordField && toggleIcon) {
        togglePassword.addEventListener('click', function() {
            const type = passwordField.type === 'password' ? 'text' : 'password';
            passwordField.type = type;
            toggleIcon.classList.toggle('fa-eye');
            toggleIcon.classList.toggle('fa-eye-slash');
        });
    }

    // 6. Admin Sidebar Mobile Toggle
    const adminSidebarToggle = document.getElementById('adminSidebarToggle');
    const adminSidebar = document.querySelector('.admin-sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    if (adminSidebarToggle && adminSidebar) {
        adminSidebarToggle.addEventListener('click', function() {
            adminSidebar.classList.toggle('show');
            if (sidebarOverlay) {
                sidebarOverlay.classList.toggle('d-none');
                sidebarOverlay.classList.toggle('active');
            }
        });
    }

    if (sidebarOverlay && adminSidebar) {
        sidebarOverlay.addEventListener('click', function() {
            adminSidebar.classList.remove('show');
            sidebarOverlay.classList.add('d-none');
            sidebarOverlay.classList.remove('active');
        });
    }
});
