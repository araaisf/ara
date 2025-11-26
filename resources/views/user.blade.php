<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data User By Isna</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/feather-icons"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Poppins', sans-serif; }
    .glass { backdrop-filter: blur(15px); background: rgba(255, 255, 255, 0.15); border-radius: 2rem; border: 2px solid rgba(255, 255, 255, 0.3); box-shadow: 0 8px 32px rgba(0,0,0,0.25); }
    .btn-glow:hover { box-shadow: 0 0 20px #FFD700, 0 0 40px #FF4500; transform: scale(1.05); }
    .row-hover:hover { background: rgba(255, 215, 0, 0.2); transform: scale(1.02); transition: all 0.3s; }
  </style>
</head>
<body class="bg-gradient-to-br from-yellow-400 via-red-300 to-red-700 min-h-screen flex flex-col items-center py-12">

  <div class="glass p-8 w-full max-w-7xl">
    <h1 class="text-6xl font-extrabold text-red-700 text-center mb-12 animate-pulse">✨ Adera & Co ✨</h1>

    <div class="mb-8 flex justify-end">
      <a href="/user/tambah" 
         class="btn-glow bg-red-600 text-white px-8 py-3 rounded-3xl font-bold shadow-lg transition-all duration-500">
        Tambah User
      </a>
    </div>

    <div class="overflow-x-auto">
      <table class="min-w-full border-collapse rounded-2xl">
        <thead class="bg-red-600 text-white text-lg">
          <tr>
            <th class="px-6 py-4">ID</th>
            <th class="px-6 py-4">Username</th>
            <th class="px-6 py-4">Nama</th>
            <th class="px-6 py-4">ID Level</th>
            <th class="px-6 py-4">Level Pengguna</th>
            <th class="px-6 py-4">Kode Level</th>
            <th class="px-6 py-4">Aksi</th>
          </tr>
        </thead>
        <tbody class="text-center text-red-900 font-semibold">
          @foreach ($data as $d)
          <tr class="row-hover transition-transform duration-300">
            <td class="border px-6 py-3">{{ $d->user_id }}</td>
            <td class="border px-6 py-3">{{ $d->username }}</td>
            <td class="border px-6 py-3">{{ $d->nama }}</td>
            <td class="border px-6 py-3">{{ $d->level_id }}</td>
            <td class="border px-6 py-3">{{ $d->level->level_nama }}</td>
            <td class="border px-6 py-3">{{ $d->level->level_kode }}</td>
            <td class="border px-6 py-3 space-x-4">
              <a href="/user/ubah/{{ $d->user_id }}" 
                 class="btn-glow bg-yellow-500 text-red-700 px-4 py-2 rounded-2xl font-semibold shadow hover:text-white transition-all duration-300">
                 ✏️ Ubah
              </a>
              <button onclick="openDeleteModal({{ $d->user_id }})"
                      class="btn-glow bg-red-700 text-white px-4 py-2 rounded-2xl font-semibold shadow hover:bg-yellow-500 hover:text-red-700 transition-all duration-300">
                 🗑 Hapus
              </button>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <!-- Modal Hapus -->
  <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
    <div class="bg-white p-8 rounded-xl shadow-2xl w-96">
      <p class="text-red-700 font-bold text-xl mb-6 text-center">Apakah Anda yakin ingin menghapus data ini?</p>
      <div class="flex justify-center gap-6">
        <form id="deleteForm" method="POST">
          @csrf
          @method('DELETE')
          <button type="submit"
                  class="bg-red-600 text-white px-6 py-2 rounded-xl font-bold hover:bg-yellow-500 hover:text-red-700 transition-all duration-300">
            Ya
          </button>
        </form>
        <button onclick="closeDeleteModal()"
                class="bg-gray-300 px-6 py-2 rounded-xl font-bold hover:bg-gray-400 transition-all duration-300">
          Tidak
        </button>
      </div>
    </div>
  </div>

  <script>
    feather.replace()

    function openDeleteModal(userId) {
      const form = document.getElementById('deleteForm');
      form.action = `/user/hapus/${userId}`;
      document.getElementById('deleteModal').classList.remove('hidden');
    }

    function closeDeleteModal() {
      document.getElementById('deleteModal').classList.add('hidden');
    }
  </script>
</body>
</html>
