/**
 * Instances registered by every fileGuard() component.
 * Used by pages that need to block submission while a file is invalid.
 */
export const fileGuards = [];

/**
 * Client-side checker for <input type="file">.
 *
 * Reads the chosen file and reports the size/format limit through a red
 * label, so the candidate sees the problem before pressing submit:
 *
 *     <div x-data="fileGuard({ maxMb: 3, extensions: ['pdf'] })">
 *         <input type="file" @change="check($event)">
 *         <p class="field-error" x-show="message !== ''" x-text="message"></p>
 *     </div>
 */
export function fileGuard({ maxMb, extensions = [] }) {
    return {
        message: '',

        init() {
            fileGuards.push(this);
        },

        check(event) {
            const file = event.target.files && event.target.files[0];
            this.message = '';

            if (!file) {
                return;
            }

            const allowed = extensions.map((ext) => ext.toLowerCase());
            const ext = (file.name.split('.').pop() || '').toLowerCase();

            if (allowed.length && !allowed.includes(ext)) {
                this.message = 'Format file harus ' + allowed.map((ext) => ext.toUpperCase()).join('/') + '.';

                return;
            }

            if (file.size > maxMb * 1024 * 1024) {
                this.message = 'Ukuran file ' + this.size(file.size) + ' melebihi maksimal ' + maxMb + ' MB. Pilih file yang lebih kecil.';
            }
        },

        reset() {
            this.message = '';
            const input = this.$el.querySelector('input[type="file"]');

            if (input) {
                input.value = '';
            }
        },

        size(bytes) {
            const mb = bytes / (1024 * 1024);

            if (mb >= 1) {
                return mb.toFixed(1).replace('.', ',') + ' MB';
            }

            return Math.max(1, Math.round(bytes / 1024)) + ' KB';
        },
    };
}
