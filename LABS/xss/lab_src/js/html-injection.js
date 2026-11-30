// This functions chooses whether to allow the vulnerability or not
function chooseFunction() {
    const inputBox = document.querySelector('vulnerable-input');
    const value = inputBox.shadowRoot.getElementById("xss-toggle").value;

    if (value == 1) {
        vulnerableJavascriptFunction(inputBox);
    } else {
        notVulnerableJavascriptFunction(inputBox);
    }
}

function vulnerableJavascriptFunction(inputBox) {
    const input = inputBox.shadowRoot.getElementById("vulnerable-input").value;
    const output = document.getElementById("html-injection-p");

    output.innerHTML = "Your name is: " + input;
    printDom();
}

function notVulnerableJavascriptFunction(inputBox) {
    const input = inputBox.shadowRoot.getElementById("vulnerable-input").value;
    const output = document.getElementById("html-injection-p");

    // This is the line that solves HTML injection
    const safeInput = DOMPurify.sanitize(input, {
        ALLOWED_TAGS: [],
        ALLOWED_ATTR: []
    });

    output.innerHTML = "Your name is: " + safeInput;
    printDom();
}
