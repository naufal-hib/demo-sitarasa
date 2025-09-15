<div class="md:hidden flex flex-col space-y-2 max-w-xs mx-auto">
  @if(!$kegiatan->currentSession)
  <x-primary-button onclick="openSessionModal('{{ $kegiatan->id }}')"
    class="inline-flex items-center justify-center px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 w-full">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" viewBox="0 0 20 20" fill="currentColor">
      <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
      <path fill-rule="evenodd"
        d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"
        clip-rule="evenodd" />
    </svg>
    Buka Presensi
  </x-primary-button>
  @else
  <x-secondary-tag-a href="{{ route('attendance.sessions.form', $kegiatan->currentSession->id) }}"
    class="w-full justify-center">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" viewBox="0 0 20 20" fill="currentColor">
      <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
      <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm0-2a6 6 0 100-12 6 6 0 000 12z"
        clip-rule="evenodd" />
    </svg>
    Masuk Sesi Presensi
  </x-secondary-tag-a>
  <form action="{{ route('attendance.sessions.end', $kegiatan->currentSession->id) }}" method="POST" class="w-full"
    onsubmit="return confirm('Yakin ingin menutup sesi presensi ini?')">
    @csrf
    @method('PUT')
    <x-danger-button type="submit"
      class="inline-flex items-center justify-center px-4 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 w-full">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" viewBox="0 0 20 20" fill="currentColor">
        <path fill-rule="evenodd"
          d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
          clip-rule="evenodd" />
      </svg>
      Tutup Presensi
    </x-danger-button>
  </form>
  <button onclick="openPreviewModal('{{ $kegiatan->currentSession->id }}')"
    class="inline-flex items-center px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" viewBox="0 0 20 20" fill="currentColor">
      <path fill-rule="evenodd"
        d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z"
        clip-rule="evenodd" />
    </svg>
    Cek & Download
  </button>
  @endif

</div>