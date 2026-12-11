/*
 * HOME – Reels: each video plays (muted, looping) only while it is on screen, and pauses
 * when scrolled away, so the page never streams five videos at once. Reduced-motion
 * visitors see the poster frames only.
 */
(function () {
	'use strict';

	var VISIBLE_SHARE = 0.4; // play once 40% of a video is on screen
	var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var videos = document.querySelectorAll('[data-vx-reels] video');

	if (!videos.length || reduceMotion || !('IntersectionObserver' in window)) {
		return;
	}

	var observer = new IntersectionObserver(function (entries) {
		entries.forEach(function (entry) {
			var video = entry.target;
			if (entry.isIntersecting) {
				video.preload = 'auto';
				var playing = video.play();
				if (playing && playing.catch) {
					playing.catch(function () {}); // autoplay refused: the poster stays
				}
			} else {
				video.pause();
			}
		});
	}, { threshold: VISIBLE_SHARE });

	videos.forEach(function (video) {
		observer.observe(video);
	});
})();
