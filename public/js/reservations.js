document.addEventListener('DOMContentLoaded', () => {
    // Only polling if we are on a page that needs it, e.g. dashboard
    // For now we just check if there is an element with class dashboard-grid

    // Polling every 30 seconds for status updates on the dashboard
    if (document.querySelector('.resource-card')) {
        setInterval(fetchResourceStatuses, 30000);
    }
});

async function fetchResourceStatuses() {
    try {
        const response = await fetch('/api/inventory', {
            headers: {
                'Accept': 'application/json',
                // Laravel handles session CSRF if we are logged in, 
                // but for API we might need to ensure we accept JSON.
            }
        });

        if (!response.ok) throw new Error('Network error');

        const data = await response.json();
        updateDashboardUI(data.data); // data.data because of JsonResource wrapping
    } catch (error) {
        console.error('Failed to fetch statuses:', error);
    }
}

function updateDashboardUI(resources) {
    resources.forEach(resource => {
        const card = document.querySelector(`[data-resource-id="${resource.id}"]`);
        if (card) {
            const statusBadge = card.querySelector('.status-badge');
            if (statusBadge) {
                // Update Text
                statusBadge.innerText = resource.status;
                // Update Class (resetting and adding new)
                statusBadge.className = 'status-badge';
                statusBadge.classList.add(`status-${resource.status}`);
            }
        }
    });
}
