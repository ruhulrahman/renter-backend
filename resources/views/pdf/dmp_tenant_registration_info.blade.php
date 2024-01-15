<!DOCTYPE html>
<html lang="en" class="">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tailwind Project</title>
  <style>
    /*
! tailwindcss v3.4.0 | MIT License | https://tailwindcss.com
*/

/*
1. Prevent padding and border from affecting element width. (https://github.com/mozdevs/cssremedy/issues/4)
2. Allow adding a border to an element by just adding a border-width. (https://github.com/tailwindcss/tailwindcss/pull/116)
*/

*,
::before,
::after {
  box-sizing: border-box;
  /* 1 */
  border-width: 0;
  /* 2 */
  border-style: solid;
  /* 2 */
  border-color: #e5e7eb;
  /* 2 */
}

::before,
::after {
  --tw-content: '';
}

/*
1. Use a consistent sensible line-height in all browsers.
2. Prevent adjustments of font size after orientation changes in iOS.
3. Use a more readable tab size.
4. Use the user's configured `sans` font-family by default.
5. Use the user's configured `sans` font-feature-settings by default.
6. Use the user's configured `sans` font-variation-settings by default.
7. Disable tap highlights on iOS
*/

html,
:host {
  line-height: 1.5;
  /* 1 */
  -webkit-text-size-adjust: 100%;
  /* 2 */
  -moz-tab-size: 4;
  /* 3 */
  -o-tab-size: 4;
     tab-size: 4;
  /* 3 */
  font-family: ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
  /* 4 */
  font-feature-settings: normal;
  /* 5 */
  font-variation-settings: normal;
  /* 6 */
  -webkit-tap-highlight-color: transparent;
  /* 7 */
}

/*
1. Remove the margin in all browsers.
2. Inherit line-height from `html` so users can set them as a class directly on the `html` element.
*/

body {
  margin: 0;
  /* 1 */
  line-height: inherit;
  /* 2 */
}

/*
1. Add the correct height in Firefox.
2. Correct the inheritance of border color in Firefox. (https://bugzilla.mozilla.org/show_bug.cgi?id=190655)
3. Ensure horizontal rules are visible by default.
*/

hr {
  height: 0;
  /* 1 */
  color: inherit;
  /* 2 */
  border-top-width: 1px;
  /* 3 */
}

/*
Add the correct text decoration in Chrome, Edge, and Safari.
*/

abbr:where([title]) {
  -webkit-text-decoration: underline dotted;
          text-decoration: underline dotted;
}

/*
Remove the default font size and weight for headings.
*/

h1,
h2,
h3,
h4,
h5,
h6 {
  font-size: inherit;
  font-weight: inherit;
}

/*
Reset links to optimize for opt-in styling instead of opt-out.
*/

a {
  color: inherit;
  text-decoration: inherit;
}

/*
Add the correct font weight in Edge and Safari.
*/

b,
strong {
  font-weight: bolder;
}

/*
1. Use the user's configured `mono` font-family by default.
2. Use the user's configured `mono` font-feature-settings by default.
3. Use the user's configured `mono` font-variation-settings by default.
4. Correct the odd `em` font sizing in all browsers.
*/

code,
kbd,
samp,
pre {
  font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
  /* 1 */
  font-feature-settings: normal;
  /* 2 */
  font-variation-settings: normal;
  /* 3 */
  font-size: 1em;
  /* 4 */
}

/*
Add the correct font size in all browsers.
*/

small {
  font-size: 80%;
}

/*
Prevent `sub` and `sup` elements from affecting the line height in all browsers.
*/

sub,
sup {
  font-size: 75%;
  line-height: 0;
  position: relative;
  vertical-align: baseline;
}

sub {
  bottom: -0.25em;
}

sup {
  top: -0.5em;
}

/*
1. Remove text indentation from table contents in Chrome and Safari. (https://bugs.chromium.org/p/chromium/issues/detail?id=999088, https://bugs.webkit.org/show_bug.cgi?id=201297)
2. Correct table border color inheritance in all Chrome and Safari. (https://bugs.chromium.org/p/chromium/issues/detail?id=935729, https://bugs.webkit.org/show_bug.cgi?id=195016)
3. Remove gaps between table borders by default.
*/

table {
  text-indent: 0;
  /* 1 */
  border-color: inherit;
  /* 2 */
  border-collapse: collapse;
  /* 3 */
}

/*
1. Change the font styles in all browsers.
2. Remove the margin in Firefox and Safari.
3. Remove default padding in all browsers.
*/

button,
input,
optgroup,
select,
textarea {
  font-family: inherit;
  /* 1 */
  font-feature-settings: inherit;
  /* 1 */
  font-variation-settings: inherit;
  /* 1 */
  font-size: 100%;
  /* 1 */
  font-weight: inherit;
  /* 1 */
  line-height: inherit;
  /* 1 */
  color: inherit;
  /* 1 */
  margin: 0;
  /* 2 */
  padding: 0;
  /* 3 */
}

/*
Remove the inheritance of text transform in Edge and Firefox.
*/

button,
select {
  text-transform: none;
}

/*
1. Correct the inability to style clickable types in iOS and Safari.
2. Remove default button styles.
*/

button,
[type='button'],
[type='reset'],
[type='submit'] {
  -webkit-appearance: button;
  /* 1 */
  background-color: transparent;
  /* 2 */
  background-image: none;
  /* 2 */
}

/*
Use the modern Firefox focus style for all focusable elements.
*/

:-moz-focusring {
  outline: auto;
}

/*
Remove the additional `:invalid` styles in Firefox. (https://github.com/mozilla/gecko-dev/blob/2f9eacd9d3d995c937b4251a5557d95d494c9be1/layout/style/res/forms.css#L728-L737)
*/

:-moz-ui-invalid {
  box-shadow: none;
}

/*
Add the correct vertical alignment in Chrome and Firefox.
*/

progress {
  vertical-align: baseline;
}

/*
Correct the cursor style of increment and decrement buttons in Safari.
*/

::-webkit-inner-spin-button,
::-webkit-outer-spin-button {
  height: auto;
}

/*
1. Correct the odd appearance in Chrome and Safari.
2. Correct the outline style in Safari.
*/

[type='search'] {
  -webkit-appearance: textfield;
  /* 1 */
  outline-offset: -2px;
  /* 2 */
}

/*
Remove the inner padding in Chrome and Safari on macOS.
*/

::-webkit-search-decoration {
  -webkit-appearance: none;
}

/*
1. Correct the inability to style clickable types in iOS and Safari.
2. Change font properties to `inherit` in Safari.
*/

::-webkit-file-upload-button {
  -webkit-appearance: button;
  /* 1 */
  font: inherit;
  /* 2 */
}

/*
Add the correct display in Chrome and Safari.
*/

summary {
  display: list-item;
}

/*
Removes the default spacing and border for appropriate elements.
*/

blockquote,
dl,
dd,
h1,
h2,
h3,
h4,
h5,
h6,
hr,
figure,
p,
pre {
  margin: 0;
}

fieldset {
  margin: 0;
  padding: 0;
}

legend {
  padding: 0;
}

ol,
ul,
menu {
  list-style: none;
  margin: 0;
  padding: 0;
}

/*
Reset default styling for dialogs.
*/

dialog {
  padding: 0;
}

/*
Prevent resizing textareas horizontally by default.
*/

textarea {
  resize: vertical;
}

/*
1. Reset the default placeholder opacity in Firefox. (https://github.com/tailwindlabs/tailwindcss/issues/3300)
2. Set the default placeholder color to the user's configured gray 400 color.
*/

input::-moz-placeholder, textarea::-moz-placeholder {
  opacity: 1;
  /* 1 */
  color: #9ca3af;
  /* 2 */
}

input::placeholder,
textarea::placeholder {
  opacity: 1;
  /* 1 */
  color: #9ca3af;
  /* 2 */
}

/*
Set the default cursor for buttons.
*/

button,
[role="button"] {
  cursor: pointer;
}

/*
Make sure disabled buttons don't get the pointer cursor.
*/

:disabled {
  cursor: default;
}

/*
1. Make replaced elements `display: block` by default. (https://github.com/mozdevs/cssremedy/issues/14)
2. Add `vertical-align: middle` to align replaced elements more sensibly by default. (https://github.com/jensimmons/cssremedy/issues/14#issuecomment-634934210)
   This can trigger a poorly considered lint error in some tools but is included by design.
*/

img,
svg,
video,
canvas,
audio,
iframe,
embed,
object {
  display: block;
  /* 1 */
  vertical-align: middle;
  /* 2 */
}

/*
Constrain images and videos to the parent width and preserve their intrinsic aspect ratio. (https://github.com/mozdevs/cssremedy/issues/14)
*/

img,
video {
  max-width: 100%;
  height: auto;
}

/* Make elements with the HTML hidden attribute stay hidden by default */

[hidden] {
  display: none;
}

*, ::before, ::after {
  --tw-border-spacing-x: 0;
  --tw-border-spacing-y: 0;
  --tw-translate-x: 0;
  --tw-translate-y: 0;
  --tw-rotate: 0;
  --tw-skew-x: 0;
  --tw-skew-y: 0;
  --tw-scale-x: 1;
  --tw-scale-y: 1;
  --tw-pan-x:  ;
  --tw-pan-y:  ;
  --tw-pinch-zoom:  ;
  --tw-scroll-snap-strictness: proximity;
  --tw-gradient-from-position:  ;
  --tw-gradient-via-position:  ;
  --tw-gradient-to-position:  ;
  --tw-ordinal:  ;
  --tw-slashed-zero:  ;
  --tw-numeric-figure:  ;
  --tw-numeric-spacing:  ;
  --tw-numeric-fraction:  ;
  --tw-ring-inset:  ;
  --tw-ring-offset-width: 0px;
  --tw-ring-offset-color: #fff;
  --tw-ring-color: rgb(59 130 246 / 0.5);
  --tw-ring-offset-shadow: 0 0 #0000;
  --tw-ring-shadow: 0 0 #0000;
  --tw-shadow: 0 0 #0000;
  --tw-shadow-colored: 0 0 #0000;
  --tw-blur:  ;
  --tw-brightness:  ;
  --tw-contrast:  ;
  --tw-grayscale:  ;
  --tw-hue-rotate:  ;
  --tw-invert:  ;
  --tw-saturate:  ;
  --tw-sepia:  ;
  --tw-drop-shadow:  ;
  --tw-backdrop-blur:  ;
  --tw-backdrop-brightness:  ;
  --tw-backdrop-contrast:  ;
  --tw-backdrop-grayscale:  ;
  --tw-backdrop-hue-rotate:  ;
  --tw-backdrop-invert:  ;
  --tw-backdrop-opacity:  ;
  --tw-backdrop-saturate:  ;
  --tw-backdrop-sepia:  ;
}

::backdrop {
  --tw-border-spacing-x: 0;
  --tw-border-spacing-y: 0;
  --tw-translate-x: 0;
  --tw-translate-y: 0;
  --tw-rotate: 0;
  --tw-skew-x: 0;
  --tw-skew-y: 0;
  --tw-scale-x: 1;
  --tw-scale-y: 1;
  --tw-pan-x:  ;
  --tw-pan-y:  ;
  --tw-pinch-zoom:  ;
  --tw-scroll-snap-strictness: proximity;
  --tw-gradient-from-position:  ;
  --tw-gradient-via-position:  ;
  --tw-gradient-to-position:  ;
  --tw-ordinal:  ;
  --tw-slashed-zero:  ;
  --tw-numeric-figure:  ;
  --tw-numeric-spacing:  ;
  --tw-numeric-fraction:  ;
  --tw-ring-inset:  ;
  --tw-ring-offset-width: 0px;
  --tw-ring-offset-color: #fff;
  --tw-ring-color: rgb(59 130 246 / 0.5);
  --tw-ring-offset-shadow: 0 0 #0000;
  --tw-ring-shadow: 0 0 #0000;
  --tw-shadow: 0 0 #0000;
  --tw-shadow-colored: 0 0 #0000;
  --tw-blur:  ;
  --tw-brightness:  ;
  --tw-contrast:  ;
  --tw-grayscale:  ;
  --tw-hue-rotate:  ;
  --tw-invert:  ;
  --tw-saturate:  ;
  --tw-sepia:  ;
  --tw-drop-shadow:  ;
  --tw-backdrop-blur:  ;
  --tw-backdrop-brightness:  ;
  --tw-backdrop-contrast:  ;
  --tw-backdrop-grayscale:  ;
  --tw-backdrop-hue-rotate:  ;
  --tw-backdrop-invert:  ;
  --tw-backdrop-opacity:  ;
  --tw-backdrop-saturate:  ;
  --tw-backdrop-sepia:  ;
}

/* Group Utilities */

.tenant_table {
}

.tenant_table tbody {
}

.tenant_table tbody tr {
}

.tenant_table tbody tr td:nth-child(1) {
  width: 2px;
  padding: 2px 0px;
  font-weight: 600;
}

.tenant_table tbody tr td {
  font-weight: 600;
}

.td-underlined {
  border-bottom-width: 1px;
  border-style: dashed;
  --tw-border-opacity: 1;
  border-color: rgb(0 0 0 / var(--tw-border-opacity));
}

.td-upperline {
  border-top-width: 1px;
  border-style: dashed;
  --tw-border-opacity: 1;
  border-color: rgb(0 0 0 / var(--tw-border-opacity));
}

.table-bordered {
  border-collapse: collapse;
  border-width: 1px;
  --tw-border-opacity: 1;
  border-color: rgb(100 116 139 / var(--tw-border-opacity));
}

.table-bordered tbody {
}

.table-bordered tbody tr {
}

.table-bordered tbody tr th {
}

.table-bordered tbody tr td {
  border: 1px solid gray;
  text-align: center;
}

.table-bordered tbody tr td:nth-child(1) {
  margin: 0px;
  width: 2.5rem;
  padding: 0px;
}

.m-4 {
  margin: 1rem;
}

.mx-auto {
  margin-left: auto;
  margin-right: auto;
}

.ml-10 {
  margin-left: 2.5rem;
}

.ml-2 {
  margin-left: 0.5rem;
}

.mr-2 {
  margin-right: 0.5rem;
}

.mt-10 {
  margin-top: 2.5rem;
}

.mt-2 {
  margin-top: 0.5rem;
}

.mt-4 {
  margin-top: 1rem;
}

.mt-6 {
  margin-top: 1.5rem;
}

.mt-\[100px\] {
  margin-top: 100px;
}

.flex {
  display: flex;
}

.table {
  display: table;
}

.h-12 {
  height: 3rem;
}

.h-16 {
  height: 4rem;
}

.h-20 {
  height: 5rem;
}

.h-24 {
  height: 6rem;
}

.h-28 {
  height: 7rem;
}

.h-32 {
  height: 8rem;
}

.h-36 {
  height: 9rem;
}

.h-48 {
  height: 12rem;
}

.h-5 {
  height: 1.25rem;
}

.h-56 {
  height: 14rem;
}

.h-60 {
  height: 15rem;
}

.h-72 {
  height: 18rem;
}

.h-8 {
  height: 2rem;
}

.h-\[150px\] {
  height: 150px;
}

.h-\[180px\] {
  height: 180px;
}

.h-\[55px\] {
  height: 55px;
}

.h-\[60px\] {
  height: 60px;
}

.h-\[80px\] {
  height: 80px;
}

.h-a4 {
  height: 297mm;
}

.h-screen {
  height: 100vh;
}

.h-auto {
  height: auto;
}

.w-1\/3 {
  width: 33.333333%;
}

.w-12 {
  width: 3rem;
}

.w-14 {
  width: 3.5rem;
}

.w-2\/3 {
  width: 66.666667%;
}

.w-28 {
  width: 7rem;
}

.w-32 {
  width: 8rem;
}

.w-5 {
  width: 1.25rem;
}

.w-52 {
  width: 13rem;
}

.w-7 {
  width: 1.75rem;
}

.w-72 {
  width: 18rem;
}

.w-8 {
  width: 2rem;
}

.w-\[0px\] {
  width: 0px;
}

.w-\[100px\] {
  width: 100px;
}

.w-\[130px\] {
  width: 130px;
}

.w-\[135px\] {
  width: 135px;
}

.w-\[150px\] {
  width: 150px;
}

.w-\[180px\] {
  width: 180px;
}

.w-\[190px\] {
  width: 190px;
}

.w-\[200px\] {
  width: 200px;
}

.w-\[250px\] {
  width: 250px;
}

.w-\[280px\] {
  width: 280px;
}

.w-\[40px\] {
  width: 40px;
}

.w-\[450px\] {
  width: 450px;
}

.w-\[480px\] {
  width: 480px;
}

.w-\[50px\] {
  width: 50px;
}

.w-\[55px\] {
  width: 55px;
}

.w-\[62px\] {
  width: 62px;
}

.w-\[70px\] {
  width: 70px;
}

.w-\[80px\] {
  width: 80px;
}

.w-\[90px\] {
  width: 90px;
}

.w-a4 {
  width: 210mm;
}

.w-auto {
  width: auto;
}

.w-full {
  width: 100%;
}

.w-\[230px\] {
  width: 230px;
}

.transform {
  transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y));
}

.cursor-pointer {
  cursor: pointer;
}

.appearance-none {
  -webkit-appearance: none;
     -moz-appearance: none;
          appearance: none;
}

.flex-row {
  flex-direction: row;
}

.flex-col {
  flex-direction: column;
}

.items-start {
  align-items: flex-start;
}

.items-center {
  align-items: center;
}

.justify-end {
  justify-content: flex-end;
}

.justify-center {
  justify-content: center;
}

.justify-between {
  justify-content: space-between;
}

.whitespace-nowrap {
  white-space: nowrap;
}

.rounded-3xl {
  border-radius: 1.5rem;
}

.rounded-\[50px\] {
  border-radius: 50px;
}

.rounded-full {
  border-radius: 9999px;
}

.rounded-lg {
  border-radius: 0.5rem;
}

.rounded-xl {
  border-radius: 0.75rem;
}

.border {
  border-width: 1px;
}

.border-2 {
  border-width: 2px;
}

.border-b-4 {
  border-bottom-width: 4px;
}

.border-double {
  border-style: double;
}

.border-black {
  --tw-border-opacity: 1;
  border-color: rgb(0 0 0 / var(--tw-border-opacity));
}

.border-gray-950 {
  --tw-border-opacity: 1;
  border-color: rgb(3 7 18 / var(--tw-border-opacity));
}

.bg-blue-400 {
  --tw-bg-opacity: 1;
  background-color: rgb(96 165 250 / var(--tw-bg-opacity));
}

.bg-blue-500 {
  --tw-bg-opacity: 1;
  background-color: rgb(59 130 246 / var(--tw-bg-opacity));
}

.bg-fuchsia-600 {
  --tw-bg-opacity: 1;
  background-color: rgb(192 38 211 / var(--tw-bg-opacity));
}

.bg-green-300 {
  --tw-bg-opacity: 1;
  background-color: rgb(134 239 172 / var(--tw-bg-opacity));
}

.bg-green-600 {
  --tw-bg-opacity: 1;
  background-color: rgb(22 163 74 / var(--tw-bg-opacity));
}

.bg-orange-600 {
  --tw-bg-opacity: 1;
  background-color: rgb(234 88 12 / var(--tw-bg-opacity));
}

.bg-purple-600 {
  --tw-bg-opacity: 1;
  background-color: rgb(147 51 234 / var(--tw-bg-opacity));
}

.bg-red-200 {
  --tw-bg-opacity: 1;
  background-color: rgb(254 202 202 / var(--tw-bg-opacity));
}

.bg-red-600 {
  --tw-bg-opacity: 1;
  background-color: rgb(220 38 38 / var(--tw-bg-opacity));
}

.bg-yellow-600 {
  --tw-bg-opacity: 1;
  background-color: rgb(202 138 4 / var(--tw-bg-opacity));
}

.bg-gradient-to-r {
  background-image: linear-gradient(to right, var(--tw-gradient-stops));
}

.from-indigo-500 {
  --tw-gradient-from: #6366f1 var(--tw-gradient-from-position);
  --tw-gradient-to: rgb(99 102 241 / 0) var(--tw-gradient-to-position);
  --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to);
}

.via-purple-500 {
  --tw-gradient-to: rgb(168 85 247 / 0)  var(--tw-gradient-to-position);
  --tw-gradient-stops: var(--tw-gradient-from), #a855f7 var(--tw-gradient-via-position), var(--tw-gradient-to);
}

.to-pink-500 {
  --tw-gradient-to: #ec4899 var(--tw-gradient-to-position);
}

.p-10 {
  padding: 2.5rem;
}

.p-2 {
  padding: 0.5rem;
}

.p-4 {
  padding: 1rem;
}

.p-5 {
  padding: 1.25rem;
}

.px-20 {
  padding-left: 5rem;
  padding-right: 5rem;
}

.px-4 {
  padding-left: 1rem;
  padding-right: 1rem;
}

.px-5 {
  padding-left: 1.25rem;
  padding-right: 1.25rem;
}

.py-2 {
  padding-top: 0.5rem;
  padding-bottom: 0.5rem;
}

.py-20 {
  padding-top: 5rem;
  padding-bottom: 5rem;
}

.py-3 {
  padding-top: 0.75rem;
  padding-bottom: 0.75rem;
}

.py-4 {
  padding-top: 1rem;
  padding-bottom: 1rem;
}

.pb-10 {
  padding-bottom: 2.5rem;
}

.pb-2 {
  padding-bottom: 0.5rem;
}

.pb-\[50px\] {
  padding-bottom: 50px;
}

.pl-10 {
  padding-left: 2.5rem;
}

.pl-\[10px\] {
  padding-left: 10px;
}

.pl-\[5px\] {
  padding-left: 5px;
}

.pt-\[40px\] {
  padding-top: 40px;
}

.pt-\[60px\] {
  padding-top: 60px;
}

.pl-\[80px\] {
  padding-left: 80px;
}

.pb-48 {
  padding-bottom: 12rem;
}

.text-center {
  text-align: center;
}

.text-right {
  text-align: right;
}

.text-6xl {
  font-size: 3.75rem;
  line-height: 1;
}

.text-\[12px\] {
  font-size: 12px;
}

.text-\[14px\] {
  font-size: 14px;
}

.text-\[20px\] {
  font-size: 20px;
}

.text-\[40px\] {
  font-size: 40px;
}

.text-sm {
  font-size: 0.875rem;
  line-height: 1.25rem;
}

.font-bold {
  font-weight: 700;
}

.font-extrabold {
  font-weight: 800;
}

.font-semibold {
  font-weight: 600;
}

.italic {
  font-style: italic;
}

.text-blue-300 {
  --tw-text-opacity: 1;
  color: rgb(147 197 253 / var(--tw-text-opacity));
}

.text-blue-600 {
  --tw-text-opacity: 1;
  color: rgb(37 99 235 / var(--tw-text-opacity));
}

.text-cyan-300 {
  --tw-text-opacity: 1;
  color: rgb(103 232 249 / var(--tw-text-opacity));
}

.text-fuchsia-600 {
  --tw-text-opacity: 1;
  color: rgb(192 38 211 / var(--tw-text-opacity));
}

.text-green-500 {
  --tw-text-opacity: 1;
  color: rgb(34 197 94 / var(--tw-text-opacity));
}

.text-orange-600 {
  --tw-text-opacity: 1;
  color: rgb(234 88 12 / var(--tw-text-opacity));
}

.text-red-600 {
  --tw-text-opacity: 1;
  color: rgb(220 38 38 / var(--tw-text-opacity));
}

.text-white {
  --tw-text-opacity: 1;
  color: rgb(255 255 255 / var(--tw-text-opacity));
}

.text-yellow-300 {
  --tw-text-opacity: 1;
  color: rgb(253 224 71 / var(--tw-text-opacity));
}

.shadow-lg {
  --tw-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
  --tw-shadow-colored: 0 10px 15px -3px var(--tw-shadow-color), 0 4px 6px -4px var(--tw-shadow-color);
  box-shadow: var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow);
}

.drop-shadow-2xl {
  --tw-drop-shadow: drop-shadow(0 25px 25px rgb(0 0 0 / 0.15));
  filter: var(--tw-blur) var(--tw-brightness) var(--tw-contrast) var(--tw-grayscale) var(--tw-hue-rotate) var(--tw-invert) var(--tw-saturate) var(--tw-sepia) var(--tw-drop-shadow);
}

.duration-500 {
  transition-duration: 500ms;
}

.hover\:scale-150:hover {
  --tw-scale-x: 1.5;
  --tw-scale-y: 1.5;
  transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y));
}

.hover\:bg-slate-100:hover {
  --tw-bg-opacity: 1;
  background-color: rgb(241 245 249 / var(--tw-bg-opacity));
}
  </style>
</head>

<body class="flex justify-center items-center">

  <div class="w-a4 h-a4 shadow-lg" style="padding: 50px 70px">

    <table class="w-full text-sm tenant_table">
      <tbody class="text-[12px]">

        <tr>
          <td colspan="2">

            <table class="w-full text-sm">
              <tbody>
                <tr>
                  <td class="w-[150px] text-center" style="width: 150px; height: 150px; border: 2px solid black; padding: 10px">
                    <div
                    style="width: 150px; height: 150px;"
                      class="w-[150px] h-[150px] flex flex-row justify-center items-center border-2 border-gray-950 rounded-lg">
                      <h6 class="text-center font-semibold text-[12px]">ভাড়াটিয়ার এক কপি পাসপোর্ট সাইজের ছবি</h6>
                    </div>
                  </td>
                  <td class="flex flex-col justify-center items-start">
                    <div class="w-full">
                      <table class="w-full text-sm">
                        <tr>
                          <td class="w-[80px]" style="padding-top: -70px;">
                            <div class="w-[62px]">
                              {{-- <img src="./images/dmp_logo.png" alt="Logo" class="w-[55px] rounded-full"> --}}
                              <img src="{{ asset('static/img/dmp_logo.png')}}" style="width: 55px" alt="Logo" class="w-[55px] rounded-full">
                            </div>
                          </td>
                          <td style="padding: 0px 20px" class="w-full">
                            <table class="w-full">
                              <tr>
                                <td colspan="2" class="w-full pb-10">
                                  <h1 style="font-size: 30px;margin:0; padding: 0" class=" text-[20px] text-center font-bold"><b>ঢাকা মেট্রোপলিটন পুলিশ</b></h1>
                                </td>
                              </tr>
                              <tr>
                                <td style="width: 40px" class="w-auto text-[12px] font-semibold pl-[5px]">
                                  <span>বিভাগঃ</span>
                                </td>
                                <td class="w-full text-[12px] font-semibold td-underlined">

                                </td>
                              </tr>
                              <tr>
                                <td style="width: 40px" class="w-auto text-[12px] font-semibold pl-[5px]">
                                  <span>থানাঃ</span>
                                </td>
                                <td class="w-full text-[12px] font-semibold td-underlined">

                                </td>
                              </tr>
                              <tr class="pb-[50px]">
                                <td style="padding-top: 30px" colspan="2" class="w-full text-center text-[20px] font-semibold pb-[50px]">
                                  <span style="font-size: 27px;" class="border-b-4 border-black border-double"><b>ভাড়াটিয়া নিবন্ধন ফরম</b></span>
                                </td>
                              </tr>
                            </table>
                          </td>
                          <td>
                            <div class="w-7"></div>
                          </td>
                        </tr>
                      </table>
                    </div>
                  </td>
                  <td class="w-[170px]">
                    <div class="w-[200px] border border-gray-950 rounded-lg p-2">
                      <table class="w-full text-sm">
                        <tbody class="text-[12px] font-bold">
                          <tr>
                            <td class="whitespace-nowrap">ফ্ল্যাট/তলাঃ</td>
                            <td class="w-full td-underlined" style="padding-left: 10px">{{ $tenant->flat_or_floor }}</td>
                          </tr>
                          <tr>
                            <td class="whitespace-nowrap">বাড়ী/হোল্ডিং</td>
                            <td class="w-full td-underlined" style="padding-left: 10px">{{ $tenant->house_or_holding }}</td>
                          </tr>
                          <tr>
                            <td class="whitespace-nowrap">রাস্তাঃ</td>
                            <td class="w-full td-underlined" style="padding-left: 10px">{{ $tenant->road }}</td>
                          </tr>
                          <tr>
                            <td class="whitespace-nowrap">এলাকাঃ</td>
                            <td class="w-full td-underlined" style="padding-left: 10px">{{ $tenant->area }}</td>
                          </tr>
                          <tr>
                            <td class="whitespace-nowrap">পোস্ট কোডঃ</td>
                            <td class="w-full td-underlined" style="padding-left: 10px">{{ $tenant->post_code }}</td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </td>
        </tr>

        <tr>
          <td class="">১.</td>
          <td class="">
            <table class="w-full text-sm">
              <tbody class="text-[12px]">
                <tr>
                  <td class="whitespace-nowrap">ভাড়াটিয়া/বাড়ীওয়ালার নামঃ</td>
                  <td class="w-full td-underlined" style="padding-left: 10px"> {{ $tenant->tenant_name }} </td>
                </tr>
              </tbody>
            </table>
          </td>
        </tr>

        <tr>
          <td class="">২.</td>
          <td class="">
            <table class="w-full text-sm">
              <tbody class="text-[12px]">
                <tr>
                  <td class="whitespace-nowrap">পিতার নামঃ</td>
                  <td class="w-full td-underlined" style="padding-left: 10px">{{ $tenant->father_name }}</td>
                </tr>
              </tbody>
            </table>
          </td>
        </tr>

        <tr>
          <td class="">৩.</td>
          <td class="">
            <table class="w-full text-sm">
              <tbody class="text-[12px]">
                <tr>
                  <td class="whitespace-nowrap">জন্ম তারিখঃ </td>
                  <td class="w-[250px] td-underlined" style="padding-left: 10px">
                    @if($tenant->dob)
                    {{ bangla_date(strtotime($tenant->dob),"en") }}
                    @endif
                  </td>
                  <td style="width: 30px" class="w-[70px] whitespace-nowrap">বৈবাহিক অবস্থাঃ</td>
                  <td class="w-[190px] td-underlined" style="padding-left: 10px">
                    @if($tenant->marital_status)
                    {{ $tenant->marital_status->name }}
                    @endif
                  </td>
                </tr>
              </tbody>
            </table>
          </td>
        </tr>

        <tr>
          <td class="">৪.</td>
          <td class="">
            <table class="w-full text-sm">
              <tbody class="text-[12px]">
                <tr>
                  <td class="whitespace-nowrap">স্থায়ী ঠিকানাঃ</td>
                  <td class="w-full td-underlined" style="padding-left: 10px">{{ $tenant->permanent_address }}</td>
                </tr>
              </tbody>
            </table>
          </td>
        </tr>

        <tr>
          <td class="">৫.</td>
          <td class="">
            <table class="w-full text-sm">
              <tbody class="text-[12px]">
                <tr>
                  <td class="whitespace-nowrap">পেশা ও প্রতিষ্ঠান/কর্মস্থলের ঠিকানাঃ</td>
                  <td class="w-full td-underlined" style="padding-left: 10px">{{ $tenant->profession_and_work_address }}</td>
                </tr>
              </tbody>
            </table>
          </td>
        </tr>

        <tr>
          <td class="">৬.</td>
          <td class="">
            <table class="w-full text-sm">
              <tbody class="text-[12px]">
                <tr>
                  <td class="w-[90px] whitespace-nowrap">ধর্মঃ</td>
                  <td class="w-[250px] td-underlined" style="padding-left: 10px">
                    @if($tenant->religious_status)
                    {{ $tenant->religious_status->name }}
                    @endif
                  </td>
                  <td style="width: 30px" class="w-[70px] whitespace-nowrap">শিক্ষাগত যোগ্যতাঃ</td>
                  <td class="w-[150px] td-underlined">{{ $tenant->educational_qualification }}</td>
                </tr>
              </tbody>
            </table>
          </td>
        </tr>

        <tr>
          <td class="">৭.</td>
          <td class="">
            <table class="w-full text-sm">
              <tbody class="text-[12px]">
                <tr>
                  <td class="whitespace-nowrap">মোবাইল নম্বরঃ</td>
                  <td class="w-[150px] td-underlined" style="padding-left: 10px">{{ $tenant->mobile }}</td>
                  <td style="width: 30px" class="w-[70px] whitespace-nowrap">ই-মেইল আইডিঃ</td>
                  <td class="w-[190px] td-underlined" style="padding-left: 10px">{{ $tenant->email }}</td>
                </tr>
              </tbody>
            </table>
          </td>
        </tr>

        <tr>
          <td class="">৮.</td>
          <td class="">
            <table class="w-full text-sm">
              <tbody class="text-[12px]">
                <tr>
                  <td class="whitespace-nowrap">জাতীয় পরিচয়পত্র নম্বরঃ</td>
                  <td class="w-full td-underlined" style="padding-left: 10px">{{ $tenant->nid }}</td>
                </tr>
              </tbody>
            </table>
          </td>
        </tr>

        <tr>
          <td class="">৯.</td>
          <td class="">
            <table class="w-full text-sm">
              <tbody class="text-[12px]">
                <tr>
                  <td class="whitespace-nowrap">পাসপোর্ট নম্বর (যদি থাকে):</td>
                  <td class="w-full td-underlined" style="padding-left: 10px">{{ $tenant->passport }}</td>
                </tr>
              </tbody>
            </table>
          </td>
        </tr>

        <tr>
          <td class="">১০.</td>
          <td class="">
            <table class="w-full text-sm">
              <tbody class="text-[12px]">
                <tr>
                  <td class="whitespace-nowrap">জরুরী যোগাযোগঃ</td>
                  <td class="w-full"></td>
                </tr>
              </tbody>
            </table>
          </td>
        </tr>

        <tr>
          <td class=""></td>
          <td class="">
            <table class="w-full text-sm">
              <tbody class="text-[12px]">
                <tr>
                  <td class="whitespace-nowrap">(ক) নামঃ</td>
                  <td class="w-[280px] td-underlined" style="padding-left: 10px">{{ $tenant->emg_name }}</td>
                  <td style="width: 30px" class="w-[50px] whitespace-nowrap">(খ) সম্পর্কঃ</td>
                  <td class="w-[280px] td-underlined" style="padding-left: 10px">{{ $tenant->emg_relation }}</td>
                </tr>
                <tr>
                  <td class="whitespace-nowrap">(গ) ঠিকানাঃ</td>
                  <td class="w-[280px] td-underlined" style="padding-left: 10px">{{ $tenant->emg_address }}</td>
                  <td style="width: 30px" class="w-[50px] whitespace-nowrap">(ঘ) মোবাইল নম্বরঃ</td>
                  <td class="w-[280px] td-underlined" style="padding-left: 10px">{{ $tenant->emg_mobile }}</td>
                </tr>
              </tbody>
            </table>
          </td>
        </tr>

        <tr>
          <td class="">১১.</td>
          <td class="">পরিবার/মেসের সঙ্গীয় সদস্যদের বিবরণঃ</td>
        </tr>

        <tr>
          <td class=""></td>
          <td class="">
            <table class="w-full text-sm table-bordered">
              <tbody class="text-[12px]">
                <tr>
                  <td class="w-5">ক্রঃ নং</td>
                  <td class="w-[130px]">নাম</td>
                  <td class="w-[50px]">বয়স</td>
                  <td class="w-[100px]">পেশা</td>
                  <td class="w-[100px]">মোবাইল নম্বর</td>
                </tr>
                @if(count($tenant->family_members) > 2)
                    @foreach($tenant->family_members as $key => $item)
                        <tr>
                            {{-- <td class="w-5" style="font-family: 'sans-serif, kalpurush'">{{ $key + 1 }}</td> --}}
                            <td class="w-5" style="font-family: 'kalpurush'">{{ $item->sl}}</td>
                            <td class="w-[130px]">{{ $item->name }}</td>
                            <td class="w-[50px]">{{ $item->age }}</td>
                            <td class="w-[100px]">{{ $item->profession }}</td>
                            <td class="w-[100px]">{{ $item->mobile }}</td>
                        </tr>
                    @endforeach
                @elseif(count($tenant->family_members) > 0)
                    @foreach($tenant->family_members as $key => $item)
                        <tr>
                            <td class="w-5">{{ $item->sl }}</td>
                            <td class="w-[130px]">{{ $item }}</td>
                            <td class="w-[50px]">{{ $item->age }}</td>
                            <td class="w-[100px]">{{ $item->profession }}</td>
                            <td class="w-[100px]">{{ $item->mobile }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td class="w-5">২।</td>
                        <td class="w-[130px]"></td>
                        <td class="w-[50px]"></td>
                        <td class="w-[100px]"></td>
                        <td class="w-[100px]"></td>
                    </tr>
                @else
                    <tr>
                        <td class="w-5">১।</td>
                        <td class="w-[130px]"></td>
                        <td class="w-[50px]"></td>
                        <td class="w-[100px]"></td>
                        <td class="w-[100px]"></td>
                    </tr>
                    <tr>
                        <td class="w-5">২।</td>
                        <td class="w-[130px]"></td>
                        <td class="w-[50px]"></td>
                        <td class="w-[100px]"></td>
                        <td class="w-[100px]"></td>
                    </tr>
                @endif
              </tbody>
            </table>
          </td>
        </tr>

        <tr>
          <td class="">১২.</td>
          <td class="">
            <table class="w-full text-sm">
              <tbody class="text-[12px]">
                <tr>
                  <td class="w-[0px] whitespace-nowrap">গৃহকর্মীর নামঃ</td>
                  <td class="w-[180px] td-underlined" style="padding-left: 10px">{{ $tenant->servant_name }}</td>
                  <td style="width: 30px" class="w-[70px] whitespace-nowrap">জাতীয় পরিচয়পত্র নম্বরঃ</td>
                  <td class="w-[180px] td-underlined" style="padding-left: 10px">{{ $tenant->servant_nid }}</td>
                </tr>
              </tbody>
            </table>
          </td>
        </tr>

        <tr>
          <td class=""></td>
          <td class="">
            <table class="w-full text-sm">
              <tbody class="text-[12px]">
                <tr>
                  <td class="w-[0px] whitespace-nowrap">মোবাইল নম্বরঃ</td>
                  <td class="w-[180px] td-underlined" style="padding-left: 10px">{{ $tenant->servant_mobile }}</td>
                  <td style="width: 30px" class="w-[40px] whitespace-nowrap">স্থায়ী ঠিকানাঃ</td>
                  <td class="w-[135px] td-underlined" style="padding-left: 10px">{{ $tenant->servant_permanent_address }}</td>
                </tr>
              </tbody>
            </table>
          </td>
        </tr>

        <tr>
          <td class="">১৩.</td>
          <td class="">
            <table class="w-full text-sm">
              <tbody class="text-[12px]">
                <tr>
                  <td class="w-[0px] whitespace-nowrap">ড্রাইভারের নামঃ</td>
                  <td class="w-[180px] td-underlined" style="padding-left: 10px">{{ $tenant->driver_name }}</td>
                  <td style="width: 30px" class="w-[70px] whitespace-nowrap">জাতীয় পরিচয়পত্র নম্বরঃ</td>
                  <td class="w-[180px] td-underlined" style="padding-left: 10px">{{ $tenant->driver_nid }}</td>
                </tr>
              </tbody>
            </table>
          </td>
        </tr>

        <tr>
          <td class=""></td>
          <td class="">
            <table class="w-full text-sm">
              <tbody class="text-[12px]">
                <tr>
                  <td style="width: 30px" class="w-[0px] whitespace-nowrap">মোবাইল নম্বরঃ</td>
                  <td class="w-[100px] td-underlined" style="padding-left: 10px">{{ $tenant->driver_mobile }}</td>
                  <td style="width: 30px" class="w-[40px] whitespace-nowrap">স্থায়ী ঠিকানাঃ</td>
                  <td class="w-[135px] td-underlined" style="padding-left: 10px">{{ $tenant->driver_permanent_address }}</td>
                </tr>
              </tbody>
            </table>
          </td>
        </tr>

        <tr>
          <td class="">১৪.</td>
          <td class="">
            <table class="w-full text-sm">
              <tbody class="text-[12px]">
                <tr>
                  <td class="w-[0px] whitespace-nowrap">পূর্ববর্তী বাড়িওয়ালার নামঃ</td>
                  <td class="w-[180px] td-underlined" style="padding-left: 10px">{{ $tenant->prev_owner_name }}</td>
                  <td style="width: 30px" class="w-[70px] whitespace-nowrap">মোবাইল নম্বরঃ</td>
                  <td class="w-[180px] td-underlined" style="padding-left: 10px">{{ $tenant->prev_owner_mobile }}</td>
                </tr>
              </tbody>
            </table>
          </td>
        </tr>

        <tr>
          <td class=""></td>
          <td class="">
            <table class="w-full text-sm">
              <tbody class="text-[12px]">
                <tr>
                  <td class="w-[0px]">ঠিকানাঃ</td>
                  <td class="w-full td-underlined" style="padding-left: 10px">{{ $tenant->prev_owner_address }}</td>
                </tr>
              </tbody>
            </table>
          </td>
        </tr>

        <tr>
          <td class="">১৫.</td>
          <td class="">
            <table class="w-full text-sm">
              <tbody class="text-[12px]">
                <tr>
                  <td class="whitespace-nowrap">পূর্ববর্তী বাসা ছাড়ার কারণঃ</td>
                  <td class="w-full td-underlined" style="padding-left: 10px">{{ $tenant->prev_house_leave_reason }}</td>
                </tr>
              </tbody>
            </table>
          </td>
        </tr>

        <tr>
          <td class="">১৬.</td>
          <td class="">
            <table class="w-full text-sm">
              <tbody class="text-[12px]">
                <tr>
                  <td class="w-[0px] whitespace-nowrap">বর্তমান বাড়িওয়ালার নামঃ</td>
                  <td class="w-[180px] td-underlined" style="padding-left: 10px">{{ $tenant->present_owner_name }}</td>
                  <td style="width: 30px" class="w-[70px] whitespace-nowrap">মোবাইল নম্বরঃ</td>
                  <td class="w-[180px] td-underlined" style="padding-left: 10px">{{ $tenant->present_owner_mobile }}</td>
                </tr>
              </tbody>
            </table>
          </td>
        </tr>

        <tr>
          <td class="">১৭.</td>
          <td class="">
            <table class="w-full text-sm">
              <tbody class="text-[12px]">
                <tr>
                  <td class="whitespace-nowrap">বর্তমান বাড়িতে কোন তারিখ থেকে বসবাসঃ</td>
                  {{-- <td class="w-full td-underlined">{{ $tenant->present_house_rent_date }}</td> --}}
                  <td class="w-full td-underlined" style="padding-left: 10px">
                    @if($tenant->present_house_rent_date)
                    <span>{{ bangla_date(strtotime($tenant->present_house_rent_date),"en") }}</span>
                    @endif
                  </td>
                </tr>
              </tbody>
            </table>
          </td>
        </tr>

        <tr>
          <td class=""></td>
          <td style="padding-top: 50px" class="pt-[60px]">
            <table class="w-full text-sm">
              <tbody class="text-[12px]">
                <tr class="text-center">
                  <td class="w-[50px]"></td>
                  <td class="w-[100px] whitespace-nowrap text-center">
                    <span>{{ bangla_date(time(),"en") }}</span>
                  </td>
                  <td class="w-[180px]"></td>
                  <td class="w-[100px] whitespace-nowrap  text-center">
                    <span></span>
                  </td>
                  <td class="w-[50px]"></td>
                </tr>
                <tr class="text-center">
                  <td class="w-[50px]"></td>
                  <td class="w-[100px] whitespace-nowrap td-upperline text-center">তারিখ</td>
                  <td class="w-[180px]"></td>
                  <td class="w-[100px] whitespace-nowrap td-upperline  text-center">ভাড়াটিয়ার স্বাক্ষর</td>
                  <td class="w-[50px]"></td>
                </tr>
              </tbody>
            </table>
          </td>
        </tr>

        <tr>
          <td class=""></td>
          <td style="padding-top: 10px">
            বিঃদ্রঃ এই ফরমের একটি কপি বাড়ির মালিক অবশ্যই সংরক্ষণ করা করবেন।
          </td>
        </tr>

      </tbody>
    </table>
  </div>

</body>

</html>
