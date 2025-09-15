<x-apps>
  <x-slot name="title">Kelola Support Chat</x-slot>

  <div class="min-h-screen bg-gray-200 dark:bg-gray-900 -m-4 p-4">
    <!-- Header -->
    <div class="mb-6">
      <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-200">Kelola Support Chat</h1>
      <p class="text-gray-600 dark:text-gray-400 mt-1">Kelola pertanyaan dan usulan dari pengguna</p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
      <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm text-gray-600 dark:text-gray-400">Total Chat</p>
            <p class="text-2xl font-bold text-gray-800 dark:text-gray-200">{{ $stats['total'] ?? 0 }}</p>
          </div>
          <div class="bg-blue-100 dark:bg-blue-900/30 p-3 rounded-full">
            <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
            </svg>
          </div>
        </div>
      </div>

      <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm text-gray-600 dark:text-gray-400">Belum Dijawab</p>
            <p class="text-2xl font-bold text-yellow-600 dark:text-yellow-400">{{ $stats['unanswered'] ?? 0 }}</p>
          </div>
          <div class="bg-yellow-100 dark:bg-yellow-900/30 p-3 rounded-full">
            <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor"
              viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
        </div>
      </div>

      <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm text-gray-600 dark:text-gray-400">Pertanyaan</p>
            <p class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $stats['questions'] ?? 0 }}</p>
          </div>
          <div class="bg-blue-100 dark:bg-blue-900/30 p-3 rounded-full">
            <span class="text-2xl">❓</span>
          </div>
        </div>
      </div>

      <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm text-gray-600 dark:text-gray-400">Usulan</p>
            <p class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $stats['suggestions'] ?? 0 }}</p>
          </div>
          <div class="bg-green-100 dark:bg-green-900/30 p-3 rounded-full">
            <span class="text-2xl">💡</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Filters -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 mb-6">
      <form method="GET" action="{{ route('support-chat.index') }}" class="flex flex-wrap gap-4">
        <!-- Category Filter -->
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kategori</label>
          <select name="category"
            class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
            <option value="all">Semua</option>
            <option value="question" {{ request('category') == 'question' ? 'selected' : '' }}>Pertanyaan</option>
            <option value="suggestion" {{ request('category') == 'suggestion' ? 'selected' : '' }}>Usulan</option>
          </select>
        </div>

        <!-- Status Filter -->
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
          <select name="status"
            class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
            <option value="">Semua</option>
            <option value="unanswered" {{ request('status') == 'unanswered' ? 'selected' : '' }}>Belum Dijawab</option>
            <option value="answered" {{ request('status') == 'answered' ? 'selected' : '' }}>Sudah Dijawab</option>
          </select>
        </div>

        <!-- Search -->
        <div class="flex-1">
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Cari</label>
          <input type="text" name="search" value="{{ request('search') }}"
            placeholder="Cari berdasarkan judul, isi, atau nama..."
            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
        </div>

        <div class="flex items-end">
          <button type="submit"
            class="px-4 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 transition-colors">
            Filter
          </button>
          <a href="{{ route('support-chat.index') }}"
            class="ml-2 px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-200 rounded-md hover:bg-gray-400 dark:hover:bg-gray-500 transition-colors">
            Reset
          </a>
        </div>
      </form>
    </div>

    <!-- Chat List -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead class="bg-gray-50 dark:bg-gray-700">
            <tr>
              <th
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                Pengguna
              </th>
              <th
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                Kategori
              </th>
              <th
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                Judul
              </th>
              <th
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                Status
              </th>
              <th
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                Waktu
              </th>
              <th
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                Aksi
              </th>
            </tr>
          </thead>
          <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
            @forelse($chats as $chat)
            <tr>
              <td class="px-6 py-4 whitespace-nowrap">
                <div>
                  <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                    {{ $chat->user->name }}
                  </div>
                  <div class="text-sm text-gray-500 dark:text-gray-400">
                    {{ $chat->user->getRoleDisplayName() }}
                  </div>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span
                  class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        {{ $chat->category == 'question' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400' : 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400' }}">
                  {{ $chat->category_label }}
                </span>
              </td>
              <td class="px-6 py-4">
                <div class="text-sm text-gray-900 dark:text-gray-100">{{ Str::limit($chat->title, 50) }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                @if($chat->answer)
                <span class="text-green-600 dark:text-green-400 text-sm">✓ Dijawab</span>
                @else
                <span class="text-yellow-600 dark:text-yellow-400 text-sm">⏳ Menunggu</span>
                @endif
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                {{ $chat->created_at->diffForHumans() }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <button onclick="viewChat({{ $chat->id }})"
                  class="text-primary-600 hover:text-primary-900 dark:text-primary-400 dark:hover:text-primary-300 mr-3">
                  Lihat
                </button>
                <form action="{{ route('support-chat.destroy', $chat) }}" method="POST" class="inline"
                  onsubmit="return confirm('Yakin ingin menghapus chat ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit"
                    class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">
                    Hapus
                  </button>
                </form>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="6" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                Tidak ada data support chat
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      @if($chats->hasPages())
      <div class="px-6 py-4 border-t dark:border-gray-700">
        {{ $chats->links() }}
      </div>
      @endif
    </div>
  </div>

  <!-- View/Answer Modal -->
  <div id="chatModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
      <div class="p-6">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">Detail Support Chat</h3>
        <div id="chatContent">
          <!-- Content will be loaded here -->
        </div>
      </div>
    </div>
  </div>

  <!-- JavaScript -->
  <script>
    function viewChat(chatId) {
      // Show modal
      document.getElementById('chatModal').classList.remove('hidden');

      // Load chat content
      fetch(`/support-chat/${chatId}`)
        .then(response => response.json())
        .then(data => {
          const chat = data;
          const content = `
                        <div class="space-y-4">
                            <!-- User Info -->
                            <div class="bg-gray-50 dark:bg-gray-700/30 p-4 rounded-lg">
                                <p class="text-sm text-gray-600 dark:text-gray-400">Dari:</p>
                                <p class="font-medium">${chat.user.name} - ${chat.user.role}</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">${chat.created_at}</p>
                            </div>
                            
                            <!-- Question/Suggestion -->
                            <div>
                                <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    ${chat.category === 'question' ? 'Pertanyaan:' : 'Usulan:'}
                                </p>
                                <h4 class="font-semibold text-lg mb-2">${chat.title}</h4>
                                <div class="bg-gray-50 dark:bg-gray-700/30 p-4 rounded-lg">
                                    <p class="whitespace-pre-wrap">${chat.message}</p>
                                </div>
                            </div>
                            
                            <!-- Answer Section -->
                            <div>
                                <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Jawaban:</p>
                                ${chat.answer ? `
                                    <div class="bg-blue-50 dark:bg-blue-900/20 border-l-4 border-blue-500 p-4 rounded">
                                        <p class="whitespace-pre-wrap">${chat.answer}</p>
                                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                                            Dijawab oleh: ${chat.answered_by?.name || 'Admin'} 
                                            ${chat.answered_at ? '• ' + new Date(chat.answered_at).toLocaleString('id-ID') : ''}
                                        </p>
                                    </div>
                                ` : `
                                    <form onsubmit="submitAnswer(event, ${chatId})">
                                        <textarea id="answerText" rows="4" 
                                                  class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white"
                                                  placeholder="Tulis jawaban Anda..." required></textarea>
                                        <div class="mt-3 flex justify-end space-x-3">
                                            <button type="button" onclick="closeModal()" 
                                                    class="px-4 py-2 text-gray-700 dark:text-gray-300 bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 rounded-md transition-colors">
                                                Batal
                                            </button>
                                            <button type="submit" 
                                                    class="px-4 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 transition-colors">
                                                Kirim Jawaban
                                            </button>
                                        </div>
                                    </form>
                                `}
                            </div>
                            
                            ${chat.answer ? `
                                <div class="flex justify-end">
                                    <button onclick="closeModal()" 
                                            class="px-4 py-2 text-gray-700 dark:text-gray-300 bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 rounded-md transition-colors">
                                        Tutup
                                    </button>
                                </div>
                            ` : ''}
                        </div>
                    `;

          document.getElementById('chatContent').innerHTML = content;
        })
        .catch(error => {
          console.error('Error:', error);
          document.getElementById('chatContent').innerHTML = '<p class="text-red-500">Error loading chat</p>';
        });
    }

    function closeModal() {
      document.getElementById('chatModal').classList.add('hidden');
    }

    // Close modal on background click
    document.getElementById('chatModal').addEventListener('click', function(e) {
      if (e.target === this) {
        closeModal();
      }
    });

    async function submitAnswer(event, chatId) {
      event.preventDefault();

      const answer = document.getElementById('answerText').value;

      try {
        const response = await fetch(`/support-chat/${chatId}/answer`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
          },
          body: JSON.stringify({
            answer
          })
        });

        const result = await response.json();

        if (result.success) {
          Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: result.message,
            timer: 2000
          }).then(() => {
            location.reload();
          });
        } else {
          Swal.fire('Error', result.message || 'Gagal menyimpan jawaban', 'error');
        }
      } catch (error) {
        Swal.fire('Error', 'Terjadi kesalahan', 'error');
      }
    }
  </script>
</x-apps>