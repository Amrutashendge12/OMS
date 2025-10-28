import 'bootstrap';

/**
 * We'll load the axios HTTP library which allows us to easily issue requests
 * to our Laravel back-end. This library automatically handles sending the
 * CSRF token as a header based on the value of the "XSRF" token cookie.
 */

import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

/**
 * Echo exposes an expressive API for subscribing to channels and listening
 * for events that are broadcast by Laravel. Echo and event broadcasting
 * allows your team to easily build robust real-time web applications.
 */

// import Echo from 'laravel-echo';

// import Pusher from 'pusher-js';
// window.Pusher = Pusher;

// window.Echo = new Echo({
//     broadcaster: 'pusher',
//     key: import.meta.env.VITE_PUSHER_APP_KEY,
//     cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER ?? 'mt1',
//     wsHost: import.meta.env.VITE_PUSHER_HOST ?? `ws-${import.meta.env.VITE_PUSHER_APP_CLUSTER}.pusher.com`,
//     wsPort: import.meta.env.VITE_PUSHER_PORT ?? 80,
//     wssPort: import.meta.env.VITE_PUSHER_PORT ?? 443,
//     forceTLS: (import.meta.env.VITE_PUSHER_SCHEME ?? 'https') === 'https',
//     enabledTransports: ['ws', 'wss'],
// });

document.addEventListener('DOMContentLoaded', () => {
    // Dummy data for the full leaderboard list
    const leaderboardData = [
        { rank: 4, name: "Phoenix Baker", handle: "@phoenix.baker", score: 1045 },
        { rank: 5, name: "Lana Steiner", handle: "@lanasteiner", score: 1040 },
        { rank: 6, name: "Demi Wilkinson", handle: "@demi.wilkinson", score: 1038 },
        { rank: 7, name: "Candice Wu", handle: "@candicewu", score: 1030 },
        { rank: 8, name: "Natali Craig", handle: "@natali.craig", score: 1024 },
        { rank: 9, name: "Drew Cano", handle: "@drewc", score: 1023 },
        { rank: 10, name: "Orlando Diggs", handle: "@orlando.diggs", score: 1015 },
        { rank: 11, name: "Andi Smith", handle: "@andi.smith", score: 1011 },
        { rank: 12, name: "Sean Park", handle: "@sean.park", score: 1008 },
        { rank: 13, name: "Sarah Connor", handle: "@sarah.c", score: 1004 },
        { rank: 14, name: "Mark Foster", handle: "@mark.foster", score: 993 },
        { rank: 15, name: "Kelly Jones", handle: "@kelly.jones", score: 987 },
    ];

    const leaderboardColumn1 = document.querySelector('.full-leaderboard .leaderboard-column:first-child');
    const leaderboardColumn2 = document.querySelector('.full-leaderboard .leaderboard-column:last-child');

    // Split the data and populate the two columns
    leaderboardData.forEach((item, index) => {
        const leaderboardItemHtml = `
            <div class="leaderboard-item">
                <span class="rank">${item.rank}.</span>
                <img src="https://via.placeholder.com/40x40" alt="Avatar" class="avatar">
                <div class="user-details">
                    <span class="user-name">${item.name}</span>
                    <span class="user-handle">${item.handle}</span>
                </div>
                <span class="score">${item.score} <span class="pts">pts</span></span>
                <i class="fas fa-chevron-right arrow-icon"></i>
            </div>
        `;
        // Put the first half in column 1, second half in column 2
        if (index < leaderboardData.length / 2) {
            leaderboardColumn1.innerHTML += leaderboardItemHtml;
        } else {
            leaderboardColumn2.innerHTML += leaderboardItemHtml;
        }
    });

    // Handle dismiss button for the "Goal progress" card
    const dismissBtn = document.querySelector('.progress-card .dismiss-btn');
    const progressCard = document.querySelector('.progress-card');

    if (dismissBtn && progressCard) {
        dismissBtn.addEventListener('click', () => {
            progressCard.remove(); 
        });
    }
});