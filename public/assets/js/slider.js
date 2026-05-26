document.addEventListener('DOMContentLoaded', function () {
    var sliders = document.querySelectorAll('[data-slider]');

    function readList(element, name) {
        return (element.getAttribute(name) || '')
            .split('|')
            .map(function (item) { return item.trim(); });
    }

    sliders.forEach(function (slider) {
        var image = slider.querySelector('[data-slider-image]');
        var title = slider.querySelector('[data-slider-title]');
        var text = slider.querySelector('[data-slider-text]');
        var kicker = slider.querySelector('[data-slider-kicker]');
        var counter = slider.querySelector('[data-slider-counter]');
        var prevButton = slider.querySelector('[data-prev]');
        var nextButton = slider.querySelector('[data-next]');
        var dotsBox = slider.querySelector('[data-slider-dots]');
        var basePath = slider.getAttribute('data-base') || 'assets/img/';
        var interval = Number(slider.getAttribute('data-interval')) || 3000;
        var images = (slider.getAttribute('data-images') || '')
            .split(',')
            .map(function (item) { return item.trim(); })
            .filter(function (item) { return item.length > 0; });
        var titles = readList(slider, 'data-titles');
        var texts = readList(slider, 'data-texts');
        var kickers = readList(slider, 'data-kickers');
        var index = 0;
        var timer = null;

        if (!image || images.length === 0) return;

        function pad(number) {
            return String(number).padStart(2, '0');
        }

        function showSlide(nextIndex) {
            index = (nextIndex + images.length) % images.length;
            image.src = basePath + images[index];
            image.alt = titles[index] || 'Слайд ' + (index + 1);

            if (title) title.textContent = titles[index] || 'Раздел сайта';
            if (text) text.textContent = texts[index] || '';
            if (kicker) kicker.textContent = kickers[index] || 'Раздел';
            if (counter) counter.textContent = pad(index + 1) + ' / ' + pad(images.length);

            if (dotsBox) {
                dotsBox.querySelectorAll('button').forEach(function (button, buttonIndex) {
                    button.classList.toggle('active', buttonIndex === index);
                });
            }
        }

        function startTimer() {
            stopTimer();
            timer = setInterval(function () {
                showSlide(index + 1);
            }, interval);
        }

        function stopTimer() {
            if (timer) clearInterval(timer);
        }

        if (dotsBox) {
            dotsBox.innerHTML = '';
            images.forEach(function (_, dotIndex) {
                var button = document.createElement('button');
                button.type = 'button';
                button.setAttribute('aria-label', 'Показать слайд ' + (dotIndex + 1));
                button.addEventListener('click', function () {
                    showSlide(dotIndex);
                    startTimer();
                });
                dotsBox.appendChild(button);
            });
        }

        if (prevButton) {
            prevButton.addEventListener('click', function () {
                showSlide(index - 1);
                startTimer();
            });
        }

        if (nextButton) {
            nextButton.addEventListener('click', function () {
                showSlide(index + 1);
                startTimer();
            });
        }

        slider.addEventListener('mouseenter', stopTimer);
        slider.addEventListener('mouseleave', startTimer);

        showSlide(0);
        startTimer();
    });
});