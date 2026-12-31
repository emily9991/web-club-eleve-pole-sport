(function () {
  function pauseAllVideos(root) {
    root.querySelectorAll('video').forEach(function (v) {
      v.pause();
    });
  }

  function go(id, index) {
    var root = document.getElementById(id);
    if (!root) return;
    var slides = Array.prototype.slice.call(root.querySelectorAll('.disciplina-media__slide'));
    if (!slides.length) return;
    var total = slides.length;
    var target = ((index % total) + total) % total;

    pauseAllVideos(root);
    slides.forEach(function (slide, i) {
      slide.hidden = i !== target;
    });

    var dots = Array.prototype.slice.call(root.querySelectorAll('.disciplina-media__punto'));
    dots.forEach(function (dot, i) {
      var active = i === target;
      dot.classList.toggle('is-activo', active);
      dot.setAttribute('aria-current', active ? 'true' : 'false');
    });

    root.dataset.index = String(target);
  }

  function step(id, delta) {
    var root = document.getElementById(id);
    if (!root) return;
    var current = parseInt(root.dataset.index || '0', 10) || 0;
    go(id, current + delta);
  }

  function reset(id) {
    go(id, 0);
  }

  window.EleveDisciplinasMedia = { go: go, step: step, reset: reset };
})();
