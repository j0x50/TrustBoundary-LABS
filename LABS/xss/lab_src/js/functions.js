// Escape HTML for safe display
function escapeHTML(str) {
    return str
        .replaceAll("&", "&amp;")
        .replaceAll("<", "&lt;")
        .replaceAll(">", "&gt;")
        .replaceAll('"', "&quot;")
        .replaceAll("'", "&#039;");
}

function printDom() {
    const realtimeDom = document.querySelector('realtime-dom');
    if (realtimeDom) {
        realtimeDom.render();
    }
}