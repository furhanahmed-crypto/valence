/*
 * HOME – Reels: each video plays (muted, looping) only while it is on screen and pauses when
 * scrolled away, so the page never streams five videos at once. Every reel has a sound button:
 * all start muted; turning one on mutes the others and shows its volume slider (phones that
 * only allow hardware volume, like iPhone, get the button alone). Reduced-motion visitors see
 * the cover images; the sound button still starts that one video.
 */
(function () {
	'use strict';

	var VISIBLE_SHARE = 0.4; // play once 40% of a video is on screen
	var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var reels = Array.prototype.slice.call(document.querySelectorAll('[data-vx-reels] [data-reel]'));

	if (!reels.length) {
		return;
	}

	// iPhone ignores video.volume: hide the slider where it cannot work
	var probe = document.createElement('video');
	probe.volume = 0.5;
	var canSetVolume = probe.volume === 0.5;

	function play(video) {
		video.preload = 'auto';
		var playing = video.play();
		if (playing && playing.catch) {
			playing.catch(function () {}); // autoplay refused: the cover image stays
		}
	}

	function setSound(reel, on) {
		var video = reel.querySelector('video');
		var button = reel.querySelector('[data-reel-mute]');
		var slider = reel.querySelector('[data-reel-volume]');
		video.muted = !on;
		reel.classList.toggle('is-sound-on', on);
		button.setAttribute('aria-pressed', on ? 'true' : 'false');
		button.setAttribute('aria-label', on ? button.dataset.labelOff : button.dataset.labelOn);
		slider.hidden = !(on && canSetVolume);
		if (on) {
			if (Number(slider.value) === 0) {
				slider.value = 0.8;
			}
			video.volume = Number(slider.value);
			play(video);
		}
	}

	reels.forEach(function (reel) {
		var button = reel.querySelector('[data-reel-mute]');
		var slider = reel.querySelector('[data-reel-volume]');
		var video = reel.querySelector('video');

		button.addEventListener('click', function () {
			var turnOn = video.muted;
			if (turnOn) {
				reels.forEach(function (other) {
					if (other !== reel) {
						setSound(other, false);
					}
				});
			}
			setSound(reel, turnOn);
		});

		slider.addEventListener('input', function () {
			video.volume = Number(slider.value);
			if (Number(slider.value) === 0) {
				setSound(reel, false);
			}
		});
	});

	if (reduceMotion || !('IntersectionObserver' in window)) {
		return;
	}

	var observer = new IntersectionObserver(function (entries) {
		entries.forEach(function (entry) {
			if (entry.isIntersecting) {
				play(entry.target);
			} else {
				entry.target.pause();
			}
		});
	}, { threshold: VISIBLE_SHARE });

	reels.forEach(function (reel) {
		observer.observe(reel.querySelector('video'));
	});
})();
