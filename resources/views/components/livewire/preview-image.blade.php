 @props(['image'])
 <div class="grid justify-center mt-1">
     @if ($image && in_array($image->getClientOriginalExtension(), config('livewire.temporary_file_upload.preview_mimes')))
         <img class="preview img-fluid" height="250" width="250" src="{{ $image->temporaryUrl() }}">
     @endif
 </div>
