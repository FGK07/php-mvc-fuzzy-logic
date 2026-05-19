<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Siswa</title>

    <link href="/assets/css/output.css" rel="stylesheet">
</head>

<body class="bg-slate-100 min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-3xl bg-white rounded-2xl shadow-xl p-8">

        <div class="mb-8">
            <h1 class="text-3xl font-bold text-slate-800">
                Tambah Data Siswa
            </h1>

            <p class="text-slate-500 mt-2">
                Input data siswa beserta nilai mata pelajaran.
            </p>
        </div>

        <form action="/siswa/store" method="POST" class="space-y-8">

            <!-- Absen -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Nomor Absen
                </label>

                <input
                    type="number"
                    name="absen"
                    placeholder="Masukkan nomor absen"
                    min="0"
                    class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                >
            </div>

            <!-- Nama -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Nama Siswa
                </label>

                <input
                    type="text"
                    name="nama"
                    placeholder="Masukkan nama siswa"
                    class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                >
            </div>

            <!-- Nilai -->
            <div>

                <h2 class="text-xl font-semibold text-slate-800 mb-4">
                    Nilai Mata Pelajaran
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-slate-50 border border-slate-200 rounded-xl p-4">

                    <!-- Mata Pelajaran -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Mata Pelajaran
                        </label>

                        <input
                            type="text"
                            name="mata_pelajaran"
                            placeholder="Contoh: Matematika"
                            class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                    </div>

                    <!-- Nilai -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Nilai
                        </label>

                        <input
                            type="number"
                            name="nilai"
                            placeholder="0 - 100"
                            min="0"
                            class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                    </div>

                </div>

            </div>

            <!-- Button -->
            <div class="pt-4 border-t border-slate-200">

                <button
                    type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl shadow-lg shadow-blue-200 transition"
                >
                    Simpan Data
                </button>

            </div>

        </form>

    </div>

</body>
</html>