<!-- Support Chat Widget -->
<div x-data="supportChatWidget()" x-init="init()" class="fixed bottom-4 right-4 z-[9999]" x-show="true"
  style="display: none;">

  <!-- Minimized Widget Button -->
  <div x-show="!isOpen" x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100" @click="isOpen = true"
    class="bg-primary-500 text-white rounded-full p-4 cursor-pointer shadow-lg hover:bg-primary-600 transition-all duration-200 hover:scale-110">
    <div class="relative">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
      </svg>
      <!-- Notification Badge -->
      <span x-show="unreadCount > 0" x-text="unreadCount"
        class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center animate-pulse">
      </span>
    </div>
  </div>

  <!-- Expanded Chat Widget -->
  <div x-show="isOpen" x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100"
    x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
    x-transition:leave-end="opacity-0 scale-90"
    class="bg-white dark:bg-gray-800 rounded-lg shadow-2xl w-96 max-h-[600px] flex flex-col"
    @click.away="isOpen = false">

    <!-- Header -->
    <div class="bg-primary-500 text-white p-4 rounded-t-lg flex justify-between items-center">
      <h3 class="font-semibold flex items-center space-x-2">
        <span>💬</span>
        <span>Bantuan & Support</span>
      </h3>
      <button @click="isOpen = false" class="hover:bg-primary-600 rounded-full p-1 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
    </div>

    <!-- Category Tabs -->
    <div class="flex border-b dark:border-gray-700 bg-gray-50 dark:bg-gray-700/50">
      <button @click="activeTab = 'question'" :class="activeTab === 'question' ? 
                           'bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 border-b-2 border-blue-600' : 
                           'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700'"
        class="flex-1 p-3 text-sm font-medium transition-all duration-200">
        <span class="flex items-center justify-center space-x-1">
          <span>❓</span>
          <span>Pertanyaan</span>
        </span>
      </button>
      <button @click="activeTab = 'suggestion'" :class="activeTab === 'suggestion' ? 
                           'bg-green-50 dark:bg-green-900/30 text-green-600 dark:text-green-400 border-b-2 border-green-600' : 
                           'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700'"
        class="flex-1 p-3 text-sm font-medium transition-all duration-200">
        <span class="flex items-center justify-center space-x-1">
          <span>💡</span>
          <span>Usulan</span>
        </span>
      </button>
      <button @click="showBugReportModal = true"
        class="flex-1 p-3 text-sm font-medium text-gray-600 dark:text-gray-400 hover:bg-red-50 dark:hover:bg-red-900/30 hover:text-red-600 dark:hover:text-red-400 transition-all duration-200">
        <span class="flex items-center justify-center space-x-1">
          <span>🐛</span>
          <span>Lapor Bug</span>
        </span>
      </button>
    </div>

    <!-- Chat Content -->
    <div class="flex-1 overflow-y-auto p-4 max-h-[400px]">
      <!-- Loading State -->
      <div x-show="loading" class="flex justify-center items-center py-8">
        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-primary-500"></div>
      </div>

      <!-- Content -->
      <div x-show="!loading">
        <!-- Slot Info -->
        <div class="mb-3 flex justify-between items-center bg-gray-50 dark:bg-gray-700/30 p-2 rounded">
          <span class="text-sm text-gray-600 dark:text-gray-400">
            <span x-text="activeTab === 'question' ? 'Pertanyaan' : 'Usulan'"></span>
            (<span x-text="slots[activeTab]?.used || 0"></span>/<span x-text="slots[activeTab]?.max || 5"></span>)
          </span>
          <button @click="showFormModal = true" :disabled="!userCanSubmit[activeTab]"
            class="text-sm bg-primary-500 text-white px-3 py-1 rounded hover:bg-primary-600 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200">
            <span class="flex items-center space-x-1">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
              </svg>
              <span>Baru</span>
            </span>
          </button>
        </div>

        <!-- Chat Items -->
        <div class="space-y-2">
          <template x-for="(chat, index) in filteredChats" :key="chat.id">
            <div class="border dark:border-gray-700 rounded-lg hover:shadow-md transition-shadow duration-200">
              <!-- Chat Header -->
              <div @click="toggleItem(chat.id)"
                class="p-3 cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors rounded-t-lg">
                <div class="flex items-start justify-between">
                  <div class="flex-1">
                    <div class="flex items-center space-x-2">
                      <span x-text="expandedItems.includes(chat.id) ? '▼' : '▶'"
                        class="text-xs text-gray-500 transition-transform duration-200"
                        :class="expandedItems.includes(chat.id) ? 'rotate-0' : '-rotate-90'"></span>
                      <span x-text="chat.title"
                        class="font-medium text-sm text-gray-800 dark:text-gray-200 line-clamp-1"></span>
                    </div>
                    <div class="mt-1 flex items-center space-x-1.5 text-xs text-gray-500 dark:text-gray-400">
                      <span x-text="chat.user.name" class="truncate max-w-[100px]"></span>
                      <span class="text-gray-400">•</span>
                      <span x-text="chat.user.role" class="text-xs"></span>
                      <span class="text-gray-400">•</span>
                      <span x-text="chat.created_at" class="text-xs"></span>
                    </div>
                  </div>
                  <span class="text-xs px-1.5 py-0.5 rounded-full ml-2 flex-shrink-0" :class="chat.answer ? 
                     'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400' : 
                     'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400'">
                    <span x-text="chat.status_text" class="text-xs"></span>
                  </span>
                </div>
              </div>

              <!-- Chat Content -->
              <div x-show="expandedItems.includes(chat.id)" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
                class="px-4 pb-4 border-t dark:border-gray-700">

                <!-- Question/Suggestion -->
                <div class="mt-3 bg-gray-50 dark:bg-gray-700/30 p-3 rounded text-sm">
                  <p x-text="chat.message" class="text-gray-700 dark:text-gray-300 whitespace-pre-wrap"></p>
                </div>

                <!-- Answer -->
                <div x-show="chat.answer" class="mt-3">
                  <div class="text-xs font-medium text-blue-600 dark:text-blue-400 mb-1 flex items-center space-x-1">
                    <span>💬</span>
                    <span>Jawaban:</span>
                  </div>
                  <div class="bg-blue-50 dark:bg-blue-900/20 border-l-4 border-blue-500 p-3 rounded text-sm">
                    <p x-text="chat.answer" class="text-gray-700 dark:text-gray-300 whitespace-pre-wrap"></p>
                  </div>
                </div>
              </div>
            </div>
          </template>

          <!-- Empty State -->
          <div x-show="filteredChats.length === 0" class="text-center py-8 text-gray-500 dark:text-gray-400">
            <svg class="w-12 h-12 mx-auto mb-3 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor"
              viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
            </svg>
            <p>Belum ada <span x-text="activeTab === 'question' ? 'pertanyaan' : 'usulan'"></span></p>
            <p class="text-xs mt-1">Jadilah yang pertama!</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Form Modal -->
  <div x-show="showFormModal" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
    class="fixed inset-0 bg-black bg-opacity-50 z-[10000] flex items-center justify-center p-4"
    @click.self="showFormModal = false" style="display: none;">
    <div x-show="showFormModal" x-transition:enter="transition ease-out duration-300"
      x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100"
      x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
      x-transition:leave-end="opacity-0 scale-90"
      class="bg-white dark:bg-gray-800 rounded-lg shadow-xl w-full max-w-md">

      <!-- Modal Header -->
      <div class="bg-gray-50 dark:bg-gray-700 px-6 py-4 rounded-t-lg border-b dark:border-gray-600">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
          Ajukan <span x-text="activeTab === 'question' ? 'Pertanyaan' : 'Usulan'"></span>
        </h3>
      </div>

      <!-- Modal Body -->
      <form @submit.prevent="submitForm" class="p-6">
        <div class="space-y-4">
          <!-- Title Input -->
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
              Judul <span class="text-red-500">*</span>
            </label>
            <input type="text" x-model="formData.title"
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white"
              placeholder="Tuliskan judul singkat..." required>
          </div>

          <!-- Message Textarea -->
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
              Detail <span class="text-red-500">*</span>
            </label>
            <textarea x-model="formData.message" rows="4"
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white"
              placeholder="Jelaskan secara detail..." required></textarea>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
              <span x-text="formData.message.length"></span>/1000 karakter
            </p>
          </div>
        </div>

        <!-- Modal Footer -->
        <div class="mt-6 flex justify-end space-x-3">
          <button type="button" @click="showFormModal = false; resetForm()"
            class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-md transition-colors">
            Batal
          </button>
          <button type="submit" :disabled="submitting || formData.title.length < 5 || formData.message.length < 10"
            class="px-4 py-2 text-sm font-medium text-white bg-primary-500 hover:bg-primary-600 rounded-md disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
            <span x-show="!submitting">Kirim</span>
            <span x-show="submitting" class="flex items-center">
              <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor"
                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                </path>
              </svg>
              Mengirim...
            </span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Bug Report Modal -->
  <div x-show="showBugReportModal" x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 bg-black bg-opacity-50 z-[10000] flex items-center justify-center p-4"
    @click.self="showBugReportModal = false" style="display: none;">
    <div x-show="showBugReportModal" x-transition:enter="transition ease-out duration-300"
      x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100"
      x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
      x-transition:leave-end="opacity-0 scale-90"
      class="bg-white dark:bg-gray-800 rounded-lg shadow-xl w-full max-w-md">

      <!-- Modal Header -->
      <div class="bg-red-50 dark:bg-red-900/20 px-6 py-4 rounded-t-lg border-b dark:border-gray-600">
        <h3 class="text-lg font-semibold text-red-800 dark:text-red-200 flex items-center space-x-2">
          <span>🐛</span>
          <span>Laporkan Bug</span>
        </h3>
      </div>

      <!-- Modal Body -->
      <form @submit.prevent="submitBugReport" class="p-6">
        <div class="space-y-4">
          <!-- Category Select -->
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
              Kategori Bug <span class="text-red-500">*</span>
            </label>
            <select x-model="bugReportData.category"
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-red-500 focus:border-red-500 dark:bg-gray-700 dark:text-white"
              required>
              <option value="">Pilih kategori...</option>
              <option value="Error/Crash">Error/Crash</option>
              <option value="Data Tidak Muncul">Data Tidak Muncul</option>
              <option value="Fungsi Tidak Bekerja">Fungsi Tidak Bekerja</option>
              <option value="Tampilan Rusak">Tampilan Rusak</option>
              <option value="Lainnya">Lainnya</option>
            </select>
          </div>

          <!-- Description -->
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
              Deskripsi Masalah <span class="text-red-500">*</span>
            </label>
            <textarea x-model="bugReportData.message" rows="4"
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-red-500 focus:border-red-500 dark:bg-gray-700 dark:text-white"
              placeholder="Jelaskan bug yang Anda temukan..." required></textarea>
          </div>

          <!-- Info -->
          <div
            class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-3">
            <p class="text-xs text-yellow-800 dark:text-yellow-200">
              <strong>Info:</strong> Setelah klik "Laporkan via WhatsApp", Anda akan diarahkan ke WhatsApp dengan pesan
              yang sudah terformat.
              Anda bisa menambahkan screenshot atau informasi tambahan di WhatsApp.
            </p>
          </div>
        </div>

        <!-- Modal Footer -->
        <div class="mt-6 flex justify-end space-x-3">
          <button type="button" @click="showBugReportModal = false; resetBugForm()"
            class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-md transition-colors">
            Batal
          </button>
          <button type="submit"
            :disabled="submittingBug || !bugReportData.category || bugReportData.message.length < 10"
            class="px-4 py-2 text-sm font-medium text-white bg-green-600 hover:bg-green-700 rounded-md disabled:opacity-50 disabled:cursor-not-allowed transition-colors flex items-center space-x-2">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
              <path
                d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
            </svg>
            <span>Laporkan via WhatsApp</span>
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- JavaScript Component -->
<script>
  function supportChatWidget() {
    return {
      isOpen: false,
      activeTab: 'question',
      loading: false,
      submitting: false,
      submittingBug: false,
      showFormModal: false,
      showBugReportModal: false,
      chats: [],
      slots: {
        question: {
          used: 0,
          max: 5,
          available: 5
        },
        suggestion: {
          used: 0,
          max: 5,
          available: 5
        }
      },
      userCanSubmit: {
        question: true,
        suggestion: true
      },
      expandedItems: [],
      unreadCount: 0,
      formData: {
        title: '',
        message: ''
      },
      bugReportData: {
        category: '',
        message: ''
      },

      init() {
        this.loadChats();
        // Refresh every 60 seconds
        setInterval(() => {
          if (!this.showFormModal && !this.showBugReportModal) {
            this.loadChats();
          }
        }, 60000);
      },

      get filteredChats() {
        return this.chats.filter(chat => chat.category === this.activeTab);
      },

      async loadChats() {
        this.loading = true;
        try {
          const response = await fetch('/support-chat/chats', {
            headers: {
              'X-Requested-With': 'XMLHttpRequest',
              'Accept': 'application/json'
            }
          });

          if (!response.ok) throw new Error('Network response was not ok');

          const data = await response.json();

          if (data.success) {
            this.chats = data.chats || [];
            this.slots = data.slots || this.slots;
            this.userCanSubmit = data.userCanSubmit || this.userCanSubmit;

            // Count unanswered for notification
            this.unreadCount = this.chats.filter(chat => !chat.answer).length;
          }
        } catch (error) {
          console.error('Error loading chats:', error);
        } finally {
          this.loading = false;
        }
      },

      toggleItem(id) {
        const index = this.expandedItems.indexOf(id);
        if (index > -1) {
          this.expandedItems.splice(index, 1);
        } else {
          this.expandedItems.push(id);
        }
      },

      async submitForm() {
        if (this.formData.title.length < 5 || this.formData.message.length < 10) {
          Swal.fire('Error', 'Judul minimal 5 karakter dan detail minimal 10 karakter', 'error');
          return;
        }

        this.submitting = true;

        try {
          const response = await fetch('/support-chat/store', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
              'Accept': 'application/json'
            },
            body: JSON.stringify({
              category: this.activeTab,
              title: this.formData.title,
              message: this.formData.message
            })
          });

          const result = await response.json();

          if (result.success) {
            Swal.fire({
              icon: 'success',
              title: 'Berhasil!',
              text: result.message,
              timer: 2000
            });

            this.showFormModal = false;
            this.resetForm();
            this.loadChats();
          } else {
            Swal.fire('Error', result.message || 'Terjadi kesalahan', 'error');
          }
        } catch (error) {
          Swal.fire('Error', 'Gagal mengirim. Silakan coba lagi.', 'error');
        } finally {
          this.submitting = false;
        }
      },

      async submitBugReport() {
        if (!this.bugReportData.category || this.bugReportData.message.length < 10) {
          Swal.fire('Error', 'Harap lengkapi semua field', 'error');
          return;
        }

        this.submittingBug = true;

        try {
          const response = await fetch('/support-chat/bug-report-link', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
              'Accept': 'application/json'
            },
            body: JSON.stringify(this.bugReportData)
          });

          const result = await response.json();

          if (result.success) {
            window.open(result.link, '_blank');
            this.showBugReportModal = false;
            this.resetBugForm();

            Swal.fire({
              icon: 'info',
              title: 'WhatsApp Terbuka',
              text: 'Silakan kirim pesan yang sudah terformat ke WhatsApp',
              timer: 3000
            });
          } else {
            Swal.fire('Error', 'Gagal membuat link WhatsApp', 'error');
          }
        } catch (error) {
          Swal.fire('Error', 'Terjadi kesalahan', 'error');
        } finally {
          this.submittingBug = false;
        }
      },

      resetForm() {
        this.formData = {
          title: '',
          message: ''
        };
      },

      resetBugForm() {
        this.bugReportData = {
          category: '',
          message: ''
        };
      }
    }
  }
</script>

<style>
  @media (max-width: 640px) {

    /* Posisi tetap di kanan bawah seperti desktop */
    .fixed.bottom-4 {
      bottom: 1rem;
      right: 1rem !important;
    }

    /* Ukuran icon button lebih kecil di mobile */
    .fixed.bottom-4>div:first-child {
      transform: scale(0.85);
      /* Icon 85% dari ukuran normal */
    }

    /* Chat widget tetap sama ukurannya dengan desktop */
    .w-96 {
      width: 24rem;
      /* Tetap 384px seperti desktop */
      max-width: calc(100vw - 2rem);
      right: 0;
    }
  }

  .line-clamp-1 {
    overflow: hidden;
    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 1;
  }
</style>