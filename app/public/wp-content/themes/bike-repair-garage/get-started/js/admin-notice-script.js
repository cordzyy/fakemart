jQuery(document).ready(function ($) {
    // Attach click event to the dismiss button
    $(document).on('click', '.notice[data-notice="get-start"] button.notice-dismiss', function () {
        // Dismiss the notice via AJAX
        $.ajax({
            type: 'POST',
            url: ajaxurl,
            data: {
                action: 'bike_repair_garage_dismissed_notice',
            },
            success: function () {
                // Remove the notice on success
                $('.notice[data-notice="example"]').remove();
            }
        });
    });
});

// Plugin – AI Content Writer plugin activation
document.addEventListener('DOMContentLoaded', function () {
    const bike_repair_garage_button = document.getElementById('install-activate-button');

    if (!bike_repair_garage_button) return;

    bike_repair_garage_button.addEventListener('click', function (e) {
        e.preventDefault();

        const bike_repair_garage_redirectUrl = bike_repair_garage_button.getAttribute('data-redirect');

        // Step 1: Check if plugin is already active
        const bike_repair_garage_checkData = new FormData();
        bike_repair_garage_checkData.append('action', 'check_plugin_activation');

        fetch(installPluginData.ajaxurl, {
            method: 'POST',
            body: bike_repair_garage_checkData,
        })
        .then(res => res.json())
        .then(res => {
            if (res.success && res.data.active) {
                // Plugin is already active → just redirect
                window.location.href = bike_repair_garage_redirectUrl;
            } else {
                // Not active → proceed with install + activate
                bike_repair_garage_button.textContent = 'Installing & Activating...';

                const bike_repair_garage_installData = new FormData();
                bike_repair_garage_installData.append('action', 'install_and_activate_required_plugin');
                bike_repair_garage_installData.append('_ajax_nonce', installPluginData.nonce);

                fetch(installPluginData.ajaxurl, {
                    method: 'POST',
                    body: bike_repair_garage_installData,
                })
                .then(res => res.json())
                .then(res => {
                    if (res.success) {
                        window.location.href = bike_repair_garage_redirectUrl;
                    } else {
                        alert('Activation error: ' + (res.data?.message || 'Unknown error'));
                        bike_repair_garage_button.textContent = 'Try Again';
                    }
                })
                .catch(error => {
                    alert('Request failed: ' + error.message);
                    bike_repair_garage_button.textContent = 'Try Again';
                });
            }
        })
        .catch(error => {
            alert('Check request failed: ' + error.message);
        });
    });
});
