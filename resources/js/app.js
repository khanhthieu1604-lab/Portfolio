import './bootstrap';
import anime from 'animejs/lib/anime.es.js';

// Test thử hiệu ứng
anime({
  targets: '.el',
  translateX: 250,
  rotate: '1turn',
  duration: 800
});