
document.addEventListener('DOMContentLoaded', function () {
    var layers = document.querySelectorAll('.parallax-bg');

    if (!layers.length) {
        return;
    }


    layers.forEach(function (layer) {
        var bg = layer.getAttribute('data-bg');
        if (bg) {
            layer.style.backgroundImage = "url('" + bg + "')";
        }
    });

    var ticking = false;

    function updateParallax() {
        layers.forEach(function (layer) {
            var section = layer.closest('.parallax-section');
            if (!section) {
                return;
            }
            var rect = section.getBoundingClientRect();
            var speed = parseFloat(layer.getAttribute('data-speed')) || 0.3;
            var offset = rect.top * speed;
            layer.style.transform = 'translate3d(0, ' + offset + 'px, 0)';
        });
        ticking = false;
    }

    function requestTick() {
        if (!ticking) {
            window.requestAnimationFrame(updateParallax);
            ticking = true;
        }
    }

    window.addEventListener('scroll', requestTick, { passive: true });
    window.addEventListener('resize', requestTick);

    updateParallax();
});
