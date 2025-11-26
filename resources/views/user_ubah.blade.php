<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ubah User By Isna</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/feather-icons"></script>
</head>
<body class="bg-gradient-to-br from-yellow-300 via-red-200 to-red-500 min-h-screen flex items-center justify-center">

  <!-- Container Form -->
  <div class="bg-white/90 backdrop-blur-xl shadow-2xl rounded-3xl p-12 w-full max-w-lg border-4 border-red-600">
    <h1 class="text-5xl font-extrabold text-red-700 text-center mb-10 animate-pulse">Ubah Data User</h1>

    <form id="userForm" method="POST" action="/user/ubah_simpan/{{ $data->user_id }}" class="space-y-6">
      @csrf
      @method('PUT')

      <!-- Username -->
      <div class="relative group">
        <label class="block text-lg font-semibold text-yellow-800 mb-1">Username</label>
        <input type="text" name="username" placeholder="Masukkan Username"
               value="{{ $data->username }}"
               class="w-full px-5 py-3 border-2 border-red-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-500 transition-all duration-300 shadow-sm"
               title="Masukkan username yang unik">
        <i data-feather="user" class="absolute right-4 top-10 text-red-400"></i>
        <div class="absolute left-0 bottom-full mb-2 hidden group-hover:block bg-yellow-500 text-red-700 text-sm rounded p-1 shadow-lg">
          Masukkan username yang unik
        </div>
      </div>

      <!-- Nama -->
      <div class="relative group">
        <label class="block text-lg font-semibold text-yellow-800 mb-1">Nama</label>
        <input type="text" name="nama" placeholder="Masukkan Nama"
               value="{{ $data->nama }}"
               class="w-full px-5 py-3 border-2 border-red-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-500 transition-all duration-300 shadow-sm"
               title="Masukkan nama lengkap pengguna">
        <i data-feather="user-check" class="absolute right-4 top-10 text-red-400"></i>
        <div class="absolute left-0 bottom-full mb-2 hidden group-hover:block bg-yellow-500 text-red-700 text-sm rounded p-1 shadow-lg">
          Masukkan nama lengkap pengguna
        </div>
      </div>

      <!-- Password -->
      <div class="relative group">
        <label class="block text-lg font-semibold text-yellow-800 mb-1">Password</label>
        <input type="password" name="password" placeholder="Kosongkan jika tidak diubah"
               class="w-full px-5 py-3 border-2 border-red-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-500 transition-all duration-300 shadow-sm"
               title="Kosongkan jika tidak ingin mengganti password">
        <i data-feather="lock" class="absolute right-4 top-10 text-red-400"></i>
        <div class="absolute left-0 bottom-full mb-2 hidden group-hover:block bg-yellow-500 text-red-700 text-sm rounded p-1 shadow-lg">
          Kosongkan jika tidak ingin mengganti password
        </div>
      </div>

      <!-- Level ID -->
      <div class="relative group">
        <label class="block text-lg font-semibold text-yellow-800 mb-1">Level ID</label>
        <input type="number" name="level_id" placeholder="Masukkan ID Level"
               value="{{ $data->level_id }}"
               class="w-full px-5 py-3 border-2 border-red-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-500 transition-all duration-300 shadow-sm"
               title="Masukkan ID level yang valid">
        <i data-feather="award" class="absolute right-4 top-10 text-red-400"></i>
        <div class="absolute left-0 bottom-full mb-2 hidden group-hover:block bg-yellow-500 text-red-700 text-sm rounded p-1 shadow-lg">
          Masukkan ID level yang valid
        </div>
      </div>

      <!-- Button Submit -->
      <button type="button" onclick="openModal()"
              class="w-full bg-red-600 text-white py-3 rounded-2xl text-lg font-bold shadow-lg hover:bg-yellow-500 hover:text-red-700 transition-all duration-500 transform hover:scale-105">
        Ubah
      </button>
    </form>
  </div>

  <!-- Modal Konfirmasi -->
  <div id="modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
    <div class="bg-white p-8 rounded-xl shadow-2xl w-96">
      <p class="text-red-700 font-bold text-xl mb-6 text-center">Apakah Anda yakin ingin mengubah data ini?</p>
      <div class="flex justify-center gap-6">
        <button onclick="submitForm()"
                class="bg-red-600 text-white px-6 py-2 rounded-xl font-bold hover:bg-yellow-500 hover:text-red-700 transition-all duration-300">
          Ya
        </button>
        <button onclick="closeModal()"
                class="bg-gray-300 px-6 py-2 rounded-xl font-bold hover:bg-gray-400 transition-all duration-300">
          Tidak
        </button>
      </div>
    </div>
  </div>

  <script>
    feather.replace();

    function openModal() {
      document.getElementById('modal').classList.remove('hidden');
    }
    function closeModal() {
      document.getElementById('modal').classList.add('hidden');
    }
    function submitForm() {
      document.getElementById('userForm').submit();
    }
  </script>
</body>
</html>
