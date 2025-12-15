document.addEventListener('DOMContentLoaded',() => {

    // --- Snowflake Generation ---
    function createSnowflakes() {
        const snowflakeCount = 60;
        const body = document.body;

        for (let i = 0; i < snowflakeCount; i++) {
            const snowflake = document.createElement('div');
            // Tailwind classes: absolute, pointer-events-none, animate-fall
            // Added distinct colors/sizes for depth
            snowflake.classList.add('absolute','text-white/30','pointer-events-none','z-0','animate-fall');
            snowflake.textContent = '❄';

            // Random positioning and animation duration
            const leftPos = Math.random() * 100;
            const size = Math.random() * 15 + 10; // 10px to 25px
            const animDuration = Math.random() * 5 + 5; // 5s to 10s
            const animDelay = Math.random() * 10; // 0s to 10s

            snowflake.style.left = `${leftPos}vw`;
            snowflake.style.top = '-50px';
            snowflake.style.fontSize = `${size}px`;
            snowflake.style.opacity = Math.random() * 0.5 + 0.1;

            // Inline styles for animation to avoid clogging CSS
            snowflake.style.animationDuration = `${animDuration}s`;
            snowflake.style.animationDelay = `${animDelay}s`;

            body.appendChild(snowflake);
        }
    }
    createSnowflakes();


    // --- Countdown Timer ---
    const daysEl = document.getElementById('days');
    const hoursEl = document.getElementById('hours');
    const minutesEl = document.getElementById('minutes');
    const secondsEl = document.getElementById('seconds');

    function updateCountdown() {
        const now = new Date();
        const currentYear = now.getFullYear();
        let targetDate = new Date(`December 25, ${currentYear} 00:00:00`);

        // If Christmas has passed this year, count to next year
        if (now > targetDate) {
            targetDate = new Date(`December 25, ${currentYear + 1} 00:00:00`);
        }

        const diff = targetDate - now;

        const d = Math.floor(diff / 1000 / 60 / 60 / 24);
        const h = Math.floor((diff / 1000 / 60 / 60) % 24);
        const m = Math.floor((diff / 1000 / 60) % 60);
        const s = Math.floor((diff / 1000) % 60);

        // Add leading zeros
        daysEl.innerText = d < 10 ? '0' + d : d;
        hoursEl.innerText = h < 10 ? '0' + h : h;
        minutesEl.innerText = m < 10 ? '0' + m : m;
        secondsEl.innerText = s < 10 ? '0' + s : s;
    }

    // Run immediately and then every second
    updateCountdown();
    setInterval(updateCountdown,1000);


    // --- Modal / Calendar Interaction ---
    const days = document.querySelectorAll('.day');
    const modal = document.getElementById('modal');
    const modalContent = document.getElementById('modal-content');
    const modalText = document.getElementById('modal-text');
    const closeModal = document.getElementById('close-modal');

    // Surprises for the user
    const surprises = [
        "Enjoy a 10% discount on all items with code: SANTA10",
        "Here is a festive wallpaper for your phone!",
        "Recipe of the day: Gingerbread Cookies",
        "Joke: What do you call a snowman with a six-pack? An abdominal snowman.",
        "Gift Idea: A cozy pair of socks.",
        "Song of the day: Jingle Bells",
        "Movie Recommendation: Home Alone",
        "Fun Fact: Jingle Bells was originally written for Thanksgiving.",
        "Discount: Free Shipping on your next order!",
        "Activity: Build a snowman (real or paper!)",
        "Quote: 'Christmas isn't a season. It's a feeling.' - Edna Ferber",
        "Recipe: Hot Chocolate with Marshmallows",
    ];

    function openModal(dayNumber) {
        const surpriseIndex = (dayNumber - 1) % surprises.length;
        const message = surprises[surpriseIndex];

        modalText.innerHTML = `
            <h3 class="text-3xl font-christmas font-bold text-xmas-green mb-2">Day ${dayNumber}</h3>
            <div class="h-1 w-20 bg-white/20 mx-auto mb-6 rounded"></div>
            <p class="text-xl text-gray-300 leading-relaxed">${message}</p>
        `;

        // Show modal with fade-in
        modal.classList.remove('hidden','opacity-0');
        modal.classList.add('flex','opacity-100');

        // Scale animation for content
        setTimeout(() => {
            modalContent.classList.remove('scale-90');
            modalContent.classList.add('scale-100');
        },10);
    }

    function hideModal() {
        // Fade out
        modal.classList.remove('opacity-100');
        modal.classList.add('opacity-0');
        modalContent.classList.remove('scale-100');
        modalContent.classList.add('scale-90');

        // Wait for animation to finish before hiding display
        setTimeout(() => {
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        },300);
    }

    // Event Listeners for Grid Items
    days.forEach(day => {
        day.addEventListener('click',() => {
            // Handle the "Merry Christmas" specifically if needed, or just default behavior
            const dayNum = day.getAttribute('data-day');
            openModal(dayNum);
        });
    });

    // Close buttons
    closeModal.addEventListener('click',hideModal);

    // Click outside to close
    window.addEventListener('click',(e) => {
        if (e.target === modal) {
            hideModal();
        }
    });

    // Escape key to close
    document.addEventListener('keydown',(e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            hideModal();
        }
    });

});
