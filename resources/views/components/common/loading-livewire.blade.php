  <div class="fixed inset-0 bg-[#fafafa]/60 dark:bg-[#060818]/60 z-[999999] items-center justify-center hidden"
      :class="{ 'flex': $store.livewire.loading, 'hidden': !$store.livewire.loading }">
      <img class="w-80 animate__animated animate__infinite animate__pulse"
          src="{{ asset('/assets/images/logotipo.png') }}" alt="">
  </div>
  <script>
      Livewire.hook('request', ({
          uri,
          options,
          payload,
          respond,
          succeed,
          fail
      }) => {
          const $store = Alpine.store('livewire');
          $store.setLoading(true);
          respond(({
              status,
              response
          }) => {
              $store.setLoading(false);
          })
      })
  </script>
