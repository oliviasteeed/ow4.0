</main>

<footer>
    <img class='invert' src="media/gif/heartfooter_black.gif" alt="heart" />
    <p class="p-footer">Have a good day and a great tomorrow!</p>
    <p class='mini-text'>Designed and developed with the works (HTML+CSS+JS+PHP+SQL) in 2026</p>
</footer>

<!-- Color boxes strip -->
<div class="color-boxes">
    <div class="color-box" style="background-color: var(--offwhite);"></div>
    <div class="color-box" style="background-color: var(--yellow);"></div>
    <div class="color-box" style="background-color: var(--orange);"></div>
    <div class="color-box" style="background-color: var(--purple);"></div>
    <div class="color-box" style="background-color: var(--pink);"></div>
    <div class="color-box" style="background-color: var(--green);"></div>
    <div class="color-box" style="background-color: var(--blue);"></div>
    <div class="color-box" style="background-color: var(--offblack);"></div>
</div>

<script>
    // small helper: set current year
    // document.getElementById('year').textContent = new Date().getFullYear();
</script>

<script>
    // TITLE GIF: Track cursor for h2 gif
    const h2Container = document.querySelector('.h2-with-gif');
    const h2Gif = document.querySelector('.h2-with-gif img');

    h2Container.addEventListener('mousemove', (e) => {
        h2Gif.style.left = e.clientX + 'px';
        h2Gif.style.top = e.clientY + 'px';
    });

    // FOOTER: Change body background on color box click //
    const colorBoxes = document.querySelectorAll('.color-box');
    colorBoxes.forEach(box => {
        box.addEventListener('click', (e) => {
            const bgColor = window.getComputedStyle(box).backgroundColor;
            document.body.style.backgroundColor = bgColor;

            // console.log('Background color changed to:', bgColor);


            // if not white or yellow change colour text/gifs to white
            if (bgColor != 'rgb(255, 246, 32)' && bgColor != 'rgb(252, 250, 247)') {

                // change text colour to white
                document.body.style.color = 'var(--offwhite)';

                // change gif file to white version - get all with invert class and swap src to _white version
                document.querySelectorAll('.invert').forEach(img => {
                    const currentSrc = img.getAttribute('src');
                    const newSrc = currentSrc.replace('_black.gif', '_white.gif');
                    img.setAttribute('src', newSrc);
                });
            }
            else{
                // change text colour to white
                document.body.style.color = 'var(--offblack)';

                // change gif file to white version - get all with invert class and swap src to _white version
                document.querySelectorAll('.invert').forEach(img => {
                    const currentSrc = img.getAttribute('src');
                    const newSrc = currentSrc.replace('_white.gif', '_black.gif');
                    img.setAttribute('src', newSrc);
                });
            }


            // if purple change colour of a tags to orange
            if (bgColor === 'rgb(225, 58, 246)') {
                document.querySelectorAll('a').forEach(link => {
                    link.style.color = 'var(--orange)';
                });
            }

            // if pink change colour of a tags to green
            else if (bgColor === 'rgb(230, 63, 112)') {
                document.querySelectorAll('a').forEach(link => {
                    link.style.color = 'var(--green)';
                });
            }
            // else change links back to default purple
            else {
                document.querySelectorAll('a').forEach(link => {
                    link.style.color = 'var(--purple)';
                });
            }

        });
    });

    // Case study hover slideshow
    const caseStudyCards = document.querySelectorAll('.case-study-card[data-images]');
    caseStudyCards.forEach(card => {
        const img = card.querySelector('img');
        const images = JSON.parse(card.dataset.images || '[]');
        if (!images.length) {
            return;
        }

        const lastIndex = images.length - 1;
        img.src = images[lastIndex];

        let index = 0;
        let intervalId = null;

        const startSlideshow = () => {
            index = 0;
            img.src = images[index];
            intervalId = setInterval(() => {
                index = (index + 1) % images.length;
                img.src = images[index];
            }, 300);
        };

        const stopSlideshow = () => {
            if (intervalId) {
                clearInterval(intervalId);
                intervalId = null;
            }
            img.src = images[lastIndex];
        };

        card.addEventListener('mouseenter', startSlideshow);
        card.addEventListener('mouseleave', stopSlideshow);
    });
</script>

<script>
    const titleH1 = document.querySelector('.content-title h1');
    const stickyNav = document.querySelector('nav');
    const headerTitle = document.querySelector('nav .site-title');

    let initialCenterX;
    let initialTop;
    let navHeight;

    // ----- FUNCTION TO RECALCULATE POSITIONS -----
    function calculateInitialPositions() {

        // Reset transform temporarily so we measure true starting position
        titleH1.style.transform = 'translate(-50%, -120%) scale(1)';

        const rect = titleH1.getBoundingClientRect();

        initialCenterX = rect.left + rect.width / 2;
        initialTop = rect.top + window.scrollY;
        navHeight = stickyNav.offsetHeight;
    }

    // Run once on load
    calculateInitialPositions();


    // ----- HANDLE SCROLL -----
    window.addEventListener('scroll', () => {

        const headerRect = headerTitle.getBoundingClientRect();
        const headerCenterX = headerRect.left + headerRect.width / 2;

        const distanceToNav = initialTop - navHeight - window.scrollY;
        const totalDistance = initialTop - navHeight;

        const scrollProgress = Math.max(0, Math.min(1, distanceToNav / totalDistance));

        const minScale = 2 / 3.25;
        const scale = minScale + (scrollProgress * (1 - minScale));

        const deltaXTotal = headerCenterX - initialCenterX;
        const moveX = deltaXTotal * (1 - scrollProgress);

        titleH1.style.transform = `
        translate(-50%, -120%)
        translateX(${moveX}px)
        scale(${scale})
    `;

        const currentRect = titleH1.getBoundingClientRect();

        if (currentRect.top <= headerRect.top) {
            titleH1.style.opacity = '0';
            headerTitle.style.opacity = '1';
        } else {
            titleH1.style.opacity = '1';
            headerTitle.style.opacity = '0';
        }
    });


    // ----- HANDLE RESIZE -----
    window.addEventListener('resize', () => {
        calculateInitialPositions();
    });
</script>


<!-- <script>
const titleH1 = document.querySelector('.content-title h1');
const stickyNav = document.querySelector('nav');
const headerTitle = document.querySelector('nav .site-title');

// Lock in original position BEFORE scroll transforms
const initialRect = titleH1.getBoundingClientRect();
const initialCenterX = initialRect.left + initialRect.width / 2;

const initialTop = initialRect.top + window.scrollY;
const navHeight = stickyNav.offsetHeight;

window.addEventListener('scroll', () => {

    const headerRect = headerTitle.getBoundingClientRect();
    const headerCenterX = headerRect.left + headerRect.width / 2;

    // --- SCROLL PROGRESS ---
    const distanceToNav = initialTop - navHeight - window.scrollY;
    const totalDistance = initialTop - navHeight;

    const scrollProgress = Math.max(0, Math.min(1, distanceToNav / totalDistance));

    // --- SCALE ---
    const minScale = 2 / 3.25;
    const scale = minScale + (scrollProgress * (1 - minScale));

    // --- INTERPOLATE FROM ORIGINAL CENTER ---
    const deltaXTotal = headerCenterX - initialCenterX;

    const moveX = deltaXTotal * (1 - scrollProgress);

    titleH1.style.transform = `
        translate(-50%, -120%)
        translateX(${moveX}px)
        scale(${scale})
    `;

    // --- FADE SWITCH ---
    const currentRect = titleH1.getBoundingClientRect();

    if (currentRect.top <= headerRect.top) {
        titleH1.style.opacity = '0';
        headerTitle.style.opacity = '1';
    } else {
        titleH1.style.opacity = '1';
        headerTitle.style.opacity = '0';
    }
});
</script> -->

</body>

</html>