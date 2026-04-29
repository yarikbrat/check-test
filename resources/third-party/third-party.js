/**
 * Third party scripts and styles.
 */

// Because dynamic imports work very badly in an editor iframe,
// we put the libraries into a normal bundle file and load it
// inside the iframe only in the admin area.
// We use this script ONLY in the editor.
import Swiper from 'swiper/bundle';
import 'swiper/css/bundle';

// Prism for code highlighting
import Prism from 'prismjs';
import 'prismjs/components/prism-python';
import 'prismjs/plugins/line-numbers/prism-line-numbers';
import 'prismjs/themes/prism-tomorrow.css';
import 'prismjs/plugins/line-numbers/prism-line-numbers.css';

Prism.manual = true;

if (typeof window !== 'undefined') {
	window.Swiper = Swiper;
	window.Prism = Prism;
}
