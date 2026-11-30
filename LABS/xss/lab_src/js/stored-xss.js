// This functions chooses whether to allow the vulnerability or not
function chooseFunction() {
    const inputBox = document.querySelector('vulnerable-input');
    const value = inputBox.shadowRoot.getElementById("xss-toggle").value;
    const message = inputBox.shadowRoot.getElementById("vulnerable-input").value;

    if (value == 1) {
        vulnerableJavascriptFunction(message);
    } else {
        notVulnerableJavascriptFunction(message);
    }
}

function vulnerableJavascriptFunction(message) {
    const target = document.querySelector('realtime-posts');
    const params = new URLSearchParams(`post-body=${message}`);

    target.addPost(params);
}

function notVulnerableJavascriptFunction(message) {
    const target = document.querySelector('realtime-posts');
    const safeInput = DOMPurify.sanitize(message, {
        ALLOWED_TAGS: [],
        ALLOWED_ATTR: []
    });
    const params = new URLSearchParams(`post-body=${safeInput}`);

    target.addPost(params);
}