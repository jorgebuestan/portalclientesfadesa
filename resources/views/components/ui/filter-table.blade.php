 @props(['placeholder' => 'Buscar..', 'showSearch' => true, 'withPaginator' => true])
 <div class="items-center space-x-2 space-y-2 md:flex md:space-y-0">
     @if ($withPaginator)
         <div>
             Por página:
         </div>
         <div class="md:w-20">
             <select class="form-select" wire:model.live='perPage'>
                 <option>10</option>
                 <option>15</option>
                 <option>25</option>
                 <option>50</option>
                 <option>100</option>
             </select>
         </div>
     @endif
     @if ($showSearch)
         <div class="flex">
             <div
                 class="bg-primary text-white flex justify-center items-center ltr:rounded-l-md rtl:rounded-r-md px-3 font-semibold border ltr:border-r-0 rtl:border-l-0 border-[#e0e6ed] dark:border-[#17263c] dark:bg-[#1b2e4b]">
                 <i class="fas fa-search"></i>
             </div>
             <input type="search" wire:model.live.debounce.500ms='search' placeholder="{{ $placeholder }}"
                 class="form-input ltr:rounded-l-none rtl:rounded-r-none" />
         </div>
     @endif
 </div>
