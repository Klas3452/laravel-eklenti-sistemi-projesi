# ValexAdmin Source Inventory

Source inspected read-only: `D:\valexadmin-80\HTML`. Source files were not changed. Inventory is recursive and includes both `src/` and `dist/`, bundled upstream icon documentation, configs and legal files.

| Measure | Count |
|---|---:|
| All files | 28648 |
| HTML | 173 |
| CSS | 190 |
| JavaScript (.js + .mjs) | 3403 |
| Font files (.eot/.otf/.ttf/.woff/.woff2) | 153 |
| Image/icon files (.png/.jpg/.jpeg/.gif/.svg/.webp/.avif/.ico/.bmp) | 21028 |
| Third-party runtime files under assets/libs | 1402 |
| Upstream icon-font package files under assets/icon-fonts | 26803 |
| Direct endor path files | 4 |
| Directories | 407 |

## HTML source sets

- `dist/html/`: 127 files, including 126 page examples and `partials/switcher.html`.
- `dist/assets/icon-fonts/`: 23 bundled upstream documentation/test HTML files; these are not Admin pages.
- `src/assets/icon-fonts/`: 23 source copies of upstream documentation/test HTML files; these are not Admin pages.

Every path is enumerated in `VALEXADMIN_ASSET_MAP.md`; all 173 HTML files have an individual row in `VALEXADMIN_HTML_PAGE_MAP.md`.

## Extension inventory

| Extension | Files |
|---|---:|
| .babelrc | 1 |
| .browserslistrc | 1 |
| .css | 190 |
| .digest | 1 |
| .download | 1 |
| .editorconfig | 1 |
| .eot | 36 |
| .eslintignore | 1 |
| .fig | 2 |
| .flow | 8 |
| .gif | 1 |
| .gitattributes | 1 |
| .gitignore | 2 |
| .gz | 5 |
| .hbs | 7 |
| .html | 173 |
| .ico | 4 |
| .jpg | 132 |
| .js | 3390 |
| .json | 77 |
| .jsx | 2 |
| .keep | 1 |
| .keep 3 | 1 |
| .less | 38 |
| .log | 1 |
| .map | 12 |
| .md | 3352 |
| .mjs | 13 |
| .mp4 | 1 |
| .otf | 2 |
| .png | 2035 |
| .rb | 1 |
| .scss | 140 |
| .stylelintrc | 1 |
| .svelte | 2 |
| .svg | 18856 |
| .ts | 1 |
| .ttf | 43 |
| .txt | 10 |
| .woff | 37 |
| .woff2 | 35 |
| .xml | 2 |
| .yml | 20 |
| .zip | 2 |
| [no extension] | 6 |

## Source directory outline

- Root build inputs: `package.json`, `package-lock.json`, `gulpfile.js`, `Readme-Legal.txt`.
- `src/assets/`: source styles, icon packages, fonts, images and library code.
- `dist/assets/`: built/distributable assets and bundled third-party libraries.
- `dist/html/`: rendered Valex page examples and switcher partial.
- `dist/`
- `src/`
- `dist\assets/`
- `dist\html/`
- `dist\assets\css/`
- `dist\assets\icon-fonts/`
- `dist\assets\images/`
- `dist\assets\js/`
- `dist\assets\libs/`
- `dist\assets\scss/`
- `dist\assets\video/`
- `dist\assets\icon-fonts\bootstrap-icons/`
- `dist\assets\icon-fonts\boxicons/`
- `dist\assets\icon-fonts\feather/`
- `dist\assets\icon-fonts\fontawesome/`
- `dist\assets\icon-fonts\ionicons/`
- `dist\assets\icon-fonts\line-awesome/`
- `dist\assets\icon-fonts\materialdesignicons/`
- `dist\assets\icon-fonts\pe7-icons/`
- `dist\assets\icon-fonts\RemixIcons/`
- `dist\assets\icon-fonts\simple-line-icons/`
- `dist\assets\icon-fonts\tabler-icons/`
- `dist\assets\icon-fonts\themify/`
- `dist\assets\icon-fonts\typicons.font/`
- `dist\assets\icon-fonts\weather-icons-master/`
- `dist\assets\icon-fonts\bootstrap-icons\icons/`
- `dist\assets\icon-fonts\bootstrap-icons\icons\build/`
- `dist\assets\icon-fonts\bootstrap-icons\icons\docs/`
- `dist\assets\icon-fonts\bootstrap-icons\icons\font/`
- `dist\assets\icon-fonts\bootstrap-icons\icons\icons/`
- `dist\assets\icon-fonts\bootstrap-icons\icons\build\font/`
- `dist\assets\icon-fonts\bootstrap-icons\icons\docs\assets/`
- `dist\assets\icon-fonts\bootstrap-icons\icons\docs\content/`
- `dist\assets\icon-fonts\bootstrap-icons\icons\docs\layouts/`
- `dist\assets\icon-fonts\bootstrap-icons\icons\docs\static/`
- `dist\assets\icon-fonts\bootstrap-icons\icons\docs\assets\js/`
- `dist\assets\icon-fonts\bootstrap-icons\icons\docs\assets\scss/`
- `dist\assets\icon-fonts\bootstrap-icons\icons\docs\assets\js\vendor/`
- `dist\assets\icon-fonts\bootstrap-icons\icons\docs\content\icons/`
- `dist\assets\icon-fonts\bootstrap-icons\icons\docs\layouts\_default/`
- `dist\assets\icon-fonts\bootstrap-icons\icons\docs\layouts\icons/`
- `dist\assets\icon-fonts\bootstrap-icons\icons\docs\layouts\partials/`
- `dist\assets\icon-fonts\bootstrap-icons\icons\docs\layouts\shortcodes/`
- `dist\assets\icon-fonts\bootstrap-icons\icons\docs\layouts\partials\home/`
- `dist\assets\icon-fonts\bootstrap-icons\icons\docs\layouts\partials\icons/`
- `dist\assets\icon-fonts\bootstrap-icons\icons\docs\static\assets/`
- `dist\assets\icon-fonts\bootstrap-icons\icons\docs\static\assets\css/`
- `dist\assets\icon-fonts\bootstrap-icons\icons\docs\static\assets\img/`
- `dist\assets\icon-fonts\bootstrap-icons\icons\docs\static\assets\js/`
- `dist\assets\icon-fonts\bootstrap-icons\icons\docs\static\assets\img\favicons/`
- `dist\assets\icon-fonts\bootstrap-icons\icons\font\fonts/`
- `dist\assets\icon-fonts\boxicons\css/`
- `dist\assets\icon-fonts\boxicons\dist/`
- `dist\assets\icon-fonts\boxicons\fonts/`
- `dist\assets\icon-fonts\boxicons\iconjar/`
- `dist\assets\icon-fonts\boxicons\src/`
- `dist\assets\icon-fonts\boxicons\svg/`
- `dist\assets\icon-fonts\boxicons\svg\logos/`
- `dist\assets\icon-fonts\boxicons\svg\regular/`
- `dist\assets\icon-fonts\boxicons\svg\solid/`
- `dist\assets\icon-fonts\feather\fonts/`
- `dist\assets\icon-fonts\feather\fonts\feather/`
- `dist\assets\icon-fonts\feather\fonts\fonts/`
- `dist\assets\icon-fonts\fontawesome\css/`
- `dist\assets\icon-fonts\fontawesome\js/`
- `dist\assets\icon-fonts\fontawesome\less/`
- `dist\assets\icon-fonts\fontawesome\metadata/`
- `dist\assets\icon-fonts\fontawesome\scss/`
- `dist\assets\icon-fonts\fontawesome\sprites/`
- `dist\assets\icon-fonts\fontawesome\svgs/`
- `dist\assets\icon-fonts\fontawesome\webfonts/`
- `dist\assets\icon-fonts\fontawesome\svgs\brands/`
- `dist\assets\icon-fonts\fontawesome\svgs\regular/`
- `dist\assets\icon-fonts\fontawesome\svgs\solid/`
- `dist\assets\icon-fonts\ionicons\collection/`
- `dist\assets\icon-fonts\ionicons\css/`
- `dist\assets\icon-fonts\ionicons\esm/`
- `dist\assets\icon-fonts\ionicons\fonts/`
- `dist\assets\icon-fonts\ionicons\ionicons/`
- `dist\assets\icon-fonts\ionicons\collection\icon/`
- `dist\assets\icon-fonts\ionicons\collection\icon\svg/`
- `dist\assets\icon-fonts\ionicons\esm\es5/`
- `dist\assets\icon-fonts\ionicons\esm\es5\polyfills/`
- `dist\assets\icon-fonts\ionicons\ionicons\svg/`
- `dist\assets\icon-fonts\line-awesome\1.3.0/`
- `dist\assets\icon-fonts\line-awesome\1.3.0\css/`
- `dist\assets\icon-fonts\line-awesome\1.3.0\fonts/`
- `dist\assets\icon-fonts\line-awesome\1.3.0\scss/`
- `dist\assets\icon-fonts\line-awesome\1.3.0\svg/`
- `dist\assets\icon-fonts\materialdesignicons\fonts/`
- `dist\assets\icon-fonts\pe7-icons\pe-icon-7-stroke/`
- `dist\assets\icon-fonts\pe7-icons\pe-icon-7-stroke\css/`
- `dist\assets\icon-fonts\pe7-icons\pe-icon-7-stroke\fonts/`
- `dist\assets\icon-fonts\RemixIcons\fonts/`
- `dist\assets\icon-fonts\simple-line-icons\fonts/`
- `dist\assets\icon-fonts\tabler-icons\iconfont/`
- `dist\assets\icon-fonts\tabler-icons\icons/`
- `dist\assets\icon-fonts\tabler-icons\icons-png/`
- `dist\assets\icon-fonts\tabler-icons\icons-react/`
- `dist\assets\icon-fonts\tabler-icons\iconfont\fonts/`
- `dist\assets\icon-fonts\tabler-icons\icons-react\dist/`
- `dist\assets\icon-fonts\tabler-icons\icons-react\icons-js/`
- `dist\assets\icon-fonts\themify\fonts/`
- `dist\assets\icon-fonts\weather-icons-master\css/`
- `dist\assets\icon-fonts\weather-icons-master\font/`
- `dist\assets\images\brand-logos/`
- `dist\assets\images\ecommerce/`
- `dist\assets\images\faces/`
- `dist\assets\images\flags/`
- `dist\assets\images\media/`
- `dist\assets\images\menu-bg-images/`
- `dist\assets\images\svgicons/`
- `dist\assets\images\faces\select2/`
- `dist\assets\images\media\file-manager/`
- `dist\assets\images\media\landing/`
- `dist\assets\images\media\pngs/`
- `dist\assets\images\media\landing\web/`
- `dist\assets\libs\@popperjs/`
- `dist\assets\libs\@simonwep/`
- `dist\assets\libs\apexcharts/`
- `dist\assets\libs\awesome-notifications/`
- `dist\assets\libs\bootstrap/`
- `dist\assets\libs\chart.js/`
- `dist\assets\libs\choices.js/`
- `dist\assets\libs\cleave.js/`
- `dist\assets\libs\datatables.net-bs5/`
- `dist\assets\libs\dragula/`
- `dist\assets\libs\dropzone/`
- `dist\assets\libs\echarts/`
- `dist\assets\libs\filepond/`
- `dist\assets\libs\filepond-plugin-file-encode/`
- `dist\assets\libs\filepond-plugin-file-validate-size/`
- `dist\assets\libs\filepond-plugin-file-validate-type/`
- `dist\assets\libs\filepond-plugin-image-crop/`
- `dist\assets\libs\filepond-plugin-image-edit/`
- `dist\assets\libs\filepond-plugin-image-exif-orientation/`
- `dist\assets\libs\filepond-plugin-image-preview/`
- `dist\assets\libs\filepond-plugin-image-resize/`
- `dist\assets\libs\filepond-plugin-image-transform/`
- `dist\assets\libs\flatpickr/`
- `dist\assets\libs\fullcalendar/`
- `dist\assets\libs\glightbox/`
- `dist\assets\libs\gmaps/`
- `dist\assets\libs\gridjs/`
- `dist\assets\libs\js-treeview/`
- `dist\assets\libs\jsvectormap/`
- `dist\assets\libs\leaflet/`
- `dist\assets\libs\masonry-layout/`
- `dist\assets\libs\moment/`
- `dist\assets\libs\node-waves/`
- `dist\assets\libs\nouislider/`
- `dist\assets\libs\particles.js/`
- `dist\assets\libs\prismjs/`
- `dist\assets\libs\quill/`
- `dist\assets\libs\rater-js/`
- `dist\assets\libs\simplebar/`
- `dist\assets\libs\slick-slider/`
- `dist\assets\libs\sweetalert2/`
- `dist\assets\libs\swiper/`
- `dist\assets\libs\wnumb/`
- `dist\assets\libs\@popperjs\core/`
- `dist\assets\libs\@popperjs\core\cjs/`
- `dist\assets\libs\@popperjs\core\esm/`
- `dist\assets\libs\@popperjs\core\umd/`
- `dist\assets\libs\@popperjs\core\esm\dom-utils/`
- `dist\assets\libs\@popperjs\core\esm\modifiers/`
- `dist\assets\libs\@popperjs\core\esm\utils/`
- `dist\assets\libs\@simonwep\pickr/`
- `dist\assets\libs\@simonwep\pickr\themes/`
- `dist\assets\libs\apexcharts\locales/`
- `dist\assets\libs\bootstrap\css/`
- `dist\assets\libs\bootstrap\js/`
- `dist\assets\libs\chart.js\chunks/`
- `dist\assets\libs\chart.js\docs/`
- `dist\assets\libs\choices.js\public/`
- `dist\assets\libs\choices.js\src/`
- `dist\assets\libs\choices.js\public\assets/`
- `dist\assets\libs\choices.js\public\assets\scripts/`
- `dist\assets\libs\choices.js\public\assets\styles/`
- `dist\assets\libs\cleave.js\addons/`
- `dist\assets\libs\datatables.net-bs5\css/`
- `dist\assets\libs\datatables.net-bs5\images/`
- `dist\assets\libs\datatables.net-bs5\js/`
- `dist\assets\libs\datatables.net-bs5\types/`
- `dist\assets\libs\echarts\extension/`
- `dist\assets\libs\flatpickr\esm/`
- `dist\assets\libs\flatpickr\l10n/`
- `dist\assets\libs\flatpickr\plugins/`
- `dist\assets\libs\flatpickr\themes/`
- `dist\assets\libs\flatpickr\types/`
- `dist\assets\libs\flatpickr\utils/`
- `dist\assets\libs\flatpickr\esm\l10n/`
- `dist\assets\libs\flatpickr\esm\plugins/`
- `dist\assets\libs\flatpickr\esm\types/`
- `dist\assets\libs\flatpickr\esm\utils/`
- `dist\assets\libs\flatpickr\esm\plugins\confirmDate/`
- `dist\assets\libs\flatpickr\esm\plugins\labelPlugin/`
- `dist\assets\libs\flatpickr\esm\plugins\monthSelect/`
- `dist\assets\libs\flatpickr\esm\plugins\weekSelect/`
- `dist\assets\libs\flatpickr\plugins\confirmDate/`
- `dist\assets\libs\flatpickr\plugins\labelPlugin/`
- `dist\assets\libs\flatpickr\plugins\monthSelect/`
- `dist\assets\libs\flatpickr\plugins\weekSelect/`
- `dist\assets\libs\fullcalendar\locales/`
- `dist\assets\libs\glightbox\css/`
- `dist\assets\libs\glightbox\js/`
- `dist\assets\libs\gmaps\docs/`
- `dist\assets\libs\gmaps\examples/`
- `dist\assets\libs\gmaps\lib/`
- `dist\assets\libs\gmaps\test/`
- `dist\assets\libs\gridjs\src/`
- `dist\assets\libs\gridjs\theme/`
- `dist\assets\libs\jsvectormap\css/`
- `dist\assets\libs\jsvectormap\js/`
- `dist\assets\libs\jsvectormap\maps/`
- `dist\assets\libs\leaflet\images/`
- `dist\assets\libs\moment\locale/`
- `dist\assets\libs\moment\min/`
- `dist\assets\libs\particles.js\demo/`
- `dist\assets\libs\prismjs\components/`
- `dist\assets\libs\prismjs\plugins/`
- `dist\assets\libs\prismjs\themes/`
- `dist\assets\libs\prismjs\plugins\autolinker/`
- `dist\assets\libs\prismjs\plugins\autoloader/`
- `dist\assets\libs\prismjs\plugins\command-line/`
- `dist\assets\libs\prismjs\plugins\copy-to-clipboard/`
- `dist\assets\libs\prismjs\plugins\custom-class/`
- `dist\assets\libs\prismjs\plugins\data-uri-highlight/`
- `dist\assets\libs\prismjs\plugins\diff-highlight/`
- `dist\assets\libs\prismjs\plugins\download-button/`
- `dist\assets\libs\prismjs\plugins\file-highlight/`
- `dist\assets\libs\prismjs\plugins\filter-highlight-all/`
- `dist\assets\libs\prismjs\plugins\highlight-keywords/`
- `dist\assets\libs\prismjs\plugins\inline-color/`
- `dist\assets\libs\prismjs\plugins\jsonp-highlight/`
- `dist\assets\libs\prismjs\plugins\keep-markup/`
- `dist\assets\libs\prismjs\plugins\line-highlight/`
- `dist\assets\libs\prismjs\plugins\line-numbers/`
- `dist\assets\libs\prismjs\plugins\match-braces/`
- `dist\assets\libs\prismjs\plugins\normalize-whitespace/`
- `dist\assets\libs\prismjs\plugins\previewers/`
- `dist\assets\libs\prismjs\plugins\remove-initial-line-feed/`
- `dist\assets\libs\prismjs\plugins\show-invisibles/`
- `dist\assets\libs\prismjs\plugins\show-language/`
- `dist\assets\libs\prismjs\plugins\toolbar/`
- `dist\assets\libs\prismjs\plugins\treeview/`
- `dist\assets\libs\prismjs\plugins\unescaped-markup/`
- `dist\assets\libs\prismjs\plugins\wpd/`
- `dist\assets\libs\rater-js\example/`
- `dist\assets\libs\rater-js\lib/`
- `dist\assets\libs\rater-js\test/`
- `dist\assets\libs\slick-slider\slick/`
- `dist\assets\libs\slick-slider\slick\fonts/`
- `dist\assets\libs\swiper\angular/`
- `dist\assets\libs\swiper\components-shared/`
- `dist\assets\libs\swiper\core/`
- `dist\assets\libs\swiper\modules/`
- `dist\assets\libs\swiper\react/`
- `dist\assets\libs\swiper\shared/`
- `dist\assets\libs\swiper\solid/`
- `dist\assets\libs\swiper\svelte/`
- `dist\assets\libs\swiper\types/`
- `dist\assets\libs\swiper\vue/`
- `dist\assets\libs\swiper\angular\angular/`
- `dist\assets\libs\swiper\angular\esm2020/`
- `dist\assets\libs\swiper\angular\fesm2015/`
- `dist\assets\libs\swiper\angular\fesm2020/`
- `dist\assets\libs\swiper\angular\angular\src/`
- `dist\assets\libs\swiper\angular\esm2020\angular/`
- `dist\assets\libs\swiper\angular\esm2020\angular\src/`
- `dist\assets\libs\swiper\core\breakpoints/`
- `dist\assets\libs\swiper\core\check-overflow/`
- `dist\assets\libs\swiper\core\classes/`
- `dist\assets\libs\swiper\core\events/`
- `dist\assets\libs\swiper\core\grab-cursor/`
- `dist\assets\libs\swiper\core\images/`
- `dist\assets\libs\swiper\core\loop/`
- `dist\assets\libs\swiper\core\modules/`
- `dist\assets\libs\swiper\core\slide/`
- `dist\assets\libs\swiper\core\transition/`
- `dist\assets\libs\swiper\core\translate/`
- `dist\assets\libs\swiper\core\update/`
- `dist\assets\libs\swiper\core\modules\observer/`
- `dist\assets\libs\swiper\core\modules\resize/`
- `dist\assets\libs\swiper\modules\a11y/`
- `dist\assets\libs\swiper\modules\autoplay/`
- `dist\assets\libs\swiper\modules\controller/`
- `dist\assets\libs\swiper\modules\effect-cards/`
- `dist\assets\libs\swiper\modules\effect-coverflow/`
- `dist\assets\libs\swiper\modules\effect-creative/`
- `dist\assets\libs\swiper\modules\effect-cube/`
- `dist\assets\libs\swiper\modules\effect-fade/`
- `dist\assets\libs\swiper\modules\effect-flip/`
- `dist\assets\libs\swiper\modules\free-mode/`
- `dist\assets\libs\swiper\modules\grid/`
- `dist\assets\libs\swiper\modules\hash-navigation/`
- `dist\assets\libs\swiper\modules\history/`
- `dist\assets\libs\swiper\modules\keyboard/`
- `dist\assets\libs\swiper\modules\lazy/`
- `dist\assets\libs\swiper\modules\manipulation/`
- `dist\assets\libs\swiper\modules\mousewheel/`
- `dist\assets\libs\swiper\modules\navigation/`
- `dist\assets\libs\swiper\modules\pagination/`
- `dist\assets\libs\swiper\modules\parallax/`
- `dist\assets\libs\swiper\modules\scrollbar/`
- `dist\assets\libs\swiper\modules\thumbs/`
- `dist\assets\libs\swiper\modules\virtual/`
- `dist\assets\libs\swiper\modules\zoom/`
- `dist\assets\libs\swiper\modules\manipulation\methods/`
- `dist\assets\libs\swiper\types\modules/`
- `dist\assets\scss\bootstrap/`
- `dist\assets\scss\custom/`
- `dist\assets\scss\menu-styles/`
- `dist\assets\scss\pages/`
- `dist\assets\scss\util/`
- `dist\html\partials/`
- `src\assets/`
- `src\assets\css/`
- `src\assets\icon-fonts/`
- `src\assets\icon-fonts\bootstrap-icons/`
- `src\assets\icon-fonts\boxicons/`
- `src\assets\icon-fonts\feather/`
- `src\assets\icon-fonts\fontawesome/`
- `src\assets\icon-fonts\ionicons/`
- `src\assets\icon-fonts\line-awesome/`
- `src\assets\icon-fonts\materialdesignicons/`
- `src\assets\icon-fonts\pe7-icons/`
- `src\assets\icon-fonts\RemixIcons/`
- `src\assets\icon-fonts\simple-line-icons/`
- `src\assets\icon-fonts\tabler-icons/`
- `src\assets\icon-fonts\bootstrap-icons\icons/`
- `src\assets\icon-fonts\bootstrap-icons\icons\.github/`
- `src\assets\icon-fonts\bootstrap-icons\icons\build/`
- `src\assets\icon-fonts\bootstrap-icons\icons\docs/`
- `src\assets\icon-fonts\bootstrap-icons\icons\font/`
- `src\assets\icon-fonts\bootstrap-icons\icons\icons/`
- `src\assets\icon-fonts\bootstrap-icons\icons\.github\ISSUE_TEMPLATE/`
- `src\assets\icon-fonts\bootstrap-icons\icons\.github\workflows/`
- `src\assets\icon-fonts\bootstrap-icons\icons\build\font/`
- `src\assets\icon-fonts\bootstrap-icons\icons\docs\assets/`
- `src\assets\icon-fonts\bootstrap-icons\icons\docs\content/`
- `src\assets\icon-fonts\bootstrap-icons\icons\docs\layouts/`
- `src\assets\icon-fonts\bootstrap-icons\icons\docs\static/`
- `src\assets\icon-fonts\bootstrap-icons\icons\docs\assets\js/`
- `src\assets\icon-fonts\bootstrap-icons\icons\docs\assets\scss/`
- `src\assets\icon-fonts\bootstrap-icons\icons\docs\assets\js\vendor/`
- `src\assets\icon-fonts\bootstrap-icons\icons\docs\content\icons/`
- `src\assets\icon-fonts\bootstrap-icons\icons\docs\layouts\_default/`
- `src\assets\icon-fonts\bootstrap-icons\icons\docs\layouts\icons/`
- `src\assets\icon-fonts\bootstrap-icons\icons\docs\layouts\partials/`
- `src\assets\icon-fonts\bootstrap-icons\icons\docs\layouts\shortcodes/`
- `src\assets\icon-fonts\bootstrap-icons\icons\docs\layouts\partials\home/`
- `src\assets\icon-fonts\bootstrap-icons\icons\docs\layouts\partials\icons/`
- `src\assets\icon-fonts\bootstrap-icons\icons\docs\static\assets/`
- `src\assets\icon-fonts\bootstrap-icons\icons\docs\static\assets\css/`
- `src\assets\icon-fonts\bootstrap-icons\icons\docs\static\assets\img/`
- `src\assets\icon-fonts\bootstrap-icons\icons\docs\static\assets\js/`
- `src\assets\icon-fonts\bootstrap-icons\icons\docs\static\assets\img\favicons/`
- `src\assets\icon-fonts\bootstrap-icons\icons\font\fonts/`
- `src\assets\icon-fonts\boxicons\.github/`
- `src\assets\icon-fonts\boxicons\css/`
- `src\assets\icon-fonts\boxicons\dist/`
- `src\assets\icon-fonts\boxicons\fonts/`
- `src\assets\icon-fonts\boxicons\iconjar/`
- `src\assets\icon-fonts\boxicons\src/`
- `src\assets\icon-fonts\boxicons\svg/`
- `src\assets\icon-fonts\boxicons\svg\logos/`
- `src\assets\icon-fonts\boxicons\svg\regular/`
- `src\assets\icon-fonts\boxicons\svg\solid/`
- `src\assets\icon-fonts\feather\fonts/`
- `src\assets\icon-fonts\feather\fonts\feather/`
- `src\assets\icon-fonts\feather\fonts\fonts/`
- `src\assets\icon-fonts\fontawesome\css/`
- `src\assets\icon-fonts\fontawesome\js/`
- `src\assets\icon-fonts\fontawesome\less/`
- `src\assets\icon-fonts\fontawesome\metadata/`
- `src\assets\icon-fonts\fontawesome\scss/`
- `src\assets\icon-fonts\fontawesome\sprites/`
- `src\assets\icon-fonts\fontawesome\svgs/`
- `src\assets\icon-fonts\fontawesome\webfonts/`
- `src\assets\icon-fonts\fontawesome\svgs\brands/`
- `src\assets\icon-fonts\fontawesome\svgs\regular/`
- `src\assets\icon-fonts\fontawesome\svgs\solid/`
- `src\assets\icon-fonts\ionicons\collection/`
- `src\assets\icon-fonts\ionicons\css/`
- `src\assets\icon-fonts\ionicons\esm/`
- `src\assets\icon-fonts\ionicons\fonts/`
- `src\assets\icon-fonts\ionicons\ionicons/`
- `src\assets\icon-fonts\ionicons\collection\icon/`
- `src\assets\icon-fonts\ionicons\collection\icon\svg/`
- `src\assets\icon-fonts\ionicons\esm\es5/`
- `src\assets\icon-fonts\ionicons\esm\es5\polyfills/`
- `src\assets\icon-fonts\ionicons\ionicons\svg/`
- `src\assets\icon-fonts\line-awesome\1.3.0/`
- `src\assets\icon-fonts\line-awesome\1.3.0\css/`
- `src\assets\icon-fonts\line-awesome\1.3.0\fonts/`
- `src\assets\icon-fonts\line-awesome\1.3.0\scss/`
- `src\assets\icon-fonts\line-awesome\1.3.0\svg/`
- `src\assets\icon-fonts\materialdesignicons\fonts/`
- `src\assets\icon-fonts\pe7-icons\pe-icon-7-stroke/`
- `src\assets\icon-fonts\pe7-icons\pe-icon-7-stroke\css/`
- `src\assets\icon-fonts\pe7-icons\pe-icon-7-stroke\fonts/`
- `src\assets\icon-fonts\RemixIcons\fonts/`
- `src\assets\icon-fonts\simple-line-icons\fonts/`
- `src\assets\icon-fonts\tabler-icons\iconfont/`
- `src\assets\icon-fonts\tabler-icons\icons/`
- `src\assets\icon-fonts\tabler-icons\iconfont\fonts/`


## Completeness, references and findings

- The recursive source walk covered 28,648 files across 407 directories; every path is in `VALEXADMIN_ASSET_MAP.md`.
- All 173 HTML files are individually represented in `VALEXADMIN_HTML_PAGE_MAP.md`: 127 built `dist/html` files (126 page examples plus one switcher partial) and 46 bundled icon-font documentation/test pages (23 each under `src` and `dist`).
- `src/html/` is absent, although `gulpfile.js` declares it as the HTML build input. Therefore the 126 Valex page files are available only as `dist/html` built references; original HTML include sources cannot be inspected/rebuilt from this folder. No pages were omitted from the available-file inventory.
- Scanning local HTML `href`/`src` references found 28,383 local references overall: 28,075 resolve. In `dist/html`, 234 references (repeated across pages) point to the single nonexistent `checkout.html`; the actual file is `check-out.html`. Remaining missing references come from upstream icon docs containing Hugo/template variables and paths outside their extracted package context.
- SHA-256 was computed for all 28,648 files. It found 9,693 identical-content groups involving 21,317 files. These include mirrored `src`/`dist` assets and same-content image/font/vendor variants. No duplicate was deleted or omitted; see the asset map and duplicate summary in the HTML/page/asset reports.
- `Readme-Legal.txt` says a valid license is required and points to ThemeForest/Spruko terms. Preserve notices and verify entitlement before redistributing bundled CSS/JS/fonts/images or vendor code.
- No asset was classified as safe to delete. Exact runtime unused status needs browser/runtime coverage because scripts, icon registries, CSS URLs and plugin demos can reference assets dynamically.

## Requested final counts

| # | Item | Count/status |
|---:|---|---|
| 1 | Total HTML files in source tree | 173 |
| 2 | HTML files inspected | 173 |
| 3 | HTML files mapped | 173 |
| 4 | CSS files (`.css`) | 190 |
| 5 | JavaScript files (`.js` + `.mjs`) | 3,403 |
| 6 | Vendor runtime files (`assets/libs`) | 1,402; icon-font vendor subtree separately contains 26,803 files |
| 7 | Font files | 153 |
| 7 | Image/icon files | 21,028 |
| 8 | Shared Blade partial candidates | 29 planned; 0 created in this task |
| 9 | Blade component families / files | 11 families planned; 0 component files created |
| 10 | Page views | 126 future views mapped; 0 created |
| 11 | Available source files omitted from inventory/page mapping | 0; however the original `src/html/` build-input directory is absent and is explicitly disclosed |

Local-reference findings: 234 repeated unavailable `checkout.html` targets in the 127 built HTML examples (single unique URI; `check-out.html` exists). Remaining 74 unresolved references across the full 173-page scan are within upstream icon documentation templates/package-root paths. SHA-256 identified 9,693 identical-content groups involving 21,317 files. No source file was modified or deleted.
