@props(['error' => null, 'required' => false, 'label' => null])
<div x-data="fileInput" x-on:livewire-upload-start="uploading = true" x-on:livewire-upload-finish="uploading = false"
    x-on:livewire-upload-cancel="uploading = false" x-on:livewire-upload-error="uploading = false"
    x-on:livewire-upload-progress="progress = $event.detail.progress">
    @if ($label)
        <x-label :required="$required">
            {{ $label }}
        </x-label>
    @endif
    <div class="flex">
        <input x-ref="file" type="file" accept="image/*" {{ $attributes->wire('model') }}
            class="p-0 form-input file:py-2 file:px-4 file:border-0 file:font-semibold file:bg-primary/90 ltr:file:mr-5 rtl:file-ml-5 file:text-white file:hover:bg-primary" />
        <button id="addonsRight" type="submit" x-on:click="deleteFile()"
            class="btn btn-dark ltr:rounded-l-none rtl:rounded-r-none"><i class="fas fa-trash"></i></button>
    </div>
    <div x-show="uploading">
        <div class="w-full h-2 bg-[#ebedf2] dark:bg-dark/40 rounded-full">
            <div class="h-2 rounded-full bg-primary animated-progress" :style="`width: ${progress}%`">
            </div>
        </div>
    </div>
    @error($error)
        <x-error>{{ $message }}</x-error>
    @enderror
    {{ $slot }}
</div>
@script
    <script>
        Alpine.data("fileInput", () => ({
            uploading: false,
            progress: 0,
            deleteFile() {
                this.$refs.file.value = null;
                Livewire.dispatch("clearInputFile");
            }
        }));
    </script>
@endscript
