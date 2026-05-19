<?php /** @var \stdClass $model */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Data Siswa</title>
 <link href="/assets/css/output.css" rel="stylesheet">
<body class="bg-gray-50 min-h-screen p-8">

    <div class="max-w-4xl mx-auto">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-gray-800">Data Siswa</h1>
                <p class="text-sm text-gray-500 mt-1">Daftar siswa beserta nilai mata pelajaran</p>
            </div>
            <a href="/siswa/create"
               class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
                + Tambah Siswa
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-100 text-gray-600 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-5 py-3">Absen</th>
                        <th class="px-5 py-3">Nama</th>
                        <th class="px-5 py-3">Mata Pelajaran</th>
                        <th class="px-5 py-3 text-center">Nilai</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php foreach ($model->siswas as $siswa): ?>
                        <?php $jumlahNilai = count($siswa->nilais); ?>
                        <?php foreach ($siswa->nilais as $index => $nilai): ?>
                            <tr class="hover:bg-gray-50 transition">
                                <?php if ($index === 0): ?>
                                    <td rowspan="<?= $jumlahNilai ?>" class="px-5 py-3 text-gray-500 font-medium align-top">
                                        <?= htmlspecialchars($siswa->absen) ?>
                                    </td>
                                    <td rowspan="<?= $jumlahNilai ?>" class="px-5 py-3 font-medium text-gray-800 align-top">
                                        <?= htmlspecialchars($siswa->nama) ?>
                                    </td>
                                <?php endif; ?>
                                <td class="px-5 py-3 text-gray-600">
                                    <?= htmlspecialchars($nilai->mata_pelajaran) ?>
                                </td>
                                <td class="px-5 py-3 text-center">
                                    <?php
                                        $n = (int) $nilai->nilai;
                                        if ($n >= 85) {
                                            $badge = 'bg-green-100 text-green-700';
                                        } elseif ($n >= 70) {
                                            $badge = 'bg-yellow-100 text-yellow-700';
                                        } else {
                                            $badge = 'bg-red-100 text-red-700';
                                        }
                                    ?>
                                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold <?= $badge ?>">
                                        <?= $n ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>