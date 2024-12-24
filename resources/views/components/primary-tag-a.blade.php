<a {{ $attributes->merge([
  'type' => 'submit',
  'class' => 'inline-flex items-center px-4 py-2 bg-primary-800 border
  border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-700
  focus:bg-primary-700 active:bg-primary-900 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2
  transition ease-in-out duration-150 dark:bg-primary-600 dark:hover:bg-primary-500 dark:focus:bg-primary-500
  dark:active:bg-primary-700'
]) }}>
  {{ $slot }}
</a>