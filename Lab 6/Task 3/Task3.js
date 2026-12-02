let heading = document.querySelector("h2");

console.log(heading.tagName);
let description = document.getElementById("desc");

description.innerText += " Updated using innerText";
let skills = document.getElementById("skills");

skills.innerHTML = `
    <ul>
        <li>JavaScript</li>
        <li>Python</li>
    </ul>
`;
let newParagraph = document.createElement("p");

newParagraph.textContent = "This is <b>bold</b> text.";

document.body.appendChild(newParagraph);