# [Compositions _n_](https://compositionn.com/)

Interactive Internet artwork from 2011.

![Screenshot.](https://netplasticism.com/images/screenshot-1024x768-21.jpg)

## Implementation

Serve `www/` as the document root. The full viewport is a native button: one click, tap or keyboard activation generates a new composition. Actual viewport dimension changes also regenerate the work. The original four layouts, six color modes, geometry, palette selection and random-number sequence for a given viewport are preserved. The existing `script.js` remains the rendering implementation. Retired analytics have been removed.

The dynamic PNG icon endpoint (`icon.png.php`, also served as `icon.png` by content negotiation) returns a randomized stripe image. The exponent parameter `f` is bounded from 0 to 9, with default 4. It does not write files on the server. Stripe coordinates are clipped to the bitmap.
