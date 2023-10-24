<template>
  <div
    class="text-editor"
  >
    <div v-if="editor">
      <div v-if="showMenu" class="text-editor_menu">
        <div>
          <button @click="editor.chain().focus().toggleBold().run()">
            <b>Ж</b>
          </button>
          <button @click="editor.chain().focus().toggleItalic().run()"
                  :class="{ 'is-active': editor.isActive('italic') }">
            <i>К</i>
          </button>
          <button @click="editor.chain().focus().toggleStrike().run()"
                  :class="{ 'is-active': editor.isActive('strike') }">
            <s>ab</s>
          </button>
          <button @click="editor.chain().focus().toggleCode().run()" :class="{ 'is-active': editor.isActive('code') }">
            code
          </button>
          <button @click="editor.chain().focus().unsetAllMarks().run()">
            Убрать форматирование
          </button>
          <!--        <button @click="editor.chain().focus().clearNodes().run()">
                    clear nodes
                  </button>-->
          <button
            @click="editor.chain().focus().setParagraph().run()"
            :class="{ 'is-active': editor.isActive('paragraph') }"
          >
            p
          </button>
          <button @click="editor.chain().focus().toggleBulletList().run()"
                  :class="{ 'is-active': editor.isActive('bulletList') }">
            Список
          </button>
          <button
            @click="editor.chain().focus().toggleCodeBlock().run()"
            :class="{ 'is-active': editor.isActive('codeBlock') }"
          >
            code block
          </button>
          <button
            @click="editor.chain().focus().toggleBlockquote().run()"
            :class="{ 'is-active': editor.isActive('blockquote') }"
          >
            blockquote
          </button>
          <button @click="editor.chain().focus().setHorizontalRule().run()">
            Черта
          </button>
          <button @click="editor.chain().focus().undo().run()">
            Отменить
          </button>
          <button @click="editor.chain().focus().redo().run()">
            Повторить
          </button>
        </div>
        <div>
          <button @click="editor.chain().focus().toggleHeading({ level: 1 }).run()"
                  :class="{ 'is-active': editor.isActive('heading', { level: 1 }) }">
            h1
          </button>
          <button @click="editor.chain().focus().toggleHeading({ level: 2 }).run()"
                  :class="{ 'is-active': editor.isActive('heading', { level: 2 }) }">
            h2
          </button>
          <button @click="editor.chain().focus().toggleHeading({ level: 3 }).run()"
                  :class="{ 'is-active': editor.isActive('heading', { level: 3 }) }">
            h3
          </button>
          <button @click="editor.chain().focus().toggleHeading({ level: 4 }).run()"
                  :class="{ 'is-active': editor.isActive('heading', { level: 4 }) }">
            h4
          </button>
          <button @click="editor.chain().focus().toggleHeading({ level: 5 }).run()"
                  :class="{ 'is-active': editor.isActive('heading', { level: 5 }) }">
            h5
          </button>
          <button @click="editor.chain().focus().toggleHeading({ level: 6 }).run()"
                  :class="{ 'is-active': editor.isActive('heading', { level: 6 }) }">
            h6
          </button>
        </div>
      </div>
      <bubble-menu
        v-if="showBubbleMenu"
        :editor="editor"
        class="bubble-menu"
      >
        <button @click="editor.chain().focus().toggleBold().run()" :class="{ 'is-active': editor.isActive('bold') }">
          <b>Ж</b>
        </button>
        <button @click="editor.chain().focus().toggleItalic().run()"
                :class="{ 'is-active': editor.isActive('italic') }">
          <i>К</i>
        </button>
        <button @click="editor.chain().focus().toggleStrike().run()"
                :class="{ 'is-active': editor.isActive('strike') }">
          <s>ab</s>
        </button>
      </bubble-menu>
    </div>
    <div class="text-editor_wrapper">
      <editor-content :editor="editor">
      </editor-content>
    </div>
  </div>
</template>

<script>
import {
  Editor,
  EditorContent,
  BubbleMenu,
} from '@tiptap/vue-2';
import StarterKit from '@tiptap/starter-kit';

export default {
  name: 'TextEditor',
  components: {
    BubbleMenu,
    EditorContent,
  },
  props: {
    value: {
      type: String,
      default: '',
    },
    showMenu: {
      type: Boolean,
      default: true,
    },
    showBubbleMenu: {
      type: Boolean,
      default: false,
    },
  },
  data() {
    return {
      editor: null,
    };
  },

  watch: {
    value(value) {
      // HTML
      const isSame = this.editor.getHTML() === value;

      if (isSame) {
        return;
      }

      this.editor.commands.setContent(value, false);
    },
  },

  mounted() {
    this.editor = new Editor({
      content: this.value,
      extensions: [
        StarterKit,
      ],
      editorProps: {
        attributes: {
          class: 'focus:outline-none default-style',
        },
      },
      /*extensions: [
        StarterKit.configure({
          // Disable an included extension
          history: false,

          // Configure an included extension
          heading: {
            levels: [1, 2],
          },
        }),
      ],*/
      onUpdate: () => {
        this.$emit('input', this.editor.getHTML());
      },
    });
  },

  beforeDestroy() {
    this.editor.destroy();
  },
};
</script>

<style lang="scss">
@import "default-style";

.text-editor {
  background-color: white;
  border-color: rgba(var(--color-gray-700));
  border-radius: 20px;
  border-width: 1px;
  border-style: solid;
  padding: 10px;

  .text-editor_menu {
    margin-bottom: 10px;
    padding-bottom: 10px;
    border-bottom: 1px solid rgb(var(--color-gray-700));
  }

  .text-editor_wrapper {
    overflow: auto;
  }

  input {
    outline: none;
    appearance: none;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    box-shadow: 0 3px 20px #0000000b;

    &:focus {
      outline: 2px solid transparent;
      outline-offset: 2px;
      --yo-ring-inset: var(--yo-empty,);
      --yo-ring-offset-width: 0px;
      --yo-ring-offset-color: #ff0000;
      --yo-ring-color: #ff0000;
      --yo-ring-offset-shadow: var(--yo-ring-inset) 0 0 0 var(--yo-ring-offset-width) var(--yo-ring-offset-color);
      --yo-ring-shadow: var(--yo-ring-inset) 0 0 0 calc(1px + var(--yo-ring-offset-width)) var(--yo-ring-color);
      box-shadow: var(--yo-ring-offset-shadow), var(--yo-ring-shadow), var(--yo-shadow);
      border-color: #2563eb;
    }
  }

  .bubble-menu {
    padding: 10px;
    background-color: rgb(var(--color-gray-800));
    border-radius: 8px;
  }

  button {
    font-size: inherit;
    font-family: inherit;
    color: rgb(var(--color-gray-700));
    margin: 0.1rem;
    border: 1px solid rgb(var(--color-gray-600));
    border-radius: 0.3rem;
    padding: 0.1rem 0.4rem;
    background: rgb(var(--color-gray-50));
    min-width: 30px;

    &.is-active {
      background: rgb(var(--color-gray-900));
      color: #fff;
    }
  }
}

/* Basic editor styles */
.ProseMirror {
  position: relative;
}

.ProseMirror {
  word-wrap: break-word;
  white-space: pre-wrap;
  white-space: break-spaces;
  -webkit-font-variant-ligatures: none;
  font-variant-ligatures: none;
  font-feature-settings: "liga" 0; /* the above doesn't seem to work in Edge */
}

.ProseMirror [contenteditable="false"] {
  white-space: normal;
}

.ProseMirror [contenteditable="false"] [contenteditable="true"] {
  white-space: pre-wrap;
}

.ProseMirror pre {
  white-space: pre-wrap;
}

img.ProseMirror-separator {
  display: inline !important;
  border: none !important;
  margin: 0 !important;
  width: 1px !important;
  height: 1px !important;
}

.ProseMirror-gapcursor {
  display: none;
  pointer-events: none;
  position: absolute;
  margin: 0;
}

.ProseMirror-gapcursor:after {
  content: "";
  display: block;
  position: absolute;
  top: -2px;
  width: 20px;
  border-top: 1px solid black;
  animation: ProseMirror-cursor-blink 1.1s steps(2, start) infinite;
}

@keyframes ProseMirror-cursor-blink {
  to {
    visibility: hidden;
  }
}

.ProseMirror-hideselection *::selection {
  background: transparent;
}

.ProseMirror-hideselection *::-moz-selection {
  background: transparent;
}

.ProseMirror-hideselection * {
  caret-color: transparent;
}

.ProseMirror-focused .ProseMirror-gapcursor {
  display: block;
}

.tippy-box[data-animation=fade][data-state=hidden] {
  opacity: 0
}

.ProseMirror {
  height: 200px;
}


</style>
