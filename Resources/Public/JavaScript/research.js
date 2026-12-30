/* "Copy with formatting": the editor of Neos keeps headings, lists and links when the answer is pasted. */
(function () {
  "use strict";
  document.addEventListener("automatio:insert", function (event) {
    var root = event.target;
    var item = new window.ClipboardItem({
      "text/html": new Blob([event.detail.html], { type: "text/html" }),
      "text/plain": new Blob([event.detail.markdown], { type: "text/plain" }),
    });
    window.navigator.clipboard.write([item]).then(function () {
      root.querySelector(".automatio-desk__state").textContent = JSON.parse(root.getAttribute("data-labels")).copied;
    });
  });
})();
