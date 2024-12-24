<x-apps :title="$title">
  <div class="px-2 min-h-screen">
    <div class="p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
      <h2 class="text-2xl font-semibold text-gray-800 dark:text-white mb-4">Edit Token</h2>

      @if(session('success'))
      <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
        {{ session('success') }}
      </div>
      @endif

      @if($errors->any())
      <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
        @foreach($errors->all() as $error)
        <p>{{ $error }}</p>
        @endforeach
      </div>
      @endif

      <form action="{{ route('token.update') }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
          <label for="token" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
            Token
          </label>
          <div class="flex">
            <input type="text" name="token" id="token" value="{{ old('token', $token->token) }}"
              class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
              placeholder="Masukkan token baru" required>
          </div>
        </div>

        <div class="flex space-x-4">
          <button type="submit"
            class="text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
            Simpan Perubahan
          </button>
        </div>
      </form>
    </div>
  </div>
</x-apps>