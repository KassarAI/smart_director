<template>
  <div ref="editorElement" v-bind="$attrs"></div>
</template>

<script>
// Polyfill setImmediate
var setImmediate =
  window && window.setImmediate
    ? window.setImmediate
    : function (fn) {
        setTimeout(fn, 0);
      };

export default {
  name: 'CKEditor',

  inheritAttrs: false,

  model: {
    prop: 'value',
    event: 'input',
  },

  props: {
    /**
     * The editor content (v-model).
     */
    value: {
      type: String,
      default: '',
    },

    /**
     * CKEditor configuration object.
     * Equivalent to the `ckeditor="options"` attribute in Angular.
     */
    config: {
      type: Object,
      default: () => ({}),
    },

    /**
     * Whether the editor is read-only.
     * Equivalent to the `readonly` attribute in Angular.
     */
    readonly: {
      type: Boolean,
      default: false,
    },
  },

  emits: ['input', 'ready', 'dataReady', 'change', 'blur', 'saveSnapshot'],

  data() {
    return {
      instance: null,
      // Tracks whether the editor is fully ready
      isReady: false,
      // Internal promise + resolver mimicking Angular's $q.defer()
      _readyPromise: null,
      _readyResolve: null,
      // Listeners registered via onCKEvent, kept for cleanup
      _ckListeners: [],
    };
  },

  created() {
    // Set up the ready promise before mounting
    this._readyPromise = new Promise((resolve) => {
      this._readyResolve = resolve;
    });
  },

  mounted() {
    this._initEditor();
  },

  beforeDestroy() {
    // Matches Angular's $scope.$on('$destroy') — wait for ready before destroying
    this._readyPromise.then(() => {
      if (this.instance) {
        this.instance.destroy(false);
        this.instance = null;
      }
    });
  },

  watch: {
    /**
     * Sync editor content when the v-model value changes from outside.
     * Equivalent to ngModelController.$render in Angular.
     */
    value(newVal) {
      this._syncEditor(newVal);
    },

    /**
     * Sync read-only state reactively.
     * Equivalent to attrs.$observe('readonly', ...) in Angular.
     */
    readonly(val) {
      if (this.instance) {
        this.instance.setReadOnly(!!val);
      }
    },
  },

  methods: {
    /**
     * Returns the ready promise.
     * Equivalent to controller.ready() in Angular.
     *
     * @returns {Promise}
     */
    ready() {
      return this._readyPromise;
    },

    /**
     * Listen on a CKEditor event asynchronously, wrapped in Vue's reactivity.
     * Equivalent to controller.onCKEvent() in Angular.
     *
     * @param {String} event
     * @param {Function} listener
     * @returns {Function} Deregistration function
     */
    onCKEvent(event, listener) {
      const asyncListener = (...args) => {
        setImmediate(() => {
          this.$nextTick(() => {
            listener(...args);
          });
        });
      };

      this.instance.on(event, asyncListener);
      // Keep a reference so we can clean up
      this._ckListeners.push({ event, fn: asyncListener });

      return () => {
        this.instance && this.instance.removeListener(event, asyncListener);
      };
    },

    /**
     * Initialize the CKEditor instance.
     * Mirrors the constructor logic in ckeditorController.
     */
    _initEditor() {
      const editorElement = this.$refs.editorElement;

      if (
        editorElement.hasAttribute('contenteditable') &&
        editorElement.getAttribute('contenteditable').toLowerCase() === 'true'
      ) {
        this.instance = CKEDITOR.inline(editorElement, this.config);
      } else {
        this.instance = CKEDITOR.replace(editorElement, this.config);
      }

      // Resolve the ready promise when the editor fires instanceReady
      this.onCKEvent('instanceReady', () => {
        this._readyResolve(true);
        this.isReady = true;

        // Set initial read-only state
        this.instance.setReadOnly(!!this.readonly);

        // Sync view on content-change events — equivalent to the forEach in Angular's link fn
        ;['dataReady', 'change', 'blur', 'saveSnapshot'].forEach((event) => {
          this.onCKEvent(event, () => {
            const data = this.instance.getData() || '';
            // Emit input for v-model
            this.$emit('input', data);
            // Also emit the specific event for consumers who want it
            this.$emit(event, data);
          });
        });

        // Set initial content
        this._syncEditor(this.value);

        // Defer the ready event, matching Angular's setImmediate wrapper
        setImmediate(() => {
          this.$emit('ready', this.instance);
        });
      });
    },

    /**
     * Push external value into the editor.
     * Equivalent to ngModelController.$render / syncEditor in Angular.
     *
     * @param {String} value
     */
    _syncEditor(value) {
      this._readyPromise.then(() => {
        if (!this.instance) return;
        this.instance.setData(value || '', {
          noSnapshot: true,
          callback: () => {
            this.instance.fire('updateSnapshot');
          },
        });
      });
    },
  },
};
</script>
