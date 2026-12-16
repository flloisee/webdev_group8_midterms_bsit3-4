//
import "bootstrap";
import Quill from "quill";
import 'quill/dist/quill.snow.css';


const editorEl = document.querySelector("#bodyEditor");

if (editorEl) {
    const quill = new Quill(editorEl, {
        theme: "snow",
        placeholder: "Start writing your blog...",
        modules: {
            toolbar: {
                container: "#bodyToolbar",
                handlers: {
                    undo() { quill.history.undo(); },
                    redo() { quill.history.redo(); },
                },
            },
            history: { delay: 500, maxStack: 100, userOnly: true },
        },
    });

    const input = document.querySelector("#bodyInput");

    const initial = input.value.trim();

    if (initial !== "") {
        quill.clipboard.dangerouslyPasteHTML(initial, "silent");
        quill.history.clear()
    }

    editorEl.closest("form").addEventListener("submit", () => {
        const html = quill.getSemanticHTML().trim();
        input.value = html === "<p></p>" ? "" : html;
    });
}