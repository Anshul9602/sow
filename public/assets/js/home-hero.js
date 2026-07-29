(function () {
    var typingEl = document.querySelector('.sow-hero-typing');
    var quotesWrap = document.querySelector('.sow-hero-quotes');

    if (!typingEl && !quotesWrap) {
        return;
    }

    var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function initTyping() {
        if (!typingEl) {
            return;
        }

        var words = [];
        try {
            words = JSON.parse(typingEl.getAttribute('data-typing-words') || '[]');
        } catch (error) {
            words = [];
        }

        if (!words.length) {
            words = ['Scrap & Recycling'];
        }

        if (reducedMotion) {
            typingEl.textContent = words[0];
            return;
        }

        var wordIndex = 0;
        var charIndex = 0;
        var deleting = false;
        var typingDelay = 85;
        var deleteDelay = 45;
        var pauseDelay = 1800;
        var wordPause = 400;

        function currentWord() {
            return words[wordIndex] || '';
        }

        function tick() {
            var text = currentWord();

            if (!deleting) {
                charIndex += 1;
                typingEl.textContent = text.slice(0, charIndex);

                if (charIndex >= text.length) {
                    window.setTimeout(function () {
                        deleting = true;
                        tick();
                    }, pauseDelay);
                    return;
                }

                window.setTimeout(tick, typingDelay);
                return;
            }

            charIndex -= 1;
            typingEl.textContent = text.slice(0, charIndex);

            if (charIndex <= 0) {
                deleting = false;
                wordIndex = (wordIndex + 1) % words.length;
                window.setTimeout(tick, wordPause);
                return;
            }

            window.setTimeout(tick, deleteDelay);
        }

        typingEl.textContent = '';
        window.setTimeout(tick, 500);
    }

    function initQuotes() {
        if (!quotesWrap) {
            return;
        }

        var quotes = quotesWrap.querySelectorAll('.sow-hero-quote');
        if (quotes.length <= 1) {
            return;
        }

        if (reducedMotion) {
            quotes.forEach(function (quote, i) {
                quote.classList.toggle('is-active', i === 0);
            });
            return;
        }

        var current = 0;
        var interval = 4500;
        var animating = false;

        window.setInterval(function () {
            if (animating) {
                return;
            }

            animating = true;
            var next = (current + 1) % quotes.length;
            var outgoing = quotes[current];
            var incoming = quotes[next];

            outgoing.classList.remove('is-active');
            outgoing.classList.add('is-leaving');
            incoming.classList.add('is-entering');

            window.setTimeout(function () {
                outgoing.classList.remove('is-leaving');
                incoming.classList.remove('is-entering');
                incoming.classList.add('is-active');
                current = next;
                animating = false;
            }, 560);
        }, interval);
    }

    initTyping();
    initQuotes();
})();
