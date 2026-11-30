    class VulnerableInput extends HTMLElement {
        constructor() {
            super();
            this.attachShadow({ mode: 'open' });
        }

        connectedCallback() {
            this.render();
        }

        render() {
            this.shadowRoot.innerHTML = `
            <style>
                :host {
                    display: flex;
                    flex-direction: column;
                    gap: 0.5vw;
                }

                input, select, button{
                    height: 2em;
                    padding: 0 .5em;
                }
            </style>

            <input id="vulnerable-input" type="text" placeholder="Your Input">
            <select id="xss-toggle" name="Vulnerability">
                <option value="1">Vulnerable Mode</option>
                <option value="0">Not Vulnerable Mode</option>
            </select>
            <button>Post</button>
            `;

            this.shadowRoot.querySelectorAll('button').forEach(Element => {
                Element.addEventListener('click', () => {
                    chooseFunction();
                    const value = this.shadowRoot
                        .getElementById("vulnerable-input")
                        .value;

                    this.dispatchEvent(new CustomEvent('post', {
                        detail: value,
                        bubbles: true,
                        composed: true
                    }));
                });
            });
        }
    }

    customElements.define('vulnerable-input', VulnerableInput);