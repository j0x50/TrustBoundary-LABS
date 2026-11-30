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
    const output = document.getElementById("profile-card");

    output.outerHTML = 
        `<div id="profile-card">
            <img class="attribute-escape-profile-card" src="/../imgs/${input}.jpg" alt="profile-pic">
        </div>`;

    printDom();
}

function notVulnerableJavascriptFunction(inputBox) {
    const input = inputBox.shadowRoot.getElementById("vulnerable-input").value;
    const output = document.getElementById("profile-card");


    output.outerHTML = 
        `<div id="profile-card">
            <img class="attribute-escape-profile-card" src="" id="profile-pic" alt="profile-pic">
        </div>`;
    
    // Set the attribute instead of the whole element with outerHTML to avoid XSS
    document.getElementById("profile-pic").src = `/../imgs/${input}.jpg`
    printDom();
}

