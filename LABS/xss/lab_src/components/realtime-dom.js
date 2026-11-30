class RealTimeDom extends HTMLElement {
    constructor() {
        super();
        this.attachShadow({ mode: "open" });

        this.relevantSection = '';
        this.payload = '';
        this.inputBox = '';
    }

    beautifyHTML(htmlCode) {
        const htmlCodeByLines = htmlCode.split("\n");
        let codeArray = [];

        for (const line of htmlCodeByLines) {
            if (line.trim() !== "") {
                codeArray.push(line.trimStart());
            }
        }

        let indentation = "";
        let previousHTMLtags = new Array();
        let returnText = "";

        for (let line of codeArray) {
            let closeTag = line.slice(0, 5) == "&lt;/";

            let HTMLtag = "";
            let i = 4;

            while (line[i] !== " " && line[i] !== "&" && i < line.length) {
                if (i === 4 && line[i] === "/") {
                    i++;
                    continue;
                }

                HTMLtag += line[i];
                i++;
            }

            if (closeTag) {
                const foundIndex = previousHTMLtags.findLastIndex(el => el === HTMLtag);
                previousHTMLtags.splice(foundIndex, 1);
                indentation = indentation.slice(0, -2);
            }

            returnText += `${indentation + line}\n`;

            if (!closeTag) {
                if (!line.includes("/" + HTMLtag) && HTMLtag != 'input') {
                    previousHTMLtags.push(HTMLtag);
                    indentation += "  ";
                }
            }
        }

        return returnText;
    }

    connectedCallback() {
        this.payload = "";

        document.addEventListener('post', (e) => {
            this.payload = e.detail;
            console.log(e.detail);
            console.log('Click: ', this.payload);
            this.render();
        });

        this.render();
    }

    async render() {
        this.relevantSection = document.querySelector(".input-panel");
        await customElements.whenDefined('vulnerable-input');

        const clone = this.relevantSection.cloneNode(true);

        const elementsWithShadow = this.relevantSection.querySelectorAll('*');

        elementsWithShadow.forEach(element => {
            if (element.shadowRoot) {
                const temp = document.createElement('div');
                temp.innerHTML = element.shadowRoot.innerHTML;

                temp.querySelectorAll('style').forEach(style => style.remove());

                const cleanedContent = temp.innerHTML;
                clone.querySelector(`#${element.id}`).innerHTML = cleanedContent;
            }
        });

        let escapedSnapshot = escapeHTML(clone.outerHTML);

        if (this.payload) {
            const escapedPayload = escapeHTML(this.payload);

            const escapedForRegex = escapedPayload.replace(
                /[.*+?^${}()|[\]\\]/g,
                "\\$&"
            );

            console.log(`Escaped ${escapedForRegex}`);

            const regex = new RegExp(
                `(?<![\\w-])${escapedForRegex}(?![\\w-])`,
                "g"
            );

            escapedSnapshot = escapedSnapshot.replace(
                regex,
                `<span class="tainted">${escapedPayload}</span>`
            );
        }

        escapedSnapshot = this.beautifyHTML(escapedSnapshot);

        this.shadowRoot.innerHTML = `
        <style>
            :host {
                overflow-x: scroll;
                overflow-y: scroll;

                flex: 1;
                align-self: stretch;
                box-sizing: border-box;

                border-top-right-radius: 15px;
                border-bottom-right-radius: 15px;
                border: 0.5vw solid var(--color-secondary);
            }

            code {
                display: block;
                padding: 1vw;
                white-space: pre;
                font-size: .75vw;
            }

            .tainted {
                font-weight: 600;
                color: var(--color-highlighted);

                background: var(--color-danger-bg);
            }
        </style>

        <code>${escapedSnapshot}</code>
        `;
    }
}

customElements.define('realtime-dom', RealTimeDom);
