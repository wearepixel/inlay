import { Editor } from "@tiptap/core";
import StarterKit from "@tiptap/starter-kit";

const SCHEME = /^[a-z][a-z0-9+.-]*:/i;
const ALLOWED_SCHEME = /^(https?|mailto|tel):/i;

function isAllowedUrl(url) {
  // Browsers ignore whitespace and control characters inside a scheme.
  const compact = url.replace(/[\u0000-\u0020]/g, "");

  return !SCHEME.test(compact) || ALLOWED_SCHEME.test(compact);
}

/** Turns what people type into a link that works. Returns null when it cannot. */
export function normaliseUrl(typed) {
  const url = typed.trim();

  if (/^[^\s@/:]+@[^\s@/:]+\.[^\s@/:]+$/.test(url)) {
    return `mailto:${url}`;
  }

  if (/^[a-z0-9-]+(\.[a-z0-9-]+)*\.[a-z]{2,}(:\d+)?([/?#].*)?$/i.test(url)) {
    return `https://${url}`;
  }

  return url !== "" && isAllowedUrl(url) ? url : null;
}

/**
 * Tiptap wraps the text of every list item in a paragraph. Sites style
 * "<li>text</li>", so the extra paragraph would change how their lists look.
 */
function toHtml(editor) {
  if (editor.isEmpty) {
    return "";
  }

  const template = document.createElement("template");
  template.innerHTML = editor.getHTML();

  template.content.querySelectorAll("li").forEach((item) => {
    if (item.querySelectorAll(":scope > p").length === 1) {
      const paragraph = item.querySelector(":scope > p");
      paragraph.replaceWith(...paragraph.childNodes);
    }
  });

  return template.innerHTML;
}

export function create({ element, content, attributes, onChange, onState }) {
  const editor = new Editor({
    element,
    content,
    injectCSS: false,
    editorProps: { attributes },
    extensions: [
      StarterKit.configure({
        heading: { levels: [2, 3, 4] },
        trailingNode: false,
        link: {
          openOnClick: false,
          defaultProtocol: "https",
          isAllowedUri: isAllowedUrl,
          HTMLAttributes: { target: null, rel: null },
        },
      }),
    ],
    onUpdate: () => onChange(toHtml(editor)),
    onTransaction: () => onState(),
  });

  const run = (command, ...args) =>
    editor.chain().focus()[command](...args).run();

  return {
    html: () => toHtml(editor),
    setHtml: (html) => editor.commands.setContent(html, { emitUpdate: false }),
    isFocused: () => editor.isFocused,
    destroy: () => editor.destroy(),
    focus: () => editor.commands.focus(),

    state: () => ({
      block:
        [2, 3, 4].find((level) => editor.isActive("heading", { level })) ?? 0,
      bold: editor.isActive("bold"),
      italic: editor.isActive("italic"),
      underline: editor.isActive("underline"),
      bulletList: editor.isActive("bulletList"),
      orderedList: editor.isActive("orderedList"),
      blockquote: editor.isActive("blockquote"),
      link: editor.isActive("link"),
      canUndo: editor.can().undo(),
      canRedo: editor.can().redo(),
    }),

    setBlock: (level) =>
      level === 0
        ? run("setParagraph")
        : run("setHeading", { level }),
    toggle: (name) => run(`toggle${name[0].toUpperCase()}${name.slice(1)}`),
    undo: () => run("undo"),
    redo: () => run("redo"),

    link: () => editor.getAttributes("link"),
    unlink: () => editor.chain().focus().extendMarkRange("link").unsetLink().run(),
    setLink(typed, openInNewTab) {
      const href = normaliseUrl(typed);

      if (href === null) {
        return false;
      }

      const target = openInNewTab ? "_blank" : null;
      const chain = editor.chain().focus();

      if (editor.state.selection.empty && !editor.isActive("link")) {
        return chain
          .insertContent({
            type: "text",
            text: typed.trim(),
            marks: [{ type: "link", attrs: { href, target } }],
          })
          .run();
      }

      return chain.extendMarkRange("link").setLink({ href, target }).run();
    },
  };
}
