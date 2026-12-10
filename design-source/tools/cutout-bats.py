"""
Remove the plain studio background from product photos, keeping the soft shadow.

Usage:  python3 cutout-bats.py <output-dir> <name>=<image-path> [...]
Writes <output-dir>/<name>.webp at 800x1000 with transparency.

How: the background is the near-white, colourless area connected to the image edges that
shades smoothly (no sharp edge), so light parts of the bat with an outline (e.g. a white
grip) are kept. Inside that area each pixel becomes black with opacity equal to how much
darker it is than the background, which turns the studio shadow into a real soft shadow.
Needs Pillow and numpy.
"""

import sys
from collections import deque

import numpy as np
from PIL import Image

SIZE = (800, 1000)
MAX_SATURATION = 16  # background and shadow are grey: max channel spread
MIN_LUMINANCE = 110  # anything darker is never background
MAX_STEP = 4  # max luminance change between neighbouring background pixels
MIN_ALPHA = 0.03  # shadow fainter than this is dropped


def cutout(path):
    image = Image.open(path).convert('RGB').resize(SIZE, Image.LANCZOS)
    rgb = np.asarray(image).astype(np.float32)
    lum = rgb @ np.array([0.299, 0.587, 0.114], dtype=np.float32)
    saturation = rgb.max(axis=2) - rgb.min(axis=2)
    candidate = (saturation <= MAX_SATURATION) & (lum >= MIN_LUMINANCE)

    height, width = lum.shape
    border = np.concatenate([lum[0], lum[-1], lum[:, 0], lum[:, -1]])
    background_lum = float(np.median(border))

    # Flood fill from every candidate pixel on the border
    region = np.zeros_like(candidate)
    queue = deque()
    for y in range(height):
        for x in (0, width - 1):
            if candidate[y, x] and not region[y, x]:
                region[y, x] = True
                queue.append((y, x))
    for x in range(width):
        for y in (0, height - 1):
            if candidate[y, x] and not region[y, x]:
                region[y, x] = True
                queue.append((y, x))
    while queue:
        y, x = queue.popleft()
        here = lum[y, x]
        for ny, nx in ((y - 1, x), (y + 1, x), (y, x - 1), (y, x + 1)):
            if 0 <= ny < height and 0 <= nx < width and not region[ny, nx] and candidate[ny, nx]:
                if abs(lum[ny, nx] - here) <= MAX_STEP:
                    region[ny, nx] = True
                    queue.append((ny, nx))

    # Background -> transparent; shadow -> black at its darkness
    shadow_alpha = np.clip(1.0 - lum / background_lum, 0.0, 1.0)
    shadow_alpha[shadow_alpha < MIN_ALPHA] = 0.0
    alpha = np.where(region, shadow_alpha, 1.0)
    out = np.where(region[..., None], 0.0, rgb)

    rgba = np.dstack([out, alpha * 255.0]).astype(np.uint8)
    return Image.fromarray(rgba, 'RGBA'), region.mean()


def main():
    out_dir = sys.argv[1]
    for arg in sys.argv[2:]:
        name, path = arg.split('=', 1)
        image, share = cutout(path)
        target = f'{out_dir}/{name}.webp'
        image.save(target, 'WEBP', quality=88, method=6)
        print(f'{name}: background removed from {share:.0%} of the image -> {target}')


if __name__ == '__main__':
    main()
